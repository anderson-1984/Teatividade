@extends('tenant.layouts.app')

@section('title', 'Biblioteca de Atividades')
@section('page-title', 'Biblioteca de Atividades')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ tenant_route('tenant.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Atividades</li>
@endsection

@section('content')
    @push('styles')
        <style>
            /* Harmoniza a altura do select2 com o restante dos inputs */
            .filter-bar .select2-container--bootstrap4 .select2-selection--single {
                height: calc(1.5em + .5rem + 2px);
                padding: 0 .75rem;
                font-size: .875rem;
                display: flex;
                align-items: center;
                position: relative;
            }

            .filter-bar .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
                padding-left: 0;
                padding-right: 1.8rem;
                line-height: 1.5;
            }

            .filter-bar .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
                position: absolute;
                top: 50%;
                right: .85rem;
                transform: translateY(-50%);
                height: auto;
            }

            .filter-bar .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear {
                position: absolute;
                top: 50%;
                right: 2.2rem;
                transform: translateY(-50%);
                margin: 0;
                padding: 0;
                float: none;
            }
        </style>
    @endpush

    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="h5 mb-1">Biblioteca de Atividades</h2>
            <p class="text-muted mb-0">
                Atividades estruturadas para TEA/ABA, organizadas por categoria e área de habilidade.
            </p>
        </div>

        <div class="d-flex gap-2">
            <x-ui.button :href="tenant_route('activities.categories.index')" variant="light" size="sm" icon="fas fa-tags">
                Categorias
            </x-ui.button>

            <x-ui.button :href="tenant_route('activities.create')" variant="primary" size="sm" icon="fas fa-plus">
                Nova Atividade
            </x-ui.button>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4 filter-bar">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-lg-3 te-select-wrapper">
                    <label class="form-label small fw-semibold mb-1">Categoria</label>
                    <select name="category_id" class="form-control form-control-sm filter-select2" data-placeholder="Todas">
                        <option value="">Todas</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-3 te-select-wrapper">
                    <label class="form-label small fw-semibold mb-1">Área</label>
                    <select name="skill_area" class="form-control form-control-sm filter-select2" data-placeholder="Todas">
                        <option value="">Todas</option>
                        <option value="comunicacao" @selected(($skillArea ?? null) === 'comunicacao')>Comunicação</option>
                        <option value="social" @selected(($skillArea ?? null) === 'social')>Habilidades Sociais</option>
                        <option value="motora_fina" @selected(($skillArea ?? null) === 'motora_fina')>Motricidade Fina</option>
                        <option value="motora_grossa" @selected(($skillArea ?? null) === 'motora_grossa')>Motricidade Grossa</option>
                        <option value="academica" @selected(($skillArea ?? null) === 'academica')>Acadêmica</option>
                        <option value="autocuidado" @selected(($skillArea ?? null) === 'autocuidado')>Autocuidado</option>
                        <option value="comportamento" @selected(($skillArea ?? null) === 'comportamento')>Comportamento</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-2 te-select-wrapper">
                    <label class="form-label small fw-semibold mb-1">Dificuldade</label>
                    <select name="difficulty_level" class="form-control form-control-sm filter-select2" data-placeholder="Todas">
                        <option value="">Todas</option>
                        <option value="facil" @selected(($difficulty ?? null) === 'facil')>Fácil</option>
                        <option value="medio" @selected(($difficulty ?? null) === 'medio')>Média</option>
                        <option value="dificil" @selected(($difficulty ?? null) === 'dificil')>Difícil</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-2 te-select-wrapper">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-control form-control-sm filter-select2" data-placeholder="Todos">
                        <option value="">Todos</option>
                        <option value="published" @selected(($status ?? null) === 'published')>Publicado</option>
                        <option value="draft" @selected(($status ?? null) === 'draft')>Rascunho</option>
                        <option value="archived" @selected(($status ?? null) === 'archived')>Arquivado</option>
                    </select>
                </div>

                <div class="col-12 col-lg-2 d-flex align-items-end justify-content-end gap-2 flex-wrap">
                    <x-ui.button type="submit" variant="primary" size="sm" icon="fas fa-filter" class="flex-grow-1 flex-lg-grow-0">
                        Filtrar
                    </x-ui.button>

                    <x-ui.button :href="tenant_route('activities.index')" variant="light" size="sm" icon="fas fa-undo" class="flex-grow-1 flex-lg-grow-0">
                        Limpar
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>

    {{-- Lista --}}
    @if ($activities->isEmpty())
        <div class="alert alert-light border text-muted">
            Nenhuma atividade encontrada. Você pode começar clicando em
            <strong>Nova Atividade</strong>.
        </div>
    @else
        <div class="row">
            @foreach ($activities as $activity)
                <div class="col-md-6 col-xl-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0" style="font-size: 0.98rem;">
                                    {{ $activity->title }}
                                </h5>

                                @if ($activity->status === 'published')
                                    <x-ui.badge variant="success" size="sm" icon="fas fa-check">
                                        Publicada
                                    </x-ui.badge>
                                @elseif ($activity->status === 'draft')
                                    <x-ui.badge variant="warning" size="sm" icon="fas fa-pencil-alt">
                                        Rascunho
                                    </x-ui.badge>
                                @else
                                    <x-ui.badge variant="secondary" size="sm" icon="fas fa-archive">
                                        Arquivada
                                    </x-ui.badge>
                                @endif
                            </div>

                            @if ($activity->category)
                                <div class="mb-1">
                                    <small class="text-muted">
                                        <i class="{{ $activity->category->icon ?? 'fas fa-tag' }} mr-1"></i>
                                        {{ $activity->category->name }}
                                    </small>
                                </div>
                            @endif

                            @if ($activity->short_goal)
                                <p class="text-muted mb-2" style="font-size: 0.85rem;">
                                    {{ $activity->short_goal }}
                                </p>
                            @endif

                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2">
                                <div class="text-muted small">
                                    @if ($activity->skill_area)
                                        <i class="fas fa-brain mr-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $activity->skill_area)) }}
                                    @endif
                                </div>

                                <x-ui.button variant="light" size="sm" icon="fas fa-edit" :href="tenant_route('activities.edit', $activity)">
                                    Editar
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $activities->links() }}
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        $(function() {
            $('.filter-select2').select2({
                theme: 'bootstrap4',
                width: '100%',
                placeholder: function() {
                    return $(this).data('placeholder') || '';
                },
                allowClear: true,
                minimumResultsForSearch: Infinity
            });
        });
    </script>
@endpush
