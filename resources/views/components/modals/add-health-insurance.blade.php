<!-- Modal para adicionar novo plano de saúde -->
<div class="modal fade" id="addHealthInsuranceModal" tabindex="-1" role="dialog" aria-labelledby="addHealthInsuranceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addHealthInsuranceModalLabel">
                    <i class="fas fa-plus-circle"></i> Adicionar Novo Plano de Saúde
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addHealthInsuranceForm">
                    @csrf
                    <div class="form-group">
                        <label for="insurance_name">Nome do Plano <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="insurance_name" name="name" placeholder="Ex: Unimed, Amil, Particular..." required>
                        <small class="form-text text-muted">Digite o nome do plano de saúde</small>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="saveHealthInsuranceBtn">
                    <i class="fas fa-save"></i> Salvar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Limpa o formulário quando o modal é fechado
    $('#addHealthInsuranceModal').on('hidden.bs.modal', function () {
        $('#addHealthInsuranceForm')[0].reset();
        $('#insurance_name').removeClass('is-invalid');
        $('#addHealthInsuranceForm .invalid-feedback').text('');
    });

    // Salvar novo plano de saúde
    $('#saveHealthInsuranceBtn').on('click', function() {
        var btn = $(this);
        var form = $('#addHealthInsuranceForm');
        var nameInput = $('#insurance_name');
        var name = nameInput.val().trim();

        // Validação básica
        if (!name) {
            nameInput.addClass('is-invalid');
            nameInput.siblings('.invalid-feedback').text('O nome do plano é obrigatório');
            return;
        }

        // Remove feedback de erro anterior
        nameInput.removeClass('is-invalid');
        nameInput.siblings('.invalid-feedback').text('');

        // Desabilita botão durante o salvamento
        btn.prop('disabled', true);
        btn.html('<i class="fas fa-spinner fa-spin"></i> Salvando...');

        // Envia requisição AJAX
        $.ajax({
            url: '{{ tenant_route("health-insurances.store") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name
            },
            success: function(response) {
                if (response.success) {
                    // Adiciona a nova opção ao select2
                    var select = $('#health_insurance_id');
                    var newOption = new Option(response.insurance.name, response.insurance.id, true, true);
                    select.append(newOption).trigger('change');

                    // Fecha o modal
                    $('#addHealthInsuranceModal').modal('hide');

                    // Exibe mensagem de sucesso
                    showSuccess(response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Erros de validação
                    var errors = xhr.responseJSON.errors;
                    if (errors.name) {
                        nameInput.addClass('is-invalid');
                        nameInput.siblings('.invalid-feedback').text(errors.name[0]);
                    }
                } else {
                    showError('Erro ao salvar o plano de saúde. Tente novamente.');
                }
            },
            complete: function() {
                // Reabilita o botão
                btn.prop('disabled', false);
                btn.html('<i class="fas fa-save"></i> Salvar');
            }
        });
    });

    // Permite pressionar Enter para salvar
    $('#insurance_name').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#saveHealthInsuranceBtn').click();
        }
    });
});
</script>
@endpush
