@php
    $categories = $categories ?? collect([
        (object) ['id' => 1, 'name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik untuk kebutuhan harian.', 'products_count' => 2, 'is_active' => true],
        (object) ['id' => 2, 'name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Pakaian dan aksesori pilihan.', 'products_count' => 2, 'is_active' => true],
        (object) ['id' => 3, 'name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur', 'description' => 'Perlengkapan nyaman untuk rumah.', 'products_count' => 2, 'is_active' => true],
        (object) ['id' => 4, 'name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Perlengkapan untuk tetap aktif.', 'products_count' => 2, 'is_active' => true],
    ]);
@endphp

<x-admin-layout title="Kategori produk">
    <div class="flex flex-col gap-4 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Kategori produk</h1>
            <p class="mt-1.5 text-sm text-muted">Kelompokkan produk agar pelanggan mudah menyaring katalog.</p>
        </div>
        <a href="{{ url('/admin/categories/create') }}" class="btn-accent shrink-0">Tambah kategori</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-hairline bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-hairline bg-subtle text-xs font-semibold text-subtle-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Kategori</th>
                        <th scope="col" class="px-5 py-3.5">Slug</th>
                        <th scope="col" class="px-5 py-3.5">Produk</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-subtle/60">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $category->name }}</p>
                                @if ($category->description)
                                    <p class="mt-0.5 max-w-sm truncate text-xs text-muted">{{ $category->description }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-muted">{{ $category->slug }}</td>
                            <td class="px-5 py-4 tabular-nums text-ink">{{ $category->products_count }}</td>
                            <td class="px-5 py-4">
                                @if ($category->is_active)
                                    <span class="inline-flex rounded-sm border border-success-border bg-success-bg px-2.5 py-0.5 text-xs font-semibold text-success-ink">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-sm border border-hairline bg-subtle px-2.5 py-0.5 text-xs font-medium text-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ url('/admin/categories/'.$category->id.'/edit') }}" class="inline-flex min-h-11 items-center rounded-md px-3 text-xs font-semibold text-accent hover:bg-accent-soft">
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ url('/admin/categories/'.$category->id) }}"
                                        data-confirm-title="Hapus atau nonaktifkan kategori?"
                                        data-confirm-message="Kategori {{ $category->name }} akan dihapus jika kosong, atau dinonaktifkan jika masih memiliki produk."
                                        data-confirm-action="Ya, lanjutkan"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-md px-3 text-xs font-semibold text-danger-ink hover:bg-danger-bg">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-medium text-ink">Belum ada kategori</p>
                                <p class="mt-1 text-xs text-muted">Buat kategori terlebih dahulu sebelum menambahkan produk baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
