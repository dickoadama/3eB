<?php

namespace App\Exports;

use App\Models\Activity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActivitiesExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Activity::with('responsibleMember')->get()->map(function ($activity) {
            return [
                'id' => $activity->id,
                'name' => $activity->name,
                'description' => $activity->description,
                'responsible_member' => $activity->responsibleMember->first_name . ' ' . $activity->responsibleMember->last_name,
                'start_date' => $activity->start_date,
                'end_date' => $activity->end_date,
                'status' => $this->formatStatus($activity->status)
            ];
        });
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
            'Responsable',
            'Date de début',
            'Date de fin',
            'Statut'
        ];
    }
    
    /**
     * Format status for display
     */
    private function formatStatus($status)
    {
        switch ($status) {
            case 'planned':
                return 'Planifiée';
            case 'in_progress':
                return 'En cours';
            case 'completed':
                return 'Terminée';
            case 'cancelled':
                return 'Annulée';
            default:
                return $status;
        }
    }
}