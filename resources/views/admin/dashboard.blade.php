@php
    $statusLabels = [
        'pending' => ['Menunggu bayar', 'border-warning-border bg-warning-bg text-warning-ink'],
        'paid' => ['Dibayar', 'border-success-border bg-success-bg text-success-ink'],
        'processing' => ['Diproses', 'border-success-border bg-success-bg text-success-ink'],
        'shipped' => ['Dikirim', 'border-success-border bg-success-bg text-success-ink'],
        'completed' => ['Selesai', 'border-success-border bg-success-bg text-success-ink'],
        'cancelled' => ['Dibatalkan', 'border-danger-border bg-danger-bg text-danger-ink'],
        'expired' => ['Kedaluwarsa', 'border-danger-border bg-danger-bg text-danger-ink'],
    ];

    $revenue = $revenue ?? 2485000;
    $paidOrders = $paidOrders ?? 4;
    $pendingOrders = $pendingOrders ?? 1;
    $activeProducts = $activeProducts ?? 8;
    $categoryCount = $categoryCount ?? 4;
    $customers = $customers ?? 12;

    $latestOrders = $latestOrders ?? collect([
        (object) ['order_number' => 'TN261202094012K8P2M', 'shipping_name' => 'Raka Pratama', 'created_label' => '02 Des 2026, 09:40', 'status' => 'paid', 'total' => 683000],
        (object) ['order_number' => 'TN261202101544R3V9Q', 'shipping_name' => 'Raka Pratama', 'created_label' => '02 Des 2026, 10:15', 'status' => 'pending', 'total' => 185000],
        (object) ['order_number' => 'TN261201162008L5N1W', 'shipping_name' => 'Nadia Putri', 'created_label' => '01 Des 2026, 16:20', 'status' => 'shipped', 'total' => 549000],
    ]);

    $bestSellers = $bestSellers ?? collect([
        (object) ['product_name' => 'Tumbler Stainless', 'units_sold' => 7, 'revenue' => 903000],
        (object) ['product_name' => 'Headphone Studio', 'units_sold' => 2, 'revenue' => 850000],
        (object) ['product_name' => 'Sneakers Harian', 'units_sold' => 1, 'revenue' => 549000],
    ]);
@endphp

<x-admin-layout title="Dashboard admin">
    <div class="flex flex-col gap-4 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Dashboard toko</h1>
            <p class="mt-1.5 text-sm text-muted">Ringkasan penjualan, pesanan masuk, dan stok barang.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ url('/admin/categories/create') }}" class="btn-secondary">Tambah kategori</a>
            <a href="{{ url('/admin/products/create') }}" class="btn-accent">Tambah produk</a>
        </div>
    </div>

    <section aria-label="Ringkasan angka toko" class="mt-6 grid gap-5 lg:grid-cols-12">
        <div class="flex flex-col justify-between rounded-xl border border-contrast-border bg-contrast p-6 text-on-contrast lg:col-span-5">
            <div>
                <p class="text-xs font-medium text-muted-contrast">Total pendapatan</p>
                <p class="mt-3 font-display text-4xl font-bold tabular-nums tracking-tight text-on-contrast">
                    Rp {{ number_format($revenue, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs leading-5 text-muted-contrast">
                    Total dari seluruh pesanan yang sudah dibayar pelanggan.
                </p>
            </div>
            <div class="mt-6 border-t border-contrast-border pt-4">
                <a href="{{ url('/admin/orders') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent-contrast hover:text-on-contrast hover:underline">
                    Kelola semua pesanan
                </a>
            </div>
        </div>

        <dl class="grid gap-4 sm:grid-cols-3 lg:col-span-7">
            <div class="flex flex-col justify-between rounded-xl border border-hairline bg-surface p-5 sm:p-6">
                <dt class="text-xs font-semibold text-muted">Pesanan dibayar</dt>
                <dd class="mt-4 font-display text-3xl font-bold tabular-nums text-ink">{{ number_format($paidOrders) }}</dd>
                <p class="mt-2 text-xs text-muted">Siap diproses</p>
            </div>

            <div class="flex flex-col justify-between rounded-xl border border-hairline bg-surface p-5 sm:p-6">
                <dt class="text-xs font-semibold text-muted">Menunggu pembayaran</dt>
                <dd class="mt-4 font-display text-3xl font-bold tabular-nums text-ink">{{ number_format($pendingOrders) }}</dd>
                <p class="mt-2 text-xs text-muted">
                    @if ($pendingOrders > 0)
                        <a href="{{ url('/admin/orders?status=pending') }}" class="font-semibold text-accent hover:underline">
                            Lihat pesanan
                        </a>
                    @else
                        Tidak ada tagihan tertunda
                    @endif
                </p>
            </div>

            <div class="flex flex-col justify-between rounded-xl border border-hairline bg-surface p-5 sm:p-6">
                <dt class="text-xs font-semibold text-muted">Produk aktif</dt>
                <dd class="mt-4 font-display text-3xl font-bold tabular-nums text-ink">{{ number_format($activeProducts) }}</dd>
                <p class="mt-2 text-xs tabular-nums text-muted">{{ $categoryCount }} kategori / {{ $customers }} pelanggan</p>
            </div>
        </dl>
    </section>

    <div class="mt-7 grid gap-6 xl:grid-cols-12 xl:items-start">
        <section aria-labelledby="latest-orders-heading" class="rounded-xl border border-hairline bg-surface xl:col-span-7">
            <div class="flex items-baseline justify-between gap-4 border-b border-hairline px-5 py-4 sm:px-6">
                <div>
                    <h2 id="latest-orders-heading" class="font-display text-lg font-bold text-ink">Pesanan terbaru</h2>
                    <p class="mt-0.5 text-xs text-muted">Klik nomor pesanan untuk melihat rincian barang.</p>
                </div>
                <a href="{{ url('/admin/orders') }}" class="inline-flex min-h-11 shrink-0 items-center text-xs font-semibold text-accent hover:underline">
                    Lihat semua
                </a>
            </div>

            <ul class="divide-y divide-hairline">
                @foreach ($latestOrders as $order)
                    @php([$label, $badgeClass] = $statusLabels[$order->status] ?? [ucfirst($order->status), 'border-hairline bg-subtle text-ink'])
                    <li class="flex flex-col gap-3 px-5 py-4 transition hover:bg-subtle/50 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="min-w-0">
                            <a href="{{ url('/orders/'.$order->order_number) }}" class="font-mono text-sm font-semibold tabular-nums text-ink hover:text-accent hover:underline">
                                {{ $order->order_number }}
                            </a>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $order->shipping_name }} / {{ $order->created_label }}
                            </p>
                        </div>
                        <div class="flex items-center justify-between gap-3 sm:justify-end">
                            <span class="inline-flex items-center rounded-sm border px-2 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                {{ $label }}
                            </span>
                            <span class="text-sm font-bold tabular-nums text-ink">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="best-sellers-heading" class="rounded-xl border border-hairline bg-surface xl:col-span-5">
            <div class="flex items-baseline justify-between gap-4 border-b border-hairline px-5 py-4 sm:px-6">
                <div>
                    <h2 id="best-sellers-heading" class="font-display text-lg font-bold text-ink">Produk terlaris</h2>
                    <p class="mt-0.5 text-xs text-muted">Diurutkan dari jumlah unit terjual.</p>
                </div>
                <a href="{{ url('/admin/products') }}" class="inline-flex min-h-11 shrink-0 items-center text-xs font-semibold text-accent hover:underline">
                    Kelola produk
                </a>
            </div>

            <ol class="divide-y divide-hairline">
                @foreach ($bestSellers as $index => $item)
                    <li class="flex items-center gap-4 px-5 py-4 sm:px-6">
                        <span @class([
                            'flex size-8 shrink-0 items-center justify-center rounded-md font-mono text-xs font-bold tabular-nums',
                            'bg-contrast text-on-contrast' => $index === 0,
                            'border border-hairline bg-subtle text-ink' => $index > 0,
                        ])>
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink">{{ $item->product_name }}</p>
                            <p class="mt-0.5 text-xs tabular-nums text-muted">{{ $item->units_sold }} unit terjual</p>
                        </div>
                        <p class="shrink-0 text-sm font-bold tabular-nums text-ink">
                            Rp {{ number_format($item->revenue, 0, ',', '.') }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</x-admin-layout>
