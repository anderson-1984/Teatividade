@props([
    'label' => null,
    'name',
    'value' => null,
    'required' => false,
    'placeholder' => 'dd/mm/aaaa',
    'id' => null,
    'hint' => null,
])

@php
    $id = $id ?? $name;
    $classes = 'form-control form-control-sm js-date datetimepicker-input';

    if ($errors->has($name)) {
        $classes .= ' is-invalid';
    }

    // se vier value no formato Y-m-d, converte para d/m/Y
    $val = old($name, $value);
    if ($val && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
        try {
            $val = \Carbon\Carbon::parse($val)->format('d/m/Y');
        } catch (\Exception $e) {
        }
    }
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label small fw-semibold mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="input-group date" id="grp-{{ $id }}" data-target-input="nearest">
        <input type="text" name="{{ $name }}" id="{{ $id }}" autocomplete="off"
            data-target="#grp-{{ $id }}" data-date-format="DD/MM/YYYY" placeholder="{{ $placeholder }}"
            value="{{ $val }}" {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => $classes]) }}>

        <div class="input-group-append">
            <span class="input-group-text js-date-trigger" data-target="#{{ $id }}">
                <i class="fa fa-calendar"></i>
            </span>
        </div>
    </div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if ($hint)
        <small class="form-text text-muted">{{ $hint }}</small>
    @endif
</div>
