@extends('tenant.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <!-- Info boxes -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pacientes Ativos</span>
                    <span class="info-box-number">0</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sessões Hoje</span>
                    <span class="info-box-number">0</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-puzzle-piece"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Atividades</span>
                    <span class="info-box-number">0</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user-md"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Profissionais</span>
                    <span class="info-box-number">1</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main row -->
    <div class="row">
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Sessões Recentes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="icon fas fa-info"></i>
                        Você ainda não tem sessões registradas. Comece agendando sua primeira sessão!
                    </div>
                    <a href="#" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Agendar Primeira Sessão
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Ações Rápidas
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-12">
                            <a href="#" class="btn btn-app bg-primary">
                                <i class="fas fa-user-plus"></i> Novo Paciente
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <a href="#" class="btn btn-app bg-success">
                                <i class="fas fa-calendar-plus"></i> Agendar Sessão
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <a href="#" class="btn btn-app bg-warning">
                                <i class="fas fa-puzzle-piece"></i> Nova Atividade
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right col -->
        <section class="col-lg-5 connectedSortable">
            <!-- Calendar -->
            <div class="card bg-gradient-primary">
                <div class="card-header border-0">
                    <h3 class="card-title">
                        <i class="far fa-calendar-alt"></i>
                        Calendário
                    </h3>
                </div>
                <div class="card-body pt-0">
                    <div id="calendar" style="width: 100%; height: 250px; background: white; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #333;">
                        <div class="text-center">
                            <i class="far fa-calendar fa-3x mb-3"></i>
                            <p>Calendário em breve</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status do Plano -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Status do Plano
                    </h3>
                </div>
                <div class="card-body">
                    <div class="callout callout-warning">
                        <h5>Período de Teste</h5>
                        <p>Você está no período de teste gratuito de 30 dias.</p>
                        <p><strong>Dias restantes: {{ auth()->user()->tenant->trial_ends_at ? auth()->user()->tenant->trial_ends_at->diffInDays(now()) : '30' }}</strong></p>
                    </div>
                    <a href="#" class="btn btn-primary btn-block">
                        <i class="fas fa-rocket"></i> Assinar Plano Premium
                    </a>
                </div>
            </div>

            <!-- Bem-vindo -->
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <h3 class="profile-username text-center">Bem-vindo, {{ auth()->user()->name }}!</h3>
                    <p class="text-muted text-center">{{ auth()->user()->tenant->name }}</p>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Email</b> <a class="float-right">{{ auth()->user()->email }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>Tipo de Conta</b> <a class="float-right">{{ ucfirst(auth()->user()->role) }}</a>
                        </li>
                    </ul>
                    <a href="#" class="btn btn-primary btn-block"><i class="fas fa-user"></i> Editar Perfil</a>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        console.log('Dashboard carregado com sucesso!');
    });
</script>
@endpush
