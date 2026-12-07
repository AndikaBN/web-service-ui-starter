@php
    $sampleCategories = collect([
        1 => (object) ['id' => 1, 'exists' => true, 'name' => 'Elektronik', 'description' => 'Perangkat elektronik untuk kebutuhan harian.', 'is_active' => true],
        2 => (object) ['id' => 2, 'exists' => true, 'name' => 'Fashion', 'description' => 'Pakaian dan aksesori pilihan.', 'is_active' => true],
        3 => (object) ['id' => 3, 'exists' => true, 'name' => 'Rumah & Dapur', 'description' => 'Perlengkapan nyaman untuk rumah.', 'is_active' => true],
        4 => (object) ['id' => 4, 'exists' => true, 'name' => 'Olahraga', 'description' => 'Perlengkapan untuk tetap aktif.', 'is_active' => true],
    ]);

    $editId = request()->route('id');
    $category = $category ?? ($editId ? ($sampleCategories->get((int) $editId) ?? $sampleCategories->first()) : (object) [
        'id' => null,
        'exists' => false,
        'name' => '',
        'description' => '',
        'is_active' => true,
    ]);
    $isEdit = (bool) ($category->exists ?? false);
@endphp

<x-admin-layout :title="$isEdit ? 'Edit kategori' : 'Tambah kategori'">
    <div class="border-b border-hairline pb-6">
        <a href="{{ url('/admin/categories') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Kembali ke daftar kategori
        </a>
        <h1 class="editorial-title mt-2 text-ink">{{ $isEdit ? 'Edit kategori' : 'Tambah kategori baru' }}</h1>
        <p class="mt-1.5 text-sm text-muted">Nama dan keterangan singkat kategori barang di toko.</p>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? url('/admin/categories/'.$category->id) : url('/admin/categories') }}"
        data-loading-text="Menyimpan kategori..."
        class="mt-6 max-w-2xl rounded-xl border border-hairline bg-surface p-6 sm:p-8"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama kategori <span class="text-accent" aria-hidden="true">*</span></label>
                <input
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    class="field-input"
                >
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="field-input"
                >{{ old('description', $category->description) }}</textarea>
            </div>

            @if ($isEdit)
                <label class="inline-flex min-h-11 items-center gap-3 text-sm font-medium text-ink">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', $category->is_active))
                        class="size-4 rounded-sm border-control accent-accent"
                    >
                    <span>Kategori aktif dan tampil di toko</span>
                </label>
            @endif

            <div class="flex flex-wrap gap-3 border-t border-hairline pt-6">
                <button type="submit" class="btn-accent">Simpan kategori</button>
                <a href="{{ url('/admin/categories') }}" class="btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</x-admin-layout>
