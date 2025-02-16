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
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('biaya_takeaway')->default(0);
            $table->enum('bayar_nanti', ['ya', 'tidak'])->default('tidak');
            $table->softDeletes();
        });

        Schema::table('detail_transaction', function (Blueprint $table) {
            $table->string('keterangan')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
