@extends('tenant.layouts.app')

@section('title', 'Lista de Pacientes')
@section('page-title', 'Lista de Pacientes')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pacientes</li>
@endsection

@section('content')
    <!-- Filtros -->
    <div class="card card-outline card-primary mb-3">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter"></i> Filtros
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ tenant_route('patients.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="health_insurance_id">Plano de Saúde</label>
                            <select name="health_insurance_id" id="health_insurance_id" class="form-control select2">
                                <option value="">Todos os planos</option>
                                @foreach ($healthInsurances as $insurance)
                                    <option value="{{ $insurance->id }}"
                                        {{ request('health_insurance_id') == $insurance->id ? 'selected' : '' }}>
                                        {{ $insurance->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search">Buscar por nome</label>
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Digite o nome do paciente..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                                <a href="{{ tenant_route('patients.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-eraser"></i> Limpar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <x-tables.datatable id="patients-table" title="Pacientes" subtitle="Gerencie os pacientes cadastrados" icon="fas fa-users"
        searchPlaceholder="Buscar registros...">
        {{-- Cabeçalho da tabela: AQUI vão os data-* --}}
        <x-slot name="head">
            <th data-searchable="true" data-orderable="true">Nome</th>
            <th data-searchable="false" data-orderable="true">Data Nasc.</th>
            <th data-searchable="true" data-orderable="true">Sexo</th>
            <th data-searchable="true" data-orderable="true">Plano de Saúde</th>
            <th data-searchable="false" data-orderable="false">Data Admissão</th>
            <th class="text-center" style="width: 90px;" data-searchable="false" data-orderable="false">
                Ações
            </th>
        </x-slot>

        {{-- Linhas --}}
        @foreach ($patients as $patient)
            <tr>
                <td>{{ $patient->name }}</td>
                <td>{{ optional($patient->birth_date)->format('d/m/Y') }}</td>
                <td>{{ $patient->gender }}</td>
                <td>{{ $patient->healthInsurance->name ?? 'Não informado' }}</td>
                <td>{{ optional($patient->admission_date)->format('d/m/Y') }}</td>
                <td class="text-center align-middle">
                    <x-tables.actions-dropdown :items="[
                        [
                            'label' => 'Editar',
                            'icon' => 'fas fa-pen',
                            'url' => tenant_route('patients.edit', $patient->id),
                        ],
                        [
                            'label' => 'Ver detalhes',
                            'icon' => 'fas fa-eye',
                            'url' => tenant_route('patients.show', $patient->id),
                        ],
                    ]" />
                </td>
            </tr>
        @endforeach
    </x-tables.datatable>
@endsection
