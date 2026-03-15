<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCatatanToDetailTransactionTable extends Migration
{
    public function up()
    {
        Schema::table('detail_transaction', function (Blueprint $table) {
            $table->string('catatan')->nullable()->after('sub_total');
        });
    }

    public function down()
    {
        Schema::table('detail_transaction', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
}