@extends('tenant.layouts.app')

@section('title', 'Editar Horário')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-edit text-primary mr-2"></i>
                            Editar Horário: {{ $professional->name }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informações do Horário</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ tenant_route('professionals.schedules.update', [$professional, $schedule]) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="day_of_week">Dia da Semana <span class="text-danger">*</span></label>
                                <select name="day_of_week"
                                        id="day_of_week"
                                        class="form-control @error('day_of_week') is-invalid @enderror"
                                        required>
                                    <option value="">Selecione...</option>
                                    @foreach($daysOfWeek as $value => $label)
                                        <option value="{{ $value }}"
                                                {{ old('day_of_week', $schedule->day_of_week) == $value ? 'selected' : '' }}>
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
                                               value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}"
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
                                               value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}"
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
                                           {{ old('is_active', $schedule->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Horário Ativo</label>
                                </div>
                                <small class="text-muted">
                                    Desative para manter o registro mas impedir novos agendamentos
                                </small>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ tenant_route('professionals.schedules.index', $professional) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Salvar Alterações
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            Informações
                        </h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Dia Atual:</strong><br>
                            {{ $schedule->day_name }}
                        </p>
                        <p>
                            <strong>Horário Atual:</strong><br>
                            {{ substr($schedule->start_time, 0, 5) }} às {{ substr($schedule->end_time, 0, 5) }}
                        </p>
                        <p>
                            <strong>Status:</strong><br>
                            @if($schedule->is_active)
                                <span class="badge badge-success">Ativo</span>
                            @else
                                <span class="badge badge-secondary">Inativo</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
