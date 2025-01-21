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
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->integer('biaya_layanan')->default(1000);
            $table->integer('keuntungan_diteras')->default(7);
            $table->integer('keuntungan_jtinova')->default(3);
            $table->integer('biaya_kurir_1')->default(2000);
            $table->integer('biaya_kurir_3')->default(3000);
            $table->integer('biaya_kurir_5')->default(5000);
            $table->integer('biaya_kurir_10')->default(10000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
