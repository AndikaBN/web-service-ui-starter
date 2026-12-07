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

    $orders = $orders ?? collect([
        (object) [
            'order_number' => 'TN261202094012K8P2M',
            'status' => 'paid',
            'total' => 683000,
            'created_label' => '02 Des 2026, 09:40',
            'payment_status' => 'paid',
        ],
        (object) [
            'order_number' => 'TN261202101544R3V9Q',
            'status' => 'pending',
            'total' => 185000,
            'created_label' => '02 Des 2026, 10:15',
            'payment_status' => 'pending',
        ],
        (object) [
            'order_number' => 'TN261201162008L5N1W',
            'status' => 'shipped',
            'total' => 549000,
            'created_label' => '01 Des 2026, 16:20',
            'payment_status' => 'paid',
        ],
    ]);
@endphp

<x-layout title="Pesanan saya">
    <div class="mb-8 flex flex-col gap-3 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Pesanan saya</h1>
            <p class="mt-1.5 text-sm text-muted">Cek status pembayaran dan pengiriman belanjaanmu di sini.</p>
        </div>
        <a href="{{ url('/products') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Lihat produk lainnya
        </a>
    </div>

    @if ($orders->isEmpty())
        <section class="rounded-xl border border-hairline bg-surface px-6 py-16 text-center">
            <h2 class="font-display text-2xl font-bold text-ink">Belum ada pesanan</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                Pesanan yang sudah kamu buat dari halaman keranjang akan muncul di sini.
            </p>
            <a href="{{ url('/products') }}" class="btn-accent mt-6">
                Mulai belanja
            </a>
        </section>
    @else
        <div class="overflow-hidden rounded-xl border border-hairline bg-surface">
            <ul class="divide-y divide-hairline">
                @foreach ($orders as $order)
                    @php([$label, $badgeClass] = $statusLabels[$order->status] ?? [ucfirst($order->status), 'border-hairline bg-subtle text-ink'])
                    <li>
                        <a
                            href="{{ url('/orders/'.$order->order_number) }}"
                            class="flex min-h-16 flex-col gap-3 px-5 py-4 transition hover:bg-subtle sm:flex-row sm:items-center sm:justify-between sm:px-6"
                        >
                            <div>
                                <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $order->order_number }}</p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ $order->created_label }} / Pembayaran: {{ $order->payment_status }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                                <span class="inline-flex items-center rounded-sm border px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $label }}
                                </span>
                                <span class="text-sm font-semibold tabular-nums text-ink">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                                <span class="text-xs font-semibold text-accent">Detail</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layout>
