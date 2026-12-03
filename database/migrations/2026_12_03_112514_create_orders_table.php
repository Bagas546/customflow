<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('packer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('total_amount'); // Sisa tagihan yang dibayar di order ini (sudah termasuk ongkir)
            $table->unsignedBigInteger('dp_amount')->default(0);
            $table->unsignedBigInteger('shipping_cost');
            $table->string('shipping_region');
            $table->text('shipping_address');
            $table->string('courier')->nullable();
            $table->string('receipt_number')->nullable();
            $table->enum('status', [
                'menunggu_pembayaran',
                'perlu_diproses',
                'dikemas',
                'dikirim',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_pembayaran');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
