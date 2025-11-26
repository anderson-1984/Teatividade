@extends('tenant.layouts.app')

@section('title', 'Bloqueios e Férias')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-calendar-times text-warning mr-2"></i>
                            Bloqueios e Férias - Todos os Profissionais
                        </h1>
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
                                            <th>Profissional</th>
                                            <th>Tipo</th>
                                            <th>Período</th>
                                            <th>Horário</th>
                                            <th>Título/Motivo</th>
                                            <th style="width: 100px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($unavailabilities as $unavailability)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div style="width: 20px; height: 20px; border-radius: 50%; background: {{ $unavailability->professional->color }}; margin-right: 8px;"></div>
                                                        <strong>{{ $unavailability->professional->name }}</strong>
                                                    </div>
                                                </td>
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

                                                    @php
                                                        $days = $unavailability->start_date->diffInDays($unavailability->end_date) + 1;
                                                    @endphp
                                                    <small class="text-muted">({{ $days }} {{ $days == 1 ? 'dia' : 'dias' }})</small>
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
                                                    @if($unavailability->auto_cancel_sessions)
                                                        <br><small class="text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> Auto-cancelar sessões
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ tenant_route('professionals.unavailabilities.show', [$unavailability->professional, $unavailability]) }}"
                                                           class="btn btn-info"
                                                           title="Ver detalhes">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ tenant_route('professionals.unavailabilities.edit', [$unavailability->professional, $unavailability]) }}"
                                                           class="btn btn-warning"
                                                           title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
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
                                <h5 class="text-muted">Nenhuma indisponibilidade futura registrada</h5>
                                <p class="text-muted">
                                    Não há férias, bloqueios ou indisponibilidades programadas.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
