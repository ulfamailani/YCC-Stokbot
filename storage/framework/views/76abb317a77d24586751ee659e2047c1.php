<?php $d = $b->daysLeft(); $st = $b->expiryStatus(); ?>
<?php if($st === 'tanpa-ed'): ?><span class="badge plain">Tanpa ED</span>
<?php elseif($st === 'kedaluwarsa'): ?><span class="badge bad">Lewat <?php echo e(abs($d)); ?> hari</span>
<?php elseif($st === 'segera'): ?><span class="badge warn"><?php echo e($d); ?> hari lagi</span>
<?php elseif($st === 'waspada'): ?><span class="badge info"><?php echo e($d); ?> hari lagi</span>
<?php else: ?><span class="badge ok"><?php echo e($d); ?> hari lagi</span><?php endif; ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/partials/estatus.blade.php ENDPATH**/ ?>