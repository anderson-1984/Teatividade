@props([
    // Exemplo de uso:
    // :items="[
    //   ['label' => 'Editar',   'icon' => 'fas fa-pen',   'url' => '...'],
    //   ['label' => 'Ver',      'icon' => 'fas fa-eye',   'url' => '...'],
    //   ['type'  => 'divider'],
    //   ['label' => 'Excluir',  'icon' => 'fas fa-trash', 'url' => '...'],
    // ]"
    'items' => [],
])

@once
    @push('styles')
        <style>
            /* ===== AÇÕES (3 pontinhos) NA TABELA – ESTILO DO COMPONENTE ===== */

            .table-actions-dropdown .btn-actions-dropdown {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.25rem;
                height: 2.25rem;
                padding: 0;
                border-radius: 999px;
                border: 1px solid #e5e7eb;
                background-color: #f9fafb;
                color: #6b7280;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
                transition: all 0.15s ease-in-out;
            }

            .table-actions-dropdown .btn-actions-dropdown:hover,
            .table-actions-dropdown .btn-actions-dropdown:focus {
                background-color: #e5e7eb;
                border-color: #d1d5db;
                color: #374151;
                box-shadow: 0 3px 6px rgba(15, 23, 42, 0.10);
            }

            .table-actions-dropdown .btn-actions-dropdown i {
                font-size: 0.9rem;
            }

            /* Menu dropdown estilo “card” */
            .actions-dropdown-menu {
                min-width: 240px;
                padding: 0.5rem;
                border-radius: 1rem;
                border: 1px solid #e5e7eb;
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
                margin-top: 0.5rem;
            }

            .actions-dropdown-menu ul {
                list-style: none;
                padding-left: 0;
                margin-bottom: 0;
            }

            /* Itens */
            .actions-dropdown-item {
                font-size: 0.85rem;
                padding: 0.45rem 0.55rem;
                border-radius: 0.65rem;
                color: #374151;
                display: flex;
                align-items: center;
                transition: background-color 0.12s ease-in-out, color 0.12s ease-in-out;
            }

            .actions-dropdown-item .actions-dropdown-icon {
                width: 1.6rem;
                height: 1.6rem;
                border-radius: 999px;
                background-color: #f3f4f6;
                color: #6b7280;
                font-size: 0.8rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .actions-dropdown-item .actions-dropdown-label {
                white-space: nowrap;
            }

            .actions-dropdown-item:hover {
                background-color: #f9fafb;
                color: #111827;
            }

            .actions-dropdown-item:hover .actions-dropdown-icon {
                background-color: #e5f3f5;
                color: #04a4b7;
                /* puxa a cor do tema */
            }

            /* Divisor */
            .actions-dropdown-divider {
                height: 1px;
                width: 100%;
                background-color: #e5e7eb;
            }
        </style>
    @endpush
@endonce

<div class="dropdown table-actions-dropdown d-inline-block">
    {{-- Botão de 3 pontinhos --}}
    <button class="btn btn-actions-dropdown" type="button" data-toggle="dropdown" aria-haspopup="true"
        aria-expanded="false">
        <i class="fas fa-ellipsis-v"></i>
    </button>

    {{-- Menu estilizado --}}
    <div class="dropdown-menu dropdown-menu-right actions-dropdown-menu">
        <ul>
            @foreach ($items as $item)
                @if (($item['type'] ?? 'link') === 'divider')
                    <li class="my-1">
                        <span class="actions-dropdown-divider d-block"></span>
                    </li>
                @else
                    <li>
                        <a href="{{ $item['url'] ?? '#' }}"
                           class="dropdown-item actions-dropdown-item"
                           @if(!empty($item['data-toggle'])) data-toggle="{{ $item['data-toggle'] }}" @endif
                           @if(!empty($item['data-target'])) data-target="{{ $item['data-target'] }}" @endif
                           @if(!empty($item['onclick'])) onclick="{{ $item['onclick'] }}" @endif>
                            @if (!empty($item['icon']))
                                <span class="actions-dropdown-icon mr-2">
                                    <i class="{{ $item['icon'] }}"></i>
                                </span>
                            @endif
                            <span class="actions-dropdown-label">
                                {{ $item['label'] ?? '' }}
                            </span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
</div>
