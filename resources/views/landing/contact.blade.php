@extends('layouts.landing')

@section('title', 'Contato - NeuroRastro')

@section('content')
<section style="padding: 4rem 0; background: var(--light-bg);">
    <div class="container" style="max-width: 800px;">
        <h1 class="section-title">Entre em Contato</h1>
        <p class="section-subtitle">Estamos aqui para ajudar sua clínica</p>

        <div style="background: white; padding: 3rem; border-radius: 15px; margin-top: 2rem;">
            <div style="display: grid; gap: 2rem; margin-bottom: 3rem;">
                <div style="display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-envelope" style="font-size: 2rem; color: var(--primary);"></i>
                    <div>
                        <h4>Email</h4>
                        <p style="color: var(--text-gray);">contato@neurorastro.com.br</p>
                    </div>
                </div>

                <div style="display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-phone" style="font-size: 2rem; color: var(--primary);"></i>
                    <div>
                        <h4>Telefone</h4>
                        <p style="color: var(--text-gray);">(11) 99999-9999</p>
                    </div>
                </div>

                <div style="display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-clock" style="font-size: 2rem; color: var(--primary);"></i>
                    <div>
                        <h4>Horário de Atendimento</h4>
                        <p style="color: var(--text-gray);">Segunda a Sexta: 9h às 18h</p>
                    </div>
                </div>
            </div>

            <form style="display: grid; gap: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Nome</label>
                    <input type="text" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email</label>
                    <input type="email" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Mensagem</label>
                    <textarea rows="5" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px;"></textarea>
                </div>

                <button type="submit" class="btn-primary-landing" style="width: 100%;">Enviar Mensagem</button>
            </form>
        </div>
    </div>
</section>
@endsection
