@props(['name'])

@php($svg = \App\Support\CategoryIcon::svg($name))

<svg xmlns="http://www.w3.org/2000/svg" viewBox="{{ $svg['viewBox'] }}" fill="currentColor" aria-hidden="true" {{ $attributes }}>{!! $svg['body'] !!}</svg>
