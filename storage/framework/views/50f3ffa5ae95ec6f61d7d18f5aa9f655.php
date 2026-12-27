<?php $__env->startSection('title', 'Purchase Order'); ?>
<?php $__env->startSection('content'); ?>
<div class="head"><div><h1>Purchase order</h1><p>Pesanan ke supplier. Barang yang diterima otomatis menjadi batch baru.</p></div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?><div class="toolbar"><form method="post" action="<?php echo e(route('po.suggest')); ?>"><?php echo csrf_field(); ?><button class="btn" type="submit">Buat dari saran stok</button></form><button class="btn pri" data-open="#d-po">PO manual</button></div><?php endif; ?></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>No. PO</th><th>Supplier</th><th class="num">Item</th><th class="num">Total</th><th>Status</th><th>Dibuat</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php $tone = ['draft' => 'warn', 'dipesan' => 'info', 'diterima' => 'ok', 'batal' => 'bad'][$o->status]; ?>
    <tr><td class="mono name"><?php echo e($o->po_no); ?></td><td><?php echo e($o->supplier?->name ?? 'Tanpa supplier'); ?></td><td class="num"><?php echo e($o->items->count()); ?></td><td class="num small">Rp <?php echo e(number_format($o->total(), 0, ',', '.')); ?></td>
        <td><span class="badge <?php echo e($tone); ?>"><?php echo e(ucfirst($o->status)); ?></span></td><td class="small"><?php echo e($o->created_at->format('d/m/Y')); ?></td><td class="act"><a class="btn sm ghost" href="<?php echo e(route('po.show', $o)); ?>">Buka</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="empty">Belum ada PO.</td></tr><?php endif; ?>
</tbody></table></div>
<?php echo e($orders->links()); ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
<dialog class="dlg" id="d-po" aria-labelledby="d-po-t"><form method="post" action="<?php echo e(route('po.store')); ?>"><?php echo csrf_field(); ?>
    <div class="hd"><h2 id="d-po-t">PO manual</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="po-sup">Supplier</label><select class="select" id="po-sup" name="supplier_id"><option value="">- pilih nanti -</option><?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="field"><label for="po-note">Catatan</label><input class="input" id="po-note" name="note" maxlength="150"></div></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Buat draf</button></div></form></dialog>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/po/index.blade.php ENDPATH**/ ?>