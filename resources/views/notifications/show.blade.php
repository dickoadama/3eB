@extends('layouts.app')

@section('title', 'Détails de la notification')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Notification #{{ $notification->id }}</h1>
                <div>
                    @if(!$notification->is_read)
                    <a href="{{ route('notifications.markAsRead', $notification) }}" class="btn btn-success me-2">
                        <i class="fas fa-check me-2"></i>Marquer comme lu
                    </a>
                    @endif
                    <a href="{{ route('notifications.edit', $notification) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Détails de la notification</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Membre :</th>
                                    <td>
                                        <a href="{{ route('members.show', $notification->member) }}">
                                            {{ $notification->member->first_name }} {{ $notification->member->last_name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Type :</th>
                                    <td>{{ $notification->type }}</td>
                                </tr>
                                <tr>
                                    <th>Date de création :</th>
                                    <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        @if($notification->is_read)
                                            <span class="badge bg-success">Lu</span>
                                            <div class="mt-2">
                                                <small class="text-muted">Lu le : {{ $notification->read_at->format('d/m/Y H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="badge bg-warning">Non lu</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>&nbsp;</th>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <th>&nbsp;</th>
                                    <td>&nbsp;</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Message :</strong></label>
                        <div class="p-3 bg-light rounded">
                            {{ $notification->message }}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Autres notifications du membre</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Type</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($notification->member->notifications as $memberNotification)
                                <tr class="{{ $memberNotification->id == $notification->id ? 'table-primary' : (!$memberNotification->is_read ? 'table-warning' : '') }}">
                                    <td>{{ $memberNotification->type }}</td>
                                    <td>{{ Str::limit($memberNotification->message, 50) }}</td>
                                    <td>{{ $memberNotification->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($memberNotification->is_read)
                                            <span class="badge bg-success">Lu</span>
                                        @else
                                            <span class="badge bg-warning">Non lu</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucune autre notification pour ce membre</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('notifications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection