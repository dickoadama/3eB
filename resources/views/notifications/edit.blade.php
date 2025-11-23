@extends('layouts.app')

@section('title', 'Modifier une notification')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Modifier la notification</h5>
                    <a href="{{ route('notifications.show', $notification) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-eye me-1"></i>Voir
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('notifications.update', $notification) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="member_id" class="form-label">Membre *</label>
                            <select class="form-select @error('member_id') is-invalid @enderror" 
                                    id="member_id" name="member_id" required>
                                <option value="">Sélectionner un membre</option>
                                @foreach(App\Models\Member::orderBy('last_name')->orderBy('first_name')->get() as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id', $notification->member_id) == $member->id ? 'selected' : '' }}>
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type *</label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Sélectionner un type</option>
                                <option value="événement" {{ old('type', $notification->type) == 'événement' ? 'selected' : '' }}>Événement</option>
                                <option value="cotisation" {{ old('type', $notification->type) == 'cotisation' ? 'selected' : '' }}>Cotisation</option>
                                <option value="activité" {{ old('type', $notification->type) == 'activité' ? 'selected' : '' }}>Activité</option>
                                <option value="rappel" {{ old('type', $notification->type) == 'rappel' ? 'selected' : '' }}>Rappel</option>
                                <option value="information" {{ old('type', $notification->type) == 'information' ? 'selected' : '' }}>Information</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="4" required>{{ old('message', $notification->message) }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_read" name="is_read" value="1" 
                                   {{ old('is_read', $notification->is_read) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_read">Notification lue</label>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('notifications.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection