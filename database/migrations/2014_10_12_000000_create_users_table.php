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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->tinyInteger('email_verified')->default(0);
            $table->enum('role', ['admin', 'cashier', 'customer', 'kurir'])->default('customer');
            $table->string('nohp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('token')->nullable();
            $table->string('fcm_token')->nullable();
            $table->string('profile_picture')->default('default.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
