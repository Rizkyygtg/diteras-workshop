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
        Schema::create('detail_catatan_menu', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('detail_transaction_id')->references('id')->on('detail_transaction')->onDelete('cascade')->onUpdate('cascade');
            $table->text('catatan')->nullable();
            $table->integer('jumlah')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_catatan_menu');
    }
};
