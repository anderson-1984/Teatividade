@extends('tenant.layouts.app')

@section('title', 'Editar Indisponibilidade')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-edit text-primary mr-2"></i>
                            Editar Indisponibilidade: {{ $professional->name }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ tenant_route('professionals.unavailabilities.update', [$professional, $unavailability]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Informações da Indisponibilidade</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="type">Tipo <span class="text-danger">*</span></label>
                                <select name="type"
                                        id="type"
                                        class="form-control @error('type') is-invalid @enderror"
                                        required>
                                    <option value="">Selecione...</option>
                                    @foreach($types as $value => $label)
                                        <option value="{{ $value }}"
                                                {{ old('type', $unavailability->type) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Data Inicial <span class="text-danger">*</span></label>
                                        <input type="date"
                                               name="start_date"
                                               id="start_date"
                                               class="form-control @error('start_date') is-invalid @enderror"
                                               value="{{ old('start_date', $unavailability->start_date->format('Y-m-d')) }}"
                                               required>
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">Data Final <span class="text-danger">*</span></label>
                                        <input type="date"
                                               name="end_date"
                                               id="end_date"
                                               class="form-control @error('end_date') is-invalid @enderror"
                                               value="{{ old('end_date', $unavailability->end_date->format('Y-m-d')) }}"
                                               required>
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="partial_day"
                                           {{ !$unavailability->is_all_day ? 'checked' : '' }}
                                           onchange="toggleTimeFields()">
                                    <label class="custom-control-label" for="partial_day">
                                        Apenas parte do dia (especificar horários)
                                    </label>
                                </div>
                            </div>

                            <div id="time_fields" class="row" style="display: {{ !$unavailability->is_all_day ? 'flex' : 'none' }};">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_time">Horário Inicial</label>
                                        <input type="time"
                                               name="start_time"
                                               id="start_time"
                                               class="form-control @error('start_time') is-invalid @enderror"
                                               value="{{ old('start_time', $unavailability->start_time ? substr($unavailability->start_time, 0, 5) : '') }}">
                                        @error('start_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_time">Horário Final</label>
                                        <input type="time"
                                               name="end_time"
                                               id="end_time"
                                               class="form-control @error('end_time') is-invalid @enderror"
                                               value="{{ old('end_time', $unavailability->end_time ? substr($unavailability->end_time, 0, 5) : '') }}">
                                        @error('end_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="title">Título/Motivo</label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $unavailability->title) }}"
                                       placeholder="Ex: Férias de verão, Treinamento em ABA, etc.">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="notes">Observações</label>
                                <textarea name="notes"
                                          id="notes"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Informações adicionais (opcional)">{{ old('notes', $unavailability->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Configurações
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="auto_cancel_sessions"
                                           name="auto_cancel_sessions"
                                           value="1"
                                           {{ old('auto_cancel_sessions', $unavailability->auto_cancel_sessions) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="auto_cancel_sessions">
                                        Cancelar sessões automaticamente
                                    </label>
                                </div>
                                <small class="text-muted">
                                    Se marcado, sessões agendadas neste período serão automaticamente canceladas
                                </small>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Importante:</strong> Esta indisponibilidade bloqueará automaticamente novos agendamentos no período especificado.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <a href="{{ tenant_route('professionals.unavailabilities.show', [$professional, $unavailability]) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Salvar Alterações
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function toggleTimeFields() {
    const checkbox = document.getElementById('partial_day');
    const timeFields = document.getElementById('time_fields');
    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');

    if (checkbox.checked) {
        timeFields.style.display = 'flex';
        startTime.required = true;
        endTime.required = true;
    } else {
        timeFields.style.display = 'none';
        startTime.required = false;
        endTime.required = false;
        startTime.value = '';
        endTime.value = '';
    }
}

// Sincronizar data final com data inicial
document.getElementById('start_date').addEventListener('change', function() {
    const endDate = document.getElementById('end_date');
    if (!endDate.value || endDate.value < this.value) {
        endDate.value = this.value;
    }
    endDate.min = this.value;
});

// Inicializar campos de tempo se necessário
document.addEventListener('DOMContentLoaded', function() {
    const partialDay = document.getElementById('partial_day');
    if (partialDay.checked) {
        const startTime = document.getElementById('start_time');
        const endTime = document.getElementById('end_time');
        startTime.required = true;
        endTime.required = true;
    }
});
</script>
@endpush
