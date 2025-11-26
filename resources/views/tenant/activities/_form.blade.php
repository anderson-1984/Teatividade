@csrf

<div class="form-sections-grid">
    <x-forms.section class="form-section-card h-100" title="Informações Básicas" icon="fas fa-info-circle">
        <div class="row">
            <div class="col-md-8">
                <x-forms.input name="title" label="Título da Atividade" required
                    placeholder="Ex: Identificar emoções básicas" :value="old('title', $activity->title ?? '')" />
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <x-forms.select name="category_id" label="Categoria" placeholder="Selecione..." :options="$categories->pluck('name', 'id')->toArray()"
                        :selected="old('category_id', $activity->category_id ?? null)" />
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <x-forms.input name="short_goal" label="Objetivo Curto"
                    placeholder="Breve descrição do objetivo desta atividade" :value="old('short_goal', $activity->short_goal ?? '')" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="description">Descrição</label>
                    <textarea name="description" id="description" class="form-control" rows="3"
                        placeholder="Descrição detalhada da atividade">{{ old('description', $activity->description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </x-forms.section>

    <x-forms.section class="form-section-card h-100" title="Configurações" icon="fas fa-sliders-h">
        <div class="row">
            <div class="col-md-4">
                <x-forms.select
                    name="skill_area"
                    label="Área de Habilidade"
                    placeholder="Selecione..."
                    :options="[
                        'comunicacao' => 'Comunicação',
                        'social' => 'Social',
                        'motora_fina' => 'Motora Fina',
                        'motora_grossa' => 'Motora Grossa',
                        'academica' => 'Acadêmica',
                        'autocuidado' => 'Autocuidado',
                        'comportamento' => 'Comportamento',
                    ]"
                    :selected="old('skill_area', $activity->skill_area ?? null)" />
            </div>

            <div class="col-md-4">
                <x-forms.select
                    name="difficulty_level"
                    label="Nível de Dificuldade"
                    :options="[
                        'facil' => 'Fácil',
                        'medio' => 'Médio',
                        'dificil' => 'Difícil',
                    ]"
                    :selected="old('difficulty_level', $activity->difficulty_level ?? 'facil')" />
            </div>

            <div class="col-md-4">
                <x-forms.select
                    name="setting"
                    label="Ambiente"
                    placeholder="Selecione..."
                    :options="[
                        'casa' => 'Casa',
                        'escola' => 'Escola',
                        'clinica' => 'Clínica',
                        'comunidade' => 'Comunidade',
                    ]"
                    :selected="old('setting', $activity->setting ?? null)" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-forms.input type="number" name="age_min" label="Idade Mínima (anos)" min="0" max="100"
                    placeholder="Ex: 3" :value="old('age_min', $activity->age_min ?? '')" />
            </div>

            <div class="col-md-4">
                <x-forms.input type="number" name="age_max" label="Idade Máxima (anos)" min="0" max="100"
                    placeholder="Ex: 10" :value="old('age_max', $activity->age_max ?? '')" />
            </div>

            <div class="col-md-4">
                <x-forms.input type="number" name="estimated_duration_minutes" label="Duração Estimada (min)"
                    min="1" placeholder="Ex: 30" :value="old('estimated_duration_minutes', $activity->estimated_duration_minutes ?? '')" />
            </div>
        </div>
    </x-forms.section>

    <x-forms.section class="form-section-card h-100" title="Instruções e Materiais" icon="fas fa-clipboard-list">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="materials">Materiais Necessários</label>
                    <textarea name="materials" id="materials" class="form-control" rows="2"
                        placeholder="Liste os materiais necessários para realizar a atividade">{{ old('materials', $activity->materials ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="instructions_therapist">Instruções para o Terapeuta</label>
                    <textarea name="instructions_therapist" id="instructions_therapist" class="form-control" rows="4"
                        placeholder="Como aplicar a atividade (passo a passo para o profissional)">{{ old('instructions_therapist', $activity->instructions_therapist ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="instructions_family">Orientações para a Família</label>
                    <textarea name="instructions_family" id="instructions_family" class="form-control" rows="3"
                        placeholder="Orientações simplificadas para pais/responsáveis">{{ old('instructions_family', $activity->instructions_family ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="reinforcement_tips">Dicas de Reforço</label>
                    <textarea name="reinforcement_tips" id="reinforcement_tips" class="form-control" rows="2"
                        placeholder="Sugestões de como reforçar comportamentos positivos durante a atividade">{{ old('reinforcement_tips', $activity->reinforcement_tips ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </x-forms.section>

    <x-forms.section class="form-section-card h-100" title="Medição e Critérios" icon="fas fa-chart-line">
        <div class="row">
            <div class="col-md-6">
                <x-forms.select
                    name="measurement_type"
                    label="Tipo de Medição"
                    placeholder="Selecione..."
                    :options="[
                        'marcacao_simples' => 'Marcação Simples',
                        'tentativas' => 'Tentativas',
                        'frequencia' => 'Frequência',
                        'duracao' => 'Duração',
                    ]"
                    :selected="old('measurement_type', $activity->measurement_type ?? null)" />
            </div>

            <div class="col-md-6">
                <x-forms.select
                    name="status"
                    label="Status"
                    :options="[
                        'draft' => 'Rascunho',
                        'published' => 'Publicada',
                        'archived' => 'Arquivada',
                    ]"
                    :selected="old('status', $activity->status ?? 'draft')" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="mastery_criteria">Critérios de Domínio</label>
                    <textarea name="mastery_criteria" id="mastery_criteria" class="form-control" rows="2"
                        placeholder="Ex: Acertar 80% das tentativas em 3 sessões consecutivas">{{ old('mastery_criteria', $activity->mastery_criteria ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </x-forms.section>
</div>

<div class="d-flex justify-content-end gap-3 mt-3 mb-4">
    <x-ui.button :href="tenant_route('activities.index')" variant="light" size="sm" icon="fas fa-arrow-left">
        Voltar
    </x-ui.button>

    <x-ui.button type="submit" variant="primary" size="sm" icon="fas fa-save">
        Salvar Atividade
    </x-ui.button>
</div>
