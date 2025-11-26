@extends('tenant.layouts.app')

@section('title', 'Vincular Atendente')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h4 mb-0">
                                <i class="fas fa-link text-primary mr-2"></i>
                                Vincular Atendente aos Profissionais
                            </h1>
                            <p class="text-muted mb-0 mt-2">
                                Atendente: <strong>{{ $attendant->name }}</strong> ({{ $attendant->email }})
                            </p>
                        </div>
                        <a href="{{ tenant_route('attendants.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Voltar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Erro ao salvar:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ tenant_route('attendants.update', $attendant) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Selecione os Profissionais e Permissões</h5>
                        </div>
                        <div class="card-body">
                            @if($professionals->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width: 50px;">
                                                    <input type="checkbox" id="select-all" class="form-check-input">
                                                </th>
                                                <th>Profissional</th>
                                                <th style="width: 120px;" class="text-center">
                                                    <i class="fas fa-eye" title="Visualizar Agenda"></i><br>
                                                    <small>Visualizar</small>
                                                </th>
                                                <th style="width: 120px;" class="text-center">
                                                    <i class="fas fa-plus-circle" title="Criar Sessões"></i><br>
                                                    <small>Criar</small>
                                                </th>
                                                <th style="width: 120px;" class="text-center">
                                                    <i class="fas fa-edit" title="Editar Sessões"></i><br>
                                                    <small>Editar</small>
                                                </th>
                                                <th style="width: 120px;" class="text-center">
                                                    <i class="fas fa-times-circle" title="Cancelar Sessões"></i><br>
                                                    <small>Cancelar</small>
                                                </th>
                                                <th style="width: 120px;" class="text-center">
                                                    <i class="fas fa-calendar-times" title="Gerenciar Indisponibilidades"></i><br>
                                                    <small>Bloqueios</small>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($professionals as $professional)
                                                @php
                                                    $isAssigned = $assignedProfessionals->contains('id', $professional->id);
                                                    $pivot = $isAssigned ? $assignedProfessionals->find($professional->id)->pivot : null;
                                                @endphp
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="professionals[]"
                                                               value="{{ $professional->id }}"
                                                               class="form-check-input professional-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $isAssigned ? 'checked' : '' }}>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div style="width: 20px; height: 20px; border-radius: 50%; background: {{ $professional->color }}; margin-right: 8px;"></div>
                                                            <div>
                                                                <strong>{{ $professional->name }}</strong><br>
                                                                <small class="text-muted">{{ $professional->professional_type_label }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="permissions[{{ $professional->id }}][can_view_schedule]"
                                                               class="form-check-input permission-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $pivot && $pivot->can_view_schedule ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="permissions[{{ $professional->id }}][can_create_sessions]"
                                                               class="form-check-input permission-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $pivot && $pivot->can_create_sessions ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="permissions[{{ $professional->id }}][can_edit_sessions]"
                                                               class="form-check-input permission-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $pivot && $pivot->can_edit_sessions ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="permissions[{{ $professional->id }}][can_cancel_sessions]"
                                                               class="form-check-input permission-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $pivot && $pivot->can_cancel_sessions ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                               name="permissions[{{ $professional->id }}][can_manage_unavailability]"
                                                               class="form-check-input permission-checkbox"
                                                               data-professional-id="{{ $professional->id }}"
                                                               {{ $pivot && $pivot->can_manage_unavailability ? 'checked' : '' }}>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    <strong>Dica:</strong> Marque a checkbox do profissional para vinculá-lo ao atendente.
                                    Depois, selecione as permissões específicas que ele terá para cada profissional.
                                </div>

                                <div class="text-right mt-3">
                                    <a href="{{ tenant_route('attendants.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times mr-1"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i> Salvar Vínculos
                                    </button>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Nenhum profissional disponível</h5>
                                    <p class="text-muted">
                                        Não há profissionais ativos cadastrados no sistema.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Selecionar/deselecionar todos
        $('#select-all').on('change', function() {
            $('.professional-checkbox').prop('checked', $(this).prop('checked'));
        });

        // Atualizar select-all quando checkboxes individuais mudam
        $('.professional-checkbox').on('change', function() {
            const totalCheckboxes = $('.professional-checkbox').length;
            const checkedCheckboxes = $('.professional-checkbox:checked').length;
            $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
        });

        // Quando um profissional é desmarcado, desmarcar todas as permissões dele
        $('.professional-checkbox').on('change', function() {
            const professionalId = $(this).data('professional-id');
            if (!$(this).prop('checked')) {
                $(`.permission-checkbox[data-professional-id="${professionalId}"]`).prop('checked', false);
            }
        });

        // Quando uma permissão é marcada, marcar o profissional automaticamente
        $('.permission-checkbox').on('change', function() {
            if ($(this).prop('checked')) {
                const professionalId = $(this).data('professional-id');
                $(`.professional-checkbox[data-professional-id="${professionalId}"]`).prop('checked', true);
            }
        });
    });
</script>
@endpush
