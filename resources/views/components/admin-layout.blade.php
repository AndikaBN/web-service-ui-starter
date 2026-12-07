@props(['title' => 'Panel admin'])

@php
    $navGroups = [
        [
            'label' => 'Operasional',
            'items' => [
                ['href' => url('/admin'), 'active' => request()->is('admin'), 'label' => 'Ringkasan', 'icon' => 'overview'],
                ['href' => url('/admin/orders'), 'active' => request()->is('admin/orders*'), 'label' => 'Pesanan', 'icon' => 'orders'],
            ],
        ],
        [
            'label' => 'Katalog toko',
            'items' => [
                ['href' => url('/admin/products'), 'active' => request()->is('admin/products*'), 'label' => 'Produk', 'icon' => 'products'],
                ['href' => url('/admin/categories'), 'active' => request()->is('admin/categories*'), 'label' => 'Kategori', 'icon' => 'categories'],
            ],
        ],
    ];
@endphp

<x-layout :title="$title" wide>
    <div class="mb-5 flex items-center justify-between gap-3 border-b border-hairline pb-4 lg:hidden">
        <div>
            <p class="text-xs font-medium text-muted">Panel pengelola toko</p>
            <p class="font-display text-lg font-bold text-ink">{{ $title }}</p>
        </div>
        <button
            type="button"
            data-admin-drawer-toggle
            aria-controls="admin-mobile-drawer"
            aria-expanded="false"
            class="inline-flex min-h-11 items-center gap-2 rounded-md border border-control bg-surface px-3.5 text-sm font-medium text-ink hover:bg-subtle"
        >
            <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
            </svg>
            <span>Menu admin</span>
        </button>
    </div>

    <div id="admin-mobile-drawer" class="mb-6 hidden rounded-xl border border-hairline bg-surface p-4 lg:hidden">
        <div class="mb-3 flex items-center justify-between border-b border-hairline pb-3">
            <p class="text-sm font-semibold text-ink">Navigasi admin</p>
            <button type="button" data-drawer-close class="inline-flex min-h-11 items-center rounded-md border border-hairline px-3 text-xs font-medium text-muted hover:text-ink">
                Tutup
            </button>
        </div>
        <nav aria-label="Navigasi admin seluler" class="space-y-4">
            @foreach ($navGroups as $group)
                <div>
                    <p class="px-2.5 text-xs font-medium text-muted">{{ $group['label'] }}</p>
                    <div class="mt-1.5 grid grid-cols-1 gap-1 sm:grid-cols-2">
                        @foreach ($group['items'] as $item)
                            <a
                                href="{{ $item['href'] }}"
                                @if ($item['active']) aria-current="page" @endif
                                @class([
                                    'flex min-h-11 items-center gap-3 rounded-md border-l-2 px-3 text-sm transition',
                                    'border-accent bg-accent-soft font-semibold text-accent-soft-ink' => $item['active'],
                                    'border-transparent font-medium text-muted hover:bg-subtle hover:text-ink' => ! $item['active'],
                                ])
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
    </div>

    <div data-admin-shell data-collapsed="false" class="grid gap-8 lg:grid-cols-[15rem_minmax(0,1fr)] lg:items-start">
        <aside class="hidden rounded-xl border border-hairline bg-surface p-3 lg:sticky lg:top-24 lg:block">
            <div data-rail-header class="flex items-center justify-between gap-2 border-b border-hairline pb-3">
                <span data-rail-text class="px-2 text-xs font-semibold text-muted">Pengelola toko</span>
                <button
                    type="button"
                    data-sidebar-toggle
                    aria-expanded="true"
                    aria-label="Ciutkan bilah samping admin"
                    class="inline-flex size-11 shrink-0 items-center justify-center rounded-md border border-hairline text-muted transition hover:border-control hover:bg-subtle hover:text-ink"
                >
                    <svg data-collapse-icon class="size-4 transition-transform" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M12.5 5 7.5 10l5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                    </svg>
                </button>
            </div>

            <nav aria-label="Navigasi admin" class="mt-4 space-y-5">
                @foreach ($navGroups as $group)
                    <div>
                        <p data-rail-group-label class="px-2.5 text-xs font-medium text-muted">{{ $group['label'] }}</p>
                        <ul class="mt-1.5 space-y-1">
                            @foreach ($navGroups[$loop->index]['items'] as $item)
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        data-rail-link
                                        title="{{ $item['label'] }}"
                                        @if ($item['active']) aria-current="page" @endif
                                        @class([
                                            'flex min-h-11 items-center gap-3 rounded-md border-l-2 px-2.5 text-sm transition',
                                            'border-accent bg-accent-soft font-semibold text-accent-soft-ink' => $item['active'],
                                            'border-transparent font-medium text-muted hover:bg-subtle hover:text-ink' => ! $item['active'],
                                        ])
                                    >
                                        @switch($item['icon'])
                                            @case('overview')
                                                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <rect x="2.5" y="2.5" width="6" height="6" stroke="currentColor" stroke-width="1.6" />
                                                    <rect x="11.5" y="2.5" width="6" height="6" stroke="currentColor" stroke-width="1.6" />
                                                    <rect x="2.5" y="11.5" width="6" height="6" stroke="currentColor" stroke-width="1.6" />
                                                    <rect x="11.5" y="11.5" width="6" height="6" stroke="currentColor" stroke-width="1.6" />
                                                </svg>
                                                @break
                                            @case('orders')
                                                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <path d="M4 3.5h12v13H4zM7 7.5h6M7 10.5h6M7 13.5h3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                                                </svg>
                                                @break
                                            @case('products')
                                                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <path d="M3.5 4.5h13v11h-13v-11ZM3.5 8.5h13M8.5 8.5v7" stroke="currentColor" stroke-width="1.6" stroke-linejoin="miter" />
                                                </svg>
                                                @break
                                            @case('categories')
                                                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <path d="M3 5.5h5.5l1.5 2H17v8H3v-10Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="miter" />
                                                </svg>
                                                @break
                                        @endswitch
                                        <span data-rail-text>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </aside>

        <section class="min-w-0">
            {{ $slot }}
        </section>
    </div>
</x-layout>
