@extends('tenant.layouts.app')

@section('title', 'Gestão de Atendentes')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-user-tie text-primary mr-2"></i>
                            Gestão de Atendentes
                        </h1>
                        <p class="text-muted mb-0 mt-2">
                            Vincule atendentes aos profissionais para gerenciar o acesso às agendas
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- Lista de Atendentes -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if($attendants->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Atendente</th>
                                            <th>Email</th>
                                            <th>Profissionais Vinculados</th>
                                            <th style="width: 100px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($attendants as $attendant)
                                            <tr>
                                                <td>
                                                    <strong>{{ $attendant->name }}</strong>
                                                    @if(!$attendant->is_active)
                                                        <span class="badge badge-secondary ml-2">Inativo</span>
                                                    @endif
                                                </td>
                                                <td>{{ $attendant->email }}</td>
                                                <td>
                                                    @if($attendant->assignedProfessionals->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach($attendant->assignedProfessionals as $professional)
                                                                <span class="badge badge-info mr-1 mb-1"
                                                                      style="background-color: {{ $professional->color }};">
                                                                    {{ $professional->name }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                        <small class="text-muted">
                                                            ({{ $attendant->assignedProfessionals->count() }}
                                                            {{ $attendant->assignedProfessionals->count() == 1 ? 'profissional' : 'profissionais' }})
                                                        </small>
                                                    @else
                                                        <span class="text-muted">
                                                            <i class="fas fa-unlink mr-1"></i>Nenhum vínculo
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ tenant_route('attendants.edit', $attendant) }}"
                                                       class="btn btn-sm btn-primary"
                                                       title="Gerenciar vínculos">
                                                        <i class="fas fa-link"></i> Vincular
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum atendente cadastrado</h5>
                                <p class="text-muted">
                                    Não há atendentes registrados neste sistema ainda.<br>
                                    Cadastre usuários com role "Recepcionista" para gerenciar vínculos.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Card informativo -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle text-info mr-2"></i>
                            Como funciona o sistema de vínculos?
                        </h5>
                        <ul class="mb-0">
                            <li><strong>Admin</strong> tem acesso total a todos os profissionais e sessões</li>
                            <li><strong>Profissionais</strong> podem ver e gerenciar apenas sua própria agenda</li>
                            <li><strong>Atendentes</strong> só podem acessar agendas de profissionais aos quais foram vinculados</li>
                            <li>Você pode definir permissões específicas para cada vínculo (visualizar, criar, editar, cancelar sessões)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
