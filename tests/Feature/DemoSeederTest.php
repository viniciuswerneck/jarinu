<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\BusinessPost;
use Database\Seeders\DemoSeeder;

it('seeds demo data idempotently', function () {
    $this->seed(DemoSeeder::class);
    $this->seed(DemoSeeder::class);

    expect(Business::query()->where('status', BusinessStatus::PUBLISHED)->count())->toBe(28);
    expect(Business::query()->where('is_claimed', true)->count())->toBe(7);
    expect(BusinessPost::query()->count())->toBe(9);
    expect(BusinessClaim::query()->where('status', BusinessClaimStatus::PENDING)->count())->toBe(5);
    expect(Business::query()->whereNull('category_id')->where('status', BusinessStatus::PUBLISHED)->count())->toBe(0);
});

it('refuses to run in production', function () {
    app()->detectEnvironment(fn () => 'production');

    app(DemoSeeder::class)->run();
})->throws(RuntimeException::class, 'não pode rodar em produção');
