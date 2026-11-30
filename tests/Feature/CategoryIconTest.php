<?php

use App\Enums\UserRole;
use App\Models\Business;
use App\Models\Category;
use App\Models\User;
use App\Support\CategoryIcon;
use App\Support\CategoryStyle;
use Illuminate\Support\Facades\Blade;

function iconAdmin(): User
{
    return User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
}

it('renders a Font Awesome icon inline with the given classes', function () {
    $html = Blade::render('<x-fa name="paw" class="h-4 w-4" />');

    expect($html)->toContain('viewBox="0 0 512 512"')
        ->toContain('class="h-4 w-4"')
        ->toContain('fill="currentColor"')
        ->toContain('aria-hidden="true"')
        ->toContain('<path d="M226.5 92.9');
});

it('falls back to the tag icon for unknown names', function () {
    expect(Blade::render('<x-fa name="nao-existe" />'))->toBe(Blade::render('<x-fa name="tag" />'));
});

it('picks a distinct default icon per known category and honours the chosen one', function () {
    $pet = Category::factory()->create(['slug' => 'pet-shop', 'type' => 'guide']);
    $stay = Category::factory()->create(['slug' => 'hospedagem', 'type' => 'guide']);
    $custom = Category::factory()->create(['slug' => 'pet-shop-2', 'type' => 'guide', 'icon' => 'dog']);
    $unknown = Category::factory()->create(['slug' => 'algo-novo', 'type' => 'guide']);

    expect(CategoryStyle::for($pet)['icon'])->toBe('paw')
        ->and(CategoryStyle::for($stay)['icon'])->toBe('bed')
        ->and(CategoryStyle::for($custom)['icon'])->toBe('dog')
        ->and(CategoryStyle::for($unknown)['icon'])->toBe('tag');
});

it('ships an svg for every option and every default', function () {
    $names = array_unique([...array_keys(CategoryIcon::OPTIONS), ...array_values(CategoryIcon::DEFAULTS), 'tag']);

    foreach ($names as $name) {
        expect(resource_path("svg/fa/{$name}.svg"))->toBeFile();
    }
});

it('lets the admin choose an icon for a category', function () {
    $category = Category::factory()->create(['type' => 'guide', 'slug' => 'pet-shop']);

    $this->actingAs(iconAdmin())->put(route('admin.categories.update', $category), [
        'name' => $category->name, 'slug' => $category->slug, 'is_active' => 1, 'icon' => 'dog',
    ])->assertSessionHasNoErrors();

    expect($category->fresh()->icon)->toBe('dog');
});

it('rejects an icon outside the list and lets the admin go back to the default', function () {
    $category = Category::factory()->create(['type' => 'guide', 'icon' => 'dog']);
    $admin = iconAdmin();

    $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => $category->name, 'slug' => $category->slug, 'icon' => 'skull',
    ])->assertSessionHasErrors('icon');

    $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => $category->name, 'slug' => $category->slug, 'icon' => '',
    ])->assertSessionHasNoErrors();

    expect($category->fresh()->icon)->toBeNull();
});

it('shows the icon picker with search on the category form', function () {
    $category = Category::factory()->create(['type' => 'guide', 'icon' => 'dog']);

    $this->actingAs(iconAdmin())->get(route('admin.categories.edit', $category))
        ->assertOk()
        ->assertSee('data-icon-search', false)
        ->assertSee('value="paw"', false)
        ->assertSee('value="dog" checked', false);
});

it('uses the Font Awesome icon on the guide page', function () {
    $category = Category::factory()->create(['type' => 'guide', 'slug' => 'pet-shop', 'name' => 'Pet Shop']);
    $business = Business::factory()->create(['category_id' => $category->id]);

    $this->get(route('guide.show', $business))->assertSee('<path d="M226.5 92.9', false);
});
