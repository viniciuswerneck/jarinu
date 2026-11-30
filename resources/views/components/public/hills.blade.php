@props(['tone' => 'light'])

@php
    $palettes = [
        'light' => ['#d6efdd', '#ade0bf', '#7fcb9b', '#4fb076'],
        'dark' => ['#7fcb9b', '#2e9a5f', '#196340', '#0b2c1d'],
        'blend' => ['#ade0bf', '#7fcb9b', '#4fb076', '#fbf8f1'],
    ];
    [$c1, $c2, $c3, $c4] = $palettes[$tone];
@endphp

<svg {{ $attributes->merge(['class' => 'pointer-events-none block w-full']) }} viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
    <path fill="{{ $c1 }}" d="M0 120c120-50 260-80 400-50s250 70 390 40 300-110 450-90 160 50 200 60v140H0Z" />
    <path fill="{{ $c2 }}" d="M0 150c140-40 260-30 380 0s250 50 400 10 290-80 420-60 190 50 240 60v60H0Z" />
    <path fill="{{ $c3 }}" d="M0 178c160-30 300-36 450-10s290 30 430 2 300-50 430-30c60 9 100 20 130 26v54H0Z" />
    <path fill="{{ $c4 }}" d="M0 200c180-18 340-22 520-6s340 14 520-4 280-12 400 0v30H0Z" />
</svg>
