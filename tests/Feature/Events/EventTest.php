<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function eventAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

function eventPayload(array $overrides = []): array
{
    return [
        'title' => 'Festa do Morango',
        'description' => 'Barracas, música ao vivo e o tradicional concurso do maior morango.',
        'starts_at' => now()->addDays(10)->setTime(10, 0)->format('Y-m-d\TH:i'),
        'ends_at' => now()->addDays(10)->setTime(22, 0)->format('Y-m-d\TH:i'),
        'location_name' => 'Praça da Matriz',
        'price_info' => 'Gratuito',
        'is_published' => '1',
        ...$overrides,
    ];
}

it('lets an admin create a published event with an image', function () {
    Storage::fake('public');
    $category = Category::factory()->create(['type' => 'event']);

    $this->actingAs(eventAdmin())->post(route('admin.events.store'), eventPayload([
        'category_id' => $category->id,
        'image' => UploadedFile::fake()->image('festa.jpg', 1200, 600),
    ]))->assertRedirect(route('admin.events.index'));

    $event = Event::query()->firstOrFail();
    expect($event->is_published)->toBeTrue();
    expect($event->slug)->toStartWith('festa-do-morango-');
    Storage::disk('public')->assertExists($event->image_path);

    $this->get(route('events.index'))->assertOk()->assertSee('Festa do Morango');
});

it('validates end after start, required fields and link scheme', function () {
    $this->actingAs(eventAdmin())->post(route('admin.events.store'), eventPayload([
        'ends_at' => now()->addDays(9)->format('Y-m-d\TH:i'),
        'location_name' => '',
        'link' => 'javascript:alert(1)',
    ]))->assertSessionHasErrors(['ends_at', 'location_name', 'link']);

    expect(Event::query()->count())->toBe(0);
});

it('rejects categories from other types', function () {
    $guide = Category::factory()->create(['type' => 'guide']);

    $this->actingAs(eventAdmin())->post(route('admin.events.store'), eventPayload(['category_id' => $guide->id]))
        ->assertSessionHasErrors('category_id');
});

it('replaces and removes the event image', function () {
    Storage::fake('public');
    $admin = eventAdmin();
    $this->actingAs($admin)->post(route('admin.events.store'), eventPayload(['image' => UploadedFile::fake()->image('a.jpg')]));
    $event = Event::query()->firstOrFail();
    $oldPath = $event->image_path;

    $this->actingAs($admin)->put(route('admin.events.update', $event), eventPayload(['image' => UploadedFile::fake()->image('b.jpg')]));
    $event->refresh();
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($event->image_path);

    $this->actingAs($admin)->put(route('admin.events.update', $event), eventPayload(['remove_image' => '1']));
    expect($event->fresh()->image_path)->toBeNull();
});

it('keeps the slug stable when an event is edited', function () {
    $event = Event::factory()->create(['slug' => 'slug-original']);

    $this->actingAs(eventAdmin())->put(route('admin.events.update', $event), eventPayload(['title' => 'Outro título']))
        ->assertRedirect(route('admin.events.edit', $event));

    expect($event->fresh()->slug)->toBe('slug-original');
});

it('deletes an event and its image', function () {
    Storage::fake('public');
    Storage::disk('public')->put('events/1/capa.jpg', 'img');
    $event = Event::factory()->create(['image_path' => 'events/1/capa.jpg']);

    $this->actingAs(eventAdmin())->delete(route('admin.events.destroy', $event))->assertRedirect();

    $this->assertModelMissing($event);
    Storage::disk('public')->assertMissing('events/1/capa.jpg');
});

it('forbids regular users from managing events', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.events.index'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.events.store'), eventPayload())->assertForbidden();

    expect(Event::query()->count())->toBe(0);
});

it('lists published events from today forward in date order and hides drafts and finished ones', function () {
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-11-15 12:00'));

    Event::factory()->create(['title' => 'Show na praça', 'starts_at' => '2026-11-20 19:00', 'ends_at' => '2026-11-20 22:00']);
    Event::factory()->draft()->create(['title' => 'Evento rascunho', 'starts_at' => '2026-11-21 10:00']);
    Event::factory()->create(['title' => 'Quermesse passada', 'starts_at' => '2026-10-05 10:00', 'ends_at' => '2026-10-05 14:00']);
    Event::factory()->create(['title' => 'Exposição em andamento', 'starts_at' => '2026-11-13 09:00', 'ends_at' => '2026-11-18 18:00']);
    Event::factory()->create(['title' => 'Feira do começo do mês', 'starts_at' => '2026-11-02 09:00', 'ends_at' => '2026-11-02 12:00']);
    Event::factory()->create(['title' => 'Palestra de hoje cedo', 'starts_at' => '2026-11-15 08:00', 'ends_at' => null]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSeeInOrder(['Exposição em andamento', 'Palestra de hoje cedo', 'Show na praça'])
        ->assertDontSee('Evento rascunho')
        ->assertDontSee('Feira do começo do mês')
        ->assertDontSee('Quermesse passada');

    $this->get(route('events.index', ['periodo' => 'anteriores']))
        ->assertSee('Quermesse passada')
        ->assertSee('Feira do começo do mês')
        ->assertDontSee('Show na praça')
        ->assertDontSee('Palestra de hoje cedo');
});

it('shows the next three events on the home page in date order', function () {
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-11-15 12:00'));

    Event::factory()->create(['title' => 'Destaque distante', 'is_featured' => true, 'starts_at' => '2026-12-20 19:00', 'ends_at' => null]);
    Event::factory()->create(['title' => 'Terceiro evento', 'starts_at' => '2026-11-18 19:00', 'ends_at' => null]);
    Event::factory()->create(['title' => 'Primeiro evento', 'starts_at' => '2026-11-16 19:00', 'ends_at' => null]);
    Event::factory()->create(['title' => 'Segundo evento', 'starts_at' => '2026-11-17 19:00', 'ends_at' => null]);
    Event::factory()->create(['title' => 'Evento de ontem', 'starts_at' => '2026-11-14 19:00', 'ends_at' => null]);

    $this->get(route('home'))
        ->assertSeeInOrder(['Primeiro evento', 'Segundo evento', 'Terceiro evento'])
        ->assertDontSee('Destaque distante')
        ->assertDontSee('Evento de ontem');
});

it('filters events by category', function () {
    $sports = Category::factory()->create(['type' => 'event', 'slug' => 'esportes']);
    Event::factory()->create(['title' => 'Corrida de rua', 'category_id' => $sports->id]);
    Event::factory()->create(['title' => 'Missa campal']);

    $this->get(route('events.index', ['categoria' => 'esportes']))
        ->assertSee('Corrida de rua')
        ->assertDontSee('Missa campal');
});

it('hides draft event pages from visitors but not from admins', function () {
    $event = Event::factory()->draft()->create();

    $this->get(route('events.show', $event))->assertNotFound();
    $this->get(route('events.ics', $event))->assertNotFound();
    $this->actingAs(eventAdmin())->get(route('events.show', $event))->assertOk()->assertSee('Rascunho');
});

it('shows event details and exports a calendar file', function () {
    $event = Event::factory()->create([
        'title' => 'Festival de Inverno, edição 2026',
        'starts_at' => now()->addDays(5)->setTime(19, 0),
        'ends_at' => now()->addDays(5)->setTime(23, 0),
        'location_name' => 'Centro Cultural',
        'link' => 'https://exemplo.com/festival',
    ]);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Centro Cultural')
        ->assertSee('Adicionar ao calendário')
        ->assertSee('https://exemplo.com/festival', false);

    $response = $this->get(route('events.ics', $event));
    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('text/calendar');
    expect($response->getContent())
        ->toContain('BEGIN:VEVENT')
        ->toContain('SUMMARY:Festival de Inverno\, edição 2026')
        ->toContain('DTSTART:'.$event->starts_at->copy()->utc()->format('Ymd\THis\Z'));
});

it('does not render unsafe event links', function () {
    $event = Event::factory()->create(['link' => 'javascript:alert(1)']);

    $this->get(route('events.show', $event))->assertDontSee('javascript:alert(1)', false);
});

it('formats event times the Brazilian way', function () {
    $day = now()->addDays(3)->startOfDay();

    $sameDay = Event::factory()->make(['starts_at' => $day->copy()->setTime(7, 0), 'ends_at' => $day->copy()->setTime(12, 30)]);
    $openEnded = Event::factory()->make(['starts_at' => $day->copy()->setTime(19, 0), 'ends_at' => null]);

    expect($sameDay->dateLabel())->toEndWith('das 7h às 12h30');
    expect($openEnded->dateLabel())->toEndWith('às 19h');
});

it('invites visitors to send their event from the agenda', function () {
    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('Quer divulgar um evento nesta agenda?')
        ->assertSee(route('contact.create', ['assunto' => 'evento']), false);
});

it('preselects the event subject on the contact form when coming from the agenda', function () {
    $this->get(route('contact.create', ['assunto' => 'evento']))
        ->assertOk()
        ->assertSee('Divulgar evento')
        ->assertSee('value="evento" checked', false);

    $this->get(route('contact.create', ['assunto' => 'nao-existe']))
        ->assertSee('value="duvida" checked', false);
});
