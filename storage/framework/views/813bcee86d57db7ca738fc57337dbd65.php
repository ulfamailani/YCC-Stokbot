<dialog class="dlg" id="d-move" aria-labelledby="d-move-t">
<form method="post" action="<?php echo e(route('pergerakan.store')); ?>"><?php echo csrf_field(); ?>
    <div class="hd"><h2 id="d-move-t">Catat pergerakan stok</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd">
        <div class="row">
            <div class="field"><label for="mv-type">Jenis</label><select class="select" id="mv-type" name="type"><option value="masuk">Barang masuk</option><option value="keluar">Barang keluar (FEFO)</option><option value="buang">Dibuang / rusak</option></select></div>
            <?php if(isset($fixedProduct)): ?><input type="hidden" name="product_id" value="<?php echo e($fixedProduct->id); ?>"><div class="field"><label>Produk</label><div class="input" style="opacity:.8"><?php echo e($fixedProduct->name); ?></div></div>
            <?php else: ?><div class="field"><label for="mv-prod">Produk</label><select class="select" id="mv-prod" name="product_id" required><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->sku); ?> - <?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><?php endif; ?>
        </div>
        <div class="row">
            <div class="field"><label for="mv-qty">Jumlah</label><input class="input" id="mv-qty" name="qty" type="number" min="1" required></div>
            <div class="field only-masuk"><label for="mv-ed">Tanggal kedaluwarsa (opsional)</label><input class="input" id="mv-ed" name="expires_at" type="date" min="<?php echo e(today()->toDateString()); ?>"></div>
        </div>
        <div class="row">
            <div class="field only-masuk"><label for="mv-cost">Harga beli per unit (kosong = harga master)</label><input class="input" id="mv-cost" name="cost" type="number" min="0"></div>
            <div class="field"><label for="mv-note">Catatan</label><input class="input" id="mv-note" name="note" maxlength="150"></div>
        </div>
        <p class="small muted" style="margin:0">Barang keluar otomatis diambil dari batch yang paling cepat kedaluwarsa (FEFO). Batch yang sudah kedaluwarsa tidak dapat dikeluarkan, hanya dibuang.</p>
    </div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div>
</form></dialog><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/partials/move-dialog.blade.php ENDPATH**/ ?>