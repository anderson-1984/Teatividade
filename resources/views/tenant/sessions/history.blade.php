@extends('tenant.layouts.app')

@section('title', 'Histórico de Sessões')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-history mr-2"></i>Histórico de Sessões
                    </h1>
                    <div>
                        <a href="{{ tenant_route('sessions.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-calendar-alt mr-1"></i> Agenda
                        </a>
                        <a href="{{ tenant_route('sessions.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Nova Sessão
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-filter mr-1"></i> Filtros
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ tenant_route('sessions.history') }}">
                            <div class="row">
                                <div class="col-md-3">
                                    <x-forms.select
                                        name="patient_id"
                                        label="Paciente"
                                        placeholder="Todos"
                                        :options="$patients->pluck('name', 'id')->toArray()"
                                        :selected="request('patient_id')" />
                                </div>

                                <div class="col-md-3">
                                    <x-forms.select
                                        name="professional_id"
                                        label="Profissional"
                                        placeholder="Todos"
                                        :options="$professionals->pluck('name', 'id')->toArray()"
                                        :selected="request('professional_id')" />
                                </div>

                                <div class="col-md-2">
                                    <x-forms.select
                                        name="status"
                                        label="Status"
                                        placeholder="Todos"
                                        :options="[
                                            'scheduled' => 'Agendada',
                                            'completed' => 'Concluída',
                                            'cancelled' => 'Cancelada',
                                            'no_show' => 'Falta',
                                        ]"
                                        :selected="request('status')" />
                                </div>

                                <div class="col-md-2">
                                    <x-forms.select
                                        name="type"
                                        label="Tipo"
                                        placeholder="Todos"
                                        :options="[
                                            'presencial' => 'Presencial',
                                            'online' => 'Online',
                                            'domiciliar' => 'Domiciliar',
                                        ]"
                                        :selected="request('type')" />
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                                <i class="fas fa-search mr-1"></i> Filtrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <x-forms.input
                                        type="date"
                                        name="date_start"
                                        label="Data Início"
                                        :value="request('date_start')" />
                                </div>

                                <div class="col-md-3">
                                    <x-forms.input
                                        type="date"
                                        name="date_end"
                                        label="Data Fim"
                                        :value="request('date_end')" />
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <a href="{{ tenant_route('sessions.history') }}"
                                                class="btn btn-secondary btn-sm btn-block">
                                                <i class="fas fa-times mr-1"></i> Limpar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Sessões -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list mr-1"></i> Sessões ({{ $sessions->total() }})
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        @if ($sessions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Data/Hora</th>
                                            <th>Paciente</th>
                                            <th>Profissional</th>
                                            <th>Tipo</th>
                                            <th>Duração</th>
                                            <th>Status</th>
                                            <th class="text-right">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sessions as $session)
                                            <tr>
                                                <td>
                                                    <span class="text-nowrap">
                                                        {{ $session->scheduled_at->format('d/m/Y') }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $session->scheduled_at->format('H:i') }}
                                                    </small>
                                                </td>
                                                <td>{{ $session->patient->name }}</td>
                                                <td>{{ $session->professional->name }}</td>
                                                <td>
                                                    @if ($session->type)
                                                        <span class="badge badge-info badge-sm">
                                                            {{ $session->type_label }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($session->duration)
                                                        {{ $session->duration }} min
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $session->status_color }}">
                                                        {{ $session->status_label }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <a href="{{ tenant_route('sessions.show', $session) }}"
                                                        class="btn btn-sm btn-info" title="Ver detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    @if ($session->canEdit())
                                                        <a href="{{ tenant_route('sessions.edit', $session) }}"
                                                            class="btn btn-sm btn-warning" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Nenhuma sessão encontrada</p>
                            </div>
                        @endif
                    </div>
                    @if ($sessions->hasPages())
                        <div class="card-footer">
                            {{ $sessions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
