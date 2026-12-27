<?php $__env->startSection('title', 'Kedaluwarsa'); ?>
<?php $__env->startSection('content'); ?>
<div class="head"><div><h1>Pantauan kedaluwarsa</h1><p>Batch dengan tanggal kedaluwarsa terdekat. Barang yang sudah lewat tidak dapat dikeluarkan, hanya dibuang.</p></div></div>
<div class="chips">
    <a class="chip <?php echo e($f === 'lewat' ? 'on' : ''); ?>" href="<?php echo e(route('kedaluwarsa.index', ['f' => 'lewat'])); ?>">Sudah lewat (<?php echo e($count['lewat']); ?>)</a>
    <a class="chip <?php echo e($f === '7' ? 'on' : ''); ?>" href="<?php echo e(route('kedaluwarsa.index', ['f' => '7'])); ?>">&le; 7 hari (<?php echo e($count['lewat'] + $count['7']); ?>)</a>
    <a class="chip <?php echo e($f === '30' ? 'on' : ''); ?>" href="<?php echo e(route('kedaluwarsa.index', ['f' => '30'])); ?>">&le; 30 hari (<?php echo e($count['lewat'] + $count['7'] + $count['30']); ?>)</a>
    <a class="chip <?php echo e($f === 'semua' ? 'on' : ''); ?>" href="<?php echo e(route('kedaluwarsa.index', ['f' => 'semua'])); ?>">Semua ber-ED</a>
</div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th>Batch</th><th>ED</th><th>Sisa waktu</th><th class="num">Jumlah</th><th class="num">Nilai</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td><a class="name" href="<?php echo e(route('stok.show', $b->product_id)); ?>"><?php echo e($b->product->name); ?></a><div class="sub mono"><?php echo e($b->product->sku); ?> &middot; rak <?php echo e($b->product->rack ?: '-'); ?></div></td>
        <td class="mono small"><?php echo e($b->batch_code); ?></td><td class="mono small"><?php echo e($b->expires_at->format('d/m/Y')); ?></td><td><?php echo $__env->make('partials.estatus', ['b' => $b], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
        <td class="num"><?php echo e($b->qty); ?> <?php echo e($b->product->unit); ?></td><td class="num small">Rp <?php echo e(number_format($b->qty * $b->cost, 0, ',', '.')); ?></td>
        <td class="act"><button class="btn sm <?php echo e($b->daysLeft() < 0 ? 'danger' : 'ghost'); ?>" type="button" data-open="#d-dispose" data-action="<?php echo e(route('kedaluwarsa.dispose', $b)); ?>" data-fill="<?php echo e(json_encode(['qty' => $b->qty])); ?>">Buang</button></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="empty">Tidak ada batch pada rentang ini. Bagus!</td></tr><?php endif; ?>
</tbody></table></div>
<?php echo e($batches->links()); ?>

<?php echo $__env->make('partials.dispose-dialog', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/expiry/index.blade.php ENDPATH**/ ?>