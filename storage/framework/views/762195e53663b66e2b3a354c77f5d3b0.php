<?php $__env->startSection('title', 'Stok'); ?>
<?php $__env->startSection('content'); ?>
<div class="head"><div><h1>Stok produk</h1><p>Stok = jumlah seluruh batch. Status mengikuti stok minimum tiap produk.</p></div>
    <div class="toolbar">
        <button class="btn" data-open="#d-move">Catat pergerakan</button>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?><button class="btn pri" data-open="#d-prod" data-action="<?php echo e(route('stok.store')); ?>" data-method="POST">+ Produk</button><?php endif; ?>
    </div></div>
<form class="toolbar" method="get">
    <input class="input grow" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama, SKU, atau kategori" aria-label="Cari produk">
    <select class="select" name="category" aria-label="Kategori"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('category') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <select class="select" name="rack" aria-label="Rak"><option value="">Semua rak</option><?php $__currentLoopData = $racks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('rack') === $r): echo 'selected'; endif; ?>><?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <select class="select" name="status" aria-label="Status"><option value="">Semua status</option><?php $__currentLoopData = ['aman' => 'Aman', 'menipis' => 'Menipis', 'kritis' => 'Kritis', 'habis' => 'Habis', 'rendah' => 'Perlu perhatian']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <button class="btn" type="submit">Terapkan</button>
</form>
<div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>Produk</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Status</th><th>ED terdekat</th><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $pct = $p->min_stock > 0 ? min(100, round($p->stock() / ($p->min_stock * 2) * 100)) : 100; $tone = ['habis' => 'bad', 'kritis' => 'bad', 'menipis' => 'warn', 'aman' => ''][$p->status()]; ?>
        <tr>
            <td><a class="name" href="<?php echo e(route('stok.show', $p)); ?>"><?php echo e($p->name); ?></a><div class="sub mono"><?php echo e($p->sku); ?></div></td>
            <td><?php echo e($p->category); ?></td><td class="mono"><?php echo e($p->rack ?: '-'); ?></td>
            <td style="min-width:150px"><div class="mono" style="margin-bottom:5px"><b><?php echo e($p->stock()); ?></b> <span class="muted">/ min <?php echo e($p->min_stock); ?> <?php echo e($p->unit); ?></span></div><div class="bar <?php echo e($tone); ?>"><i style="width:<?php echo e($pct); ?>%"></i></div></td>
            <td><?php echo $__env->make('partials.pstatus', ['p' => $p], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
            <td class="mono small"><?php echo e($p->next_expiry ? \Illuminate\Support\Carbon::parse($p->next_expiry)->format('d/m/Y') : '-'); ?></td>
            <td class="act"><a class="btn sm ghost" href="<?php echo e(route('stok.show', $p)); ?>">Detail</a>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?><button class="btn sm ghost" type="button" data-open="#d-prod" data-action="<?php echo e(route('stok.update', $p)); ?>" data-method="PUT" data-fill="<?php echo e(json_encode($p->only(['sku', 'name', 'category', 'unit', 'min_stock', 'reorder_qty', 'buy_price', 'sell_price', 'rack', 'supplier_id']) + ['track_expiry' => $p->track_expiry])); ?>">Ubah</button><?php endif; ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="empty">Tidak ada produk yang cocok.</td></tr>
    <?php endif; ?>
    </tbody></table></div>
<?php echo e($products->links()); ?>

<?php echo $__env->make('partials.move-dialog', ['products' => $allProducts], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
<dialog class="dlg" id="d-prod" aria-labelledby="d-prod-t">
<form method="post" action="<?php echo e(route('stok.store')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="_method" value="POST">
    <div class="hd"><h2 id="d-prod-t">Data produk</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd">
        <div class="row"><div class="field"><label for="p-sku">SKU</label><input class="input mono" id="p-sku" name="sku" required maxlength="40"></div><div class="field"><label for="p-name">Nama produk</label><input class="input" id="p-name" name="name" required maxlength="120"></div></div>
        <div class="row3 row"><div class="field"><label for="p-cat">Kategori</label><input class="input" id="p-cat" name="category" list="cats" required maxlength="60"><datalist id="cats"><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist></div>
            <div class="field"><label for="p-unit">Satuan</label><input class="input" id="p-unit" name="unit" value="pcs" required maxlength="20"></div>
            <div class="field"><label for="p-rack">Rak</label><input class="input" id="p-rack" name="rack" maxlength="20" placeholder="mis. B3"></div></div>
        <div class="row3 row"><div class="field"><label for="p-min">Stok minimum</label><input class="input" id="p-min" name="min_stock" type="number" min="0" value="10" required></div>
            <div class="field"><label for="p-re">Jumlah pesan ulang</label><input class="input" id="p-re" name="reorder_qty" type="number" min="1" value="24" required></div>
            <div class="field"><label for="p-sup">Supplier</label><select class="select" id="p-sup" name="supplier_id"><option value="">- tanpa supplier -</option><?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
        <div class="row"><div class="field"><label for="p-buy">Harga beli (Rp)</label><input class="input" id="p-buy" name="buy_price" type="number" min="0" value="0" required></div><div class="field"><label for="p-sell">Harga jual (Rp)</label><input class="input" id="p-sell" name="sell_price" type="number" min="0" value="0" required></div></div>
        <label class="check" style="margin-bottom:14px"><input type="checkbox" name="track_expiry" value="1" checked> Produk memiliki tanggal kedaluwarsa</label>
        <div class="row"><div class="field"><label for="p-iq">Stok awal (hanya saat tambah)</label><input class="input" id="p-iq" name="initial_qty" type="number" min="0" placeholder="0"></div><div class="field"><label for="p-ied">ED stok awal</label><input class="input" id="p-ied" name="initial_expires_at" type="date"></div></div>
    </div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div>
</form></dialog>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/stok/index.blade.php ENDPATH**/ ?>