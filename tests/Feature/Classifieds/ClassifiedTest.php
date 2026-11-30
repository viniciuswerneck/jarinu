<?php

use App\Enums\ClassifiedStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Classified;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->category = Category::factory()->create(['type' => 'classified', 'slug' => 'moveis', 'name' => 'Móveis']);
});

function classifiedPayload(array $overrides = []): array
{
    return [
        'title' => 'Sofá de três lugares',
        'category_id' => test()->category->id,
        'description' => 'Sofá retrátil em ótimo estado, com 2 anos de uso.',
        'price' => '1.250,50',
        'neighborhood' => 'Centro',
        'whatsapp' => '(11) 98888-7777',
        ...$overrides,
    ];
}

it('lets a user submit a classified that waits for moderation', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.classifieds.store'), classifiedPayload([
        'images' => [UploadedFile::fake()->image('sofa.jpg'), UploadedFile::fake()->image('sofa2.png')],
    ]))->assertRedirect(route('dashboard.classifieds.index'));

    $classified = Classified::query()->firstOrFail();

    expect($classified->user_id)->toBe($user->id);
    expect($classified->status)->toBe(ClassifiedStatus::PENDING);
    expect((float) $classified->price)->toBe(1250.5);
    expect($classified->images)->toHaveCount(2);
    Storage::disk('public')->assertExists($classified->images->first()->path);

    auth()->logout();

    $this->get(route('classifieds.index'))->assertDontSee('Sofá de três lugares');
    $this->get(route('classifieds.show', $classified))->assertNotFound();
});

it('lets the owner preview a pending classified', function () {
    $classified = Classified::factory()->create();

    $this->actingAs($classified->user)->get(route('classifieds.show', $classified))
        ->assertOk()
        ->assertSee('Pré-visualização');
});

it('treats an empty price as negotiable', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('dashboard.classifieds.store'), classifiedPayload(['price' => '']))
        ->assertSessionHasNoErrors();

    expect(Classified::query()->firstOrFail()->formattedPrice())->toBe('A combinar');
});

it('requires at least one contact', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('dashboard.classifieds.store'), classifiedPayload(['whatsapp' => null, 'phone' => null]))
        ->assertSessionHasErrors(['whatsapp', 'phone']);
});

it('rejects non classified or inactive categories', function () {
    $guide = Category::factory()->create(['type' => 'guide']);
    $inactive = Category::factory()->create(['type' => 'classified', 'is_active' => false]);
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.classifieds.store'), classifiedPayload(['category_id' => $guide->id]))
        ->assertSessionHasErrors('category_id');
    $this->actingAs($user)->post(route('dashboard.classifieds.store'), classifiedPayload(['category_id' => $inactive->id]))
        ->assertSessionHasErrors('category_id');
});

it('limits photos to five and rejects non image files', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.classifieds.store'), classifiedPayload([
        'images' => collect(range(1, 6))->map(fn ($i) => UploadedFile::fake()->image("{$i}.jpg"))->all(),
    ]))->assertSessionHasErrors('images');

    $this->actingAs($user)->post(route('dashboard.classifieds.store'), classifiedPayload([
        'images' => [UploadedFile::fake()->create('virus.php', 10, 'application/x-php')],
    ]))->assertSessionHasErrors('images.0');

    expect(Classified::query()->count())->toBe(0);
});

it('counts existing photos toward the limit when editing', function () {
    $classified = Classified::factory()->published()->create();
    foreach (range(1, 4) as $i) {
        $classified->images()->create(['path' => "classifieds/{$classified->id}/{$i}.jpg", 'position' => $i]);
    }

    $this->actingAs($classified->user)->put(route('dashboard.classifieds.update', $classified), classifiedPayload([
        'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
    ]))->assertSessionHasErrors('images');

    $removeId = $classified->images()->first()->id;

    $this->actingAs($classified->user)->put(route('dashboard.classifieds.update', $classified), classifiedPayload([
        'remove_images' => [$removeId],
        'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
    ]))->assertSessionHasNoErrors();

    expect($classified->images()->count())->toBe(5);
    $this->assertDatabaseMissing('classified_images', ['id' => $removeId]);
});

it('sends an edited classified back to moderation', function () {
    $classified = Classified::factory()->published()->create(['review_notes' => 'ok']);

    $this->actingAs($classified->user)
        ->put(route('dashboard.classifieds.update', $classified), classifiedPayload(['title' => 'Título novo do anúncio']))
        ->assertRedirect(route('dashboard.classifieds.index'));

    $classified->refresh();
    expect($classified->title)->toBe('Título novo do anúncio');
    expect($classified->status)->toBe(ClassifiedStatus::PENDING);
    expect($classified->review_notes)->toBeNull();
});

it('does not let other users edit or delete a classified', function () {
    $classified = Classified::factory()->published()->create();
    $intruder = User::factory()->create();

    $this->actingAs($intruder)->get(route('dashboard.classifieds.edit', $classified))->assertForbidden();
    $this->actingAs($intruder)->put(route('dashboard.classifieds.update', $classified), classifiedPayload())->assertForbidden();
    $this->actingAs($intruder)->patch(route('dashboard.classifieds.close', $classified))->assertForbidden();
    $this->actingAs($intruder)->delete(route('dashboard.classifieds.destroy', $classified))->assertForbidden();

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::PUBLISHED);
});

it('only lists the current user classifieds in the dashboard', function () {
    $mine = Classified::factory()->create(['title' => 'Meu anúncio próprio']);
    Classified::factory()->create(['title' => 'Anúncio de outra pessoa']);

    $this->actingAs($mine->user)->get(route('dashboard.classifieds.index'))
        ->assertOk()
        ->assertSee('Meu anúncio próprio')
        ->assertDontSee('Anúncio de outra pessoa');
});

it('shows only published and unexpired classifieds publicly', function () {
    Classified::factory()->published()->create(['title' => 'Bicicleta publicada']);
    Classified::factory()->create(['title' => 'Geladeira pendente']);
    Classified::factory()->published()->create(['title' => 'Mesa expirada', 'expires_at' => now()->subDay()]);
    Classified::factory()->create(['title' => 'Cadeira encerrada', 'status' => ClassifiedStatus::CLOSED]);

    $this->get(route('classifieds.index'))
        ->assertOk()
        ->assertSee('Bicicleta publicada')
        ->assertDontSee('Geladeira pendente')
        ->assertDontSee('Mesa expirada')
        ->assertDontSee('Cadeira encerrada');
});

it('filters public classifieds by search and category', function () {
    Classified::factory()->published()->create(['title' => 'Guarda-roupa casal', 'category_id' => $this->category->id]);
    Classified::factory()->published()->create(['title' => 'Notebook gamer']);

    $this->get(route('classifieds.index', ['categoria' => 'moveis']))
        ->assertSee('Guarda-roupa casal')
        ->assertDontSee('Notebook gamer');

    $this->get(route('classifieds.index', ['q' => 'notebook']))
        ->assertSee('Notebook gamer')
        ->assertDontSee('Guarda-roupa casal');
});

it('shows contact links and only the seller first name', function () {
    $seller = User::factory()->create(['name' => 'Joana Pereira da Silva']);
    $classified = Classified::factory()->published()->create([
        'user_id' => $seller->id,
        'whatsapp' => '(11) 98888-7777',
        'phone' => '(11) 4000-1234',
    ]);

    $this->get(route('classifieds.show', $classified))
        ->assertOk()
        ->assertSee('https://wa.me/5511988887777', false)
        ->assertSee('tel:1140001234', false)
        ->assertSee('Joana')
        ->assertDontSee('Pereira da Silva');
});

it('renews a classified only near or after expiry', function () {
    $fresh = Classified::factory()->published()->create(['expires_at' => now()->addDays(20)]);
    $expiring = Classified::factory()->published()->create(['expires_at' => now()->addDays(2)]);

    $this->actingAs($fresh->user)->patch(route('dashboard.classifieds.renew', $fresh));
    expect($fresh->fresh()->expires_at->isSameDay(now()->addDays(20)))->toBeTrue();

    $this->actingAs($expiring->user)->patch(route('dashboard.classifieds.renew', $expiring));
    expect($expiring->fresh()->expires_at->isSameDay(now()->addDays(Classified::LIFETIME_DAYS)))->toBeTrue();
});

it('lets the owner close and delete a classified', function () {
    $classified = Classified::factory()->published()->create();
    $classified->images()->create(['path' => 'classifieds/x/1.jpg', 'position' => 1]);
    Storage::disk('public')->put('classifieds/x/1.jpg', 'img');

    $this->actingAs($classified->user)->patch(route('dashboard.classifieds.close', $classified));
    expect($classified->fresh()->status)->toBe(ClassifiedStatus::CLOSED);
    $this->actingAs($classified->user)->get(route('dashboard.classifieds.edit', $classified))->assertForbidden();

    $this->actingAs($classified->user)->delete(route('dashboard.classifieds.destroy', $classified))
        ->assertRedirect(route('dashboard.classifieds.index'));

    $this->assertModelMissing($classified);
    Storage::disk('public')->assertMissing('classifieds/x/1.jpg');
});

it('lets an admin edit any classified', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $classified = Classified::factory()->create();

    $this->actingAs($admin)->get(route('dashboard.classifieds.edit', $classified))->assertOk();
});

it('requires login to create a classified', function () {
    $this->get(route('dashboard.classifieds.create'))->assertRedirect(route('login'));
});

it('shows validation errors in Portuguese', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('dashboard.classifieds.store'), classifiedPayload(['title' => '']))
        ->assertSessionHasErrors(['title' => 'O campo título é obrigatório.']);
});

it('lets the owner pause and reactivate a published classified', function () {
    $classified = Classified::factory()->published()->create();

    $this->actingAs($classified->user)->patch(route('dashboard.classifieds.pause', $classified))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::PAUSED);
    $this->get(route('classifieds.index'))->assertDontSee($classified->title);

    $this->actingAs($classified->user)->patch(route('dashboard.classifieds.unpause', $classified))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::PUBLISHED);
    $this->get(route('classifieds.index'))->assertSee($classified->title);
});

it('does not reactivate an expired paused classified', function () {
    $classified = Classified::factory()->published()->create([
        'status' => ClassifiedStatus::PAUSED,
        'expires_at' => now()->subDay(),
    ]);

    $this->actingAs($classified->user)->patch(route('dashboard.classifieds.unpause', $classified))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::PAUSED);
});
