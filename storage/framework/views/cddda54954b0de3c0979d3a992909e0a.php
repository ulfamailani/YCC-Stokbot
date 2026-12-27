<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - StokBot</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/stokbot.css')); ?>">
</head>
<body>
<div class="login">
    <section class="art">
        <div class="brand"><?php echo $__env->make('partials.mascot', ['size' => 44], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><b>STOK<span>BOT</span></b></div>
        <div>
            <h1>Stok terkendali, <em>cukup ngobrol</em> dengan bot.</h1>
            <p>Sistem manajemen inventaris toko dengan pelacakan batch dan kedaluwarsa, opname, PO, dan asisten chat yang memahami perintah sederhana.</p>
            <div class="feat">
                <div><b>1</b>Batch dan FEFO: barang paling cepat kedaluwarsa keluar lebih dulu</div>
                <div><b>2</b>Peringatan stok menipis dan kedaluwarsa otomatis</div>
                <div><b>3</b>Opname, draf PO, dan laporan dalam satu tempat</div>
            </div>
        </div>
        <div class="bot" aria-hidden="true"><?php echo $__env->make('partials.mascot', ['size' => 130], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <span class="lb">Inventaris toko &middot; versi 1.0</span>
    </section>
    <section class="form">
        <div class="box">
            <h2>Selamat datang</h2>
            <p class="muted" style="margin:0 0 22px">Masuk untuk mengelola stok.</p>
            <?php if($errors->any()): ?><div class="alert err" role="alert" style="margin-bottom:16px"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <form method="post" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="username" required autofocus></div>
                <div class="field"><label for="password">Password</label><input class="input" id="password" name="password" type="password" autocomplete="current-password" required></div>
                <label class="check" style="margin-bottom:18px"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="btn pri" style="width:100%;padding:12px" type="submit">Masuk</button>
            </form>
            <div class="hint">Akun contoh: <span class="mono">admin@stokbot.test</span> atau <span class="mono">staf@stokbot.test</span>, password <span class="mono">password</span>. Segera ganti setelah dipakai sungguhan.</div>
        </div>
    </section>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\stokbot\resources\views/auth/login.blade.php ENDPATH**/ ?>