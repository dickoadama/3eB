@extends('layouts.app')

@section('title', $activity->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>{{ $activity->name }}</h1>
                <div>
                    <a href="{{ route('activities.edit', $activity) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Détails de l'activité</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Description :</th>
                                    <td>{{ $activity->description ?? 'Aucune description' }}</td>
                                </tr>
                                <tr>
                                    <th>Responsable :</th>
                                    <td>
                                        <a href="{{ route('members.show', $activity->responsibleMember) }}">
                                            {{ $activity->responsibleMember->first_name }} {{ $activity->responsibleMember->last_name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Date de début :</th>
                                    <td>{{ $activity->start_date->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Date de fin :</th>
                                    <td>{{ $activity->end_date ? $activity->end_date->format('d/m/Y') : 'Non définie' }}</td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        @switch($activity->status)
                                            @case('planned')
                                                <span class="badge bg-info">Planifiée</span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge bg-warning">En cours</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Terminée</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <th>Créée le :</th>
                                    <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Autres activités du responsable</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom</th>
                                    <th>Date de début</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activity->responsibleMember->activities as $memberActivity)
                                <tr class="{{ $memberActivity->id == $activity->id ? 'table-primary' : '' }}">
                                    <td>{{ $memberActivity->name }}</td>
                                    <td>{{ $memberActivity->start_date->format('d/m/Y') }}</td>
                                    <td>
                                        @switch($memberActivity->status)
                                            @case('planned')
                                                <span class="badge bg-info">Planifiée</span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge bg-warning">En cours</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Terminée</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">Aucune autre activité pour ce membre</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('activities.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection