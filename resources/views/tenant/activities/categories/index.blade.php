@extends('tenant.layouts.app')

@section('title', 'Categorias de Atividades')
@section('page-title', 'Categorias de Atividades')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ tenant_route('activities.index') }}">Atividades</a></li>
    <li class="breadcrumb-item active">Categorias</li>
@endsection

@section('content')
    <!-- Botão Adicionar -->
    <div class="mb-3">
        <x-ui.button type="button" variant="primary" size="sm" icon="fas fa-plus" onclick="openCreateCategoryModal()">
            Nova Categoria
        </x-ui.button>
    </div>

    <x-tables.datatable id="categories-table" title="Categorias de Atividades"
        subtitle="Organize a biblioteca agrupando atividades por tema/área" icon="fas fa-tags"
        searchPlaceholder="Buscar categorias...">

        {{-- Cabeçalho da tabela --}}
        <x-slot name="head">
            <th data-searchable="false" data-orderable="true" style="width: 60px;">#</th>
            <th data-searchable="true" data-orderable="true">Nome</th>
            <th data-searchable="true" data-orderable="true">Slug</th>
            <th data-searchable="false" data-orderable="true" class="text-center" style="width: 100px;">Ordem</th>
            <th data-searchable="false" data-orderable="true" class="text-center" style="width: 120px;">Padrão</th>
            <th class="text-center" style="width: 90px;" data-searchable="false" data-orderable="false">Ações</th>
        </x-slot>

        {{-- Linhas --}}
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>
                    <i class="{{ $category->icon ?? 'fas fa-tag' }} mr-1 text-muted"></i>
                    <strong>{{ $category->name }}</strong>
                </td>
                <td class="text-muted small">{{ $category->slug }}</td>
                <td class="text-center">
                    <span class="badge badge-secondary">{{ $category->order }}</span>
                </td>
                <td class="text-center">
                    @if ($category->is_default)
                        <span class="badge badge-success"><i class="fas fa-check"></i> Sim</span>
                    @else
                        <span class="text-muted small">Não</span>
                    @endif
                </td>
                <td class="text-center align-middle">
                    @php
                        $actions = [
                            [
                                'label' => 'Editar',
                                'icon' => 'fas fa-edit',
                                'url' => '#',
                                'onclick' => "event.preventDefault(); openEditCategoryModal(" . json_encode([
                                    'id' => $category->id,
                                    'name' => $category->name,
                                    'color' => $category->color,
                                    'icon' => $category->icon,
                                    'is_default' => $category->is_default,
                                    'update_url' => tenant_route('activities.categories.update', $category),
                                ]) . ");",
                            ],
                            ['type' => 'divider'],
                            [
                                'label' => 'Excluir',
                                'icon' => 'fas fa-trash',
                                'url' => '#',
                                'onclick' => "event.preventDefault(); confirmDelete('Tem certeza que deseja excluir a categoria \"{$category->name}\"?', function() { document.getElementById('delete-form-{$category->id}').submit(); });",
                            ],
                        ];
                    @endphp
                    <x-tables.actions-dropdown :items="$actions" />

                    {{-- Form de exclusão (hidden) --}}
                    <form id="delete-form-{{ $category->id }}"
                        action="{{ tenant_route('activities.categories.destroy', $category) }}" method="POST"
                        style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    Nenhuma categoria cadastrada
                </td>
            </tr>
        @endforelse
    </x-tables.datatable>

    {{-- Modal de formulário de categoria --}}
    <x-modals.category-form modalId="categoryFormModal" title="Categoria" />
@endsection
