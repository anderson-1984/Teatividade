@extends('tenant.layouts.app')

@section('title', 'Horários de Trabalho')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-clock text-primary mr-2"></i>
                            Horários de Trabalho - Todos os Profissionais
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        @if($professionals->count() > 0)
            <div class="row">
                @foreach($professionals as $professional)
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header" style="background-color: {{ $professional->color }}20; border-left: 4px solid {{ $professional->color }};">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <div style="width: 25px; height: 25px; border-radius: 50%; background: {{ $professional->color }}; display: inline-block; vertical-align: middle; margin-right: 10px;"></div>
                                        {{ $professional->name }}
                                    </h5>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ tenant_route('professionals.schedules.index', $professional) }}"
                                           class="btn btn-primary btn-sm"
                                           title="Ver detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ tenant_route('professionals.schedules.create', $professional) }}"
                                           class="btn btn-success btn-sm"
                                           title="Adicionar horário">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($professional->schedules->count() > 0)
                                    @php
                                        $schedulesByDay = $professional->schedules->groupBy('day_of_week');
                                    @endphp

                                    <div class="row">
                                        @foreach($daysOfWeek as $dayNum => $dayName)
                                            @if($schedulesByDay->has($dayNum))
                                                <div class="col-12 mb-2">
                                                    <div class="p-2 bg-light rounded">
                                                        <strong class="text-primary">{{ $dayName }}:</strong>
                                                        <div class="mt-1">
                                                            @foreach($schedulesByDay[$dayNum] as $schedule)
                                                                <span class="badge badge-info mr-1">
                                                                    {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <div class="text-muted small mt-3">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Total: {{ $professional->schedules->count() }} período(s) configurado(s)
                                    </div>
                                @else
                                    <div class="text-center py-3 text-muted">
                                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                        <p class="mb-0">Nenhum horário configurado</p>
                                        <a href="{{ tenant_route('professionals.schedules.create', $professional) }}"
                                           class="btn btn-sm btn-primary mt-2">
                                            <i class="fas fa-plus mr-1"></i> Adicionar Horários
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum profissional ativo encontrado</h5>
                                <p class="text-muted">Cadastre profissionais para configurar horários de trabalho.</p>
                                <a href="{{ tenant_route('professionals.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i> Adicionar Profissional
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
