<?php

namespace Database\Seeders;

use App\Setting;
use App\Support\DaftarUlangSetting;
use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Hanya setting yang benar-benar dibaca oleh kode:
        //   app_logo                -> layouts/materialized/header.blade.php
        //   default_infaq           -> ProgramController, Model\Program::effectiveInfaq()
        //   raport_template_default -> HalaqohController (cetak rapot), ProgramController
        $settings = [
            [
                'key' => 'app_logo',
                'value' => null,
                'type' => 'image',
                'group' => 'appearance',
                'description' => 'Logo aplikasi di header. Kosongkan untuk memakai logo bawaan.'
            ],
            [
                'key' => 'default_infaq',
                'value' => '0',
                'type' => 'int',
                'group' => 'keuangan',
                'description' => 'Infaq default per peserta untuk semua program (dapat di-override per program).'
            ],
            [
                'key' => 'raport_template_default',
                'value' => null,
                'type' => 'file',
                'group' => 'raport',
                'description' => 'Template rapot (.docx) default untuk semua program. Kosongkan untuk memakai template bawaan.'
            ],
        ];

        // Pengaturan Daftar Ulang (form DU publik) -> App\Support\DaftarUlangSetting
        foreach (DaftarUlangSetting::definitions() as $key => [$label, $type, $default]) {
            $settings[] = [
                'key' => $key,
                'value' => (string) $default,
                'type' => $type === 'int' ? 'int' : 'string',
                'group' => DaftarUlangSetting::GROUP,
                'description' => $label,
            ];
        }

        // firstOrCreate: aman dijalankan ulang dan tidak menimpa nilai yang sudah diubah admin
        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
