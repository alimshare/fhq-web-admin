<?php

namespace App\Exports;

use App\Model\Santri;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SantriExport implements FromCollection, WithHeadings, WithMapping
{
    public const COLUMNS = [
        'nis', 'name', 'registration_number', 'gender', 'birth_place', 'birth_date', 'join_date',
        'phone', 'email', 'address', 'kelurahan', 'kecamatan', 'kota', 'propinsi',
        'educational_background', 'educational_field', 'occupation', 'job_salary',
        'father_name', 'father_job', 'mother_name', 'mother_job',
        'marital_status', 'spouse_name', 'spouse_job',
    ];

    public function collection()
    {
        return Santri::orderBy('nis')->get();
    }

    public function headings(): array
    {
        return self::COLUMNS;
    }

    public function map($santri): array
    {
        return array_map(function ($col) use ($santri) {
            return $santri->{$col};
        }, self::COLUMNS);
    }
}
