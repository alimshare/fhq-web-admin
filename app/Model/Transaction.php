<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
*	Kas masuk & keluar (Finance and Accounting)
*	@author : Abdullah 'Alim (alimm.abdullah@gmail.com)
*/
class Transaction extends Model
{
    use SoftDeletes;

    protected $table = "transactions";

    protected $fillable = [
        'tanggal',
        'jenis',
        'kategori',
        'jumlah',
        'keterangan',
        'attachment',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'decimal:2',
    ];

    const JENIS_MASUK  = 'masuk';
    const JENIS_KELUAR = 'keluar';

    /**
     * Kategori bawaan per jenis transaksi. Dipakai untuk mengisi dropdown
     * kategori agar penamaan konsisten (tidak lagi free text murni).
     */
    const KATEGORI_BAWAAN = [
        self::JENIS_MASUK => [
            'Infaq', 'SPP', 'Donasi', 'Pendaftaran', 'Hibah', 'Lain-lain',
        ],
        self::JENIS_KELUAR => [
            'Operasional', 'Gaji Pengajar', 'ATK', 'Konsumsi',
            'Sarana & Prasarana', 'Kegiatan', 'Lain-lain',
        ],
    ];

    public function isMasuk()
    {
        return $this->jenis === self::JENIS_MASUK;
    }

    /**
     * Gabungan kategori bawaan + kategori yang sudah pernah dipakai di database,
     * dikelompokkan per jenis: ['masuk' => [...], 'keluar' => [...]].
     */
    public static function kategoriOptions()
    {
        $options = self::KATEGORI_BAWAAN;

        $terpakai = self::query()
            ->select('jenis', 'kategori')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->get();

        foreach ($terpakai as $row) {
            if (!isset($options[$row->jenis])) {
                continue;
            }
            if (!in_array($row->kategori, $options[$row->jenis], true)) {
                $options[$row->jenis][] = $row->kategori;
            }
        }

        foreach ($options as $jenis => $daftar) {
            sort($daftar, SORT_NATURAL | SORT_FLAG_CASE);
            $options[$jenis] = $daftar;
        }

        return $options;
    }

    /**
     * URL publik untuk file lampiran (jika ada).
     */
    public function getAttachmentUrlAttribute()
    {
        return $this->attachment ? asset('storage/' . $this->attachment) : null;
    }

    public function scopeMasuk($query)
    {
        return $query->where('jenis', self::JENIS_MASUK);
    }

    public function scopeKeluar($query)
    {
        return $query->where('jenis', self::JENIS_KELUAR);
    }
}
