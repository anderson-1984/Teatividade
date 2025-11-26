@extends('layouts.auth')

@section('title', 'Login - NeuroRastro')

@section('content')
    <h1>Bem-vindo de volta!</h1>
    <p class="subtitle">Entre com suas credenciais</p>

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

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email <span class="required">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="seu@email.com"
                required
                autofocus
            >
            @error('email')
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
                placeholder="••••••••"
                required
            >
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Lembrar de mim</label>
        </div>

        <button type="submit" class="btn btn-primary">Entrar</button>

        <div class="auth-footer">
            <p>Ainda não tem uma conta?</p>
            <a href="{{ route('register.form') }}">Criar conta gratuita</a>
        </div>
    </form>
@endsection
