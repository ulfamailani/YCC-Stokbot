<?php $__env->startSection('title', 'Masuk-Keluar'); ?>
<?php $__env->startSection('content'); ?>
<div class="head"><div><h1>Masuk dan keluar</h1><p>Seluruh pergerakan stok tercatat per batch beserta nilainya.</p></div><button class="btn pri" data-open="#d-move">Catat pergerakan</button></div>
<form class="toolbar" method="get">
    <input class="input grow" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari produk atau SKU" aria-label="Cari">
    <select class="select" name="type" aria-label="Jenis"><option value="">Semua jenis</option><?php $__currentLoopData = ['masuk' => 'Masuk', 'keluar' => 'Keluar', 'buang' => 'Dibuang', 'koreksi' => 'Koreksi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('type') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <input class="input" type="date" name="from" value="<?php echo e(request('from')); ?>" aria-label="Dari tanggal"><input class="input" type="date" name="to" value="<?php echo e(request('to')); ?>" aria-label="Sampai tanggal">
    <button class="btn" type="submit">Terapkan</button>
</form>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="num">Jumlah</th><th>Batch</th><th class="num">Nilai</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $moves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td class="small nowrap"><?php echo e($m->created_at->format('d/m/Y H:i')); ?></td><td><a class="name" href="<?php echo e(route('stok.show', $m->product_id)); ?>"><?php echo e($m->product?->name); ?></a><div class="sub mono"><?php echo e($m->product?->sku); ?></div></td>
        <td><?php echo $__env->make('partials.mtype', ['t' => $m->type], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td><td class="num"><?php echo e($m->qty > 0 ? '+' : ''); ?><?php echo e($m->qty); ?></td><td class="mono small"><?php echo e($m->batch?->batch_code ?? '-'); ?></td>
        <td class="num small">Rp <?php echo e(number_format($m->value, 0, ',', '.')); ?></td><td class="small"><?php echo e($m->user?->name ?? '-'); ?></td><td class="small muted"><?php echo e($m->note ?: $m->reference); ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="empty">Belum ada pergerakan yang cocok.</td></tr><?php endif; ?>
</tbody></table></div>
<?php echo e($moves->links()); ?>

<?php echo $__env->make('partials.move-dialog', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/movements/index.blade.php ENDPATH**/ ?>