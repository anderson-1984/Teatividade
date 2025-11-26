<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Dashboard') | TeAtividade</title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">

        <!-- AdminLTE -->
        <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

        <!-- OverlayScrollbars -->
        <link rel="stylesheet" href="{{ asset('vendor/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

        <!-- Select2 -->
        <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

        <!-- DateRangePicker -->
        <link rel="stylesheet" href="{{ asset('vendor/select2/css/daterangepicker.css') }}">

        <!-- DataTables -->
        <link rel="stylesheet" href="{{ asset('vendor/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

        <!-- SweetAlert2 -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

        @stack('styles')

        <style>
            :root {
                --primary: #04a4b7;
                --primary-dark: #038a9a;
                --secondary: #00BFA6;
            }

            .brand-link {
                background-color: var(--primary) !important;
                border-bottom: 1px solid var(--primary-dark);
            }

            .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active {
                background-color: var(--primary) !important;
            }

            .btn-primary {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            .btn-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
            }

            .navbar-primary {
                background-color: var(--primary) !important;
            }

            .small-box.bg-primary {
                background-color: var(--primary) !important;
            }

            /* Fundo branco na área de conteúdo */
            body,
            .content-wrapper {
                background-color: #ffffff !important;
            }

            /* --- “Cartão” para tabelas com DataTables --- */
            .card-table {
                border-radius: 0.75rem;
                box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
                padding: 1rem 1.5rem 1.25rem;
                background: #ffffff;
                border: 1px solid #e5e7eb;
            }

            .card-table .table {
                margin-bottom: 0;
            }

            .card-table .dataTables_wrapper .row:first-child {
                margin-bottom: 0.75rem;
            }

            /* Tabela com mais “respiro” */
            table.dataTable {
                width: 100% !important;
                border-collapse: separate;
                border-spacing: 0;
            }

            table.dataTable thead th,
            table.dataTable tbody td {
                padding: 0.75rem 1.25rem;
            }

            /* Cabeçalho da tabela */
            table.dataTable thead th {
                background-color: #f9fafb;
                border-bottom: 1px solid #e5e7eb;
                font-weight: 600;
                font-size: .85rem;
                position: relative;
                padding-right: 1.75rem;
                /* espaço para o ícone de ordenação */
                vertical-align: middle;
            }

            /* Paginação arredondada */
            .dataTables_wrapper .dataTables_paginate .page-link {
                border-radius: .5rem;
            }

            /* --- Ícones de ordenação (Font Awesome) --- */

            /* Esconde os ícones padrão do DataTables */
            table.dataTable thead .sorting:before,
            table.dataTable thead .sorting_asc:before,
            table.dataTable thead .sorting_desc:before,
            table.dataTable thead .sorting:after,
            table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:after {
                /* reset completo */
            }

            table.dataTable thead .sorting:before,
            table.dataTable thead .sorting_asc:before,
            table.dataTable thead .sorting_desc:before {
                display: none !important;
            }

            /* Ícone customizado à direita do texto */
            table.dataTable thead .sorting:after,
            table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:after {
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                position: absolute;
                right: 0.75rem;
                top: 50%;
                transform: translateY(-50%);
                font-size: 0.65rem;
                opacity: 0.35;
            }

            /* Coluna apenas ordenável (neutra) */
            table.dataTable thead .sorting:after {
                content: "\f0dc";
                /* fa-sort */
            }

            /* Ordenação ascendente */
            table.dataTable thead .sorting_asc:after {
                content: "\f0de";
                /* fa-sort-up */
                opacity: 0.9;
            }

            /* Ordenação descendente */
            table.dataTable thead .sorting_desc:after {
                content: "\f0dd";
                /* fa-sort-down */
                opacity: 0.9;
            }
        </style>



    </head>

    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">

            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Left navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                                class="fas fa-bars"></i></a>
                    </li>
                    <li class="nav-item d-none d-sm-inline-block">
                        <a href="{{ url('/') }}" class="nav-link">Dashboard</a>
                    </li>
                </ul>

                <!-- Right navbar links -->
                <ul class="navbar-nav ml-auto">
                    <!-- Notifications Dropdown Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="far fa-bell"></i>
                            <span class="badge badge-warning navbar-badge">0</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <span class="dropdown-item dropdown-header">Sem notificações</span>
                        </div>
                    </li>

                    <!-- User Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="far fa-user"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-user mr-2"></i> Meu Perfil
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-cog mr-2"></i> Configurações
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Sair
                                </button>
                            </form>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.navbar -->

            <!-- Main Sidebar Container -->
            <aside class="main-sidebar sidebar-dark-primary elevation-4">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="brand-link" style="background-color: #fbfbfb !important;">
                    <img src="{{ asset('images/icone.png') }}" alt="TeAtividade" class="brand-image"
                        style="opacity: .8; max-height: 33px;">
                    <span class="brand-text font-weight-light" style="color: #00BFA6; font-weight: bold !important;">
                        TeAtividade
                    </span>
                </a>

                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                        <div class="image">
                            <i class="fas fa-user-circle fa-2x text-white"></i>
                        </div>
                        <div class="info">
                            <a href="#" class="d-block">{{ auth()->user()->name ?? 'Usuário' }}</a>
                        </div>
                    </div>

                    <!-- Sidebar Menu -->
                    <nav class="mt-2">
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                            data-accordion="false">

                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a href="{{ url('/') }}"
                                    class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>

                            <!-- Pacientes -->
                            <li class="nav-item {{ request()->is('pacientes*') ? 'menu-open' : '' }}">
                                <a href="#" class="nav-link {{ request()->is('pacientes*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>
                                        Pacientes
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('patients.index') }}"
                                            class="nav-link {{ request()->routeIs('patients.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Listar Todos</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('patients.create') }}"
                                            class="nav-link {{ request()->routeIs('patients.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Adicionar Novo</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!-- Atividades -->
                            @php
                                $atividadesAtiva = request()->routeIs('activities.*');
                            @endphp

                            <li class="nav-item {{ $atividadesAtiva ? 'menu-is-opening menu-open' : '' }}">
                                <a href="{{ tenant_route('activities.index') }}"
                                    class="nav-link {{ request()->routeIs('activities.index') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-puzzle-piece"></i>
                                    <p>
                                        Atividades
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>

                                <ul class="nav nav-treeview">
                                    {{-- Biblioteca --}}
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('activities.index') }}"
                                            class="nav-link {{ request()->routeIs('activities.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Biblioteca</p>
                                        </a>
                                    </li>

                                    {{-- Criar Atividade --}}
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('activities.create') }}"
                                            class="nav-link {{ request()->routeIs('activities.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Criar Atividade</p>
                                        </a>
                                    </li>

                                    {{-- Categorias --}}
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('activities.categories.index') }}"
                                            class="nav-link {{ request()->routeIs('activities.categories.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Categorias</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>


                            <!-- Sessões -->
                            @php
                                $sessoesAtiva = request()->routeIs('sessions.*');
                            @endphp

                            <li class="nav-item {{ $sessoesAtiva ? 'menu-is-opening menu-open' : '' }}">
                                <a href="#" class="nav-link {{ $sessoesAtiva ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-calendar-check"></i>
                                    <p>
                                        Sessões
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('sessions.index') }}"
                                            class="nav-link {{ request()->routeIs('sessions.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Agenda</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('sessions.history') }}"
                                            class="nav-link {{ request()->routeIs('sessions.history') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Histórico</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('sessions.create') }}"
                                            class="nav-link {{ request()->routeIs('sessions.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Agendar Nova</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Disponibilidade -->
                            @php
                                $disponibilidadeAtiva = request()->routeIs('schedules.*') || request()->routeIs('unavailabilities.*');
                            @endphp

                            <li class="nav-item {{ $disponibilidadeAtiva ? 'menu-is-opening menu-open' : '' }}">
                                <a href="#" class="nav-link {{ $disponibilidadeAtiva ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-clock"></i>
                                    <p>
                                        @if(auth()->user()->isProfessional())
                                            Minha Disponibilidade
                                        @else
                                            Disponibilidade
                                        @endif
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('schedules.overview') }}"
                                            class="nav-link {{ request()->routeIs('schedules.overview') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>
                                                @if(auth()->user()->isProfessional())
                                                    Meus Horários
                                                @else
                                                    Horários de Trabalho
                                                @endif
                                            </p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ tenant_route('unavailabilities.overview') }}"
                                            class="nav-link {{ request()->routeIs('unavailabilities.overview') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>
                                                @if(auth()->user()->isProfessional())
                                                    Meus Bloqueios/Férias
                                                @else
                                                    Bloqueios/Férias
                                                @endif
                                            </p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Relatórios -->
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-chart-line"></i>
                                    <p>
                                        Relatórios
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Evolução</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Frequência</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Desempenho</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Profissionais (apenas admin) -->
                            @if(auth()->user()->isAdmin())
                                @php
                                    $profissionaisAtiva = request()->routeIs('professionals.*');
                                @endphp

                                <li class="nav-item {{ $profissionaisAtiva ? 'menu-is-opening menu-open' : '' }}">
                                    <a href="#" class="nav-link {{ $profissionaisAtiva ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-user-md"></i>
                                        <p>
                                            Profissionais
                                            <i class="fas fa-angle-left right"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item">
                                            <a href="{{ tenant_route('professionals.index') }}"
                                                class="nav-link {{ request()->routeIs('professionals.index') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>Listar Todos</p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ tenant_route('professionals.create') }}"
                                                class="nav-link {{ request()->routeIs('professionals.create') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>Adicionar Novo</p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            <li class="nav-header">CONFIGURAÇÕES</li>

                            <!-- Planos de Saúde -->
                            <li class="nav-item">
                                <a href="{{ tenant_route('health-insurances.index') }}"
                                    class="nav-link {{ request()->routeIs('health-insurances.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-hospital"></i>
                                    <p>Planos de Saúde</p>
                                </a>
                            </li>

                            <!-- Atendentes (apenas admin) -->
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a href="{{ tenant_route('attendants.index') }}"
                                        class="nav-link {{ request()->routeIs('attendants.*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-user-tie"></i>
                                        <p>Atendentes</p>
                                    </a>
                                </li>
                            @endif

                            <!-- Minha Clínica -->
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-building"></i>
                                    <p>Minha Clínica</p>
                                </a>
                            </li>

                            <!-- Plano -->
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-star"></i>
                                    <p>
                                        Meu Plano
                                        <span class="badge badge-warning right">Trial</span>
                                    </p>
                                </a>
                            </li>

                        </ul>
                    </nav>
                    <!-- /.sidebar-menu -->
                </div>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <!-- Content Header -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    @yield('breadcrumb')
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->

            <!-- Footer -->
            <footer class="main-footer">
                <strong>Copyright &copy; 2025 <a href="{{ route('home') }}">TeAtividade</a>.</strong>
                Todos os direitos reservados.
                <div class="float-right d-none d-sm-inline-block">
                    <b>Versão</b> 1.0.0
                </div>
            </footer>
        </div>
        <!-- ./wrapper -->

        <!-- jQuery -->
        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- overlayScrollbars -->
        <script src="{{ asset('vendor/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

        {{-- MomentJS (obrigatório para o DateRangePicker) --}}
        <script src="{{ asset('vendor/moment/moment.min.js') }}"></script>

        {{-- Select2 --}}
        <script src="{{ asset('vendor/select2/js/select2.full.min.js') }}"></script>
        <script src="{{ asset('vendor/select2/js/i18n/pt-BR.js') }}"></script>

        {{-- DateRangePicker --}}
        <script src="{{ asset('vendor/select2/js/daterangepicker.js') }}"></script>

        {{-- DataTables core + Bootstrap 4 --}}
        <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

        {{-- DataTables Responsive --}}
        <script src="{{ asset('vendor/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

        {{-- DataTables Buttons --}}
        <script src="{{ asset('vendor/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('vendor/jszip/jszip.min.js') }}"></script>
        <script src="{{ asset('vendor/pdfmake/pdfmake.min.js') }}"></script>
        <script src="{{ asset('vendor/pdfmake/vfs_fonts.js') }}"></script>
        <script src="{{ asset('vendor/datatables-buttons/js/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables-buttons/js/buttons.print.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

        {{-- JS custom da aplicação (Select2 + DatePicker + DataTables defaults) --}}
        <script src="{{ asset('js/teatividade-ui.js') }}"></script>

        {{-- SweetAlert2 --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        {{-- Helper para SweetAlert2 --}}
        <script>
            // Configuração global do Swal2 com as cores do tema
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            // Helper para mensagens de sucesso
            window.showSuccess = function(message) {
                Toast.fire({
                    icon: 'success',
                    title: message || 'Operação realizada com sucesso!'
                });
            };

            // Helper para mensagens de erro
            window.showError = function(message) {
                Toast.fire({
                    icon: 'error',
                    title: message || 'Ocorreu um erro!'
                });
            };

            // Helper para mensagens de informação
            window.showInfo = function(message) {
                Toast.fire({
                    icon: 'info',
                    title: message
                });
            };

            // Helper para confirmação de exclusão
            window.confirmDelete = function(message, onConfirm) {
                Swal.fire({
                    title: 'Tem certeza?',
                    text: message || 'Esta ação não pode ser desfeita!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sim, excluir!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed && onConfirm) {
                        onConfirm();
                    }
                });
            };

            // Exibir mensagens de sessão automaticamente
            @if (session('success'))
                showSuccess('{{ session('success') }}');
            @endif

            @if (session('error'))
                showError('{{ session('error') }}');
            @endif

            @if (session('info'))
                showInfo('{{ session('info') }}');
            @endif
        </script>

        @stack('scripts')
    </body>

</html>
