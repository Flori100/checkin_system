<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsersExport implements FromQuery, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{

    public function query(){
        return User::notCheckedForToday();
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function map($user): array
    {
        return [
            $user->name,
            $user->email,
            $user->last_login ?? '-'
        ];
    }

    public function headings(): array{
        return [
            'Employee',
            'Email',
            'Last login',
        ];
    }

    public function styles(Worksheet $sheet){
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

}
