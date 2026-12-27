<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('phone', 30)->nullable();
            $t->string('email', 120)->nullable();
            $t->string('address', 200)->nullable();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('sku', 40)->unique();
            $t->string('name', 120)->index();
            $t->string('category', 60)->index();
            $t->string('unit', 20)->default('pcs');
            $t->unsignedInteger('min_stock')->default(10);
            $t->unsignedInteger('reorder_qty')->default(24);
            $t->unsignedInteger('buy_price')->default(0);
            $t->unsignedInteger('sell_price')->default(0);
            $t->string('rack', 20)->nullable()->index();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('track_expiry')->default(true);
            $t->timestamps();
        });

        Schema::create('batches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('batch_code', 40);
            $t->integer('qty');
            $t->integer('initial_qty');
            $t->unsignedInteger('cost')->default(0);
            $t->date('expires_at')->nullable()->index();
            $t->dateTime('received_at');
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->string('note', 150)->nullable();
            $t->timestamps();
            $t->unique(['product_id', 'batch_code']);
        });

        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('batch_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 10)->index(); // masuk | keluar | buang | koreksi
            $t->integer('qty'); // selisih bertanda: + masuk, - keluar
            $t->unsignedBigInteger('value')->default(0); // nilai rupiah (qty x biaya batch)
            $t->string('reference', 40)->nullable();
            $t->string('note', 150)->nullable();
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('stock_opnames', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('scope', 80)->nullable();
            $t->string('status', 10)->default('draft'); // draft | selesai
            $t->string('note', 150)->nullable();
            $t->dateTime('finished_at')->nullable();
            $t->timestamps();
        });

        Schema::create('stock_opname_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->integer('system_qty');
            $t->integer('counted_qty')->nullable();
            $t->timestamps();
            $t->unique(['stock_opname_id', 'product_id']);
        });

        Schema::create('purchase_orders', function (Blueprint $t) {
            $t->id();
            $t->string('po_no', 30)->unique();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('status', 10)->default('draft'); // draft | dipesan | diterima | batal
            $t->string('note', 150)->nullable();
            $t->dateTime('ordered_at')->nullable();
            $t->dateTime('received_at')->nullable();
            $t->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty');
            $t->unsignedInteger('unit_cost')->default(0);
            $t->timestamps();
            $t->unique(['purchase_order_id', 'product_id']);
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 40);
            $t->string('description', 200);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'purchase_order_items', 'purchase_orders', 'stock_opname_items', 'stock_opnames', 'stock_movements', 'batches', 'products', 'suppliers'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
