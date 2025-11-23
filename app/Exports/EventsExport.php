<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EventsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Event::select('id', 'name', 'description', 'start_date', 'end_date', 'location', 'price', 'is_active')->get();
    }
    
    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nom',
            'Description',
            'Date de début',
            'Date de fin',
            'Lieu',
            'Prix',
            'Actif'
        ];
    }
}