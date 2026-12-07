@props(['href' => '#', 'route' => null, 'active' => false])

@php
    $resolvedHref = ($route && \Illuminate\Support\Facades\Route::has($route)) ? route($route) : $href;
    $isCurrent = is_bool($active) ? $active : request()->routeIs($active);
@endphp

<a
    href="{{ $resolvedHref }}"
    @if ($isCurrent) aria-current="page" @endif
    @class([
        'relative inline-flex min-h-11 items-center whitespace-nowrap rounded-lg px-3.5 text-sm transition',
        'font-semibold text-ink bg-subtle lg:bg-transparent lg:after:absolute lg:after:inset-x-3.5 lg:after:bottom-1 lg:after:h-0.5 lg:after:bg-accent' => $isCurrent,
        'font-medium text-muted hover:bg-subtle hover:text-ink' => ! $isCurrent,
    ])
>
    {{ $slot }}
</a>
