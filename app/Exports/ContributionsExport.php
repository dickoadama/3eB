<?php

namespace App\Exports;

use App\Models\Contribution;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContributionsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Contribution::with('member')->get()->map(function ($contribution) {
            return [
                'id' => $contribution->id,
                'member' => $contribution->member->first_name . ' ' . $contribution->member->last_name,
                'amount' => $contribution->amount,
                'payment_date' => $contribution->payment_date,
                'payment_method' => $contribution->payment_method,
                'description' => $contribution->description,
                'is_paid' => $contribution->is_paid ? 'Oui' : 'Non'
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
            'Membre',
            'Montant',
            'Date de paiement',
            'Mode de paiement',
            'Description',
            'Payé'
        ];
    }
}