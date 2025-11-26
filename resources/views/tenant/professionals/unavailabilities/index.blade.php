@extends('tenant.layouts.app')

@section('title', 'Indisponibilidades')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h4 mb-0">
                                <i class="fas fa-calendar-times text-primary mr-2"></i>
                                Indisponibilidades: {{ $professional->name }}
                            </h1>
                            <div class="btn-group">
                                <a href="{{ tenant_route('professionals.show', $professional) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <a href="{{ tenant_route('professionals.unavailabilities.create', $professional) }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i> Nova Indisponibilidade
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Indisponibilidades -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if($unavailabilities->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Período</th>
                                            <th>Horário</th>
                                            <th>Título/Motivo</th>
                                            <th style="width: 120px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($unavailabilities as $unavailability)
                                            <tr>
                                                <td>
                                                    @php
                                                        $badges = [
                                                            'vacation' => 'primary',
                                                            'sick_leave' => 'danger',
                                                            'personal' => 'info',
                                                            'training' => 'success',
                                                            'block' => 'warning',
                                                            'other' => 'secondary',
                                                        ];
                                                        $badge = $badges[$unavailability->type] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge badge-{{ $badge }}">
                                                        {{ $unavailability->type_label }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    {{ $unavailability->start_date->format('d/m/Y') }}
                                                    @if($unavailability->start_date->format('Y-m-d') != $unavailability->end_date->format('Y-m-d'))
                                                        até {{ $unavailability->end_date->format('d/m/Y') }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($unavailability->is_all_day)
                                                        <span class="text-muted">Dia inteiro</span>
                                                    @else
                                                        {{ substr($unavailability->start_time, 0, 5) }} às
                                                        {{ substr($unavailability->end_time, 0, 5) }}
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $unavailability->title ?? '-' }}
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ tenant_route('professionals.unavailabilities.show', [$professional, $unavailability]) }}"
                                                           class="btn btn-info" title="Ver detalhes">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ tenant_route('professionals.unavailabilities.edit', [$professional, $unavailability]) }}"
                                                           class="btn btn-warning" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ tenant_route('professionals.unavailabilities.destroy', [$professional, $unavailability]) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('Tem certeza que deseja remover esta indisponibilidade?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger" title="Excluir">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Paginação -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $unavailabilities->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                                <p class="text-muted">
                                    Nenhuma indisponibilidade registrada para este profissional.
                                </p>
                                <a href="{{ tenant_route('professionals.unavailabilities.create', $professional) }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i> Adicionar Primeira Indisponibilidade
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
