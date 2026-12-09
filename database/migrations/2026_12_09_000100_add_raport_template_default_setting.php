<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddRaportTemplateDefaultSetting extends Migration
{
    public function up()
    {
        if (!DB::table('settings')->where('key', 'raport_template_default')->exists()) {
            DB::table('settings')->insert([
                'key' => 'raport_template_default',
                'value' => null,
                'type' => 'file',
                'group' => 'raport',
                'description' => 'Template rapot (.docx) default untuk semua program. Kosongkan untuk memakai template bawaan.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        DB::table('settings')->where('key', 'raport_template_default')->delete();
    }
}
