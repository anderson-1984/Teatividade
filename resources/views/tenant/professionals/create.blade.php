@extends('tenant.layouts.app')

@section('title', 'Novo Profissional')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-user-plus text-primary mr-2"></i>
                            Novo Profissional
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário -->
        <form action="{{ tenant_route('professionals.store') }}" method="POST">
            @csrf

            <div class="row">
                <!-- Dados Pessoais -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Dados Pessoais</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="name">Nome Completo <span class="text-danger">*</span></label>
                                        <input type="text"
                                               name="name"
                                               id="name"
                                               class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name') }}"
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="color">Cor no Calendário</label>
                                        <input type="color"
                                               name="color"
                                               id="color"
                                               class="form-control @error('color') is-invalid @enderror"
                                               value="{{ old('color', '#04a4b7') }}">
                                        @error('color')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email') }}"
                                               required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Telefone</label>
                                        <input type="text"
                                               name="phone"
                                               id="phone"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               value="{{ old('phone') }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">Senha <span class="text-danger">*</span></label>
                                        <input type="password"
                                               name="password"
                                               id="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password_confirmation">Confirmar Senha <span class="text-danger">*</span></label>
                                        <input type="password"
                                               name="password_confirmation"
                                               id="password_confirmation"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bio">Biografia / Especialidades</label>
                                <textarea name="bio"
                                          id="bio"
                                          class="form-control @error('bio') is-invalid @enderror"
                                          rows="3">{{ old('bio') }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Configurações Profissionais -->
                <div class="col-lg-4">
                    <!-- Informações Profissionais -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Informações Profissionais</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="role">Função <span class="text-danger">*</span></label>
                                <select name="role"
                                        id="role"
                                        class="form-control @error('role') is-invalid @enderror"
                                        required>
                                    <option value="">Selecione...</option>
                                    @foreach(\App\Models\User::roles() as $value => $label)
                                        <option value="{{ $value }}" {{ old('role') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="professional_type">Tipo de Profissional</label>
                                <select name="professional_type"
                                        id="professional_type"
                                        class="form-control @error('professional_type') is-invalid @enderror">
                                    <option value="">Selecione...</option>
                                    @foreach(\App\Models\User::professionalTypes() as $value => $label)
                                        <option value="{{ $value }}" {{ old('professional_type') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('professional_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="registration_number">Número de Registro</label>
                                <input type="text"
                                       name="registration_number"
                                       id="registration_number"
                                       class="form-control @error('registration_number') is-invalid @enderror"
                                       value="{{ old('registration_number') }}"
                                       placeholder="Ex: CRP 12345">
                                @error('registration_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Profissional Ativo</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configurações de Atendimento -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Configurações de Atendimento</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="default_session_duration">Duração Padrão da Sessão (min)</label>
                                <select name="default_session_duration"
                                        id="default_session_duration"
                                        class="form-control">
                                    <option value="30" {{ old('default_session_duration') == 30 ? 'selected' : '' }}>30 minutos</option>
                                    <option value="45" {{ old('default_session_duration') == 45 ? 'selected' : '' }}>45 minutos</option>
                                    <option value="60" {{ old('default_session_duration', 60) == 60 ? 'selected' : '' }}>60 minutos</option>
                                    <option value="90" {{ old('default_session_duration') == 90 ? 'selected' : '' }}>90 minutos</option>
                                    <option value="120" {{ old('default_session_duration') == 120 ? 'selected' : '' }}>120 minutos</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="session_interval">Intervalo Entre Sessões (min)</label>
                                <select name="session_interval"
                                        id="session_interval"
                                        class="form-control">
                                    <option value="0" {{ old('session_interval', 0) == 0 ? 'selected' : '' }}>Sem intervalo</option>
                                    <option value="10" {{ old('session_interval') == 10 ? 'selected' : '' }}>10 minutos</option>
                                    <option value="15" {{ old('session_interval') == 15 ? 'selected' : '' }}>15 minutos</option>
                                    <option value="30" {{ old('session_interval') == 30 ? 'selected' : '' }}>30 minutos</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="max_daily_sessions">Limite de Sessões por Dia</label>
                                <input type="number"
                                       name="max_daily_sessions"
                                       id="max_daily_sessions"
                                       class="form-control"
                                       value="{{ old('max_daily_sessions') }}"
                                       min="1"
                                       max="50"
                                       placeholder="Ilimitado">
                            </div>

                            <div class="form-group mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="allows_online"
                                           name="allows_online"
                                           value="1"
                                           {{ old('allows_online', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="allows_online">Permite Atendimento Online</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="allows_home_visit"
                                           name="allows_home_visit"
                                           value="1"
                                           {{ old('allows_home_visit') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="allows_home_visit">Permite Atendimento Domiciliar</label>
                                </div>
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
                                <a href="{{ tenant_route('professionals.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Cadastrar Profissional
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
