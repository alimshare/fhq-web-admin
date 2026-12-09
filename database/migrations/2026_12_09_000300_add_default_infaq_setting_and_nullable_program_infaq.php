<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDefaultInfaqSettingAndNullableProgramInfaq extends Migration
{
    public function up()
    {
        // program.infaq: NULL = pakai infaq default dari Settings, nilai lain = override per program
        DB::statement('ALTER TABLE `program` MODIFY `infaq` DOUBLE NULL DEFAULT NULL');
        DB::table('program')->where('infaq', 0)->update(['infaq' => null]);

        if (!DB::table('settings')->where('key', 'default_infaq')->exists()) {
            DB::table('settings')->insert([
                'key' => 'default_infaq',
                'value' => '0',
                'type' => 'int',
                'group' => 'keuangan',
                'description' => 'Infaq default per peserta untuk semua program (dapat di-override per program).',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        DB::table('settings')->where('key', 'default_infaq')->delete();
        DB::table('program')->whereNull('infaq')->update(['infaq' => 0]);
        DB::statement('ALTER TABLE `program` MODIFY `infaq` DOUBLE NOT NULL DEFAULT 0');
    }
}
