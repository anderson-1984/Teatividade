@extends('tenant.layouts.app')

@section('title', 'Visualizar Profissional')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h4 mb-0">
                                <div style="width: 35px; height: 35px; border-radius: 50%; background: {{ $professional->color }}; display: inline-block; vertical-align: middle; margin-right: 10px; border: 3px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
                                {{ $professional->name }}
                            </h1>
                            <div class="btn-group">
                                <a href="{{ tenant_route('professionals.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <a href="{{ tenant_route('professionals.edit', $professional) }}" class="btn btn-warning">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Dados Pessoais -->
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Dados Pessoais</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted">Nome Completo</label>
                                    <p class="font-weight-bold">{{ $professional->name }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted">Email</label>
                                    <p class="font-weight-bold">
                                        <a href="mailto:{{ $professional->email }}">{{ $professional->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted">Telefone</label>
                                    <p class="font-weight-bold">
                                        @if($professional->phone)
                                            <a href="tel:{{ $professional->phone }}">{{ $professional->phone }}</a>
                                        @else
                                            <span class="text-muted">Não informado</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted">Status</label>
                                    <p>
                                        @if($professional->is_active)
                                            <span class="badge badge-success badge-lg">Ativo</span>
                                        @else
                                            <span class="badge badge-danger badge-lg">Inativo</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($professional->bio)
                            <div class="form-group">
                                <label class="text-muted">Biografia / Especialidades</label>
                                <p>{{ $professional->bio }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Estatísticas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="info-box bg-info">
                                    <div class="info-box-content">
                                        <span class="info-box-text">Sessões Agendadas</span>
                                        <span class="info-box-number">{{ $professional->sessions()->where('status', 'scheduled')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-success">
                                    <div class="info-box-content">
                                        <span class="info-box-text">Sessões Concluídas</span>
                                        <span class="info-box-number">{{ $professional->sessions()->where('status', 'completed')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-warning">
                                    <div class="info-box-content">
                                        <span class="info-box-text">Faltas</span>
                                        <span class="info-box-number">{{ $professional->sessions()->where('status', 'no_show')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box bg-secondary">
                                    <div class="info-box-content">
                                        <span class="info-box-text">Pacientes</span>
                                        <span class="info-box-number">{{ $professional->patients()->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Profissionais -->
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Informações Profissionais</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="text-muted">Função</label>
                            <p>
                                <span class="badge badge-secondary badge-lg">
                                    {{ $professional->role_label }}
                                </span>
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="text-muted">Tipo de Profissional</label>
                            <p>
                                <span class="badge badge-info badge-lg">
                                    {{ $professional->professional_type_label }}
                                </span>
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="text-muted">Número de Registro</label>
                            <p class="font-weight-bold">
                                {{ $professional->registration_number ?? 'Não informado' }}
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="text-muted">Cor no Calendário</label>
                            <p>
                                <div style="width: 50px; height: 50px; border-radius: 8px; background: {{ $professional->color }}; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"></div>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Gestão de Horários -->
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-clock mr-2"></i>
                            Gestão de Horários
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ tenant_route('professionals.schedules.index', $professional) }}" class="btn btn-outline-primary btn-block mb-2">
                                <i class="fas fa-calendar-week mr-2"></i>
                                Horários de Trabalho
                            </a>
                            <a href="{{ tenant_route('professionals.unavailabilities.index', $professional) }}" class="btn btn-outline-warning btn-block">
                                <i class="fas fa-calendar-times mr-2"></i>
                                Indisponibilidades
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Configurações de Atendimento -->
                @if($professional->professionalSettings)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Configurações de Atendimento</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="text-muted">Duração Padrão da Sessão</label>
                                <p class="font-weight-bold">
                                    {{ $professional->professionalSettings->default_session_duration }} minutos
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="text-muted">Intervalo Entre Sessões</label>
                                <p class="font-weight-bold">
                                    @if($professional->professionalSettings->session_interval > 0)
                                        {{ $professional->professionalSettings->session_interval }} minutos
                                    @else
                                        Sem intervalo
                                    @endif
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="text-muted">Limite de Sessões por Dia</label>
                                <p class="font-weight-bold">
                                    {{ $professional->professionalSettings->max_daily_sessions ?? 'Ilimitado' }}
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="text-muted">Tipos de Atendimento</label>
                                <p>
                                    @if($professional->professionalSettings->allows_online)
                                        <span class="badge badge-primary">Online</span>
                                    @endif
                                    @if($professional->professionalSettings->allows_home_visit)
                                        <span class="badge badge-warning">Domiciliar</span>
                                    @endif
                                    <span class="badge badge-info">Presencial</span>
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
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

.info-box {
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 1rem;
    color: white;
}

.info-box-text {
    display: block;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
}

.info-box-number {
    display: block;
    font-size: 2rem;
    font-weight: bold;
}
</style>
@endpush
