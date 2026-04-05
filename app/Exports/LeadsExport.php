<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LeadsExport implements FromCollection, WithHeadings
{
    protected $leads;

    public function __construct($leads)
    {
        $this->leads = $leads;
    }

    public function collection()
    {
        // Transform each lead into an array row
        return $this->leads->map(function ($lead) {
            return [
                $lead->name,
                $lead->email,
                $lead->address,
                 "'" . $lead->phone_number, 
                ucfirst($lead->type),
                optional($lead->status)->name ?? '-',
                optional($lead->asignTo)->name ?? '-',
                $lead->created_at->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Address',
            'Phone',
            'Type',
            'Status',
            'Assigned To',
            'Created At',
        ];
    }
}
