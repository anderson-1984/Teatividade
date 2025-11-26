@props([
    'modalId' => 'categoryFormModal',
    'title' => 'Categoria',
    'category' => null,
])

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">{{ $title }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="{{ $modalId }}Form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="{{ $modalId }}Method" value="POST">

                <div class="modal-body">
                    <div class="alert alert-danger d-none" id="{{ $modalId }}Errors"></div>

                    <div class="form-group">
                        <label for="category_name">
                            Nome da Categoria
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control"
                               id="category_name"
                               name="name"
                               placeholder="Ex: Comunicação, Motora, etc."
                               required>
                    </div>

                    <div class="form-group">
                        <label for="category_color">
                            Cor
                        </label>
                        <input type="color"
                               class="form-control"
                               id="category_color"
                               name="color"
                               value="#04a4b7">
                        <small class="form-text text-muted">Selecione uma cor para identificar visualmente esta categoria</small>
                    </div>

                    <x-forms.icon-picker name="icon" label="Ícone da Categoria" />

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="category_is_default"
                                   name="is_default"
                                   value="1">
                            <label class="custom-control-label" for="category_is_default">
                                Categoria padrão
                            </label>
                            <small class="form-text text-muted">Se marcado, esta categoria será sugerida ao criar novas atividades</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="{{ $modalId }}SubmitBtn">
                        <i class="fas fa-save mr-1"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('{{ $modalId }}');
    const form = document.getElementById('{{ $modalId }}Form');
    const errorsDiv = document.getElementById('{{ $modalId }}Errors');
    const submitBtn = document.getElementById('{{ $modalId }}SubmitBtn');
    const methodInput = document.getElementById('{{ $modalId }}Method');

    // Reset form when modal is closed
    $(modal).on('hidden.bs.modal', function () {
        form.reset();
        errorsDiv.classList.add('d-none');
        errorsDiv.innerHTML = '';
        methodInput.value = 'POST';

        // Reset icon preview
        const iconPreview = document.getElementById('selected-icon-preview');
        if (iconPreview) {
            iconPreview.className = 'fas fa-tag fa-2x text-primary';
        }

        // Remove active class from all icon options
        document.querySelectorAll('.icon-option').forEach(opt => {
            opt.classList.remove('active', 'border-primary', 'bg-light');
        });
    });

    // Handle form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        errorsDiv.classList.add('d-none');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...';

        const formData = new FormData(form);
        const url = form.action;
        const method = formData.get('_method') || 'POST';

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(data.message || 'Categoria salva com sucesso!');
                $(modal).modal('hide');

                // Reload page to show updated data
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            } else {
                throw new Error(data.message || 'Erro ao salvar categoria');
            }
        })
        .catch(error => {
            if (error.response) {
                error.response.json().then(data => {
                    if (data.errors) {
                        let errorHtml = '<ul class="mb-0">';
                        Object.values(data.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorHtml += `<li>${error}</li>`;
                            });
                        });
                        errorHtml += '</ul>';
                        errorsDiv.innerHTML = errorHtml;
                        errorsDiv.classList.remove('d-none');
                    } else {
                        showError(data.message || 'Erro ao salvar categoria');
                    }
                });
            } else {
                showError(error.message || 'Erro ao salvar categoria');
            }
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Salvar';
        });
    });
});

// Function to populate form for editing
window.openEditCategoryModal = function(category) {
    const modal = document.getElementById('{{ $modalId }}');
    const form = document.getElementById('{{ $modalId }}Form');
    const methodInput = document.getElementById('{{ $modalId }}Method');
    const title = document.getElementById('{{ $modalId }}Label');

    // Set form action and method
    form.action = category.update_url;
    methodInput.value = 'PUT';

    // Set title
    title.textContent = 'Editar Categoria';

    // Populate fields
    document.getElementById('category_name').value = category.name;
    document.getElementById('category_color').value = category.color || '#04a4b7';
    document.getElementById('category_is_default').checked = category.is_default;

    // Set icon
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('selected-icon-preview');
    if (category.icon) {
        iconInput.value = category.icon;
        iconPreview.className = category.icon + ' fa-2x text-primary';

        // Mark the correct icon as selected
        document.querySelectorAll('.icon-option').forEach(opt => {
            opt.classList.remove('active', 'border-primary', 'bg-light');
            if (opt.getAttribute('data-icon') === category.icon) {
                opt.classList.add('active', 'border-primary', 'bg-light');
            }
        });
    }

    // Open modal
    $(modal).modal('show');
};

// Function to open modal for creating new category
window.openCreateCategoryModal = function() {
    const modal = document.getElementById('{{ $modalId }}');
    const form = document.getElementById('{{ $modalId }}Form');
    const methodInput = document.getElementById('{{ $modalId }}Method');
    const title = document.getElementById('{{ $modalId }}Label');

    // Set form action and method
    form.action = "{{ tenant_route('activities.categories.store') }}";
    methodInput.value = 'POST';

    // Set title
    title.textContent = 'Nova Categoria';

    // Open modal
    $(modal).modal('show');
};
</script>
