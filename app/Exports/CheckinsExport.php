<?php

namespace App\Exports;

use App\Models\Checkin;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CheckinsExport implements FromQuery, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    public function __construct(
        private ?string $yesterday,
        private ?string $today,
        private ?string $week,
        private ?string $month,
        private ?string $employee,
        private ?string $starting_date,
        private ?string $ending_date
    ){
        //
    }
    /**
    * @return \Illuminate\Support\Collection
    */

    public function query(){
        return Checkin::filter([
            'yesterday' => $this->yesterday,
            'today' => $this->today,
            'week' => $this->week,
            'month' => $this->month,
            'employee' => $this->employee,
            'starting_date' => $this->starting_date,
            'ending_date' => $this->ending_date
        ]);
    }

    public function map($checkin): array{
        return [
            $checkin->user->name,
            $checkin->user->email,
            Carbon::parse($checkin->checkin_date)->format('d-y-m'),
            Carbon::parse($checkin->checkin_time)->format('H:i:s'),
        ];
    }

    public function headings():array{
        return [
            'Name',
            'Email',
            'Checkin Date',
            'Checkin Time'
        ];
    }

    public function styles(Worksheet $sheet){
        return [
            1 => ['font' => [ 'bold' => true]],
        ];
    }
}
