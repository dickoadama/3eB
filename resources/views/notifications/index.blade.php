@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Gestion des Notifications</h1>
                <a href="{{ route('notifications.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i>Ajouter une notification
                </a>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des Notifications</h5>
                    <a href="{{ route('notifications.markAllAsRead') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-check-double me-1"></i>Tout marquer comme lu
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Membre</th>
                                    <th>Type</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($notifications as $notification)
                                <tr class="{{ !$notification->is_read ? 'table-warning' : '' }}">
                                    <td>{{ $notification->member->first_name }} {{ $notification->member->last_name }}</td>
                                    <td>{{ $notification->type }}</td>
                                    <td>{{ Str::limit($notification->message, 50) }}</td>
                                    <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($notification->is_read)
                                            <span class="badge bg-success">Lu</span>
                                        @else
                                            <span class="badge bg-warning">Non lu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(!$notification->is_read)
                                            <a href="{{ route('notifications.markAsRead', $notification) }}" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            @endif
                                            <a href="{{ route('notifications.show', $notification) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('notifications.edit', $notification) }}" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucune notification trouvée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection