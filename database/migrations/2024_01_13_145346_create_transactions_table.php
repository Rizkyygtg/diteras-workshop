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
            // $table->enum('status_pesanan', [
            //     '1',
            //     '2',
            //     '3',
            // ]);
            // $table->foreignUuid('waiter_id')->nullable()->references('id')->on('users')->onDelete('set null')->cascadeOnUpdate();
            $table->string('customer_name');
            // $table->foreignUuid('table_id')->nullable()->references('id')->on('tables')->onDelete('set null')->cascadeOnUpdate();
            // $table->enum('status', [
            //     'wait',
            //     'done'
            // ]);
            $table->enum('payment_type', [
                'cash',
                'qris'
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
