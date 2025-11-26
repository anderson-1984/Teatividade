@props([
    'name' => 'icon',
    'label' => 'Ícone',
    'selected' => null,
    'required' => false,
])

@php
    $icons = [
        'fas fa-language' => 'Linguagem',
        'fas fa-comments' => 'Comunicação',
        'fas fa-users' => 'Social',
        'fas fa-hand-pointer' => 'Motora Fina',
        'fas fa-running' => 'Motora Grossa',
        'fas fa-book' => 'Acadêmico',
        'fas fa-graduation-cap' => 'Educação',
        'fas fa-brain' => 'Cognitivo',
        'fas fa-heart' => 'Emocional',
        'fas fa-puzzle-piece' => 'Puzzle',
        'fas fa-gamepad' => 'Jogo',
        'fas fa-palette' => 'Arte',
        'fas fa-music' => 'Música',
        'fas fa-futbol' => 'Esporte',
        'fas fa-utensils' => 'Alimentação',
        'fas fa-hands-helping' => 'Autocuidado',
        'fas fa-smile' => 'Comportamento',
        'fas fa-star' => 'Estrela',
        'fas fa-lightbulb' => 'Ideia',
        'fas fa-rocket' => 'Foguete',
        'fas fa-apple-alt' => 'Saúde',
        'fas fa-child' => 'Criança',
        'fas fa-shapes' => 'Formas',
        'fas fa-calculator' => 'Matemática',
        'fas fa-spell-check' => 'Alfabetização',
        'fas fa-pencil-alt' => 'Escrita',
        'fas fa-eye' => 'Visual',
        'fas fa-ear-listen' => 'Auditivo',
        'fas fa-手-sparkles' => 'Sensorial',
        'fas fa-clipboard-check' => 'Avaliação',
    ];
@endphp

<div class="form-group">
    <label for="{{ $name }}">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $selected) }}">

    <div class="icon-picker-container">
        <div class="icon-picker-preview mb-2">
            <div class="selected-icon-display p-2 border rounded bg-light text-center">
                <i id="selected-icon-preview" class="{{ old($name, $selected) ?? 'fas fa-tag' }} fa-2x text-primary"></i>
                <p class="mb-0 mt-1 small text-muted" style="font-size: 0.75rem;">Ícone selecionado</p>
            </div>
        </div>

        <div class="icon-picker-grid border rounded p-2" style="max-height: 280px; overflow-y: auto;">
            <div class="row no-gutters">
                @foreach($icons as $iconClass => $iconLabel)
                    <div class="col-3 text-center mb-2 px-1">
                        <div class="icon-option p-1 border rounded cursor-pointer {{ old($name, $selected) === $iconClass ? 'border-primary bg-light' : '' }}"
                             data-icon="{{ $iconClass }}"
                             title="{{ $iconLabel }}"
                             style="cursor: pointer;">
                            <i class="{{ $iconClass }} fa-lg"></i>
                            <p class="small mb-0 text-muted" style="font-size: 0.65rem;">{{ Str::limit($iconLabel, 7) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .icon-option {
        transition: all 0.2s;
    }

    .icon-option:hover {
        background-color: #f8f9fa;
        border-color: #007bff !important;
        transform: scale(1.05);
    }

    .icon-option.active {
        background-color: #e3f2fd;
        border-color: #007bff !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iconInput = document.getElementById('{{ $name }}');
        const iconPreview = document.getElementById('selected-icon-preview');
        const iconOptions = document.querySelectorAll('.icon-option[data-icon]');

        iconOptions.forEach(option => {
            option.addEventListener('click', function() {
                const iconClass = this.getAttribute('data-icon');

                // Remove active class from all options
                iconOptions.forEach(opt => opt.classList.remove('active', 'border-primary', 'bg-light'));

                // Add active class to selected option
                this.classList.add('active', 'border-primary', 'bg-light');

                // Update hidden input
                iconInput.value = iconClass;

                // Update preview
                iconPreview.className = iconClass + ' fa-2x text-primary';
            });
        });
    });
</script>
