@extends('tenant.layouts.app')

@section('title', 'Adicionar Horário')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-plus text-primary mr-2"></i>
                            Adicionar Horário: {{ $professional->name }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Formulário Individual -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Adicionar Horário Individual</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ tenant_route('professionals.schedules.store', $professional) }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="day_of_week">Dia da Semana <span class="text-danger">*</span></label>
                                <select name="day_of_week"
                                        id="day_of_week"
                                        class="form-control @error('day_of_week') is-invalid @enderror"
                                        required>
                                    <option value="">Selecione...</option>
                                    @foreach($daysOfWeek as $value => $label)
                                        <option value="{{ $value }}" {{ old('day_of_week') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('day_of_week')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_time">Horário Inicial <span class="text-danger">*</span></label>
                                        <input type="time"
                                               name="start_time"
                                               id="start_time"
                                               class="form-control @error('start_time') is-invalid @enderror"
                                               value="{{ old('start_time') }}"
                                               required>
                                        @error('start_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_time">Horário Final <span class="text-danger">*</span></label>
                                        <input type="time"
                                               name="end_time"
                                               id="end_time"
                                               class="form-control @error('end_time') is-invalid @enderror"
                                               value="{{ old('end_time') }}"
                                               required>
                                        @error('end_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Horário Ativo</label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ tenant_route('professionals.schedules.index', $professional) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Salvar Horário
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Formulário em Massa -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-week mr-2"></i>
                            Configuração Rápida
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ tenant_route('professionals.schedules.bulk-store', $professional) }}" method="POST">
                            @csrf

                            <p class="text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                Configure o mesmo horário para múltiplos dias de uma vez
                            </p>

                            <div class="form-group">
                                <label>Selecione os Dias <span class="text-danger">*</span></label>
                                <div class="border rounded p-3">
                                    @foreach($daysOfWeek as $value => $label)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox"
                                                   class="custom-control-input"
                                                   id="day_{{ $value }}"
                                                   name="days[]"
                                                   value="{{ $value }}">
                                            <label class="custom-control-label" for="day_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('days')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="bulk_start_time">Horário Inicial <span class="text-danger">*</span></label>
                                        <input type="time"
                                               name="start_time"
                                               id="bulk_start_time"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="bulk_end_time">Horário Final <span class="text-danger">*</span></label>
                                        <input type="time"
                                               name="end_time"
                                               id="bulk_end_time"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb mr-2"></i>
                                <strong>Dica:</strong> Horários conflitantes serão automaticamente ignorados.
                            </div>

                            <button type="submit" class="btn btn-info btn-block">
                                <i class="fas fa-calendar-plus mr-1"></i> Configurar Múltiplos Horários
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
