@extends('tenant.layouts.app')

@section('title', 'Planos de Saúde')
@section('page-title', 'Planos de Saúde')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Planos de Saúde</li>
@endsection

@section('content')
    <!-- Botão Adicionar -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addHealthInsuranceModal">
            <i class="fas fa-plus"></i> Adicionar Novo Plano
        </button>
    </div>

    <x-tables.datatable id="health-insurances-table" title="Planos de Saúde"
        subtitle="Gerencie os planos de saúde cadastrados" icon="fas fa-hospital"
        searchPlaceholder="Buscar planos...">

        {{-- Cabeçalho da tabela --}}
        <x-slot name="head">
            <th data-searchable="false" data-orderable="true" style="width: 60px;">#</th>
            <th data-searchable="true" data-orderable="true">Nome do Plano</th>
            <th data-searchable="false" data-orderable="true" class="text-center" style="width: 100px;">Status</th>
            <th data-searchable="false" data-orderable="true" class="text-center" style="width: 120px;">Pacientes</th>
            <th class="text-center" style="width: 90px;" data-searchable="false" data-orderable="false">Ações</th>
        </x-slot>

        {{-- Linhas --}}
        @forelse ($insurances as $insurance)
            <tr>
                <td>{{ $insurance->id }}</td>
                <td><strong>{{ $insurance->name }}</strong></td>
                <td class="text-center">
                    @if ($insurance->is_active)
                        <span class="badge badge-success">Ativo</span>
                    @else
                        <span class="badge badge-secondary">Inativo</span>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge badge-info">{{ $insurance->patients_count ?? 0 }}</span>
                </td>
                <td class="text-center align-middle">
                    @php
                        $actions = [
                            [
                                'label' => 'Editar',
                                'icon' => 'fas fa-edit',
                                'url' => '#',
                                'data-toggle' => 'modal',
                                'data-target' => '#editHealthInsuranceModal' . $insurance->id,
                            ],
                        ];

                        // Só permite excluir se não tiver pacientes vinculados
                        if ($insurance->patients_count == 0) {
                            $actions[] = ['type' => 'divider'];
                            $actions[] = [
                                'label' => 'Excluir',
                                'icon' => 'fas fa-trash',
                                'url' => '#',
                                'onclick' => "event.preventDefault(); confirmDelete('Tem certeza que deseja excluir o plano \"{$insurance->name}\"?', function() { document.getElementById('delete-form-{$insurance->id}').submit(); });",
                            ];
                        }
                    @endphp
                    <x-tables.actions-dropdown :items="$actions" />

                    {{-- Form de exclusão (hidden) --}}
                    @if ($insurance->patients_count == 0)
                        <form id="delete-form-{{ $insurance->id }}"
                            action="{{ tenant_route('health-insurances.destroy', $insurance) }}" method="POST"
                            style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </td>
            </tr>

            <!-- Modal de Edição -->
            <div class="modal fade" id="editHealthInsuranceModal{{ $insurance->id }}" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{ tenant_route('health-insurances.update', $insurance) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-edit"></i> Editar Plano de Saúde
                                </h5>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="name{{ $insurance->id }}">Nome do Plano <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name{{ $insurance->id }}"
                                        name="name" value="{{ $insurance->name }}" required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" class="custom-control-input"
                                            id="is_active{{ $insurance->id }}" name="is_active" value="1"
                                            {{ $insurance->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active{{ $insurance->id }}">
                                            Plano ativo
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Desativar o plano irá ocultá-lo do cadastro de pacientes
                                    </small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Salvar Alterações
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    Nenhum plano de saúde cadastrado
                </td>
            </tr>
        @endforelse
    </x-tables.datatable>

    <!-- Modal para adicionar novo plano -->
    <x-modals.add-health-insurance />
@endsection

@push('scripts')
<script>
    // Recarrega a página após adicionar um plano (somente nesta página)
    $(document).on('DOMNodeRemoved', '#addHealthInsuranceModal', function() {
        // Detecta quando o modal foi fechado após adicionar
        if (window.insuranceAdded) {
            location.reload();
        }
    });

    // Marca que um plano foi adicionado
    $('#addHealthInsuranceModal').on('hidden.bs.modal', function() {
        if (window.insuranceAdded) {
            location.reload();
        }
    });

    // Override do evento de sucesso do modal apenas para esta página
    $(document).ready(function() {
        // Sobrescreve o comportamento de sucesso para recarregar a página
        $('#saveHealthInsuranceBtn').off('click').on('click', function() {
            var btn = $(this);
            var nameInput = $('#insurance_name');
            var name = nameInput.val().trim();

            if (!name) {
                nameInput.addClass('is-invalid');
                nameInput.siblings('.invalid-feedback').text('O nome do plano é obrigatório');
                return;
            }

            nameInput.removeClass('is-invalid');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');

            $.ajax({
                url: '{{ tenant_route("health-insurances.store") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    name: name
                },
                success: function(response) {
                    if (response.success) {
                        $('#addHealthInsuranceModal').modal('hide');
                        showSuccess(response.message);
                        setTimeout(function() {
                            location.reload();
                        }, 500);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON.errors.name) {
                        nameInput.addClass('is-invalid');
                        nameInput.siblings('.invalid-feedback').text(xhr.responseJSON.errors.name[0]);
                    } else {
                        showError('Erro ao salvar o plano de saúde.');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Salvar');
                }
            });
        });
    });
</script>
@endpush
