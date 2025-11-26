@extends('tenant.layouts.app')

@section('title', $patient->name)
@section('page-title', $patient->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('patients.index') }}">Pacientes</a></li>
    <li class="breadcrumb-item active">{{ $patient->name }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Informações Pessoais -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user mr-1"></i> Informações Pessoais</h3>
                    <div class="card-tools">
                        <x-ui.button href="{{ tenant_route('patients.edit', $patient) }}" variant="warning" size="sm"
                            icon="fas fa-edit">
                            Editar
                        </x-ui.button>

                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-user mr-1"></i> Nome</strong>
                            <p class="text-muted">{{ $patient->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-birthday-cake mr-1"></i> Data de Nascimento</strong>
                            <p class="text-muted">
                                {{ $patient->birth_date->format('d/m/Y') }}
                                ({{ \Carbon\Carbon::parse($patient->birth_date)->age }} anos)
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-venus-mars mr-1"></i> Sexo</strong>
                            <p class="text-muted">{{ $patient->gender ?? 'Não informado' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-id-card mr-1"></i> CPF</strong>
                            <p class="text-muted">{{ $patient->cpf ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-hospital mr-1"></i> Plano de Saúde</strong>
                            <p class="text-muted">{{ $patient->healthInsurance->name ?? 'Não informado' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-hashtag mr-1"></i> Número da Carteirinha</strong>
                            <p class="text-muted">{{ $patient->health_insurance_number ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-calendar-plus mr-1"></i> Data de Admissão</strong>
                            <p class="text-muted">{{ $patient->admission_date?->format('d/m/Y') ?? 'Não informado' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-calendar-check mr-1"></i> Data de Alta</strong>
                            <p class="text-muted">{{ $patient->discharge_date?->format('d/m/Y') ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Médicas -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-notes-medical mr-1"></i> Informações Médicas</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong><i class="fas fa-stethoscope mr-1"></i> Diagnóstico</strong>
                        <p class="text-muted">{{ $patient->diagnosis ?? 'Não informado' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong><i class="fas fa-pills mr-1"></i> Medicações em Uso</strong>
                        <p class="text-muted">{{ $patient->medications ?? 'Nenhuma medicação registrada' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong><i class="fas fa-exclamation-triangle mr-1"></i> Alergias</strong>
                        <p class="text-muted">{{ $patient->allergies ?? 'Nenhuma alergia registrada' }}</p>
                    </div>

                    <div class="mb-0">
                        <strong><i class="fas fa-file-medical mr-1"></i> Histórico Médico</strong>
                        <p class="text-muted">{{ $patient->medical_history ?? 'Nenhum histórico registrado' }}</p>
                    </div>
                </div>
            </div>

            @if ($patient->notes)
                <!-- Observações -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i> Observações</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">{{ $patient->notes }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Status</h3>
                </div>
                <div class="card-body text-center">
                    @if ($patient->is_active)
                        <x-ui.badge variant="success" size="lg" icon="fas fa-check-circle">
                            Ativo
                        </x-ui.badge>
                    @else
                        <x-ui.badge variant="secondary" size="lg" icon="fas fa-times-circle">
                            Inativo
                        </x-ui.badge>
                    @endif
                </div>

            </div>

            <!-- Responsáveis -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-users mr-1"></i> Responsáveis</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool btn-sm" title="Adicionar Responsável">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if ($patient->guardians->count() > 0)
                        <ul class="list-unstyled">
                            @foreach ($patient->guardians as $guardian)
                                <li class="mb-2">
                                    <i class="fas fa-user text-primary mr-1"></i>
                                    <strong>{{ $guardian->name }}</strong>
                                    @if ($guardian->pivot->is_primary)
                                        <span class="badge badge-primary badge-sm">Principal</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $guardian->pivot->relationship ?? 'Responsável' }}</small>
                                    @if ($guardian->phone)
                                        <br><small class="text-muted"><i class="fas fa-phone"></i>
                                            {{ $guardian->phone }}</small>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center">
                            <i class="fas fa-user-slash fa-2x mb-2"></i><br>
                            Nenhum responsável cadastrado
                        </p>
                    @endif
                </div>
            </div>

            <!-- Profissionais -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-md mr-1"></i> Profissionais</h3>
                </div>
                <div class="card-body">
                    @if ($patient->professionals->count() > 0)
                        <ul class="list-unstyled">
                            @foreach ($patient->professionals as $professional)
                                <li class="mb-2">
                                    <i class="fas fa-user-md text-success mr-1"></i>
                                    <strong>{{ $professional->name }}</strong>
                                    @if ($professional->pivot->is_primary)
                                        <span class="badge badge-success badge-sm">Responsável</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center">
                            <i class="fas fa-user-md fa-2x mb-2"></i><br>
                            Nenhum profissional atribuído
                        </p>
                    @endif
                </div>
            </div>

            <!-- Ações -->
            <x-patients.action-card :patient="$patient" showTitle="true"
                deleteConfirm="Tem certeza? Essa ação não pode ser desfeita." />


        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete() {
            confirmDelete(
                'Tem certeza que deseja excluir o paciente "{{ $patient->name }}"? Esta ação não pode ser desfeita!',
                function() {
                    document.getElementById('delete-form').submit();
                }
            );
        }
    </script>
@endpush
