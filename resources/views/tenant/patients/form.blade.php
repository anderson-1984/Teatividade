@extends('tenant.layouts.app')

@php
    // se tiver $patient e ele existir, é edição
    $isEdit = isset($patient) && $patient->exists;
@endphp

@section('title', $isEdit ? 'Editar Paciente' : 'Novo Paciente')
@section('page-title', $isEdit ? 'Editar Paciente' : 'Cadastro de Paciente')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('patients.index') }}">Pacientes</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Editar' : 'Novo' }}</li>
@endsection

@section('content')
    <form action="{{ $isEdit ? tenant_route('patients.update', $patient) : tenant_route('patients.store') }}" method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row">
            {{-- COLUNA PRINCIPAL --}}
            <div class="col-md-8 space-y-5">
                {{-- Dados Pessoais --}}
                <x-forms.section title="Dados Pessoais" subtitle="Informações básicas do paciente" icon="fas fa-user">

                    {{-- LINHA 1 --}}
                    <div class="form-row">
                        {{-- Nome (8 colunas) --}}
                        <div class="col-md-8">
                            <x-forms.input name="name" label="Nome Completo" required
                                placeholder="Digite o nome completo" :value="old('name', $patient->name ?? '')" />
                        </div>

                        {{-- Data de Nascimento --}}
                        <x-forms.date name="birth_date" label="Data de Nascimento" required :value="old('birth_date', optional($patient->birth_date)->toDateString())" />
                    </div>

                    {{-- LINHA 2 --}}
                    <div class="form-row mt-3">
                        {{-- Sexo --}}
                        <div class="col-md-4">
                            <x-forms.select name="gender" label="Sexo" placeholder="Selecione..." :options="[
                                'Masculino' => 'Masculino',
                                'Feminino' => 'Feminino',
                                'Outro' => 'Outro',
                            ]"
                                :selected="old('gender', $patient->gender ?? null)" />
                        </div>

                        {{-- CPF --}}
                        <div class="col-md-4">
                            <x-forms.input name="cpf" label="CPF" placeholder="000.000.000-00" :value="old('cpf', $patient->cpf ?? '')"
                                class="js-cpf" />
                        </div>

                        {{-- Data de Admissão --}}
                        {{-- Data de Admissão --}}
                        <x-forms.date name="admission_date" label="Data de Admissão" :value="old('admission_date', optional($patient->admission_date)->toDateString())" />
                    </div>

                    {{-- LINHA 3 --}}
                    <div class="form-row mt-3">
                        {{-- Convênio --}}
                        <div class="col-md-8">
                            <x-forms.select2-ajax
                                name="health_insurance_id"
                                label="Plano de Saúde"
                                placeholder="Selecione o plano..."
                                :selected="old('health_insurance_id', $patient->health_insurance_id ?? '')"
                                :ajaxUrl="tenant_route('health-insurances.all')"
                                modalTarget="addHealthInsuranceModal"
                                :canAdd="true" />
                        </div>

                        {{-- Número do Convênio --}}
                        <div class="col-md-4">
                            <x-forms.input name="health_insurance_number" label="Número do Convênio" :value="old('health_insurance_number', $patient->health_insurance_number ?? '')" />
                        </div>
                    </div>

                </x-forms.section>

                {{-- Informações Médicas --}}
                <x-forms.section title="Informações Médicas" subtitle="Dados clínicos importantes"
                    icon="fas fa-notes-medical">
                    <div class="space-y-4">
                        <x-forms.textarea name="diagnosis" label="Diagnóstico" rows="3"
                            hint="Ex: TEA (Transtorno do Espectro Autista), TDAH, etc.">{{ old('diagnosis', $patient->diagnosis ?? '') }}</x-forms.textarea>

                        <x-forms.textarea name="medications" label="Medicações em Uso"
                            rows="2">{{ old('medications', $patient->medications ?? '') }}</x-forms.textarea>

                        <x-forms.textarea name="allergies" label="Alergias"
                            rows="2">{{ old('allergies', $patient->allergies ?? '') }}</x-forms.textarea>

                        <x-forms.textarea name="medical_history" label="Histórico Médico"
                            rows="3">{{ old('medical_history', $patient->medical_history ?? '') }}</x-forms.textarea>
                    </div>
                </x-forms.section>
            </div>

            {{-- COLUNA LATERAL --}}
            <div class="col-md-4 space-y-5">
                {{-- Observações --}}
                <x-forms.section title="Observações" subtitle="Anotações gerais sobre o paciente" icon="fas fa-sticky-note">
                    <x-forms.textarea name="notes" label="Anotações Gerais" rows="8"
                        hint="Informações adicionais relevantes sobre o paciente.">{{ old('notes', $patient->notes ?? '') }}</x-forms.textarea>
                </x-forms.section>

                {{-- Ações --}}
                <x-forms.section title="Ações">
                    <div class="d-flex flex-wrap">
                        <x-ui.button type="submit" variant="primary" icon="fas fa-save" class="flex-fill mr-2 mb-2">
                            {{ $isEdit ? 'Atualizar Paciente' : 'Salvar Paciente' }}
                        </x-ui.button>

                        <x-ui.button :href="tenant_route('patients.index')" variant="outline" icon="fas fa-times" class="flex-fill mb-2">
                            Cancelar
                        </x-ui.button>
                    </div>
                </x-forms.section>
            </div>
        </div>
    </form>

    {{-- Modal para adicionar novo plano de saúde --}}
    <x-modals.add-health-insurance />
@endsection
