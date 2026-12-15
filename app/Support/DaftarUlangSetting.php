<?php

namespace App\Support;

use App\Setting;

/**
 * Pengaturan Daftar Ulang (tabel settings, group "daftar-ulang").
 * Satu sumber definisi untuk halaman pengaturan admin dan form DU publik.
 */
class DaftarUlangSetting
{
    const GROUP = 'daftar-ulang';

    /**
     * key => [label, type, default]
     * type: int (nominal rupiah) | html (teks, boleh berisi tag HTML seperti <b>)
     */
    public static function definitions()
    {
        return [
            'du_infaq_dewasa' => ['Daftar Ulang Tahsin / Tahfizh Dewasa', 'int', 850000],
            'du_infaq_anak' => ['Daftar Ulang Tahsin / Tahfizh Anak', 'int', 500000],
            'du_infaq_bahasa_arab' => ['Daftar Ulang Bahasa Arab', 'int', 500000],
            'du_infaq_minimal' => ['Minimal Daftar Ulang', 'int', 100039],
            'du_notifikasi_1' => ['Notifikasi Utama #1', 'html',
                'Bagi kelas Tahsin / Tahfizh Dewasa jika melunasi infaq pendidikan sebelum tanggal <b>01 Januari 2026</b>, mendapat potongan <b>Rp. 150.000</b>, sehingga cukup melunasi <b>Rp. 700.000</b>'],
            'du_notifikasi_2' => ['Notifikasi Utama #2', 'html',
                'Bagi kelas Anak mendapat potongan Rp. 50.000, jika orang tua menjadi santri dewasa, sehingga cukup melunasi Rp. 450.000'],
            'du_promo_dewasa' => ['Promo DU Dewasa', 'html',
                'Potongan Rp. 150.000,- bagi kelas Tahsin / Tahfizh Dewasa jika melunasi infaq pendidikan sebelum tanggal 01 Januari 2026'],
            'du_promo_anak' => ['Promo DU Anak', 'html',
                'Potongan Rp. 50.000,- bagi Santri Anak jika orang tua menjadi santri dewasa'],
        ];
    }

    /**
     * Semua nilai (key => value), memakai default jika belum tersimpan.
     */
    public static function values()
    {
        $stored = Setting::whereIn('key', array_keys(static::definitions()))->pluck('value', 'key');

        $values = [];
        foreach (static::definitions() as $key => [$label, $type, $default]) {
            $value = $stored->has($key) ? $stored[$key] : $default;
            $values[$key] = $type === 'int' ? (int) $value : (string) $value;
        }

        return $values;
    }

    public static function save(array $input)
    {
        foreach (static::definitions() as $key => [$label, $type, $default]) {
            $value = $input[$key] ?? '';
            Setting::set(
                $key,
                $type === 'int' ? (int) $value : trim((string) $value),
                $type === 'int' ? 'int' : 'string',
                static::GROUP,
                $label
            );
        }
    }

    public static function rupiah($value)
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
