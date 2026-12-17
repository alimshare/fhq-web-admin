<?php

use App\Support\StructuredNotes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddStructuredNotesSettings extends Migration
{
    public function up()
    {
        $settings = [
            [
                'key' => StructuredNotes::SETTING_ENABLED,
                'value' => '0',
                'type' => 'bool',
                'description' => 'Aktifkan catatan terstruktur (Catatan Perkembangan Santri) di detail halaqoh & halaman tambahan rapor. Nonaktifkan untuk kembali ke catatan teks biasa.',
            ],
            [
                'key' => StructuredNotes::SETTING_TEMPLATE,
                'value' => json_encode(StructuredNotes::DEFAULT_TEMPLATE, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'type' => 'json',
                'description' => 'Template JSON catatan terstruktur. Bagian dengan "childs" = daftar poin, dengan "content" = paragraf. '
                    .'Placeholder rapor per bagian {id}: ${id_label}, blok ${id} ... ${/id} berisi ${id_item} (daftar) atau ${id_paragraph} (paragraf).',
            ],
        ];

        foreach ($settings as $setting) {
            if (DB::table('settings')->where('key', $setting['key'])->exists()) {
                continue;
            }
            DB::table('settings')->insert($setting + [
                'group' => 'raport',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        DB::table('settings')->whereIn('key', [
            StructuredNotes::SETTING_ENABLED,
            StructuredNotes::SETTING_TEMPLATE,
        ])->delete();
    }
}
