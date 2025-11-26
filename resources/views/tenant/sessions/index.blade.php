@extends('tenant.layouts.app')

@section('title', 'Agenda de Sessões')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css">
    <style>
        :root {
            --calendar-primary: #04a4b7;
            --calendar-primary-dark: #038a9a;
            --calendar-success: #28a745;
            --calendar-danger: #dc3545;
            --calendar-warning: #ffc107;
        }

        /* Card do calendário */
        #calendar {
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
        }

        .shadow-sm {
            box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.1) !important;
        }

        .card-header.bg-white {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%) !important;
        }

        /* TOOLBAR DO CALENDÁRIO */
        .fc .fc-toolbar {
            padding: 1rem;
            background: linear-gradient(135deg, #04a4b7 0%, #038a9a 100%);
            border-radius: 8px 8px 0 0;
            margin-bottom: 0 !important;
        }

        .fc .fc-toolbar-title {
            font-size: 1.5em;
            font-weight: 600;
            color: white !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* BOTÕES DO CALENDÁRIO */
        .fc .fc-button {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white !important;
            padding: 0.5em 1em;
            font-size: 0.9em;
            font-weight: 500;
            border-radius: 6px;
            text-transform: capitalize;
            transition: all 0.3s;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .fc .fc-button:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
            background: white !important;
            color: var(--calendar-primary) !important;
            border-color: white !important;
            font-weight: 600;
        }

        .fc .fc-button:disabled {
            opacity: 0.4;
        }

        /* CABEÇALHO DOS DIAS */
        .fc .fc-col-header-cell {
            background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
            border-color: #dee2e6;
            padding: 1rem 0.5rem;
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        /* CÉLULAS DO CALENDÁRIO */
        .fc .fc-daygrid-day {
            transition: background 0.2s;
        }

        .fc .fc-daygrid-day:hover {
            background: #f8f9fa;
        }

        .fc .fc-daygrid-day-number {
            padding: 8px;
            font-size: 0.9em;
            font-weight: 500;
            color: #495057;
        }

        .fc .fc-day-today {
            background: rgba(4, 164, 183, 0.08) !important;
        }

        .fc .fc-day-today .fc-daygrid-day-number {
            background: var(--calendar-primary);
            color: white;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* EVENTOS NO CALENDÁRIO */
        .fc-event {
            cursor: pointer;
            border: none !important;
            border-radius: 6px !important;
            padding: 4px 8px !important;
            margin: 2px 0 !important;
            font-size: 0.85em;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s;
        }

        .fc-event:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
        }

        .fc-event-title {
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fc-event-time {
            font-weight: 500;
            margin-right: 4px;
        }

        /* Cores dos eventos por status */
        .fc-event[style*="background-color: rgb(4, 164, 183)"] {
            background: linear-gradient(135deg, #04a4b7 0%, #06c5db 100%) !important;
        }

        .fc-event[style*="background-color: rgb(40, 167, 69)"] {
            background: linear-gradient(135deg, #28a745 0%, #34ce57 100%) !important;
        }

        .fc-event[style*="background-color: rgb(220, 53, 69)"] {
            background: linear-gradient(135deg, #dc3545 0%, #e85563 100%) !important;
        }

        .fc-event[style*="background-color: rgb(255, 193, 7)"] {
            background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%) !important;
            color: #333 !important;
        }

        /* VISUALIZAÇÃO DE SEMANA/DIA */
        .fc .fc-timegrid-slot {
            height: 3em;
        }

        .fc .fc-timegrid-slot-label {
            border-right: 2px solid #dee2e6;
            font-weight: 500;
            color: #6c757d;
        }

        .fc .fc-timegrid-event {
            border-radius: 6px;
            border-left-width: 4px !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* LINHA DO HORÁRIO ATUAL */
        .fc .fc-timegrid-now-indicator-line {
            border-color: #dc3545;
            border-width: 2px;
        }

        .fc .fc-timegrid-now-indicator-arrow {
            border-color: #dc3545;
        }

        /* Input de data personalizado */
        #dateJump {
            border-right: none;
            border-color: #ced4da;
            transition: all 0.3s;
        }

        #dateJump:focus {
            border-color: var(--calendar-primary);
            box-shadow: 0 0 0 0.2rem rgba(4, 164, 183, 0.25);
        }

        .input-group-text {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-color: #ced4da;
        }

        #jumpToDate {
            background: var(--calendar-primary);
            border-color: var(--calendar-primary);
            color: white;
            font-weight: 500;
            transition: all 0.3s;
        }

        #jumpToDate:hover {
            background: var(--calendar-primary-dark);
            border-color: var(--calendar-primary-dark);
            transform: translateX(2px);
        }

        /* Badge de contagem */
        #sessionCount {
            font-size: 0.9em;
            padding: 0.5em 1em;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Scrollbar customizado */
        .fc-scroller::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .fc-scroller::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .fc-scroller::-webkit-scrollbar-thumb {
            background: var(--calendar-primary);
            border-radius: 4px;
        }

        .fc-scroller::-webkit-scrollbar-thumb:hover {
            background: var(--calendar-primary-dark);
        }

        /* Animação de carregamento */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .fc-event.loading {
            animation: pulse 1.5s ease-in-out infinite;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .fc .fc-toolbar {
                flex-direction: column;
                gap: 10px;
            }

            .fc .fc-toolbar-title {
                font-size: 1.2em;
            }

            .fc .fc-button {
                padding: 0.4em 0.8em;
                font-size: 0.85em;
            }
        }

        /* CALENDÁRIO DE BLOCOS - GRADE 4 COLUNAS */
        .time-block-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 3px;
            margin-bottom: 3px;
        }

        .time-block {
            height: 24px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
            padding: 0 4px;
        }

        .time-block:hover {
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 10;
        }

        /* Horário VAGO */
        .time-block.available {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .time-block.available:hover {
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
        }

        /* Horário OCUPADO */
        .time-block.occupied {
            background: linear-gradient(135deg, #04a4b7 0%, #0288a0 100%);
            color: white;
        }

        .time-block.occupied:hover {
            background: linear-gradient(135deg, #0288a0 0%, #026d7d 100%);
        }

        /* Status específicos */
        .time-block.status-completed {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            opacity: 0.6;
        }

        .time-block.status-cancelled {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            opacity: 0.6;
        }

        .time-block.status-no_show {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #333;
        }

        /* Horário BLOQUEADO (passou) */
        .time-block.blocked {
            background: repeating-linear-gradient(45deg,
                    #e9ecef,
                    #e9ecef 3px,
                    #dee2e6 3px,
                    #dee2e6 6px);
            cursor: not-allowed;
            color: #6c757d;
            font-size: 0.6rem;
        }

        .time-block.blocked:hover {
            transform: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Horário com INDISPONIBILIDADE (férias, bloqueio, etc) */
        .time-block.unavailable {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            cursor: not-allowed;
            color: white;
            font-size: 0.6rem;
            opacity: 0.85;
        }

        .time-block.unavailable:hover {
            transform: none;
            box-shadow: 0 2px 6px rgba(220, 53, 69, 0.4);
            opacity: 1;
        }

        /* Sem expediente (fora do horário de trabalho) */
        .time-block.no-working-hours {
            background: #f8f9fa;
            cursor: not-allowed;
            color: #adb5bd;
            font-size: 0.6rem;
            border: 1px dashed #dee2e6;
        }

        .time-block.no-working-hours:hover {
            transform: none;
            box-shadow: none;
        }

        /* Divisor de período */
        .period-divider {
            display: flex;
            align-items: center;
            margin: 15px 0 10px 0;
            gap: 8px;
        }

        .period-divider:first-child {
            margin-top: 0;
        }

        .period-divider-line {
            flex: 1;
            height: 2px;
            background: linear-gradient(to right, transparent, #04a4b7, transparent);
            opacity: 0.3;
        }

        .period-divider-text {
            font-size: 0.7rem;
            font-weight: 700;
            color: #04a4b7;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 10px;
            background: white;
        }

        /* Tooltip customizado */
        .time-block[data-toggle="tooltip"] {
            position: relative;
        }

        .no-sessions {
            text-align: center;
            padding: 30px 15px;
            color: #6c757d;
        }

        .no-sessions i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: 0.3;
        }

        /* Legenda de cores */
        .time-legend {
            display: flex;
            gap: 8px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .time-legend-item {
            display: flex;
            align-items: center;
            font-size: 0.7rem;
            color: #495057;
        }

        .time-legend-color {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            margin-right: 4px;
        }

        .legend-available {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        }

        .legend-occupied {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        }

        .legend-blocked {
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        }

        .legend-unavailable {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        /* Upcoming sessions */
        .upcoming-session {
            border-left: 3px solid #dee2e6;
            padding: 8px 12px;
            margin-bottom: 8px;
            background: white;
            border-radius: 4px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .upcoming-session:hover {
            background: #f8f9fa;
            border-left-color: var(--calendar-primary);
            transform: translateX(3px);
        }

        .upcoming-date {
            font-size: 0.7rem;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .upcoming-patient {
            font-weight: 600;
            color: #333;
            font-size: 0.85rem;
        }

        .upcoming-time {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 2px;
        }

        /* Scrollbar para timeline */
        #todayTimeline::-webkit-scrollbar,
        #upcomingSessions::-webkit-scrollbar {
            width: 6px;
        }

        #todayTimeline::-webkit-scrollbar-track,
        #upcomingSessions::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #todayTimeline::-webkit-scrollbar-thumb,
        #upcomingSessions::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        #todayTimeline::-webkit-scrollbar-thumb:hover,
        #upcomingSessions::-webkit-scrollbar-thumb:hover {
            background: #999;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h1 class="h4 mb-0">
                                    <i class="fas fa-calendar-alt text-primary mr-2"></i>
                                    Agenda de Sessões
                                </h1>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar"></i>
                                        </span>
                                    </div>
                                    <input type="date" id="dateJump" class="form-control form-control-sm"
                                        placeholder="Ir para data...">
                                    <div class="input-group-append">
                                        <x-ui.button type="button" variant="outline" size="sm"
                                            icon="fas fa-arrow-right" id="jumpToDate">
                                            Ir
                                        </x-ui.button>
                                    </div>
                                </div>
                                <small class="text-muted">Navegue para uma data específica</small>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="d-flex justify-content-end">
                                    <x-ui.button :href="tenant_route('sessions.history')" variant="outline" size="sm" icon="fas fa-history">
                                        Histórico
                                    </x-ui.button>
                                    <x-ui.button :href="tenant_route('sessions.create')" variant="primary" size="sm" icon="fas fa-plus">
                                        Nova Sessão
                                    </x-ui.button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendário e Timeline -->
        <div class="row">
            <!-- Calendário Principal -->
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-calendar mr-2 text-primary"></i>
                                Calendário
                            </h3>
                            <div class="badge badge-info" id="sessionCount">
                                <i class="fas fa-info-circle mr-1"></i>
                                Carregando...
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>

            <!-- Painel Lateral - Agenda do Dia -->
            <div class="col-lg-3">
                <!-- Card de Hoje -->
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-gradient-primary text-white p-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <x-ui.button type="button" variant="light" size="sm" icon="fas fa-chevron-left"
                                id="prevDay" title="Dia anterior"></x-ui.button>
                            <div class="text-center">
                                <h6 class="mb-0" id="todayDate">Hoje</h6>
                                <small id="todayWeekday">Carregando...</small>
                            </div>
                            <x-ui.button type="button" variant="light" size="sm" icon="fas fa-chevron-right"
                                id="nextDay" title="Pr�ximo dia"></x-ui.button>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="date" id="miniCalendarDate" class="form-control form-control-sm">
                            <div class="input-group-append">
                                <x-ui.button type="button" variant="light" size="sm" icon="fas fa-home" id="goToToday"
                                    title="Ir para hoje"></x-ui.button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <!-- Legenda -->
                        <div class="time-legend">
                            <div class="time-legend-item">
                                <div class="time-legend-color legend-available"></div>
                                <span>Vago</span>
                            </div>
                            <div class="time-legend-item">
                                <div class="time-legend-color legend-occupied"></div>
                                <span>Ocupado</span>
                            </div>
                            <div class="time-legend-item">
                                <div class="time-legend-color legend-unavailable"></div>
                                <span>Indisponível</span>
                            </div>
                            <div class="time-legend-item">
                                <div class="time-legend-color legend-blocked"></div>
                                <span>Passou</span>
                            </div>
                        </div>

                        <!-- Grade de Horários -->
                        <div id="todayTimeline" style="max-height: 600px; overflow-y: auto;">
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                                <p class="small">Carregando horários...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card de Próximas Sessões -->
                <div class="card shadow-sm">
                    <div class="card-header bg-gradient-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-day mr-2"></i>
                            Próximas 7 Dias
                        </h5>
                    </div>
                    <div class="card-body p-2" id="upcomingSessions" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                            <p class="small">Carregando...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Criação de Sessão -->
    <div class="modal fade" id="createSessionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <form id="createSessionForm">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle mr-2"></i>Nova Sessão
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Paciente <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="create_patient_id" class="form-control" required>
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Profissional <span class="text-danger">*</span></label>
                                    <select name="user_id" id="create_user_id" class="form-control" required>
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Data <span class="text-danger">*</span></label>
                                    <input type="date" name="scheduled_date" id="create_scheduled_date"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Horário <span class="text-danger">*</span></label>
                                    <input type="time" name="scheduled_time" id="create_scheduled_time"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Duração (min)</label>
                                    <input type="number" name="duration" id="create_duration" class="form-control"
                                        value="60" min="15" max="480">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tipo</label>
                                    <select name="type" id="create_type" class="form-control">
                                        <option value="">Selecione...</option>
                                        <option value="presencial">Presencial</option>
                                        <option value="online">Online</option>
                                        <option value="domiciliar">Domiciliar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Objetivos da Sessão</label>
                                    <textarea name="objectives" id="create_objectives" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Atividades Planejadas</label>
                                    <textarea name="activities" id="create_activities" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-ui.button type="button" variant="light" size="sm" icon="fas fa-times"
                            data-dismiss="modal">
                            Cancelar
                        </x-ui.button>
                        <x-ui.button type="submit" variant="primary" size="sm" icon="fas fa-save">
                            Agendar Sess�o
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Edição de Sessão -->
    <div class="modal fade" id="editSessionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <form id="editSessionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_session_id">

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">
                            <i class="fas fa-edit mr-2"></i>Editar Sessão
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Badge de Status -->
                        <div class="alert alert-info mb-3">
                            <strong>Status:</strong> <span id="edit_status_badge"></span>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Paciente <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="edit_patient_id" class="form-control" required>
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Profissional <span class="text-danger">*</span></label>
                                    <select name="user_id" id="edit_user_id" class="form-control" required>
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Data <span class="text-danger">*</span></label>
                                    <input type="date" name="scheduled_date" id="edit_scheduled_date"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Horário <span class="text-danger">*</span></label>
                                    <input type="time" name="scheduled_time" id="edit_scheduled_time"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Duração (min)</label>
                                    <input type="number" name="duration" id="edit_duration" class="form-control"
                                        min="15" max="480">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tipo</label>
                                    <select name="type" id="edit_type" class="form-control">
                                        <option value="">Selecione...</option>
                                        <option value="presencial">Presencial</option>
                                        <option value="online">Online</option>
                                        <option value="domiciliar">Domiciliar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Objetivos da Sessão</label>
                                    <textarea name="objectives" id="edit_objectives" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Atividades Planejadas</label>
                                    <textarea name="activities" id="edit_activities" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Observações</label>
                                    <textarea name="observations" id="edit_observations" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Planejamento para Próxima Sessão</label>
                                    <textarea name="next_session_plan" id="edit_next_session_plan" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-ui.button type="button" variant="danger" size="sm" icon="fas fa-trash"
                            id="deleteSessionBtn">
                            Excluir
                        </x-ui.button>
                        <x-ui.button type="button" variant="light" size="sm" icon="fas fa-times"
                            data-dismiss="modal">
                            Cancelar
                        </x-ui.button>
                        <x-ui.button type="submit" variant="primary" size="sm" icon="fas fa-save">
                            Salvar Altera��es
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/moment/moment.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment/locale/pt-br.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/pt-br.global.min.js"></script>
    <script>
        $(document).ready(function() {
            // Configurar moment.js para português
            moment.locale('pt-br');

            var baseUrl = '{{ tenant_route('sessions.index') }}';
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'pt-br',
                timeZone: 'America/Sao_Paulo',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                initialView: 'timeGridWeek',
                navLinks: true,
                selectable: true,
                selectMirror: true,
                editable: true,
                dayMaxEvents: true,
                slotMinTime: '07:00:00',
                slotMaxTime: '20:00:00',
                allDaySlot: false,
                height: 'auto',

                events: {
                    url: '{{ tenant_route('sessions.events') }}',
                    success: function(events) {
                        updateSessionCount(events.length);
                    },
                    failure: function() {
                        alert('Erro ao carregar os eventos!');
                        $('#sessionCount').html('<i class="fas fa-exclamation-triangle mr-1"></i>Erro');
                    }
                },

                // Click em um evento - Abrir modal de edição
                eventClick: function(info) {
                    var event = info.event;
                    openEditModal(event);
                },

                // Selecionar período - Abrir modal de criação
                select: function(info) {
                    var selectedDate = moment(info.start).format('YYYY-MM-DD');
                    var selectedTime = moment(info.start).format('HH:mm');
                    openCreateModal(selectedDate, selectedTime);
                    calendar.unselect();
                },

                // Customizar visualização em lista
                eventDidMount: function(info) {
                    // Adicionar tooltip
                    $(info.el).tooltip({
                        title: info.event.extendedProps.patient_name + ' - ' +
                            info.event.extendedProps.professional_name,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });

                    // Se for visualização de lista, adicionar mais informações
                    if (info.view.type === 'listWeek') {
                        var props = info.event.extendedProps;
                        var statusColor = props.status === 'scheduled' ? 'primary' :
                            props.status === 'completed' ? 'success' :
                            props.status === 'cancelled' ? 'danger' :
                            props.status === 'no_show' ? 'warning' : 'secondary';

                        $(info.el).find('.fc-list-event-title').append(
                            '<br><small class="text-muted">' +
                            '<i class="fas fa-user mr-1"></i>' + props.professional_name +
                            ' | <i class="fas fa-clock mr-1"></i>' + (props.duration || 60) +
                            ' min' +
                            ' | <span class="badge badge-' + statusColor + ' badge-sm">' +
                            props.status_label + '</span>' +
                            (props.type_label ? ' | <i class="fas fa-map-marker-alt mr-1"></i>' +
                                props.type_label : '') +
                            '</small>'
                        );
                    }
                },

                // Arrastar e soltar (mudar data/hora)
                eventDrop: function(info) {
                    updateEventDateTime(info.event);
                },

                // Redimensionar (mudar duração)
                eventResize: function(info) {
                    updateEventDateTime(info.event);
                }
            });

            calendar.render();

            // Variável para data selecionada no mini calendário
            var selectedMiniDate = moment();

            // Carregar timeline inicial
            loadDayTimeline(selectedMiniDate);
            loadUpcomingSessions();

            // Inicializar input de data
            $('#miniCalendarDate').val(selectedMiniDate.format('YYYY-MM-DD'));

            // Navegação do mini calendário
            $('#prevDay').on('click', function() {
                selectedMiniDate.subtract(1, 'day');
                updateMiniCalendar();
            });

            $('#nextDay').on('click', function() {
                selectedMiniDate.add(1, 'day');
                updateMiniCalendar();
            });

            $('#goToToday').on('click', function() {
                selectedMiniDate = moment();
                updateMiniCalendar();
            });

            $('#miniCalendarDate').on('change', function() {
                var newDate = $(this).val();
                if (newDate) {
                    selectedMiniDate = moment(newDate);
                    updateMiniCalendar();
                }
            });

            function updateMiniCalendar() {
                $('#miniCalendarDate').val(selectedMiniDate.format('YYYY-MM-DD'));
                loadDayTimeline(selectedMiniDate);
            }

            // Botão para ir para data específica
            $('#jumpToDate').on('click', function() {
                var selectedDate = $('#dateJump').val();
                if (selectedDate) {
                    calendar.gotoDate(selectedDate);
                    // Mudar para visualização de dia se não estiver
                    calendar.changeView('timeGridDay');
                } else {
                    alert('Por favor, selecione uma data');
                }
            });

            // Permitir Enter no campo de data
            $('#dateJump').on('keypress', function(e) {
                if (e.which === 13) {
                    $('#jumpToDate').click();
                }
            });

            // Definir data de hoje como padrão
            var today = new Date().toISOString().split('T')[0];
            $('#dateJump').val(today);

            // Função para atualizar contador de sessões
            function updateSessionCount(count) {
                var badge = $('#sessionCount');
                if (count === 0) {
                    badge.removeClass('badge-info').addClass('badge-secondary');
                    badge.html('<i class="fas fa-calendar-times mr-1"></i>Nenhuma sessão');
                } else if (count === 1) {
                    badge.removeClass('badge-secondary').addClass('badge-info');
                    badge.html('<i class="fas fa-calendar-check mr-1"></i>1 sessão');
                } else {
                    badge.removeClass('badge-secondary').addClass('badge-info');
                    badge.html('<i class="fas fa-calendar-check mr-1"></i>' + count + ' sessões');
                }
            }

            // Função para atualizar evento (drag/resize)
            function updateEventDateTime(event) {
                var scheduledAt = moment(event.start).format('YYYY-MM-DD HH:mm:ss');
                var duration = moment(event.end).diff(moment(event.start), 'minutes');

                $.ajax({
                    url: baseUrl.replace('/sessoes', '/sessoes/' + event.id + '/update-event'),
                    method: 'PUT',
                    data: {
                        scheduled_at: scheduledAt,
                        duration: duration,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Atualizar timeline
                        loadDayTimeline(selectedMiniDate);
                        loadUpcomingSessions();
                        // Feedback visual
                        $(document).Toasts('create', {
                            title: 'Sucesso',
                            body: 'Sessão atualizada!',
                            class: 'bg-success',
                            autohide: true,
                            delay: 3000,
                        });
                    },
                    error: function(xhr) {
                        alert('Erro ao atualizar sessão: ' +
                            (xhr.responseJSON?.error || 'Erro desconhecido'));
                        calendar.refetchEvents();
                    }
                });
            }

            // ===== CARREGAR DADOS DOS SELECTS =====
            function loadPatientsAndProfessionals() {
                // Carregar pacientes
                $.ajax({
                    url: '{{ tenant_route('patients.index') }}',
                    success: function(response) {
                        // Implementar depois
                    }
                });
            }

            // Carregar pacientes e profissionais via API temporária
            @php
                $tenantId = tenant_id();
                $patients = \App\Models\Patient::where('is_active', true)
                    ->orderBy('name')
                    ->get(['id', 'name']);

                // Filtrar profissionais baseado no papel do usuário
                $professionalsQuery = \App\Models\User::where('tenant_id', $tenantId)->where('is_active', true);

                if (auth()->user()->isProfessional()) {
                    // Profissional vê apenas a si mesmo
                    $professionalsQuery->where('id', auth()->id());
                } elseif (auth()->user()->isAttendant()) {
                    // Atendente vê apenas profissionais vinculados com permissão de visualização
                    $assignedProfessionalIds = auth()->user()->assignedProfessionals()->wherePivot('can_view_schedule', true)->pluck('professional_id')->toArray();
                    $professionalsQuery->whereIn('id', $assignedProfessionalIds);
                }
                // Admin vê todos (sem filtro adicional)

                $professionals = $professionalsQuery->orderBy('name')->get(['id', 'name']);
            @endphp
            var patients = @json($patients);
            var professionals = @json($professionals);

            // Preencher selects
            function populateSelects() {
                ['create', 'edit'].forEach(function(prefix) {
                    var patientSelect = $('#' + prefix + '_patient_id');
                    var userSelect = $('#' + prefix + '_user_id');

                    patientSelect.empty().append('<option value="">Selecione...</option>');
                    userSelect.empty().append('<option value="">Selecione...</option>');

                    patients.forEach(function(patient) {
                        patientSelect.append('<option value="' + patient.id + '">' + patient.name +
                            '</option>');
                    });

                    professionals.forEach(function(user) {
                        userSelect.append('<option value="' + user.id + '">' + user.name +
                            '</option>');
                    });
                });
            }

            populateSelects();

            // ===== MODAL DE CRIAÇÃO =====
            function openCreateModal(date, time) {
                $('#createSessionForm')[0].reset();
                $('#create_scheduled_date').val(date || new Date().toISOString().split('T')[0]);
                $('#create_scheduled_time').val(time || '08:00');
                $('#create_user_id').val('{{ auth()->id() }}');
                $('#createSessionModal').modal('show');
            }

            // Submit formulário de criação
            $('#createSessionForm').on('submit', function(e) {
                e.preventDefault();

                var formData = $(this).serializeArray();
                var data = {};
                formData.forEach(function(field) {
                    data[field.name] = field.value;
                });

                // Combinar data e hora
                data.scheduled_at = data.scheduled_date + ' ' + data.scheduled_time + ':00';

                $.ajax({
                    url: baseUrl.replace('/sessoes', '/sessoes/criar'),
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        $('#createSessionModal').modal('hide');
                        calendar.refetchEvents();
                        loadDayTimeline(selectedMiniDate);
                        loadUpcomingSessions();
                        $(document).Toasts('create', {
                            title: 'Sucesso!',
                            body: 'Sessão agendada com sucesso!',
                            class: 'bg-success',
                            autohide: true,
                            delay: 3000,
                        });
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON?.errors;
                        var message = 'Erro ao criar sessão';
                        if (errors) {
                            message = Object.values(errors).flat().join('<br>');
                        }
                        alert(message);
                    }
                });
            });

            // ===== MODAL DE EDIÇÃO =====
            function openEditModal(event) {
                var props = event.extendedProps;

                $('#edit_session_id').val(event.id);
                $('#edit_patient_id').val(props.patient_id);
                $('#edit_user_id').val(props.professional_id);
                $('#edit_scheduled_date').val(moment(event.start).format('YYYY-MM-DD'));
                $('#edit_scheduled_time').val(moment(event.start).format('HH:mm'));
                $('#edit_duration').val(props.duration || 60);
                $('#edit_type').val(props.type || '');

                // Carregar dados completos da sessão
                $.ajax({
                    url: baseUrl.replace('/sessoes', '/sessoes/' + event.id),
                    success: function(session) {
                        $('#edit_objectives').val(session.objectives || '');
                        $('#edit_activities').val(session.activities || '');
                        $('#edit_observations').val(session.observations || '');
                        $('#edit_next_session_plan').val(session.next_session_plan || '');

                        var statusBadge = '<span class="badge badge-' +
                            (session.status === 'scheduled' ? 'primary' :
                                session.status === 'completed' ? 'success' :
                                session.status === 'cancelled' ? 'danger' :
                                session.status === 'no_show' ? 'warning' : 'secondary') +
                            '">' + props.status_label + '</span>';
                        $('#edit_status_badge').html(statusBadge);
                    }
                });

                $('#editSessionModal').modal('show');
            }

            // Submit formulário de edição
            $('#editSessionForm').on('submit', function(e) {
                e.preventDefault();

                var sessionId = $('#edit_session_id').val();
                var formData = $(this).serializeArray();
                var data = {};
                formData.forEach(function(field) {
                    if (field.name !== '_token' && field.name !== '_method') {
                        data[field.name] = field.value;
                    }
                });

                // Combinar data e hora
                data.scheduled_at = data.scheduled_date + ' ' + data.scheduled_time + ':00';
                data._token = '{{ csrf_token() }}';
                data._method = 'PUT';

                $.ajax({
                    url: baseUrl.replace('/sessoes', '/sessoes/' + sessionId),
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        $('#editSessionModal').modal('hide');
                        calendar.refetchEvents();
                        loadDayTimeline(selectedMiniDate);
                        loadUpcomingSessions();
                        $(document).Toasts('create', {
                            title: 'Sucesso!',
                            body: 'Sessão atualizada com sucesso!',
                            class: 'bg-success',
                            autohide: true,
                            delay: 3000,
                        });
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON?.errors;
                        var message = 'Erro ao atualizar sessão';
                        if (errors) {
                            message = Object.values(errors).flat().join('<br>');
                        }
                        alert(message);
                    }
                });
            });

            // ===== EXCLUIR SESSÃO =====
            $('#deleteSessionBtn').on('click', function() {
                if (!confirm('Tem certeza que deseja excluir esta sessão?')) {
                    return;
                }

                var sessionId = $('#edit_session_id').val();

                $.ajax({
                    url: baseUrl.replace('/sessoes', '/sessoes/' + sessionId),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        $('#editSessionModal').modal('hide');
                        calendar.refetchEvents();
                        loadDayTimeline(selectedMiniDate);
                        loadUpcomingSessions();
                        $(document).Toasts('create', {
                            title: 'Sucesso!',
                            body: 'Sessão excluída com sucesso!',
                            class: 'bg-success',
                            autohide: true,
                            delay: 3000,
                        });
                    },
                    error: function(xhr) {
                        alert('Erro ao excluir sessão: ' + (xhr.responseJSON?.error ||
                            'Erro desconhecido'));
                    }
                });
            });

            // ===== GRADE DE HORÁRIOS DO DIA =====
            function loadDayTimeline(dateMoment) {
                var dateStr = dateMoment.format('YYYY-MM-DD');
                var dateStart = dateStr + ' 00:00:00';
                var dateEnd = dateStr + ' 23:59:59';

                // Atualizar header com data selecionada
                var isToday = dateMoment.isSame(moment(), 'day');
                var dateLabel = isToday ? 'Hoje' : dateMoment.format('DD/MM/YYYY');
                $('#todayDate').text(dateLabel);
                $('#todayWeekday').text(dateMoment.format('dddd').toUpperCase());

                // Buscar eventos (obrigatório)
                // Construir URLs baseadas na URL atual
                var baseUrl = window.location.origin;
                var eventsApiUrl = baseUrl + '/sessoes/events';
                var unavailApiUrl = baseUrl + '/api/indisponibilidades';
                var schedulesApiUrl = baseUrl + '/api/horarios';

                $.ajax({
                    url: eventsApiUrl,
                    data: {
                        start: dateStart,
                        end: dateEnd
                    },
                    success: function(events) {
                        // Buscar indisponibilidades e horários de trabalho
                        $.ajax({
                            url: unavailApiUrl,
                            data: {
                                date: dateStr
                            },
                            success: function(unavailabilities) {
                                // Buscar horários de trabalho
                                $.ajax({
                                    url: schedulesApiUrl,
                                    data: {
                                        date: dateStr
                                    },
                                    success: function(schedules) {
                                        renderDayTimeline(events,
                                            unavailabilities, schedules,
                                            dateMoment);
                                    },
                                    error: function() {
                                        // Se falhar, renderiza sem horários de trabalho
                                        renderDayTimeline(events,
                                            unavailabilities, [], dateMoment
                                        );
                                    }
                                });
                            },
                            error: function() {
                                // Se falhar indisponibilidades, ainda busca horários
                                $.ajax({
                                    url: schedulesApiUrl,
                                    data: {
                                        date: dateStr
                                    },
                                    success: function(schedules) {
                                        renderDayTimeline(events, [], schedules,
                                            dateMoment);
                                    },
                                    error: function() {
                                        renderDayTimeline(events, [], [],
                                            dateMoment);
                                    }
                                });
                            }
                        });
                    },
                    error: function() {
                        $('#todayTimeline').html(
                            '<div class="no-sessions">' +
                            '<i class="fas fa-exclamation-circle"></i>' +
                            '<p class="mb-0">Erro ao carregar horários</p>' +
                            '</div>'
                        );
                    }
                });
            }

            function renderDayTimeline(events, unavailabilities, schedules, dateMoment) {
                var container = $('#todayTimeline');
                container.empty();

                var dateStr = dateMoment.format('YYYY-MM-DD');
                var now = moment();
                var isToday = dateMoment.isSame(now, 'day');
                var isPastDay = dateMoment.isBefore(now, 'day');

                // Configuração de horários (7:00 às 20:00, slots de 30 min)
                var startHour = 7;
                var endHour = 20;
                var slotDuration = 30; // minutos
                var blocksPerRow = 4;

                // Criar mapa de eventos por horário
                var eventsByTime = {};
                if (events && events.length > 0) {
                    events.forEach(function(event) {
                        var startTime = moment(event.start).format('HH:mm');
                        eventsByTime[startTime] = event;
                    });
                }

                // Função para verificar se um horário está dentro do horário de trabalho
                function isWithinWorkingHours(timeStr) {
                    // Se não há horários configurados, considera sem expediente
                    if (!schedules || schedules.length === 0) {
                        return false;
                    }

                    var slotTime = moment(dateStr + ' ' + timeStr);

                    for (var i = 0; i < schedules.length; i++) {
                        var schedule = schedules[i];
                        var scheduleStart = moment(dateStr + ' ' + schedule.start_time);
                        var scheduleEnd = moment(dateStr + ' ' + schedule.end_time);

                        if (slotTime.isSameOrAfter(scheduleStart) && slotTime.isBefore(scheduleEnd)) {
                            return true;
                        }
                    }

                    return false;
                }

                // Função para verificar se um horário está dentro de uma indisponibilidade
                function isTimeUnavailable(timeStr) {
                    if (!unavailabilities || unavailabilities.length === 0) {
                        return null;
                    }

                    var slotTime = moment(dateStr + ' ' + timeStr);

                    for (var i = 0; i < unavailabilities.length; i++) {
                        var unavail = unavailabilities[i];

                        // Se é o dia todo, está bloqueado
                        if (unavail.all_day) {
                            return unavail;
                        }

                        // Verificar horários específicos
                        if (unavail.start_time && unavail.end_time) {
                            var unavailStart = moment(dateStr + ' ' + unavail.start_time);
                            var unavailEnd = moment(dateStr + ' ' + unavail.end_time);

                            if (slotTime.isSameOrAfter(unavailStart) && slotTime.isBefore(unavailEnd)) {
                                return unavail;
                            }
                        }
                    }

                    return null;
                }

                // Gerar todos os slots de horário
                var currentTime = moment(dateStr + ' ' + startHour + ':00:00');
                var endTime = moment(dateStr + ' ' + endHour + ':00:00');
                var lastPeriod = '';
                var row = null;
                var blockCount = 0;

                while (currentTime.isBefore(endTime) || currentTime.isSame(endTime)) {
                    var hour = currentTime.hour();
                    var timeStr = currentTime.format('HH:mm');
                    var slotEvent = eventsByTime[timeStr];

                    // Adicionar divisores de período
                    var currentPeriod = '';
                    if (hour >= 7 && hour < 12) {
                        currentPeriod = 'morning';
                    } else if (hour >= 12 && hour < 18) {
                        currentPeriod = 'afternoon';
                    } else {
                        currentPeriod = 'evening';
                    }

                    if (currentPeriod !== lastPeriod) {
                        // Completar linha anterior se existir
                        if (row && blockCount > 0) {
                            container.append(row);
                            row = null;
                            blockCount = 0;
                        }

                        var periodLabel = currentPeriod === 'morning' ? 'MANHÃ' :
                            currentPeriod === 'afternoon' ? 'TARDE' : 'NOITE';
                        container.append(
                            '<div class="period-divider">' +
                            '<div class="period-divider-line"></div>' +
                            '<div class="period-divider-text">' + periodLabel + '</div>' +
                            '<div class="period-divider-line"></div>' +
                            '</div>'
                        );
                        lastPeriod = currentPeriod;
                    }

                    // Criar nova linha a cada 4 blocos
                    if (blockCount === 0) {
                        row = $('<div class="time-block-row"></div>');
                    }

                    // Verificar se o horário já passou
                    // Se é dia passado, todos passaram. Se é hoje, verifica o horário. Se é futuro, nenhum passou.
                    var isPast = isPastDay || (isToday && currentTime.isBefore(now));

                    // Verificar se há indisponibilidade neste horário
                    var unavailability = isTimeUnavailable(timeStr);

                    // Criar bloco direto (sem célula wrapper)
                    var block;
                    if (slotEvent) {
                        // HORÁRIO OCUPADO
                        block = renderOccupiedBlock(slotEvent, timeStr);
                    } else if (unavailability) {
                        // HORÁRIO COM INDISPONIBILIDADE (bloqueado)
                        block = renderUnavailableBlock(timeStr, unavailability);
                    } else if (isPast) {
                        // HORÁRIO JÁ PASSOU (bloqueado)
                        block = renderBlockedBlock(timeStr);
                    } else if (!isWithinWorkingHours(timeStr)) {
                        // FORA DO HORÁRIO DE TRABALHO (sem expediente)
                        block = renderNoWorkingHoursBlock(timeStr);
                    } else {
                        // HORÁRIO VAGO (disponível)
                        block = renderAvailableBlock(timeStr, dateStr);
                    }

                    row.append(block);
                    blockCount++;

                    // Adicionar linha ao container quando completar 4 blocos
                    if (blockCount === blocksPerRow) {
                        container.append(row);
                        row = null;
                        blockCount = 0;
                    }

                    currentTime.add(slotDuration, 'minutes');
                }

                // Adicionar última linha se não estiver completa
                if (row && blockCount > 0) {
                    container.append(row);
                }

                // Inicializar tooltips com HTML habilitado
                $('[data-toggle="tooltip"]').tooltip({
                    html: true,
                    trigger: 'hover'
                });
            }

            function renderOccupiedBlock(event, timeStr) {
                var props = event.extendedProps;
                var startTime = moment(event.start).format('HH:mm');
                var endTime = moment(event.end).format('HH:mm');

                var statusClass = 'status-' + props.status;

                var typeIcon = props.type === 'presencial' ? 'building' :
                    props.type === 'online' ? 'video' :
                    props.type === 'domiciliar' ? 'home' : 'map-marker-alt';

                // Tooltip com todos os detalhes
                var tooltipText =
                    'Horário: ' + startTime + ' - ' + endTime + '\n' +
                    'Paciente: ' + event.title + '\n' +
                    'Profissional: ' + props.professional_name + '\n' +
                    'Status: ' + props.status_label +
                    (props.type_label ? '\nTipo: ' + props.type_label : '');

                var block = $('<div class="time-block occupied ' + statusClass + '" ' +
                    'data-event-id="' + event.id + '" ' +
                    'data-toggle="tooltip" ' +
                    'data-placement="top" ' +
                    'data-html="true" ' +
                    'title="' + tooltipText.replace(/\n/g, '<br>') + '">' +
                    timeStr +
                    '</div>');

                return block;
            }

            function renderAvailableBlock(timeStr, date) {
                var block = $('<div class="time-block available" ' +
                    'data-time="' + timeStr + '" ' +
                    'data-date="' + date + '" ' +
                    'data-toggle="tooltip" ' +
                    'data-placement="top" ' +
                    'title="Horário disponível - Clique para agendar">' +
                    timeStr +
                    '</div>');

                return block;
            }

            function renderBlockedBlock(timeStr) {
                var block = $('<div class="time-block blocked" ' +
                    'data-toggle="tooltip" ' +
                    'data-placement="top" ' +
                    'title="Horário indisponível">' +
                    timeStr +
                    '</div>');

                return block;
            }

            function renderNoWorkingHoursBlock(timeStr) {
                var block = $('<div class="time-block no-working-hours" ' +
                    'data-toggle="tooltip" ' +
                    'data-placement="top" ' +
                    'title="Sem expediente neste horário">' +
                    timeStr +
                    '</div>');

                return block;
            }

            function renderUnavailableBlock(timeStr, unavailability) {
                var tooltipText =
                    'BLOQUEADO' + '\n' +
                    'Motivo: ' + unavailability.type_label + '\n' +
                    'Profissional: ' + (unavailability.professional_name || '-') +
                    (unavailability.reason ? '\nObs: ' + unavailability.reason : '');

                var block = $('<div class="time-block unavailable" ' +
                    'data-toggle="tooltip" ' +
                    'data-placement="top" ' +
                    'data-html="true" ' +
                    'title="' + tooltipText.replace(/\n/g, '<br>') + '">' +
                    timeStr +
                    '</div>');

                return block;
            }

            // Eventos de click nos blocos
            $(document).on('click', '.time-block.available', function() {
                var time = $(this).data('time');
                var date = $(this).data('date');
                openCreateModal(date, time);
            });

            $(document).on('click', '.time-block.occupied', function() {
                var eventId = $(this).data('event-id');
                var event = calendar.getEventById(eventId);
                if (event) {
                    openEditModal(event);
                }
            });

            // ===== PRÓXIMAS SESSÕES (7 DIAS) =====
            function loadUpcomingSessions() {
                var tomorrow = moment().add(1, 'day').format('YYYY-MM-DD');
                var nextWeek = moment().add(7, 'days').format('YYYY-MM-DD');
                var tomorrowStart = tomorrow + ' 00:00:00';
                var nextWeekEnd = nextWeek + ' 23:59:59';

                var baseUrl = window.location.origin;
                var eventsApiUrl = baseUrl + '/sessoes/events';

                $.ajax({
                    url: eventsApiUrl,
                    data: {
                        start: tomorrowStart,
                        end: nextWeekEnd
                    },
                    success: function(events) {
                        renderUpcomingSessions(events);
                    },
                    error: function() {
                        $('#upcomingSessions').html(
                            '<div class="no-sessions">' +
                            '<i class="fas fa-exclamation-circle"></i>' +
                            '<p class="mb-0 small">Erro ao carregar</p>' +
                            '</div>'
                        );
                    }
                });
            }

            function renderUpcomingSessions(events) {
                var container = $('#upcomingSessions');
                container.empty();

                if (!events || events.length === 0) {
                    container.html(
                        '<div class="no-sessions">' +
                        '<i class="fas fa-calendar-check"></i>' +
                        '<p class="mb-0 small">Nenhuma sessão agendada</p>' +
                        '</div>'
                    );
                    return;
                }

                // Ordenar por data/hora
                events.sort(function(a, b) {
                    return new Date(a.start) - new Date(b.start);
                });

                // Agrupar por data
                var groupedByDate = {};
                events.forEach(function(event) {
                    var date = moment(event.start).format('YYYY-MM-DD');
                    if (!groupedByDate[date]) {
                        groupedByDate[date] = [];
                    }
                    groupedByDate[date].push(event);
                });

                // Renderizar agrupado por data
                Object.keys(groupedByDate).forEach(function(date) {
                    var dateSessions = groupedByDate[date];
                    var dateLabel = moment(date).format('ddd, DD/MM');

                    dateSessions.forEach(function(event) {
                        var time = moment(event.start).format('HH:mm');
                        var props = event.extendedProps;

                        var html = '<div class="upcoming-session" data-event-id="' + event
                            .id + '">' +
                            '<div class="upcoming-date">' + dateLabel + '</div>' +
                            '<div class="upcoming-patient">' + event.title + '</div>' +
                            '<div class="upcoming-time">' +
                            '<i class="fas fa-clock mr-1"></i>' + time +
                            ' • ' + props.professional_name +
                            '</div>' +
                            '</div>';

                        container.append(html);
                    });
                });

                // Adicionar evento de click
                $('.upcoming-session').on('click', function() {
                    var eventId = $(this).data('event-id');
                    var event = calendar.getEventById(eventId);
                    if (event) {
                        openEditModal(event);
                    }
                });
            }
        });
    </script>
@endpush
