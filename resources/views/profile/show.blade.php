@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Photo de l'utilisateur en tête -->
            <div class="text-center mb-4">
                <img src="{{ $user['avatar'] }}" alt="Photo de profil" class="profile-avatar">
                <h2 class="mt-3">{{ $user['name'] }}</h2>
                <p class="text-muted">{{ $user['role'] }}</p>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mon Profil</h5>
                    <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Email :</th>
                                    <td>{{ $user['email'] }}</td>
                                </tr>
                                <tr>
                                    <th>Membre depuis :</th>
                                    <td>{{ \Carbon\Carbon::parse($user['member_since'])->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Dernière connexion :</th>
                                    <td>{{ \Carbon\Carbon::parse($user['last_login'])->format('d/m/Y H:i') }}</td>
                                </tr>
                                <!-- Paramètre Aides Theme -->
                                <tr>
                                    <th>Aides Theme :</th>
                                    <td>
                                        @if($user['theme_help'] == 'active')
                                            <span class="badge bg-success">Activé</span>
                                        @else
                                            <span class="badge bg-secondary">Désactivé</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Activité récente</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>Connexion à l'application</span>
                                <small class="text-muted">Aujourd'hui à 10:30</small>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>Mise à jour d'un membre</span>
                                <small class="text-muted">Hier à 16:45</small>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>Ajout d'un événement</span>
                                <small class="text-muted">05/11/2025</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mettre à jour l'avatar dans la navigation après le chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        updateNavAvatar();
    });
    
    // Fonction pour mettre à jour l'avatar dans la navigation
    function updateNavAvatar() {
        const navAvatar = document.getElementById('nav-avatar');
        if (navAvatar) {
            // Utiliser l'avatar de l'utilisateur actuel
            const userAvatar = "{{ $user['avatar'] }}";
            navAvatar.src = userAvatar;
        }
    }
</script>
@endsection