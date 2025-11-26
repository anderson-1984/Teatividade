@extends('tenant.layouts.app')

@section('title', 'Editar Atividade')
@section('page-title', 'Editar Atividade')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.index') }}">Atividades</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <form action="{{ tenant_route('activities.update', $activity) }}" method="POST">
                @method('PUT')
                @include('tenant.activities._form')
            </form>
        </div>
    </div>
@endsection
