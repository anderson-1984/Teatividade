@props([
    'id' => null,
    'title' => null,
    'subtitle' => null,
    'icon' => 'fas fa-table',
    'searchPlaceholder' => 'Pesquisar...',
])

@php
    $tableId = $id ?? 'datatable-' . uniqid();
@endphp

<div class="card card-table mb-4">
    <div class="card-header border-0 bg-white">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            {{-- Título + subtítulo --}}
            <div class="mb-2 mb-md-0">
                <div class="d-flex align-items-center mb-1">
                    @if ($icon)
                        <div class="mr-2 d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 32px; height: 32px; background-color: #04a4b714;">
                            <i class="{{ $icon }} text-teal-600"></i>
                        </div>
                    @endif
                    <h3 class="card-title mb-0" style="font-size: 1rem;">
                        {{ $title }}
                    </h3>
                </div>

                @if ($subtitle)
                    <p class="mb-0 text-muted" style="font-size: .85rem;">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            {{-- Busca custom (ligada ao DataTables via JS global) --}}
            <div class="w-100 w-md-auto" style="max-width: 320px;">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-white border-right-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control border-left-0 js-datatable-search"
                        data-table="#{{ $tableId }}" placeholder="{{ $searchPlaceholder }}">
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="{{ $tableId }}" class="table mb-0 align-middle js-datatable" style="width: 100%;">
                <thead>
                    <tr>
                        {{ $head ?? '' }}
                    </tr>
                </thead>
                <tbody>
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    </div>
</div>
