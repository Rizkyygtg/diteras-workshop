<?php

namespace App\Exports;

use App\Models\Spending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SpendingExport implements FromCollection, WithHeadings
{

    protected $from, $to;


    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Spending::whereDate('date', '>=', $this->from)
            ->whereDate('date', '<=', $this->to)
            ->select('total', 'date', 'description')
            ->get();

    }

    public function headings(): array
    {
        return [
            'Total',
            'Date',
            'Description'
        ];
    }
}
