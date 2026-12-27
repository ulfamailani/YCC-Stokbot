<?php $__env->startSection('title', 'Opname'); ?>
<?php $__env->startSection('content'); ?>
<div class="head"><div><h1>Stock opname</h1><p>Cocokkan stok di sistem dengan hitungan fisik. Selisih dikoreksi saat opname diselesaikan admin.</p></div><button class="btn pri" data-open="#d-op">Mulai opname</button></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Kode</th><th>Cakupan</th><th>Petugas</th><th class="num">Item</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $opnames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td class="mono name"><?php echo e($o->code); ?></td><td><?php echo e($o->scope); ?></td><td class="small"><?php echo e($o->user?->name ?? '-'); ?></td><td class="num"><?php echo e($o->items_count); ?></td>
        <td><span class="badge <?php echo e($o->status === 'selesai' ? 'ok' : 'warn'); ?>"><?php echo e($o->status === 'selesai' ? 'Selesai' : 'Draf'); ?></span></td><td class="small"><?php echo e(($o->finished_at ?? $o->created_at)->format('d/m/Y H:i')); ?></td>
        <td class="act"><a class="btn sm ghost" href="<?php echo e(route('opname.show', $o)); ?>"><?php echo e($o->status === 'draft' ? 'Lanjutkan' : 'Lihat'); ?></a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="empty">Belum ada opname. Mulai satu untuk mengecek akurasi stok.</td></tr><?php endif; ?>
</tbody></table></div>
<?php echo e($opnames->links()); ?>

<dialog class="dlg" id="d-op" aria-labelledby="d-op-t"><form method="post" action="<?php echo e(route('opname.store')); ?>"><?php echo csrf_field(); ?>
    <div class="hd"><h2 id="d-op-t">Mulai opname</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="op-scope">Cakupan</label><select class="select" id="op-scope" name="scope"><option value="semua">Semua produk</option>
        <?php $__currentLoopData = $racks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="rak:<?php echo e($r); ?>">Rak <?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="kategori:<?php echo e($c); ?>">Kategori <?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="field"><label for="op-note">Catatan (opsional)</label><input class="input" id="op-note" name="note" maxlength="150"></div>
        <p class="small muted" style="margin:0">Stok sistem saat ini dicatat sebagai pembanding. Isi hitungan fisik di halaman berikutnya.</p></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Mulai</button></div></form></dialog>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/opname/index.blade.php ENDPATH**/ ?>