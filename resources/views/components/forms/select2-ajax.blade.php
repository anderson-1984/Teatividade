@props([
    'label' => null,
    'name',
    'selected' => null,
    'placeholder' => null,
    'required' => false,
    'id' => null,
    'ajaxUrl' => null,
    'modalTarget' => null,
    'canAdd' => false,
])

@php
    $id = $id ?? $name;
    $classes = 'form-control form-control-sm select2-ajax';

    if ($errors->has($name)) {
        $classes .= ' is-invalid';
    }
@endphp

@once
    @push('styles')
        <style>
            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single {
                height: calc(1.5em + .5rem + 2px);
                padding: 0 .75rem;
                font-size: .875rem;
                display: flex;
                align-items: center;
                position: relative;
            }

            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
                padding-left: 0;
                padding-right: 1.8rem;
                line-height: 1.5;
            }

            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
                position: absolute;
                top: 50%;
                right: .85rem;
                transform: translateY(-50%);
                height: auto;
            }

            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear {
                position: absolute;
                top: 50%;
                right: 2.2rem;
                transform: translateY(-50%);
                margin: 0;
                padding: 0;
                float: none;
            }

            .add-new-btn {
                margin-top: 0.5rem;
                font-size: 0.875rem;
            }
        </style>
    @endpush
@endonce

<div class="mb-3 te-select-wrapper">
    @if ($label)
        <label for="{{ $id }}" class="form-label small fw-semibold mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <select name="{{ $name }}" id="{{ $id }}"
        data-placeholder="{{ $placeholder }}"
        data-allow-clear="true"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => $classes]) }}>
        <option value=""></option>
    </select>

    @if ($canAdd && $modalTarget)
        <button type="button" class="btn btn-sm btn-link add-new-btn" data-toggle="modal" data-target="#{{ $modalTarget }}">
            <i class="fas fa-plus-circle"></i> Adicionar Novo
        </button>
    @endif

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

@push('scripts')
<script>
$(document).ready(function() {
    var select = $('#{{ $id }}');

    // Inicializa select2
    select.select2({
        theme: 'bootstrap4',
        placeholder: '{{ $placeholder }}',
        allowClear: true,
        width: '100%',
    });

    // Carrega opções via AJAX
    @if($ajaxUrl)
    $.ajax({
        url: '{{ $ajaxUrl }}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            // Limpa opções existentes (exceto placeholder)
            select.find('option:not([value=""])').remove();

            // Adiciona novas opções
            $.each(data, function(index, item) {
                var option = new Option(item.name, item.id, false, false);
                select.append(option);
            });

            // Define seleção inicial se houver
            @if($selected)
            select.val('{{ $selected }}').trigger('change');
            @endif
        },
        error: function(xhr, status, error) {
            console.error('Erro ao carregar opções:', error);
        }
    });
    @endif
});
</script>
@endpush
