<?php if($paginator->hasPages()): ?>
<nav class="pager" role="navigation" aria-label="Halaman">
    <?php if($paginator->onFirstPage()): ?><span class="dis" aria-disabled="true">&lsaquo;</span><?php else: ?><a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="Sebelumnya">&lsaquo;</a><?php endif; ?>
    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_string($element)): ?><span class="dis"><?php echo e($element); ?></span><?php endif; ?>
        <?php if(is_array($element)): ?>
            <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $paginator->currentPage()): ?><span class="cur" aria-current="page"><?php echo e($page); ?></span><?php else: ?><a href="<?php echo e($url); ?>"><?php echo e($page); ?></a><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($paginator->hasMorePages()): ?><a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="Berikutnya">&rsaquo;</a><?php else: ?><span class="dis" aria-disabled="true">&rsaquo;</span><?php endif; ?>
</nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\stokbot\resources\views/vendor/pagination/stokbot.blade.php ENDPATH**/ ?>