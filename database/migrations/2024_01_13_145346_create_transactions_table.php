<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->bigInteger('total_price')->default(0);
            $table->bigInteger('total_pay')->default(0);
            $table->bigInteger('total_return')->default(0);

            $table->bigInteger('biaya_layanan')->default(0);
            $table->bigInteger('biaya_kurir')->default(0);


            $table->string('customer_name')->nullable();
            $table->foreignId('customer_id')->nullable()->references('id')->on('users')->cascadeOnUpdate()->cascadeOnUpdate();
            $table->foreignId('kurir_id')->nullable()->references('id')->on('users')->cascadeOnUpdate()->cascadeOnUpdate();
            $table->enum('payment_type', [
                'cash',
                'qris'
            ])->nullable();
            // $table->text('alamat')->nullable();

            $table->foreignId('gedung_id')->nullable()->references('id')->on('gedung')->cascadeOnUpdate()->cascadeOnUpdate();

            $table->integer('nomeja')->nullable();
            $table->enum('tipe_pesanan', ['ditempat', 'diluar'])->default('ditempat');

            $table->enum('kategori', ['biasa', 'penyewaan'])->default('biasa')->nullable();

            $table->enum('status', [
                'menunggu',
                'diproses',
                'dikirim',
                'selesai',
            ])->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
