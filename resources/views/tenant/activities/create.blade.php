@extends('tenant.layouts.app')

@section('title', 'Nova Atividade')
@section('page-title', 'Nova Atividade')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.index') }}">Atividades</a></li>
    <li class="breadcrumb-item active">Nova Atividade</li>
@endsection

@section('content')
    @push('styles')
        <style>
            /* Layout em duas colunas para as seções do formulário */
            .form-sections-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.25rem;
            }

            .form-section-card {
                height: 100%;
            }

            /* Colore os headers de forma mais suave */
            .form-section-card .card-header {
                padding: 0.75rem 1.25rem;
            }

            .form-section-card .card-header.bg-primary {
                background-color: #2a7fe6;
                color: #fff;
            }

            .form-section-card .card-header.bg-info {
                background-color: #36a8c4;
                color: #fff;
            }

            .form-section-card .card-header.bg-success {
                background-color: #36b36b;
                color: #fff;
            }

            .form-section-card .card-header.bg-warning {
                background-color: #f3c14a;
                color: #614500;
            }

            .form-section-card .card-body {
                padding: 0.9rem 1.1rem;
            }

            @media (max-width: 992px) {
                .form-sections-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush

    <div class="row">
        <div class="col-md-12">
            <form action="{{ tenant_route('activities.store') }}" method="POST">
                @include('tenant.activities._form')
            </form>
        </div>
    </div>
@endsection
