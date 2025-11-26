@extends('tenant.layouts.app')

@section('title', 'Horários de Trabalho')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h4 mb-0">
                                <i class="fas fa-clock text-primary mr-2"></i>
                                Horários de Trabalho: {{ $professional->name }}
                            </h1>
                            <div class="btn-group">
                                <a href="{{ tenant_route('professionals.show', $professional) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <a href="{{ tenant_route('professionals.schedules.create', $professional) }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i> Adicionar Horário
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Horários por dia da semana -->
        <div class="row">
            @foreach($daysOfWeek as $dayNumber => $dayName)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-header bg-{{ $schedules->has($dayNumber) ? 'primary' : 'secondary' }} text-white">
                            <h5 class="mb-0">{{ $dayName }}</h5>
                        </div>
                        <div class="card-body">
                            @if($schedules->has($dayNumber))
                                <div class="list-group list-group-flush">
                                    @foreach($schedules[$dayNumber] as $schedule)
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <div>
                                                <i class="fas fa-clock text-primary mr-2"></i>
                                                <strong>{{ substr($schedule->start_time, 0, 5) }}</strong>
                                                às
                                                <strong>{{ substr($schedule->end_time, 0, 5) }}</strong>
                                                @if(!$schedule->is_active)
                                                    <span class="badge badge-secondary ml-2">Inativo</span>
                                                @endif
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ tenant_route('professionals.schedules.edit', [$professional, $schedule]) }}"
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ tenant_route('professionals.schedules.destroy', [$professional, $schedule]) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Tem certeza que deseja remover este horário?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted text-center mb-0">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Sem horários definidos
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Resumo -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle text-info mr-2"></i>
                            Resumo
                        </h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="small text-muted">Dias com horários configurados</div>
                                <div class="h4">{{ $schedules->count() }} de 7</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Total de períodos</div>
                                <div class="h4">{{ $schedules->flatten()->count() }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Períodos ativos</div>
                                <div class="h4">{{ $schedules->flatten()->where('is_active', true)->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
