@extends('tenant.layouts.app')

@section('title', 'Nova Categoria de Atividade')
@section('page-title', 'Nova Categoria de Atividade')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ tenant_route('tenant.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.index') }}">Atividades</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.categories.index') }}">Categorias</a></li>
    <li class="breadcrumb-item active">Nova</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ tenant_route('activities.categories.store') }}" method="POST">
                @include('tenant.activities.categories._form')
            </form>
        </div>
    </div>
@endsection
