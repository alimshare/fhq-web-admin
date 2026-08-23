<?php

use App\Model\TransactionKategori;
use Illuminate\Database\Seeder;

class TransactionKategoriSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['jenis' => 'masuk',  'nama' => 'Infaq',              'urutan' => 1],
            ['jenis' => 'masuk',  'nama' => 'SPP',                'urutan' => 2],
            ['jenis' => 'masuk',  'nama' => 'Donasi',             'urutan' => 3],
            ['jenis' => 'masuk',  'nama' => 'Pendaftaran',        'urutan' => 4],
            ['jenis' => 'masuk',  'nama' => 'Hibah',              'urutan' => 5],
            ['jenis' => 'masuk',  'nama' => 'Lain-lain',          'urutan' => 99],

            ['jenis' => 'keluar', 'nama' => 'Operasional',        'urutan' => 1],
            ['jenis' => 'keluar', 'nama' => 'Gaji Pengajar',      'urutan' => 2],
            ['jenis' => 'keluar', 'nama' => 'ATK',                'urutan' => 3],
            ['jenis' => 'keluar', 'nama' => 'Konsumsi',           'urutan' => 4],
            ['jenis' => 'keluar', 'nama' => 'Sarana & Prasarana', 'urutan' => 5],
            ['jenis' => 'keluar', 'nama' => 'Kegiatan',           'urutan' => 6],
            ['jenis' => 'keluar', 'nama' => 'Lain-lain',          'urutan' => 99],
        ];

        foreach ($data as $row) {
            TransactionKategori::firstOrCreate(
                ['nama' => $row['nama'], 'jenis' => $row['jenis']],
                ['urutan' => $row['urutan']]
            );
        }
    }
}
