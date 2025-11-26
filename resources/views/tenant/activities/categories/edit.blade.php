@extends('tenant.layouts.app')

@section('title', 'Editar Categoria de Atividade')
@section('page-title', 'Editar Categoria de Atividade')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ tenant_route('tenant.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.index') }}">Atividades</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.categories.index') }}">Categorias</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ tenant_route('activities.categories.update', $category) }}" method="POST">
                @method('PUT')
                @include('tenant.activities.categories._form')
            </form>
        </div>
    </div>
@endsection
