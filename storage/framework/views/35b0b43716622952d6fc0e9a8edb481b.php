<?php $__env->startSection('title', 'Asisten'); ?>
<?php $__env->startSection('ticker'); ?>
<div class="ticker" aria-label="Ringkasan berjalan"><div><?php $__currentLoopData = array_merge($ticker, $ticker); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($t); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="ctrl">
    <div class="col">
        <span class="lb">Lampu rak</span>
        <a class="card lamp" href="<?php echo e(route('stok.index', ['status' => 'aman'])); ?>"><div><div class="n" data-count="<?php echo e($s['lamps']['aman']); ?>"><?php echo e($s['lamps']['aman']); ?></div><div class="t"><i></i>Aman</div></div></a>
        <a class="card lamp warn" href="<?php echo e(route('stok.index', ['status' => 'menipis'])); ?>" style="animation-delay:.08s"><div><div class="n" data-count="<?php echo e($s['lamps']['menipis']); ?>"><?php echo e($s['lamps']['menipis']); ?></div><div class="t"><i></i>Menipis</div></div></a>
        <a class="card lamp bad" href="<?php echo e(route('stok.index', ['status' => 'rendah'])); ?>" style="animation-delay:.16s"><div><div class="n" data-count="<?php echo e($s['lamps']['kritis']); ?>"><?php echo e($s['lamps']['kritis']); ?></div><div class="t"><i></i>Kritis / habis</div></div></a>
        <div class="card flat">
            <div class="small muted">Akurasi opname</div>
            <div class="mono" style="font-size:24px;font-weight:700;margin:4px 0 8px"><?php echo e($s['accuracy'] !== null ? $s['accuracy'].'%' : '-'); ?></div>
            <div class="bar acc"><i style="width:<?php echo e($s['accuracy'] ?? 0); ?>%"></i></div>
        </div>
        <a class="card flat" href="<?php echo e(route('kedaluwarsa.index')); ?>" style="color:inherit;text-decoration:none">
            <div class="small muted">Kedaluwarsa</div>
            <div style="display:flex;gap:10px;margin-top:8px;font-size:14px;flex-wrap:wrap"><span class="badge bad"><?php echo e($s['expiry']['expired']); ?> lewat</span><span class="badge warn"><?php echo e($s['expiry']['soon']); ?> &le; 7 hari</span></div>
        </a>
    </div>

    <section class="card chatcard" aria-label="Asisten Stok">
        <?php echo $__env->make('partials.mascot', ['size' => 112], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="chat-hd"><b>Asisten Stok</b><span class="on"><i></i>ONLINE</span></div>
        <div class="chat-log" id="chat-log" role="log" aria-live="polite"></div>
        <div class="chat-ft">
            <div class="chips" id="chat-quick"></div>
            <form class="chat-form" id="chat-form" autocomplete="off">
                <input class="input" id="chat-input" type="text" maxlength="200" placeholder="> ketik perintah, mis. cek susu" aria-label="Perintah untuk asisten stok">
                <button class="btn pri" type="submit">Kirim</button>
            </form>
        </div>
    </section>

    <aside class="col feed">
        <span class="lb">Tugas bot</span>
        <?php $__empty_1 = true; $__currentLoopData = $feed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a class="card fcard <?php echo e($f['tone']); ?>" href="<?php echo e($f['url']); ?>" style="animation-delay:<?php echo e(.15 + $i * .08); ?>s"><b><?php echo e($f['title']); ?></b><span><?php echo e($f['sub']); ?></span></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card fcard ok"><b>Semua beres</b><span>Belum ada tugas yang perlu perhatian.</span></div>
        <?php endif; ?>
        <div class="card flat"><div class="small muted">Nilai persediaan</div><div class="mono" style="font-size:20px;font-weight:700;margin-top:4px">Rp <?php echo e(number_format($s['value'], 0, ',', '.')); ?></div></div>
    </aside>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>window.STOKBOT = {ask: <?php echo json_encode(route('bot.ask'), 15, 512) ?>, confirm: <?php echo json_encode(route('bot.confirm'), 15, 512) ?>, cancel: <?php echo json_encode(route('bot.cancel'), 15, 512) ?>, greeting: <?php echo json_encode($greeting, 15, 512) ?>};</script>
<script src="<?php echo e(asset('js/chat.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\stokbot\resources\views/dashboard.blade.php ENDPATH**/ ?>