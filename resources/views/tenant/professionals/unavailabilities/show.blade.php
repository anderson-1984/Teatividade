@extends('tenant.layouts.app')

@section('title', 'Detalhes da Indisponibilidade')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h4 mb-0">
                                <i class="fas fa-info-circle text-primary mr-2"></i>
                                Detalhes da Indisponibilidade
                            </h1>
                            <div class="btn-group">
                                <a href="{{ tenant_route('professionals.unavailabilities.index', $professional) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <a href="{{ tenant_route('professionals.unavailabilities.edit', [$professional, $unavailability]) }}" class="btn btn-warning">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informações</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted">Profissional</label>
                                <p class="font-weight-bold">{{ $professional->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Tipo</label>
                                <p>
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
                                    <span class="badge badge-{{ $badge }} badge-lg">
                                        {{ $unavailability->type_label }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted">Data Inicial</label>
                                <p class="font-weight-bold">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $unavailability->start_date->format('d/m/Y') }}
                                    ({{ $unavailability->start_date->locale('pt_BR')->isoFormat('dddd') }})
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Data Final</label>
                                <p class="font-weight-bold">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $unavailability->end_date->format('d/m/Y') }}
                                    ({{ $unavailability->end_date->locale('pt_BR')->isoFormat('dddd') }})
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted">Duração</label>
                                <p class="font-weight-bold">
                                    {{ $unavailability->start_date->diffInDays($unavailability->end_date) + 1 }}
                                    {{ $unavailability->start_date->diffInDays($unavailability->end_date) + 1 == 1 ? 'dia' : 'dias' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Horário</label>
                                <p class="font-weight-bold">
                                    @if($unavailability->is_all_day)
                                        <span class="text-muted">Dia inteiro</span>
                                    @else
                                        {{ substr($unavailability->start_time, 0, 5) }} às
                                        {{ substr($unavailability->end_time, 0, 5) }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($unavailability->title)
                            <div class="mb-3">
                                <label class="text-muted">Título/Motivo</label>
                                <p class="font-weight-bold">{{ $unavailability->title }}</p>
                            </div>
                        @endif

                        @if($unavailability->notes)
                            <div class="mb-3">
                                <label class="text-muted">Observações</label>
                                <p>{{ $unavailability->notes }}</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="text-muted">Cancelamento Automático de Sessões</label>
                            <p>
                                @if($unavailability->auto_cancel_sessions)
                                    <span class="badge badge-warning">Sim - Sessões serão canceladas automaticamente</span>
                                @else
                                    <span class="badge badge-secondary">Não</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-clock mr-2"></i>
                            Registro
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="small">
                            <strong>Criado em:</strong><br>
                            {{ $unavailability->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="small">
                            <strong>Última atualização:</strong><br>
                            {{ $unavailability->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-trash mr-2"></i>
                            Zona de Perigo
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">
                            Remover esta indisponibilidade permitirá novos agendamentos no período.
                        </p>
                        <form action="{{ tenant_route('professionals.unavailabilities.destroy', [$professional, $unavailability]) }}"
                              method="POST"
                              onsubmit="return confirm('Tem certeza que deseja remover esta indisponibilidade? Esta ação não pode ser desfeita.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block">
                                <i class="fas fa-trash mr-1"></i> Excluir Indisponibilidade
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}
</style>
@endpush
