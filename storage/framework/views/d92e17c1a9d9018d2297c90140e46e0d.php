<?php
    $categories = $categories ?? collect([
        (object) ['id' => 1, 'name' => 'Elektronik'],
        (object) ['id' => 2, 'name' => 'Fashion'],
        (object) ['id' => 3, 'name' => 'Rumah & Dapur'],
        (object) ['id' => 4, 'name' => 'Olahraga'],
    ]);

    $sampleProducts = collect([
        1 => (object) ['id' => 1, 'exists' => true, 'category_id' => 1, 'name' => 'Headphone Studio', 'sku' => 'TN-ELE-001', 'price' => 425000, 'stock' => 24, 'description' => 'Headphone nyaman dengan suara jernih untuk bekerja dan mendengarkan musik.', 'is_active' => true, 'image_url' => null],
        2 => (object) ['id' => 2, 'exists' => true, 'category_id' => 3, 'name' => 'Tumbler Stainless', 'sku' => 'TN-RUM-001', 'price' => 129000, 'stock' => 40, 'description' => 'Tumbler stainless untuk menjaga suhu minuman panas maupun dingin.', 'is_active' => true, 'image_url' => null],
    ]);

    $editId = request()->route('id');
    $product = $product ?? ($editId ? ($sampleProducts->get((int) $editId) ?? $sampleProducts->first()) : (object) [
        'id' => null,
        'exists' => false,
        'category_id' => '',
        'name' => '',
        'sku' => '',
        'price' => '',
        'stock' => 10,
        'description' => '',
        'is_active' => true,
        'image_url' => null,
    ]);
    $isEdit = (bool) ($product->exists ?? false);
?>

<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => $isEdit ? 'Edit produk' : 'Tambah produk']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEdit ? 'Edit produk' : 'Tambah produk')]); ?>
    <div class="border-b border-hairline pb-6">
        <a href="<?php echo e(url('/admin/products')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Kembali ke daftar produk
        </a>
        <h1 class="editorial-title mt-2 text-ink"><?php echo e($isEdit ? 'Edit produk' : 'Tambah produk baru'); ?></h1>
        <p class="mt-1.5 text-sm text-muted">Foto yang diunggah tampil di kartu produk, halaman detail, dan keranjang.</p>
    </div>

    <form
        method="POST"
        action="<?php echo e($isEdit ? url('/admin/products/'.$product->id) : url('/admin/products')); ?>"
        enctype="multipart/form-data"
        data-loading-text="Menyimpan produk..."
        class="mt-6 rounded-xl border border-hairline bg-surface p-6 sm:p-8"
    >
        <?php echo csrf_field(); ?>
        <?php if($isEdit): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama produk <span class="text-accent" aria-hidden="true">*</span></label>
                <input
                    id="name"
                    name="name"
                    value="<?php echo e(old('name', $product->name)); ?>"
                    required
                    class="field-input"
                >
            </div>

            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium text-ink">Kategori <span class="text-accent" aria-hidden="true">*</span></label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="field-input"
                >
                    <option value="">Pilih kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $product->category_id) == $category->id): echo 'selected'; endif; ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="sku" class="mb-1.5 block text-sm font-medium text-ink">SKU <span class="font-normal text-muted">(opsional)</span></label>
                <input
                    id="sku"
                    name="sku"
                    value="<?php echo e(old('sku', $product->sku)); ?>"
                    placeholder="TN-RUM-003"
                    class="field-input font-mono"
                >
            </div>

            <div>
                <label for="price" class="mb-1.5 block text-sm font-medium text-ink">Harga (rupiah) <span class="text-accent" aria-hidden="true">*</span></label>
                <input
                    id="price"
                    type="number"
                    name="price"
                    min="1"
                    step="1"
                    value="<?php echo e(old('price', $product->price)); ?>"
                    required
                    class="field-input tabular-nums"
                >
            </div>

            <div>
                <label for="stock" class="mb-1.5 block text-sm font-medium text-ink">Jumlah stok <span class="text-accent" aria-hidden="true">*</span></label>
                <input
                    id="stock"
                    type="number"
                    name="stock"
                    min="0"
                    step="1"
                    value="<?php echo e(old('stock', $product->stock ?? 0)); ?>"
                    required
                    class="field-input tabular-nums"
                >
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-ink">Foto produk</label>
                <input
                    id="image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    data-preview-target="product-image-preview"
                    aria-describedby="image-help"
                    class="block min-h-11 w-full rounded-md border border-control bg-paper px-3 py-2 text-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-subtle file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink"
                >
                <p id="image-help" class="mt-1.5 text-xs text-muted">Format JPG, PNG, atau WebP, maksimal 5 MB.</p>

                <div id="product-image-preview" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-3 rounded-sm border border-hairline bg-paper p-2.5', 'hidden' => empty($product->image_url)]); ?>">
                    <div class="flex items-center gap-3">
                        <img
                            src="<?php echo e($product->image_url ?? ''); ?>"
                            alt="<?php echo e(! empty($product->image_url) ? 'Foto '.$product->name : ''); ?>"
                            width="64"
                            height="64"
                            class="size-16 shrink-0 rounded-sm object-cover"
                        >
                        <p data-preview-name class="truncate text-xs text-muted">
                            <?php echo e(! empty($product->image_url) ? 'Foto saat ini tersimpan' : ''); ?>

                        </p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="field-input"
                ><?php echo e(old('description', $product->description)); ?></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex min-h-11 items-center gap-3 text-sm font-medium text-ink">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        <?php if(old('is_active', $isEdit ? $product->is_active : true)): echo 'checked'; endif; ?>
                        class="size-4 rounded-sm border-control accent-accent"
                    >
                    <span>Tampilkan produk ini di katalog toko</span>
                </label>
            </div>
        </div>

        <div class="mt-7 flex flex-wrap gap-3 border-t border-hairline pt-6">
            <button type="submit" class="btn-accent">Simpan produk</button>
            <a href="<?php echo e(url('/admin/products')); ?>" class="btn-secondary">Batal</a>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/admin/products/form.blade.php ENDPATH**/ ?>