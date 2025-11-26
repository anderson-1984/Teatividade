@extends('tenant.layouts.app')

@section('title', 'Profissionais')

@section('content')
    <div class="container-fluid">
        <!-- Cabeçalho -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h4 mb-0">
                                <i class="fas fa-user-md text-primary mr-2"></i>
                                Profissionais
                            </h1>
                            <a href="{{ tenant_route('professionals.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Novo Profissional
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Profissionais -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if($professionals->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="40"></th>
                                            <th>Nome</th>
                                            <th>Tipo</th>
                                            <th>Função</th>
                                            <th>Registro</th>
                                            <th>Email</th>
                                            <th>Telefone</th>
                                            <th>Status</th>
                                            <th width="250" class="text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($professionals as $professional)
                                            <tr>
                                                <td>
                                                    <div style="width: 30px; height: 30px; border-radius: 50%; background: {{ $professional->color }}; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"></div>
                                                </td>
                                                <td>
                                                    <strong>{{ $professional->name }}</strong>
                                                </td>
                                                <td>
                                                    <span class="badge badge-info">
                                                        {{ $professional->professional_type_label }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-secondary">
                                                        {{ $professional->role_label }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $professional->registration_number ?? '-' }}
                                                </td>
                                                <td>
                                                    <a href="mailto:{{ $professional->email }}">
                                                        {{ $professional->email }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @if($professional->phone)
                                                        <a href="tel:{{ $professional->phone }}">
                                                            {{ $professional->phone }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($professional->is_active)
                                                        <span class="badge badge-success">Ativo</span>
                                                    @else
                                                        <span class="badge badge-danger">Inativo</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm mb-1">
                                                        <a href="{{ tenant_route('professionals.show', $professional) }}"
                                                           class="btn btn-info"
                                                           title="Visualizar">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ tenant_route('professionals.edit', $professional) }}"
                                                           class="btn btn-warning"
                                                           title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="{{ tenant_route('professionals.schedules.index', $professional) }}"
                                                           class="btn btn-primary"
                                                           title="Horários">
                                                            <i class="fas fa-clock"></i>
                                                        </a>
                                                        <a href="{{ tenant_route('professionals.unavailabilities.index', $professional) }}"
                                                           class="btn btn-secondary"
                                                           title="Indisponibilidades">
                                                            <i class="fas fa-calendar-times"></i>
                                                        </a>
                                                        <button type="button"
                                                                class="btn btn-danger"
                                                                title="Excluir"
                                                                onclick="confirmDelete({{ $professional->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>

                                                    <form id="delete-form-{{ $professional->id }}"
                                                          action="{{ tenant_route('professionals.destroy', $professional) }}"
                                                          method="POST"
                                                          style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Paginação -->
                            <div class="mt-3">
                                {{ $professionals->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum profissional cadastrado</h5>
                                <p class="text-muted">Clique no botão acima para cadastrar o primeiro profissional.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Tem certeza que deseja excluir este profissional?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
