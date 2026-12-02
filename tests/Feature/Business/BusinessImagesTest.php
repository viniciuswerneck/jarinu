<?php

use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('allows approved responsible to upload logo and gallery photos', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'logo' => UploadedFile::fake()->image('logo.jpg', 800, 600),
        'gallery' => [
            UploadedFile::fake()->image('foto-1.jpg', 1024, 768),
            UploadedFile::fake()->image('foto-2.png', 1024, 768),
        ],
    ]);

    $response->assertRedirect();

    $business->refresh();
    expect($business->logo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($business->logo_path);
    expect($business->images)->toHaveCount(2);
    $business->images->each(fn (BusinessImage $image) => Storage::disk('public')->assertExists($image->path));
});

it('rejects a 9th gallery photo when business already has 8', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);
    BusinessImage::factory()->for($business)->count(8)->sequence(fn ($seq) => ['position' => $seq->index])->create();

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'gallery' => [
            UploadedFile::fake()->image('foto-extra.jpg', 800, 600),
        ],
    ]);

    $response->assertSessionHasErrors(['gallery']);
    expect($business->fresh()->images()->count())->toBe(8);
});

it('rejects invalid gallery file type', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'gallery' => [
            UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ],
    ]);

    $response->assertSessionHasErrors(['gallery.0']);
    expect($business->fresh()->images()->count())->toBe(0);
});

it('forbids non-responsible user from uploading business images', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'logo' => UploadedFile::fake()->image('logo.jpg', 800, 600),
    ]);

    $response->assertForbidden();
    expect($business->fresh()->logo_path)->toBeNull();
});

it('allows approved responsible to remove a gallery photo', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $image = BusinessImage::factory()->for($business)->create([
        'path' => 'business-images/to-remove.webp',
        'variants' => ['thumb' => 'business-images/to-remove-thumb.webp'],
    ]);
    Storage::disk('public')->put('business-images/to-remove.webp', 'x');
    Storage::disk('public')->put('business-images/to-remove-thumb.webp', 'x');

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'remove_gallery' => [$image->id],
    ]);

    $response->assertRedirect();
    expect($business->fresh()->images()->count())->toBe(0);
    Storage::disk('public')->assertMissing('business-images/to-remove.webp');
    Storage::disk('public')->assertMissing('business-images/to-remove-thumb.webp');
});

it('allows approved responsible to remove logo', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $business = Business::factory()->create([
        'is_claimed' => true,
        'logo_path' => 'businesses/1/logo/logo.webp',
    ]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);
    Storage::disk('public')->put('businesses/1/logo/logo.webp', 'x');
    Storage::disk('public')->put('businesses/1/logo/logo-thumb.webp', 'x');
    Storage::disk('public')->put('businesses/1/logo/logo-medium.webp', 'x');

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => $business->name,
        'remove_logo' => true,
    ]);

    $response->assertRedirect();
    expect($business->fresh()->logo_path)->toBeNull();
    Storage::disk('public')->assertMissing('businesses/1/logo/logo.webp');
});

it('allows admin to upload logo and gallery on business edit', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $business = Business::factory()->create();

    $response = $this->actingAs($admin)->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'status' => BusinessStatus::PUBLISHED->value,
        'logo' => UploadedFile::fake()->image('logo.png', 600, 400),
        'gallery' => [UploadedFile::fake()->image('g1.jpg', 800, 600)],
    ]);

    $response->assertRedirect(route('admin.businesses.edit', $business));
    expect($business->fresh()->logo_path)->not->toBeNull();
    expect($business->fresh()->images)->toHaveCount(1);
});
