<?php

namespace App\Imports;

use App\Model\Santri;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Import santri; existing rows are matched by NIS (updated), otherwise created.
 */
class SantriImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private const TEXT_COLUMNS = [
        'registration_number', 'birth_place', 'phone', 'email', 'address',
        'kelurahan', 'kecamatan', 'kota', 'propinsi',
        'educational_background', 'educational_field', 'occupation', 'job_salary',
        'father_name', 'father_job', 'mother_name', 'mother_job', 'spouse_name', 'spouse_job',
    ];

    public $created = 0;
    public $updated = 0;
    public $errors  = [];

    public function collection($rows)
    {
        foreach ($rows as $i => $row) {
            $line = $i + 2; // heading row is line 1
            $nis  = trim((string) ($row['nis'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));

            if ($nis === '' || $name === '') {
                $this->errors[] = "Baris $line: nis dan name wajib diisi";
                continue;
            }

            $gender = strtoupper(trim((string) ($row['gender'] ?? '')));
            if (in_array($gender, ['IKHWAN', 'L', 'LAKI-LAKI'])) {
                $gender = 'MALE';
            } elseif (in_array($gender, ['AKHWAT', 'P', 'PEREMPUAN'])) {
                $gender = 'FEMALE';
            }
            if (!in_array($gender, ['MALE', 'FEMALE'])) {
                $this->errors[] = "Baris $line: gender harus MALE/FEMALE (atau IKHWAN/AKHWAT)";
                continue;
            }

            $values = [];
            foreach (['birth_date', 'join_date'] as $col) {
                $values[$col] = null;
                if (!empty($row[$col])) {
                    try {
                        $date = is_numeric($row[$col])
                            ? Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[$col]))
                            : Carbon::parse($row[$col]);
                        $values[$col] = $date->format('Y-m-d');
                    } catch (\Exception $e) {
                        $this->errors[] = "Baris $line: format $col tidak valid";
                        continue 2;
                    }
                }
            }

            $marital = $row['marital_status'] ?? null;
            if ($marital !== null && $marital !== '' && !is_numeric($marital)) {
                $this->errors[] = "Baris $line: marital_status harus angka";
                continue;
            }

            $santri = Santri::where('nis', $nis)->first();
            $isNew  = is_null($santri);
            if ($isNew) {
                $santri = new Santri;
                $santri->nis = $nis;
            }

            $santri->name   = $name;
            $santri->gender = $gender;
            foreach ($values as $col => $val) {
                if ($val !== null || $isNew) {
                    $santri->{$col} = $val;
                }
            }
            if ($marital !== null && $marital !== '') {
                $santri->marital_status = (int) $marital;
            }
            foreach (self::TEXT_COLUMNS as $col) {
                // blank cell keeps the existing value on update
                if (isset($row[$col]) && trim((string) $row[$col]) !== '') {
                    $santri->{$col} = trim((string) $row[$col]);
                } elseif ($isNew) {
                    $santri->{$col} = null;
                }
            }
            $santri->save();

            $isNew ? $this->created++ : $this->updated++;
        }
    }
}
