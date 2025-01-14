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
        Schema::create('detail_transaction', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('menu_id')->references('id')->on('menus')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('transaction_id')->nullable(false);
            $table->foreign('transaction_id')->references('id')->on('transactions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('additional_qty')->nullable(true);
            $table->integer('qty');
            $table->integer('sub_total');
            // $table->enum('status', [
            //     'ordered',
            //     'waiting_for_cooking',
            //     'cook',
            //     'served'
            // ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaction');
    }
};
