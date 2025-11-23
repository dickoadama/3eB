@extends('layouts.app')

@section('title', 'Détails de la cotisation')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Cotisation #{{ $contribution->id }}</h1>
                <div>
                    <a href="{{ route('contributions.edit', $contribution) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <form action="{{ route('contributions.destroy', $contribution) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette cotisation ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Détails de la cotisation</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Membre :</th>
                                    <td>
                                        <a href="{{ route('members.show', $contribution->member) }}">
                                            {{ $contribution->member->first_name }} {{ $contribution->member->last_name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Montant :</th>
                                    <td>{{ number_format($contribution->amount, 2, ',', ' ') }} €</td>
                                </tr>
                                <tr>
                                    <th>Date de paiement :</th>
                                    <td>{{ $contribution->payment_date->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Mode de paiement :</th>
                                    <td>{{ $contribution->payment_method }}</td>
                                </tr>
                                <tr>
                                    <th>Description :</th>
                                    <td>{{ $contribution->description ?? 'Aucune description' }}</td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        @if($contribution->is_paid)
                                            <span class="badge bg-success">Payé</span>
                                        @else
                                            <span class="badge bg-warning">En attente</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Historique des cotisations du membre</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Mode de paiement</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contribution->member->contributions as $memberContribution)
                                <tr class="{{ $memberContribution->id == $contribution->id ? 'table-primary' : '' }}">
                                    <td>{{ $memberContribution->payment_date->format('d/m/Y') }}</td>
                                    <td>{{ number_format($memberContribution->amount, 2, ',', ' ') }} €</td>
                                    <td>{{ $memberContribution->payment_method }}</td>
                                    <td>
                                        @if($memberContribution->is_paid)
                                            <span class="badge bg-success">Payé</span>
                                        @else
                                            <span class="badge bg-warning">En attente</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucune autre cotisation pour ce membre</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('contributions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection