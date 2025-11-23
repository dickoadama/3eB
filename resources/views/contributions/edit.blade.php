@extends('layouts.app')

@section('title', 'Modifier une cotisation')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Modifier la cotisation</h5>
                    <a href="{{ route('contributions.show', $contribution) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-eye me-1"></i>Voir
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('contributions.update', $contribution) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="member_id" class="form-label">Membre *</label>
                            <select class="form-select @error('member_id') is-invalid @enderror" 
                                    id="member_id" name="member_id" required>
                                <option value="">Sélectionner un membre</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id', $contribution->member_id) == $member->id ? 'selected' : '' }}>
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Montant (€) *</label>
                            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" name="amount" value="{{ old('amount', $contribution->amount) }}" min="0.01" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_date" class="form-label">Date de paiement *</label>
                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                   id="payment_date" name="payment_date" value="{{ old('payment_date', $contribution->payment_date->format('Y-m-d')) }}" required>
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Mode de paiement *</label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner un mode de paiement</option>
                                <option value="Espèces" {{ old('payment_method', $contribution->payment_method) == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                                <option value="Chèque" {{ old('payment_method', $contribution->payment_method) == 'Chèque' ? 'selected' : '' }}>Chèque</option>
                                <option value="Virement" {{ old('payment_method', $contribution->payment_method) == 'Virement' ? 'selected' : '' }}>Virement bancaire</option>
                                <option value="Carte bancaire" {{ old('payment_method', $contribution->payment_method) == 'Carte bancaire' ? 'selected' : '' }}>Carte bancaire</option>
                                <option value="Prélèvement" {{ old('payment_method', $contribution->payment_method) == 'Prélèvement' ? 'selected' : '' }}>Prélèvement automatique</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="2">{{ old('description', $contribution->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_paid" name="is_paid" value="1" 
                                   {{ old('is_paid', $contribution->is_paid) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_paid">Cotisation payée</label>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('contributions.index') }}" class="btn btn-secondary">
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