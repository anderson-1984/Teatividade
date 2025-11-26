@extends('tenant.layouts.app')

@section('title', 'Editar Sessão')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <h1 class="h3 mb-0">
                    <i class="fas fa-edit mr-2"></i>Editar Sessão
                </h1>
            </div>
        </div>

        <form action="{{ tenant_route('sessions.update', $session) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header bg-warning">
                    <i class="fas fa-calendar-edit mr-2"></i> Informações da Sessão
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <x-forms.select
                                name="patient_id"
                                label="Paciente"
                                placeholder="Selecione o paciente"
                                :options="$patients->pluck('name', 'id')->toArray()"
                                :selected="old('patient_id', $session->patient_id)"
                                required />
                        </div>

                        <div class="col-md-6">
                            <x-forms.select
                                name="user_id"
                                label="Profissional"
                                placeholder="Selecione o profissional"
                                :options="$professionals->pluck('name', 'id')->toArray()"
                                :selected="old('user_id', $session->user_id)"
                                required />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <x-forms.input
                                type="date"
                                name="scheduled_date"
                                label="Data"
                                :value="old('scheduled_date', $session->scheduled_at->format('Y-m-d'))"
                                required />
                        </div>

                        <div class="col-md-3">
                            <x-forms.input
                                type="time"
                                name="scheduled_time"
                                label="Horário"
                                :value="old('scheduled_time', $session->scheduled_at->format('H:i'))"
                                required />
                        </div>

                        <div class="col-md-2">
                            <x-forms.input
                                type="number"
                                name="duration"
                                label="Duração (min)"
                                :value="old('duration', $session->duration ?? 60)"
                                min="15"
                                max="480"
                                placeholder="60" />
                        </div>

                        <div class="col-md-3">
                            <x-forms.select
                                name="type"
                                label="Tipo de Atendimento"
                                placeholder="Selecione..."
                                :options="[
                                    'presencial' => 'Presencial',
                                    'online' => 'Online',
                                    'domiciliar' => 'Domiciliar',
                                ]"
                                :selected="old('type', $session->type)" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-forms.textarea
                                name="objectives"
                                label="Objetivos da Sessão"
                                rows="3"
                                placeholder="Descreva os objetivos desta sessão..."
                                :value="old('objectives', $session->objectives)" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-forms.textarea
                                name="activities"
                                label="Atividades Planejadas"
                                rows="3"
                                placeholder="Liste as atividades planejadas para esta sessão..."
                                :value="old('activities', $session->activities)" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-forms.textarea
                                name="observations"
                                label="Observações"
                                rows="3"
                                placeholder="Observações sobre a sessão..."
                                :value="old('observations', $session->observations)" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-forms.textarea
                                name="next_session_plan"
                                label="Planejamento para Próxima Sessão"
                                rows="3"
                                placeholder="O que planejar para a próxima sessão..."
                                :value="old('next_session_plan', $session->next_session_plan)" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ tenant_route('sessions.show', $session) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                </a>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-save mr-1"></i> Salvar Alterações
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Combinar data e hora em scheduled_at antes de enviar
        $('form').on('submit', function(e) {
            var date = $('input[name="scheduled_date"]').val();
            var time = $('input[name="scheduled_time"]').val();

            if (date && time) {
                var scheduledAt = date + ' ' + time + ':00';
                $('<input>').attr({
                    type: 'hidden',
                    name: 'scheduled_at',
                    value: scheduledAt
                }).appendTo(this);
            }
        });
    </script>
@endpush
