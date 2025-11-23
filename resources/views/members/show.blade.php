@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Détails du membre</h1>
                <div>
                    <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <img src="{{ $member->photo_url }}" alt="Photo de {{ $member->first_name }} {{ $member->last_name }}" class="rounded-circle img-fluid" style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #dee2e6;">
                            <h4 class="mt-3">{{ $member->first_name }} {{ $member->last_name }}</h4>
                            <p class="text-muted">
                                @if($member->is_active)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th>Prénom :</th>
                                            <td>{{ $member->first_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nom :</th>
                                            <td>{{ $member->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email :</th>
                                            <td>{{ $member->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Téléphone :</th>
                                            <td>{{ $member->phone ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date de naissance :</th>
                                            <td>{{ $member->birth_date ? $member->birth_date->format('d/m/Y') : 'Non renseignée' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th>Adresse :</th>
                                            <td>{{ $member->address ?? 'Non renseignée' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Ville :</th>
                                            <td>{{ $member->city ?? 'Non renseignée' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Code postal :</th>
                                            <td>{{ $member->postal_code ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date d'adhésion :</th>
                                            <td>{{ $member->membership_date->format('d/m/Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Cotisations</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">Nombre de cotisations : {{ $member->contributions->count() }}</p>
                            <a href="{{ route('contributions.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i>Ajouter une cotisation
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Activités</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">Responsable de {{ $member->activities->count() }} activité(s)</p>
                            <a href="{{ route('activities.create') }}" class="btn btn-sm btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i>Ajouter une activité
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('members.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection