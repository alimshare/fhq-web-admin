<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GeneralExport implements FromCollection, WithHeadings
{

    private $data;
    private $heading;

    public function __construct($data, array $heading = [])
    {
        $this->data = $data;
        $this->heading = $heading;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings() : array {
        return $this->heading;
    }

}
