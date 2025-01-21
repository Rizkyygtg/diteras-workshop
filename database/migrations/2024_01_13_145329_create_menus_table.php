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
        Schema::create('menus', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('category', ['coffee', 'milk', 'non coffee', 'pastry', 'rice', 'indomie', 'noodle kolagen', 'noodle mala', 'noodle chili oil', 'snack']);
            $table->enum('status', ['available', 'not_available']);
            $table->bigInteger('harga_jual');
            // $table->bigInteger('harga_beli');
            $table->string('picture');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
