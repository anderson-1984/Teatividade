@extends('layouts.auth')

@section('title', 'Criar Conta - TeAtividade')

@push('styles')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.auth-container').classList.add('wide');
    });
</script>
@endpush

@section('content')
    <h1>Criar Conta Gratuita</h1>
    <p class="subtitle">Comece em menos de 1 minuto</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="admin_name" class="form-label">Seu Nome Completo <span class="required">*</span></label>
                <input
                    type="text"
                    id="admin_name"
                    name="admin_name"
                    class="form-control @error('admin_name') is-invalid @enderror"
                    value="{{ old('admin_name') }}"
                    placeholder="Digite seu nome completo"
                    required
                    autofocus
                >
                @error('admin_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="admin_email" class="form-label">Seu Email <span class="required">*</span></label>
                <input
                    type="email"
                    id="admin_email"
                    name="admin_email"
                    class="form-control @error('admin_email') is-invalid @enderror"
                    value="{{ old('admin_email') }}"
                    placeholder="seu@email.com"
                    required
                >
                @error('admin_email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group form-col-full">
                <label for="clinic_subdomain" class="form-label">Nome da sua Empresa/Clínica <span class="required">*</span></label>
                <input
                    type="text"
                    id="clinic_subdomain"
                    name="clinic_subdomain"
                    class="form-control @error('clinic_subdomain') is-invalid @enderror"
                    value="{{ old('clinic_subdomain') }}"
                    placeholder="Ex: minhaempresa"
                    required
                    style="text-transform: lowercase;"
                >
                <small class="form-text">
                    Este será seu endereço de acesso: <strong><span id="preview-url">minhaempresa</span>.teatividade.com.br</strong>
                </small>
                @error('clinic_subdomain')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha <span class="required">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Mínimo 8 caracteres"
                    required
                >
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirmar Senha <span class="required">*</span></label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    placeholder="Digite a senha novamente"
                    required
                >
                @error('password_confirmation')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 0.5rem;">Criar Minha Conta</button>

        <div class="auth-footer">
            <p>Já tem uma conta?</p>
            <a href="{{ route('login') }}">Fazer login</a>
        </div>
    </form>

    <script>
        // Preview do link em tempo real
        document.getElementById('clinic_subdomain').addEventListener('input', function(e) {
            let value = e.target.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
            e.target.value = value;
            document.getElementById('preview-url').textContent = value || 'minhaempresa';
        });
    </script>
@endsection
