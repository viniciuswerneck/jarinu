<?php

use Illuminate\Console\Scheduling\Schedule;

it('processes the queue every minute from the scheduler for shared hosting', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn ($event) => str_contains($event->command, 'queue:work'));

    expect($event)->not->toBeNull()
        ->and($event->command)->toContain('--stop-when-empty')
        ->and($event->expression)->toBe('* * * * *')
        ->and($event->withoutOverlapping)->toBeTrue();
});
