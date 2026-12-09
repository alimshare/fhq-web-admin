<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddIsTakhassusToProgram extends Migration
{
    public function up()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->boolean('is_takhassus')->default(false)->comment('Penilaian ala Takhassus (teori->praktek, praktek->tahfizh)');
        });

        // Pertahankan perilaku lama: program bernama TAKHASSUS + ID dari env TAKHOSSUS_IDS
        $ids = array_filter(array_map('trim', explode(',', (string) env('TAKHOSSUS_IDS', ''))));
        DB::table('program')
            ->where(function ($q) use ($ids) {
                $q->where('name', 'TAKHASSUS');
                if ($ids) {
                    $q->orWhereIn('id', $ids);
                }
            })
            ->update(['is_takhassus' => true]);
    }

    public function down()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->dropColumn('is_takhassus');
        });
    }
}
