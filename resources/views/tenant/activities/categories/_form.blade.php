@csrf

<div class="row">
    <div class="col-md-6">
        <x-forms.input name="name" label="Nome da Categoria" required
            placeholder="Ex: Comunicação, Habilidades Sociais..." :value="old('name', $category->name ?? '')" />
    </div>

    <div class="col-md-3">
        <x-forms.input name="color" label="Cor (opcional)" placeholder="#04a4b7" :value="old('color', $category->color ?? '#04a4b7')" />
    </div>

    <div class="col-md-3">
        <x-forms.input name="icon" label="Ícone (FontAwesome)" placeholder="fas fa-tag" :value="old('icon', $category->icon ?? 'fas fa-tag')" />
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-3">
    <x-ui.button :href="tenant_route('activities.categories.index')" variant="light" size="sm" icon="fas fa-arrow-left">
        Voltar
    </x-ui.button>

    <x-ui.button type="submit" variant="primary" size="sm" icon="fas fa-save">
        Salvar
    </x-ui.button>
</div>
