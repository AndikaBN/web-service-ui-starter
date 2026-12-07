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
    $quickStatuses = ['' => 'Semua', 'pending' => 'Menunggu bayar', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'];
    $actionLabels = [
        'processing' => 'Mulai proses',
        'shipped' => 'Tandai dikirim',
        'completed' => 'Tandai selesai',
    ];

    $status = isset($status) ? $status : trim((string) request('status', ''));

    $allOrders = collect([
        (object) [
            'id' => 1,
            'order_number' => 'TN261202094012K8P2M',
            'shipping_name' => 'Raka Pratama',
            'shipping_email' => 'raka@gmail.com',
            'created_label' => '02 Des 2026, 09:40',
            'total' => 683000,
            'status' => 'paid',
            'payment' => (object) ['status' => 'paid', 'payment_type' => 'qris'],
        ],
        (object) [
            'id' => 2,
            'order_number' => 'TN261202101544R3V9Q',
            'shipping_name' => 'Raka Pratama',
            'shipping_email' => 'raka@gmail.com',
            'created_label' => '02 Des 2026, 10:15',
            'total' => 185000,
            'status' => 'pending',
            'payment' => (object) ['status' => 'pending', 'payment_type' => null],
        ],
        (object) [
            'id' => 3,
            'order_number' => 'TN261201162008L5N1W',
            'shipping_name' => 'Nadia Putri',
            'shipping_email' => 'nadia@gmail.com',
            'created_label' => '01 Des 2026, 16:20',
            'total' => 549000,
            'status' => 'shipped',
            'payment' => (object) ['status' => 'paid', 'payment_type' => 'bank_transfer'],
        ],
        (object) [
            'id' => 4,
            'order_number' => 'TN261130140519B7T4X',
            'shipping_name' => 'Dimas Saputra',
            'shipping_email' => 'dimas@gmail.com',
            'created_label' => '30 Nov 2026, 14:05',
            'total' => 279000,
            'status' => 'processing',
            'payment' => (object) ['status' => 'paid', 'payment_type' => 'gopay'],
        ],
    ]);

    $orders = $orders ?? $allOrders->when($status !== '', fn ($items) => $items->where('status', $status))->values();
@endphp

<x-admin-layout title="Pesanan masuk">
    <div class="border-b border-hairline pb-6">
        <h1 class="editorial-title text-ink">Pesanan masuk</h1>
        <p class="mt-1.5 text-sm text-muted">Cek pembayaran pelanggan dan perbarui status pengiriman pesanan.</p>
    </div>

    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <nav aria-label="Filter cepat status pesanan" class="flex flex-wrap gap-2">
            @foreach ($quickStatuses as $key => $quickLabel)
                @php($active = $status === $key)
                <a
                    href="{{ url('/admin/orders'.($key !== '' ? '?status='.$key : '')) }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'inline-flex min-h-11 items-center rounded-lg border px-3.5 text-xs font-semibold transition',
                        'border-accent bg-accent text-on-accent' => $active,
                        'border-hairline bg-surface text-ink hover:border-control hover:bg-subtle' => ! $active,
                    ])
                >{{ $quickLabel }}</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ url('/admin/orders') }}" class="flex flex-wrap items-end gap-2">
            <div>
                <label for="status" class="sr-only">Pilih status pesanan lainnya</label>
                <select id="status" name="status" class="field-input min-w-44 text-sm">
                    <option value="">Semua status</option>
                    @foreach ($statusLabels as $option => [$optionLabel])
                        <option value="{{ $option }}" @selected($status === $option)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">Terapkan</button>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-hairline bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[54rem] text-left text-sm">
                <thead class="border-b border-hairline bg-subtle text-xs font-semibold text-subtle-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Pesanan</th>
                        <th scope="col" class="px-5 py-3.5">Pelanggan</th>
                        <th scope="col" class="px-5 py-3.5">Pembayaran</th>
                        <th scope="col" class="px-5 py-3.5">Total</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Tahap berikutnya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($orders as $order)
                        @php([$label, $badgeClass] = $statusLabels[$order->status] ?? [ucfirst($order->status), 'border-hairline bg-subtle text-ink'])
                        @php($nextStatus = match ($order->status) {'paid' => 'processing', 'processing' => 'shipped', 'shipped' => 'completed', default => null})
                        <tr class="hover:bg-subtle/60">
                            <td class="px-5 py-4">
                                <a href="{{ url('/orders/'.$order->order_number) }}" class="font-mono font-semibold tabular-nums text-ink hover:text-accent hover:underline">
                                    {{ $order->order_number }}
                                </a>
                                <p class="mt-0.5 text-xs text-muted">{{ $order->created_label }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $order->shipping_name }}</p>
                                <p class="mt-0.5 text-xs text-muted">{{ $order->shipping_email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="capitalize text-ink">{{ $order->payment?->status ?? 'Belum ada' }}</span>
                                @if ($order->payment?->payment_type)
                                    <p class="mt-0.5 text-xs text-muted">{{ $order->payment->payment_type }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-bold tabular-nums text-ink">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($nextStatus)
                                    <form method="POST" action="{{ url('/admin/orders/'.$order->id) }}" data-loading-text="Memperbarui..." class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                                        <button type="submit" class="btn-secondary min-h-11 px-3.5 text-xs font-semibold">
                                            {{ $actionLabels[$nextStatus] ?? 'Lanjutkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-ink">Belum ada pesanan dengan status ini</p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ $status !== '' ? 'Pilih "Semua" untuk melihat pesanan lainnya.' : 'Pesanan baru dari pelanggan akan tampil di tabel ini.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
