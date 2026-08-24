<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateTransactionsCategoryId extends Migration
{
    public function up()
    {
        // Add category_id column (nullable for existing rows without a kategori).
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('jenis');
        });

        // 4. Add FK (SET NULL on delete so orphaned transactions stay intact).
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('category_id')
                  ->references('id')->on('transaction_categories')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        // 1. Restore the free-text column.
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('kategori')->nullable()->after('jenis');
        });

        // 3. Remove FK and category_id.
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
}
