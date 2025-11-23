@extends('layouts.app')

@section('title', 'Export de données')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Export de données</h1>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Membres</h5>
                        </div>
                        <div class="card-body">
                            <p>Exporter la liste complète des membres de l'association.</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('exports.members.pdf') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-file-pdf me-2"></i>PDF
                                </a>
                                <a href="{{ route('exports.members.excel') }}" class="btn btn-outline-success">
                                    <i class="fas fa-file-excel me-2"></i>Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Événements</h5>
                        </div>
                        <div class="card-body">
                            <p>Exporter la liste complète des événements de l'association.</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('exports.events.pdf') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-file-pdf me-2"></i>PDF
                                </a>
                                <a href="{{ route('exports.events.excel') }}" class="btn btn-outline-success">
                                    <i class="fas fa-file-excel me-2"></i>Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Cotisations</h5>
                        </div>
                        <div class="card-body">
                            <p>Exporter la liste complète des cotisations des membres.</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('exports.contributions.pdf') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-file-pdf me-2"></i>PDF
                                </a>
                                <a href="{{ route('exports.contributions.excel') }}" class="btn btn-outline-success">
                                    <i class="fas fa-file-excel me-2"></i>Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Activités</h5>
                        </div>
                        <div class="card-body">
                            <p>Exporter la liste complète des activités de l'association.</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('exports.activities.pdf') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-file-pdf me-2"></i>PDF
                                </a>
                                <a href="{{ route('exports.activities.excel') }}" class="btn btn-outline-success">
                                    <i class="fas fa-file-excel me-2"></i>Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection