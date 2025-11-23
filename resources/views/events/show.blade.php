@extends('layouts.app')

@section('title', $event->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>{{ $event->name }}</h1>
                <div>
                    <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Détails de l'événement</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Description :</th>
                                    <td>{{ $event->description ?? 'Aucune description' }}</td>
                                </tr>
                                <tr>
                                    <th>Date de début :</th>
                                    <td>{{ $event->start_date->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Date de fin :</th>
                                    <td>{{ $event->end_date->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Lieu :</th>
                                    <td>{{ $event->location }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Prix :</th>
                                    <td>{{ $event->price > 0 ? $event->price . ' €' : 'Gratuit' }}</td>
                                </tr>
                                <tr>
                                    <th>Participants max :</th>
                                    <td>{{ $event->max_participants ?? 'Illimité' }}</td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        @if($event->is_active)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-secondary">Inactif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Créé le :</th>
                                    <td>{{ $event->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Participants</h5>
                    <span class="badge bg-light text-dark">0 participants</span>
                </div>
                <div class="card-body">
                    <p class="mb-0">Aucun participant inscrit pour le moment.</p>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection