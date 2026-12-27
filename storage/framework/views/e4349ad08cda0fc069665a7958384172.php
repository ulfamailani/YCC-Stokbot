<?php $__env->startSection('title', 'Laporan'); ?>
<?php $__env->startSection('content'); ?>
<?php $t = fn ($k) => $byType->get($k); $rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.'); ?>
<div class="head"><div><h1>Laporan persediaan</h1><p>Periode <?php echo e($from->format('d/m/Y')); ?> - <?php echo e($to->format('d/m/Y')); ?></p></div>
    <form class="toolbar" method="get"><input class="input" type="date" name="from" value="<?php echo e($from->toDateString()); ?>" aria-label="Dari"><input class="input" type="date" name="to" value="<?php echo e($to->toDateString()); ?>" aria-label="Sampai"><button class="btn" type="submit">Tampilkan</button>
        <a class="btn pri" href="<?php echo e(route('laporan.csv', ['from' => $from->toDateString(), 'to' => $to->toDateString()])); ?>">Unduh CSV</a></form></div>
<div class="grid g4">
    <div class="card kpi"><div class="l">Nilai persediaan saat ini</div><div class="v mono" style="font-size:21px"><?php echo e($rp($valuation)); ?></div></div>
    <div class="card kpi"><div class="l">Barang masuk</div><div class="v"><?php echo e($t('masuk')->qty ?? 0); ?></div><div class="n"><?php echo e($rp($t('masuk')->value ?? 0)); ?></div></div>
    <div class="card kpi"><div class="l">Barang keluar</div><div class="v"><?php echo e($t('keluar')->qty ?? 0); ?></div><div class="n"><?php echo e($rp($t('keluar')->value ?? 0)); ?> (biaya)</div></div>
    <div class="card kpi"><div class="l">Dibuang (waste)</div><div class="v" style="color:var(--bad)"><?php echo e($t('buang')->qty ?? 0); ?></div><div class="n">kerugian <?php echo e($rp($t('buang')->value ?? 0)); ?></div></div>
</div>
<div class="grid g2" style="align-items:start">
    <div><h2 style="margin-bottom:10px">Analisis ABC (barang keluar)</h2><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th class="num">Jumlah</th><th class="num">Nilai</th><th class="num">Porsi</th><th>Kelas</th></tr></thead><tbody>
    <?php $__empty_1 = true; $__currentLoopData = $abc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><span class="name"><?php echo e($r->name); ?></span><div class="sub mono"><?php echo e($r->sku); ?></div></td><td class="num"><?php echo e($r->qty); ?></td><td class="num small"><?php echo e($rp($r->value)); ?></td><td class="num"><?php echo e($r->share); ?>%</td><td><span class="badge plain <?php echo e(['A' => 'ok', 'B' => 'info', 'C' => ''][$r->grade]); ?>"><?php echo e($r->grade); ?></span></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="empty">Belum ada barang keluar pada periode ini.</td></tr><?php endif; ?></tbody></table></div>
    <p class="small muted">Kelas A: produk yang menyumbang sekitar 70% nilai keluar, B hingga 90%, sisanya C.</p></div>
    <div style="display:flex;flex-direction:column;gap:20px"><div><h2 style="margin-bottom:10px">Nilai persediaan per kategori</h2><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Kategori</th><th class="num">Unit</th><th class="num">Nilai</th></tr></thead><tbody>
    <?php $__currentLoopData = $perCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($c->category); ?></td><td class="num"><?php echo e($c->qty); ?></td><td class="num small"><?php echo e($rp($c->value)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div>
    <div><h2 style="margin-bottom:10px">Tidak bergerak 30 hari</h2><div class="card flat"><?php $__empty_1 = true; $__currentLoopData = $dead; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div style="display:flex;justify-content:space-between;padding:6px 0;border-top:1px solid var(--line)"><span><?php echo e($d->name); ?></span><span class="mono small muted"><?php echo e($d->sku); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><span class="muted">Semua produk bergerak dalam 30 hari terakhir.</span><?php endif; ?></div></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/report/index.blade.php ENDPATH**/ ?>