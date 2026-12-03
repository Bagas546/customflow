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
        Schema::create('custom_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('product_type');
            $table->unsignedInteger('qty');
            $table->text('description');
            $table->enum('status', [
                'menunggu_review',
                'menunggu_dp',
                'konsultasi',
                'desain_disetujui',
                'selesai',
                'ditolak',
                'dibatalkan',
            ])->default('menunggu_review');
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('consultation_fee')->default(0); // nominal DP 50%
            $table->unsignedTinyInteger('revision_limit')->default(2);
            $table->unsignedBigInteger('revision_fee')->default(5000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_requests');
    }
};
