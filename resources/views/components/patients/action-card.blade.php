@props(['patient', 'title' => 'Ações', 'deleteConfirm' => 'Tem certeza que deseja excluir este paciente?'])

<div class="card">
    {{-- HEADER DO CARD, IGUAL AOS OUTROS --}}
    <div class="card-header border-0 pb-0">
        <h3 class="card-title mb-0">
            <i class="fas fa-tools mr-2 text-muted"></i>
            {{ $title }}
        </h3>
    </div>

    <div class="card-body pt-3">
        <div class="te-actions-stack">
            {{-- Botão principal: Editar Paciente --}}
            <x-ui.button :href="tenant_route('patients.edit', $patient)" variant="primary" size="lg" icon="fas fa-edit" block="true">
                Editar Paciente
            </x-ui.button>

            {{-- Adicionar Responsável --}}
            <x-ui.button variant="light" size="lg" icon="fas fa-plus" block="true">
                Adicionar Responsável
            </x-ui.button>

            {{-- Excluir Paciente --}}
            <form action="{{ tenant_route('patients.destroy', $patient) }}" method="POST" class="m-0 p-0"
                onsubmit="return confirm(@js($deleteConfirm));">
                @csrf
                @method('DELETE')

                <x-ui.button type="submit" variant="danger" size="lg" icon="fas fa-trash-alt" block="true">
                    Excluir
                </x-ui.button>
            </form>
        </div>
    </div>
</div>

@once
    @push('styles')
        <style>
            /* Stack vertical com espaçamento entre botões */
            .te-actions-stack {
                display: flex;
                flex-direction: column;
                gap: .6rem;
            }
        </style>
    @endpush
@endonce
