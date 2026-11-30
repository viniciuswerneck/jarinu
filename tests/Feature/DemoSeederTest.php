<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Enums\ClassifiedStatus;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\BusinessPost;
use App\Models\Classified;
use App\Models\ClassifiedImage;
use App\Models\Event;
use App\Models\Page;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Storage;

it('seeds demo data idempotently', function () {
    Storage::fake('public');

    $this->seed(DemoSeeder::class);
    $this->seed(DemoSeeder::class);

    expect(Business::query()->where('status', BusinessStatus::PUBLISHED)->whereNull('source')->count())->toBe(28);
    expect(Business::query()->where('is_claimed', true)->count())->toBe(7);
    expect(BusinessPost::query()->count())->toBe(9);
    expect(BusinessClaim::query()->where('status', BusinessClaimStatus::PENDING)->count())->toBe(5);
    expect(Business::query()->whereNull('category_id')->where('status', BusinessStatus::PUBLISHED)->count())->toBe(0);

    expect(Classified::query()->visible()->count())->toBe(10);
    expect(Classified::query()->where('status', ClassifiedStatus::PENDING)->count())->toBe(2);
    expect(Classified::query()->whereNull('category_id')->count())->toBe(0);
    expect(ClassifiedImage::query()->count())->toBe(23);
    Storage::disk('public')->assertExists(ClassifiedImage::query()->firstOrFail()->path);

    expect(Event::query()->published()->upcoming()->count())->toBe(8);
    expect(Event::query()->past()->count())->toBe(2);
    expect(Event::query()->whereNull('category_id')->count())->toBe(0);

    expect(Page::query()->published()->where('section', Page::SECTION_HISTORY)->count())->toBe(3);
    expect(Page::query()->published()->where('section', Page::SECTION_INSTITUTIONAL)->count())->toBe(4);
});

it('refuses to run in production', function () {
    app()->detectEnvironment(fn () => 'production');

    app(DemoSeeder::class)->run();
})->throws(RuntimeException::class, 'não pode rodar em produção');
