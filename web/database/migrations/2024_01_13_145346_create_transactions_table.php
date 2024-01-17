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
            $table->bigInteger('total_price');
            $table->bigInteger('total_pay');
            $table->bigInteger('total_return');
            $table->foreignUuid('waiter_id')->nullable()->references('id')->on('users')->onDelete('set null')->cascadeOnUpdate();
            $table->string('customer_name');
            $table->foreignUuid('table_id')->nullable()->references('id')->on('tables')->onDelete('set null')->cascadeOnUpdate();
            $table->enum('status', [
                'wait',
                'done'
            ]);
            // wait menunggu pembayaran
            // done sudah dibayar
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
