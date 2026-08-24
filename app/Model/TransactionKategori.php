<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionKategori extends Model
{
    use SoftDeletes;

    protected $table = 'transaction_cagtegories';

    protected $fillable = ['nama', 'jenis', 'urutan'];

    const JENIS_MASUK  = 'masuk';
    const JENIS_KELUAR = 'keluar';

    /**
     * Mengembalikan kategori dikelompokkan per jenis: ['masuk' => [...], 'keluar' => [...]]
     */
    public static function optionsByJenis(): array
    {
        $grouped = self::orderBy('urutan')->orderBy('nama')
            ->get()
            ->groupBy('jenis');

        return [
            self::JENIS_MASUK  => $grouped->get(self::JENIS_MASUK,  collect())->pluck('nama')->all(),
            self::JENIS_KELUAR => $grouped->get(self::JENIS_KELUAR, collect())->pluck('nama')->all(),
        ];
    }
}
