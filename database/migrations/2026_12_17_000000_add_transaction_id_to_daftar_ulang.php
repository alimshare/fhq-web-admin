<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransactionIdToDaftarUlang extends Migration
{
    public function up()
    {
        Schema::table('daftar_ulang', function (Blueprint $table) {
            $table->unsignedBigInteger('transaction_id')->nullable()->after('verified_at');
        });
    }

    public function down()
    {
        Schema::table('daftar_ulang', function (Blueprint $table) {
            $table->dropColumn('transaction_id');
        });
    }
}
