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
     * type: int (nominal rupiah) | bool (1/0) | text (satu baris, tanpa HTML) | html (teks, boleh berisi tag HTML seperti <b>)
     */
    public static function definitions()
    {
        return [
            'du_open' => ['Pendaftaran Daftar Ulang Dibuka', 'bool', 1],
            'du_closed_title' => ['Judul Saat Daftar Ulang Ditutup', 'text', 'Daftar Ulang Ditutup Sementara'],
            'du_closed_message' => ['Pesan Saat Daftar Ulang Ditutup', 'html',
                'Pendaftaran Daftar Ulang saat ini <b>sedang ditutup</b>. Silahkan hubungi admin untuk informasi lebih lanjut.'],
            'du_infaq_dewasa' => ['Daftar Ulang Tahsin / Tahfizh Dewasa', 'int', 850000],
            'du_infaq_anak' => ['Daftar Ulang Tahsin / Tahfizh Anak', 'int', 500000],
            'du_infaq_bahasa_arab' => ['Daftar Ulang Bahasa Arab', 'int', 500000],
            'du_infaq_minimal' => ['Minimal Daftar Ulang', 'int', 100039],
            'du_notifikasi_1' => ['Notifikasi Utama #1', 'html',
                'Bagi kelas Tahsin / Tahfizh Dewasa jika melunasi infaq pendidikan sebelum tanggal <b>01 Januari 2027</b>, mendapat potongan <b>Rp. 150.000</b>, sehingga cukup melunasi <b>Rp. 700.000</b>'],
            'du_notifikasi_2' => ['Notifikasi Utama #2', 'html',
                'Bagi kelas Anak mendapat potongan Rp. 50.000, jika orang tua menjadi santri dewasa, sehingga cukup melunasi Rp. 450.000'],
            'du_promo_dewasa' => ['Promo DU Dewasa', 'html',
                'Potongan Rp. 150.000,- bagi kelas Tahsin / Tahfizh Dewasa jika melunasi infaq pendidikan sebelum tanggal 01 Januari 2027'],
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
            $values[$key] = in_array($type, ['int', 'bool'], true) ? (int) $value : (string) $value;
        }

        return $values;
    }

    public static function save(array $input)
    {
        foreach (static::definitions() as $key => [$label, $type, $default]) {
            $value = $input[$key] ?? '';
            Setting::set(
                $key,
                $type === 'bool' ? (int) !empty($value) : ($type === 'int' ? (int) $value : trim((string) $value)),
                in_array($type, ['html', 'text'], true) ? 'string' : 'int',
                static::GROUP,
                $label
            );
        }
    }

    public static function isOpen()
    {
        return (int) \App\Setting::get('du_open', 1) === 1;
    }

    public static function setOpen($open)
    {
        $defs = static::definitions();
        \App\Setting::set('du_open', $open ? 1 : 0, 'int', static::GROUP, $defs['du_open'][0]);
    }

    public static function rupiah($value)
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
