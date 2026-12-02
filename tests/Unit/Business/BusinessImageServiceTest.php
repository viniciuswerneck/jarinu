<?php

use App\Services\Business\BusinessImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class);

it('stores an image as webp with generated variants', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('logo.jpg', 1200, 800);
    $service = new BusinessImageService;

    $result = $service->storeImage($file, 'business-images');

    expect($result)->toHaveKeys(['path', 'variants'])
        ->and($result['path'])->toEndWith('.webp')
        ->and($result['path'])->toStartWith('business-images/')
        ->and($result['variants'])->toHaveKeys(['thumb', 'medium']);

    Storage::disk('public')->assertExists($result['path']);
    foreach ($result['variants'] as $variantPath) {
        expect($variantPath)->toEndWith('.webp');
        Storage::disk('public')->assertExists($variantPath);
    }

    $stored = Storage::disk('public')->get($result['path']);
    expect(substr($stored, 8, 4))->toBe('WEBP');
});

it('deletes the image and its variants from storage', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('photo.png', 800, 600);
    $service = new BusinessImageService;
    $result = $service->storeImage($file, 'business-images');

    $service->deleteImage($result['path'], $result['variants']);

    Storage::disk('public')->assertMissing($result['path']);
    foreach ($result['variants'] as $variantPath) {
        Storage::disk('public')->assertMissing($variantPath);
    }
});

it('does nothing when deleting a null path', function () {
    Storage::fake('public');

    $service = new BusinessImageService;

    expect(fn () => $service->deleteImage(null, null))->not->toThrow(Throwable::class);
});
