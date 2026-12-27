<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpiryController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'show'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/akun/password', [AccountController::class, 'form'])->name('account.password');
    Route::put('/akun/password', [AccountController::class, 'update']);

    // Asisten Stok (chat)
    Route::post('/bot/tanya', [ChatController::class, 'ask'])->name('bot.ask');
    Route::post('/bot/konfirmasi', [ChatController::class, 'confirm'])->name('bot.confirm');
    Route::post('/bot/batal', [ChatController::class, 'cancel'])->name('bot.cancel');

    Route::get('/stok', [ProductController::class, 'index'])->name('stok.index');
    Route::get('/stok/{product}', [ProductController::class, 'show'])->name('stok.show')->whereNumber('product');
    Route::get('/kedaluwarsa', [ExpiryController::class, 'index'])->name('kedaluwarsa.index');
    Route::post('/kedaluwarsa/{batch}/buang', [ExpiryController::class, 'dispose'])->name('kedaluwarsa.dispose');
    Route::get('/pergerakan', [MovementController::class, 'index'])->name('pergerakan.index');
    Route::post('/pergerakan', [MovementController::class, 'store'])->name('pergerakan.store');
    Route::get('/opname', [OpnameController::class, 'index'])->name('opname.index');
    Route::post('/opname', [OpnameController::class, 'store'])->name('opname.store');
    Route::get('/opname/{opname}', [OpnameController::class, 'show'])->name('opname.show');
    Route::put('/opname/{opname}', [OpnameController::class, 'update'])->name('opname.update');
    Route::get('/po', [PurchaseOrderController::class, 'index'])->name('po.index');
    Route::get('/po/{po}', [PurchaseOrderController::class, 'show'])->name('po.show')->whereNumber('po');
    Route::post('/po/{po}/terima', [PurchaseOrderController::class, 'receive'])->name('po.receive');

    // Khusus admin
    Route::middleware('can:admin')->group(function () {
        Route::post('/stok', [ProductController::class, 'store'])->name('stok.store');
        Route::put('/stok/{product}', [ProductController::class, 'update'])->name('stok.update');
        Route::delete('/stok/{product}', [ProductController::class, 'destroy'])->name('stok.destroy');
        Route::post('/opname/{opname}/selesai', [OpnameController::class, 'finish'])->name('opname.finish');
        Route::post('/po', [PurchaseOrderController::class, 'store'])->name('po.store');
        Route::post('/po/saran', [PurchaseOrderController::class, 'suggest'])->name('po.suggest');
        Route::post('/po/{po}/item', [PurchaseOrderController::class, 'addItem'])->name('po.item.add');
        Route::delete('/po/{po}/item/{item}', [PurchaseOrderController::class, 'removeItem'])->name('po.item.remove');
        Route::post('/po/{po}/status', [PurchaseOrderController::class, 'status'])->name('po.status');
        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('laporan.csv');
        Route::get('/kelola/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::post('/kelola/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/kelola/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/kelola/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
        Route::get('/kelola/pengguna', [UserController::class, 'index'])->name('pengguna.index');
        Route::post('/kelola/pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::put('/kelola/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
        Route::patch('/kelola/pengguna/{user}/toggle', [UserController::class, 'toggle'])->name('pengguna.toggle');
        Route::get('/kelola/log', [LogController::class, 'index'])->name('log.index');
    });
});
