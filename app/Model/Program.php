<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
*	@author : Abdullah 'Alim (alimm.abdullah@gmail.com)
*	@since 	: Feb 2019
*/
class Program extends Model
{
	use SoftDeletes;

    protected 	$table 		= "program";
       
    protected $casts = ['is_takhassus' => 'boolean'];

    /** Infaq efektif: override program jika diisi, jika tidak pakai default dari Settings. */
    public function effectiveInfaq($default = null)
    {
        if ($this->infaq !== null) {
            return (float) $this->infaq;
        }

        return (float) ($default ?? \App\Setting::get('default_infaq', 0));
    }

    /**
     * Apakah program memakai penilaian ala Takhassus.
     * Memakai flag is_takhassus; env TAKHOSSUS_IDS dan nama "TAKHASSUS" tetap jadi fallback.
     */
    public static function isTakhassus($programId, $programName = null)
    {
        static $flagged = null;
        if ($flagged === null) {
            try {
                $flagged = static::where('is_takhassus', true)->pluck('id')->map(function ($id) { return (string) $id; })->all();
            } catch (\Throwable $e) {
                $flagged = []; // kolom belum dimigrasi: andalkan env/nama
            }
        }

        $envIds = array_filter(array_map('trim', explode(',', (string) env('TAKHOSSUS_IDS', ''))));

        return in_array((string) $programId, $flagged, true)
            || in_array((string) $programId, $envIds, true)
            || $programName === 'TAKHASSUS';
    }

    public static function getByReference($referenceId) {
    	return Program::where('reference', '=', $referenceId)->first();
    }
}
