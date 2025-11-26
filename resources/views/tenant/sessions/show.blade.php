@extends('tenant.layouts.app')

@section('title', 'Detalhes da Sessão')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-file-medical mr-2"></i>Detalhes da Sessão
                    </h1>
                    <div>
                        <span class="badge badge-{{ $session->status_color }} badge-lg">
                            {{ $session->status_label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações Básicas -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-info-circle mr-2"></i> Informações da Sessão
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Paciente:</dt>
                            <dd class="col-sm-8">
                                <a href="{{ tenant_route('patients.show', $session->patient) }}">
                                    {{ $session->patient->name }}
                                </a>
                            </dd>

                            <dt class="col-sm-4">Profissional:</dt>
                            <dd class="col-sm-8">{{ $session->professional->name }}</dd>

                            <dt class="col-sm-4">Data/Hora:</dt>
                            <dd class="col-sm-8">
                                {{ $session->scheduled_at->format('d/m/Y') }} às
                                {{ $session->scheduled_at->format('H:i') }}
                            </dd>

                            <dt class="col-sm-4">Duração:</dt>
                            <dd class="col-sm-8">
                                {{ $session->duration ?? 60 }} minutos
                            </dd>

                            <dt class="col-sm-4">Tipo:</dt>
                            <dd class="col-sm-8">
                                @if ($session->type)
                                    <span class="badge badge-info">{{ $session->type_label }}</span>
                                @else
                                    <span class="text-muted">Não especificado</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-clock mr-2"></i> Registro de Horários
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Agendado:</dt>
                            <dd class="col-sm-8">
                                {{ $session->scheduled_at->format('d/m/Y H:i') }}
                            </dd>

                            <dt class="col-sm-4">Iniciado:</dt>
                            <dd class="col-sm-8">
                                @if ($session->started_at)
                                    {{ $session->started_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">Não iniciado</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Finalizado:</dt>
                            <dd class="col-sm-8">
                                @if ($session->ended_at)
                                    {{ $session->ended_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">Não finalizado</span>
                                @endif
                            </dd>

                            @if ($session->status === 'cancelled')
                                <dt class="col-sm-4">Cancelado em:</dt>
                                <dd class="col-sm-8">
                                    {{ $session->cancelled_at?->format('d/m/Y H:i') }}
                                </dd>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Objetivos e Atividades -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-bullseye mr-2"></i> Objetivos
                    </div>
                    <div class="card-body">
                        @if ($session->objectives)
                            <p class="mb-0">{{ $session->objectives }}</p>
                        @else
                            <p class="text-muted mb-0">Nenhum objetivo registrado</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-tasks mr-2"></i> Atividades
                    </div>
                    <div class="card-body">
                        @if ($session->activities)
                            <p class="mb-0">{{ $session->activities }}</p>
                        @else
                            <p class="text-muted mb-0">Nenhuma atividade registrada</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Observações -->
        @if ($session->observations || $session->status === 'completed')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <i class="fas fa-sticky-note mr-2"></i> Observações da Sessão
                        </div>
                        <div class="card-body">
                            @if ($session->observations)
                                <p class="mb-0">{{ $session->observations }}</p>
                            @else
                                <p class="text-muted mb-0">Nenhuma observação registrada</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Planejamento Próxima Sessão -->
        @if ($session->next_session_plan || $session->status === 'completed')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-forward mr-2"></i> Planejamento para Próxima Sessão
                        </div>
                        <div class="card-body">
                            @if ($session->next_session_plan)
                                <p class="mb-0">{{ $session->next_session_plan }}</p>
                            @else
                                <p class="text-muted mb-0">Nenhum planejamento registrado</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Motivo de Cancelamento -->
        @if ($session->status === 'cancelled' && $session->cancellation_reason)
            <div class="row">
                <div class="col-12">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <i class="fas fa-times-circle mr-2"></i> Motivo do Cancelamento
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $session->cancellation_reason }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Ações -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ tenant_route('sessions.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Voltar
                        </a>
                    </div>

                    <div>
                        @if ($session->canStart())
                            <form action="{{ tenant_route('sessions.start', $session) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-play mr-1"></i> Iniciar Sessão
                                </button>
                            </form>
                        @endif

                        @if ($session->canComplete())
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                data-target="#completeModal">
                                <i class="fas fa-check mr-1"></i> Concluir Sessão
                            </button>
                        @endif

                        @if ($session->canEdit())
                            <a href="{{ tenant_route('sessions.edit', $session) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit mr-1"></i> Editar
                            </a>
                        @endif

                        @if ($session->canCancel())
                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                data-target="#cancelModal">
                                <i class="fas fa-times mr-1"></i> Cancelar
                            </button>
                        @endif

                        @if ($session->status === 'scheduled')
                            <form action="{{ tenant_route('sessions.no-show', $session) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm"
                                    onclick="return confirm('Marcar esta sessão como falta?')">
                                    <i class="fas fa-user-times mr-1"></i> Marcar Falta
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Concluir Sessão -->
    <div class="modal fade" id="completeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ tenant_route('sessions.complete', $session) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Concluir Sessão</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="ended_at">Horário de Término</label>
                            <input type="datetime-local" name="ended_at" id="ended_at" class="form-control"
                                value="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>

                        <div class="form-group">
                            <label for="observations">Observações da Sessão</label>
                            <textarea name="observations" id="observations" class="form-control" rows="4"
                                placeholder="Como foi a sessão? Descreva o comportamento do paciente, evolução, etc.">{{ old('observations', $session->observations) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="next_session_plan">Planejamento para Próxima Sessão</label>
                            <textarea name="next_session_plan" id="next_session_plan" class="form-control" rows="3"
                                placeholder="O que trabalhar na próxima sessão...">{{ old('next_session_plan', $session->next_session_plan) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-check mr-1"></i> Concluir Sessão
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Cancelar Sessão -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ tenant_route('sessions.cancel', $session) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Cancelar Sessão</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="cancellation_reason">Motivo do Cancelamento</label>
                            <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" rows="3"
                                placeholder="Informe o motivo do cancelamento..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fechar</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-times mr-1"></i> Confirmar Cancelamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
