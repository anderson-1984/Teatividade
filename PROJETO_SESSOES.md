# 📋 Sistema de Gestão de Sessões - TEA (Multi-tenant)

## 📊 Visão Geral

Sistema multi-tenant para gestão de clínicas de atendimento TEA (Transtorno do Espectro Autista) com foco em agendamento de sessões, gestão de profissionais e acompanhamento de pacientes.

**Versão:** 1.0
**Data de Início:** Novembro 2024
**Última Atualização:** 18/11/2024

---

## 🏗️ Arquitetura Multi-tenant

### Modelo de Tenancy
- **Tipo:** Subdomain-based (e.g., `centro-aba.teatividade.com.br`)
- **Isolamento:** Por tenant_id em todas as tabelas relevantes
- **Roteamento:** Domain parameter `{tenant}` nas rotas

### Estrutura de Tenants
```
Tenant (Clínica)
├── Profissionais (Users com role profissional)
├── Pacientes (Patients)
├── Sessões (TreatmentSessions)
├── Atividades (Activities)
└── Configurações específicas
```

---

## ✅ Funcionalidades Implementadas

### 1. Sistema de Sessões Base
**Status:** ✅ **CONCLUÍDO**
**Data:** 18/11/2024

#### Funcionalidades:
- ✅ CRUD completo de sessões
- ✅ Modelo `TreatmentSession` com soft deletes
- ✅ Controller `SessionController` com todas as ações
- ✅ Relacionamentos: Patient, Professional (User)
- ✅ Status de sessão: scheduled, completed, cancelled, no_show
- ✅ Tipos de sessão: presencial, online, domiciliar

#### Rotas Implementadas:
```php
GET    /sessoes                    -> index (calendário)
GET    /sessoes/historico          -> history (lista)
GET    /sessoes/criar              -> create
POST   /sessoes/criar              -> store
GET    /sessoes/{session}          -> show
GET    /sessoes/{session}/editar   -> edit
PUT    /sessoes/{session}          -> update
DELETE /sessoes/{session}          -> destroy
POST   /sessoes/{session}/iniciar  -> start
POST   /sessoes/{session}/concluir -> complete
POST   /sessoes/{session}/cancelar -> cancel
POST   /sessoes/{session}/falta    -> noShow
```

#### API Endpoints:
```php
GET    /sessoes/events             -> events (FullCalendar)
POST   /sessoes/events             -> storeEvent
PUT    /sessoes/{session}/update-event -> updateEvent
DELETE /sessoes/{session}/delete-event -> destroyEvent
```

#### Arquivos:
- ✅ `app/Models/TreatmentSession.php`
- ✅ `app/Http/Controllers/SessionController.php`
- ✅ `resources/views/tenant/sessions/index.blade.php` (calendário)
- ✅ `resources/views/tenant/sessions/history.blade.php`
- ✅ `resources/views/tenant/sessions/create.blade.php`
- ✅ `resources/views/tenant/sessions/edit.blade.php`
- ✅ `resources/views/tenant/sessions/show.blade.php`
- ✅ Migration: `create_treatment_sessions_table.php`

---

### 2. Interface de Calendário (FullCalendar)
**Status:** ✅ **CONCLUÍDO**
**Data:** 18/11/2024

#### Funcionalidades:
- ✅ FullCalendar v6.1.10 integrado
- ✅ Visualizações: Mês, Semana, Dia, Lista
- ✅ Drag & drop para reagendar
- ✅ Resize para alterar duração
- ✅ Click para criar/editar sessões
- ✅ Cores por status
- ✅ Modais AJAX para criar/editar sem sair da página
- ✅ Jump to date (navegação por data específica)
- ✅ Contador de sessões no período
- ✅ Localização PT-BR

#### Customizações Visuais:
- ✅ Toolbar com gradiente personalizado (#04a4b7)
- ✅ Botões estilizados com transparência
- ✅ Indicador de "hoje" destacado
- ✅ Eventos com gradientes por status
- ✅ Hover effects com animações
- ✅ Scrollbar customizada

---

### 3. Timeline Visual de Horários
**Status:** ✅ **CONCLUÍDO**
**Data:** 18/11/2024

#### Funcionalidades:
- ✅ Grade de horários 4 colunas (super compacta)
- ✅ Blocos de 30 minutos (07:00 - 20:00)
- ✅ Altura otimizada: 24px por bloco
- ✅ Horário dentro do quadrado (sem label separado)
- ✅ Cores por disponibilidade:
  - 🟢 Verde = Vago (disponível)
  - 🔵 Azul = Ocupado (sessão agendada)
  - ⚫ Cinza listrado = Bloqueado (horário passou)
- ✅ Divisores de período (MANHÃ / TARDE / NOITE)
- ✅ Tooltip com detalhes completos no hover
- ✅ Click para criar/editar diretamente
- ✅ Legenda de cores

#### Detalhes do Tooltip:
```
⏰ 08:00 - 09:00
👤 Nome do Paciente
👨‍⚕️ Nome do Profissional
📊 Status
📍 Tipo de Atendimento
```

#### Layout:
```
━━━━━━━━━ MANHÃ ━━━━━━━━━
[07:00] [07:30] [08:00] [08:30]
[09:00] [09:30] [10:00] [10:30]
━━━━━━━━━ TARDE ━━━━━━━━━
[12:00] [12:30] [13:00] [13:30]
```

---

### 4. Helpers e Utilidades
**Status:** ✅ **CONCLUÍDO**

#### Funções Helper:
```php
tenant()              // Retorna tenant atual
tenant_id()           // Retorna ID do tenant
tenant_route($name)   // Gera rotas com tenant no domínio
```

#### Arquivo:
- ✅ `app/helpers.php`

---

## 🚧 Funcionalidades Em Desenvolvimento

### 5. Sistema de Gestão de Profissionais
**Status:** 🚧 **EM DESENVOLVIMENTO**
**Prioridade:** 🔴 ALTA
**Início:** 19/11/2024

#### Objetivo:
Permitir cadastro e gestão completa de profissionais vinculados ao tenant, com configurações individuais de atendimento.

#### Sub-funcionalidades:

##### 5.1. Cadastro de Profissionais
**Status:** 🚧 Em Desenvolvimento - Backend Concluído

**Campos adicionados na tabela `users`:**
- ✅ `tenant_id` (já existia)
- ✅ `role` (já existia)
- ✅ `professional_type` (psychologist, speech_therapist, occupational_therapist, aba_therapist)
- ✅ `registration_number` (já existia)
- ✅ `color` (cor personalizada no calendário)
- ✅ `is_active` (já existia)
- ✅ `phone`
- ✅ `bio` (descrição/especialidades)

**Views necessárias:**
- ⏳ `resources/views/tenant/professionals/index.blade.php` (listagem)
- ⏳ `resources/views/tenant/professionals/create.blade.php`
- ⏳ `resources/views/tenant/professionals/edit.blade.php`
- ⏳ `resources/views/tenant/professionals/show.blade.php`

**Backend:**
- ✅ Migration: `add_professional_fields_to_users_table`
- ✅ Migration: `create_professional_settings_table`
- ✅ Model: `ProfessionalSetting` criado
- ✅ Model: `User` atualizado com novos campos e relacionamentos
- ✅ Controller: `ProfessionalController` criado
- ✅ Rotas: adicionadas em `routes/web.php`

---

##### 5.2. Configurações de Atendimento por Profissional
**Status:** ⏳ Pendente

**Nova tabela:** `professional_settings`
```sql
id
user_id (FK -> users)
tenant_id (FK -> tenants)
default_session_duration (30, 45, 60, 90 minutos)
session_interval (10, 15, 30 minutos - intervalo entre sessões)
max_daily_sessions (limite de atendimentos por dia)
preferred_rooms (JSON - salas preferidas)
allows_online (boolean)
allows_home_visit (boolean)
created_at
updated_at
```

**Funcionalidades:**
- ⏳ Definir duração padrão de sessão
- ⏳ Definir intervalo entre sessões
- ⏳ Limite máximo de atendimentos
- ⏳ Locais de atendimento permitidos

---

##### 5.3. Horários de Atendimento (Schedule)
**Status:** ⏳ Pendente

**Nova tabela:** `professional_schedules`
```sql
id
user_id (FK -> users)
tenant_id (FK -> tenants)
day_of_week (0-6, sendo 0=domingo)
start_time (time)
end_time (time)
is_active (boolean)
created_at
updated_at
```

**Exemplo:**
```
Profissional: Maria Silva
Segunda: 08:00 - 12:00, 14:00 - 18:00
Terça: 08:00 - 12:00
Quarta: 08:00 - 12:00, 14:00 - 18:00
Quinta: 14:00 - 18:00
Sexta: 08:00 - 12:00
```

**Views necessárias:**
- ⏳ `resources/views/tenant/professionals/schedule.blade.php`
- ⏳ Interface drag & drop para montar grade semanal

---

##### 5.4. Bloqueios e Exceções de Agenda
**Status:** ⏳ Pendente

**Nova tabela:** `professional_schedule_exceptions`
```sql
id
user_id (FK -> users)
tenant_id (FK -> tenants)
exception_type (block, vacation, special_hours, holiday)
date_start (date)
date_end (date) [nullable para bloqueios pontuais]
time_start (time) [nullable para bloqueio dia inteiro]
time_end (time) [nullable para bloqueio dia inteiro]
reason (text)
is_recurring (boolean - para bloqueios recorrentes)
recurrence_pattern (JSON - padrão de recorrência)
created_at
updated_at
```

**Tipos de Bloqueio:**
1. **Pontual:** Data/hora específica bloqueada
2. **Período:** Férias, afastamento (range de datas)
3. **Recorrente:** Toda segunda de manhã para supervisão
4. **Horário especial:** Dia específico com horário diferente

**Funcionalidades:**
- ⏳ Bloquear horários específicos
- ⏳ Cadastrar férias/afastamentos
- ⏳ Bloqueios recorrentes (toda segunda, toda última sexta, etc.)
- ⏳ Horários excepcionais (plantões, extensões)

---

##### 5.5. Associação Profissional-Paciente
**Status:** ⏳ Pendente

**Nova tabela:** `professional_patient_assignments`
```sql
id
user_id (FK -> users - profissional)
patient_id (FK -> patients)
tenant_id (FK -> tenants)
is_primary (boolean - profissional principal)
start_date (date)
end_date (date) [nullable]
notes (text)
created_at
updated_at
```

**Funcionalidades:**
- ⏳ Associar pacientes a profissionais
- ⏳ Definir profissional principal
- ⏳ Histórico de profissionais que atenderam o paciente
- ⏳ Restringir agendamento apenas com profissionais associados

---

### 6. Filtros e Visualizações por Profissional
**Status:** ⏳ **PENDENTE**
**Prioridade:** 🟡 MÉDIA

#### Funcionalidades:
- ⏳ Filtro de calendário por profissional
- ⏳ Visualização multi-profissional (timeline com cores)
- ⏳ Agenda individual do profissional
- ⏳ Cores personalizadas por profissional no calendário
- ⏳ Timeline lateral mostrando disponibilidade do profissional selecionado

---

### 7. Sistema de Permissões (Roles)
**Status:** ⏳ **PENDENTE**
**Prioridade:** 🟡 MÉDIA

#### Roles Planejadas:
```
Admin (Dono da Clínica)
├── Acesso total ao tenant
├── Gerenciar profissionais
├── Gerenciar pacientes
└── Relatórios completos

Coordinator (Coordenador)
├── Visualizar todas as agendas
├── Criar/editar sessões para todos
├── Relatórios gerais
└── Não pode alterar configurações do tenant

Professional (Profissional)
├── Visualizar apenas própria agenda
├── Criar/editar apenas próprias sessões
├── Visualizar apenas próprios pacientes
└── Relatórios pessoais

Receptionist (Recepcionista)
├── Visualizar todas as agendas (leitura)
├── Criar sessões para todos profissionais
├── Não pode concluir/cancelar sessões
└── Não acessa relatórios
```

**Pacote sugerido:** `spatie/laravel-permission`

---

### 8. Notificações e Lembretes
**Status:** ⏳ **PENDENTE**
**Prioridade:** 🟢 BAIXA

#### Funcionalidades:
- ⏳ Lembrete 24h antes da sessão (email/SMS)
- ⏳ Lembrete 2h antes da sessão
- ⏳ Notificação de cancelamento
- ⏳ Alerta de conflito de horários
- ⏳ Resumo diário para profissional (sessões do dia)
- ⏳ Notificação de falta do paciente

**Tabela:** `notifications` (já existe no Laravel)

---

### 9. Relatórios e Dashboards
**Status:** ⏳ **PENDENTE**
**Prioridade:** 🟢 BAIXA

#### Relatórios por Profissional:
- ⏳ Taxa de comparecimento
- ⏳ Horas trabalhadas vs. planejadas
- ⏳ Sessões realizadas/canceladas/faltas por período
- ⏳ Produtividade mensal
- ⏳ Pacientes ativos

#### Relatórios Gerenciais:
- ⏳ Ocupação da clínica (%)
- ⏳ Performance por profissional
- ⏳ Pacientes mais frequentes
- ⏳ Horários de pico
- ⏳ Receita por período (se houver módulo financeiro)

---

## 🗄️ Estrutura de Banco de Dados

### Tabelas Existentes

#### `users`
```sql
✅ id
✅ tenant_id
✅ name
✅ email
✅ password
✅ is_active
⏳ role (a adicionar)
⏳ professional_type (a adicionar)
⏳ registration_number (a adicionar)
⏳ color (a adicionar)
⏳ phone (a adicionar)
⏳ bio (a adicionar)
✅ created_at
✅ updated_at
```

#### `patients`
```sql
✅ id
✅ tenant_id
✅ name
✅ birth_date
✅ guardian_name
✅ guardian_phone
✅ guardian_email
✅ is_active
✅ created_at
✅ updated_at
```

#### `treatment_sessions`
```sql
✅ id
✅ tenant_id
✅ patient_id (FK)
✅ user_id (FK - profissional)
✅ scheduled_at (datetime)
✅ ended_at (datetime, nullable)
✅ duration (integer - minutos)
✅ status (scheduled, completed, cancelled, no_show)
✅ type (presencial, online, domiciliar)
✅ objectives (text)
✅ activities (text)
✅ observations (text)
✅ next_session_plan (text)
✅ cancellation_reason (text)
✅ deleted_at
✅ created_at
✅ updated_at
```

### Tabelas a Criar

#### `professional_settings`
```sql
⏳ id
⏳ user_id (FK -> users)
⏳ tenant_id (FK -> tenants)
⏳ default_session_duration (integer)
⏳ session_interval (integer)
⏳ max_daily_sessions (integer)
⏳ preferred_rooms (json)
⏳ allows_online (boolean)
⏳ allows_home_visit (boolean)
⏳ created_at
⏳ updated_at
```

#### `professional_schedules`
```sql
⏳ id
⏳ user_id (FK -> users)
⏳ tenant_id (FK -> tenants)
⏳ day_of_week (integer 0-6)
⏳ start_time (time)
⏳ end_time (time)
⏳ is_active (boolean)
⏳ created_at
⏳ updated_at
```

#### `professional_schedule_exceptions`
```sql
⏳ id
⏳ user_id (FK -> users)
⏳ tenant_id (FK -> tenants)
⏳ exception_type (enum: block, vacation, special_hours, holiday)
⏳ date_start (date)
⏳ date_end (date, nullable)
⏳ time_start (time, nullable)
⏳ time_end (time, nullable)
⏳ reason (text)
⏳ is_recurring (boolean)
⏳ recurrence_pattern (json, nullable)
⏳ created_at
⏳ updated_at
```

#### `professional_patient_assignments`
```sql
⏳ id
⏳ user_id (FK -> users)
⏳ patient_id (FK -> patients)
⏳ tenant_id (FK -> tenants)
⏳ is_primary (boolean)
⏳ start_date (date)
⏳ end_date (date, nullable)
⏳ notes (text)
⏳ created_at
⏳ updated_at
```

---

## 📁 Estrutura de Arquivos

### Controllers
```
app/Http/Controllers/
├── ✅ SessionController.php
├── ⏳ ProfessionalController.php
├── ⏳ ProfessionalScheduleController.php
├── ⏳ ProfessionalExceptionController.php
└── ⏳ ReportController.php
```

### Models
```
app/Models/
├── ✅ TreatmentSession.php
├── ✅ Patient.php
├── ✅ User.php
├── ⏳ ProfessionalSetting.php
├── ⏳ ProfessionalSchedule.php
├── ⏳ ProfessionalScheduleException.php
└── ⏳ ProfessionalPatientAssignment.php
```

### Views
```
resources/views/tenant/
├── sessions/
│   ├── ✅ index.blade.php (calendário com timeline)
│   ├── ✅ history.blade.php
│   ├── ✅ create.blade.php
│   ├── ✅ edit.blade.php
│   └── ✅ show.blade.php
│
├── professionals/ (⏳ A CRIAR)
│   ├── ⏳ index.blade.php
│   ├── ⏳ create.blade.php
│   ├── ⏳ edit.blade.php
│   ├── ⏳ show.blade.php
│   └── ⏳ schedule.blade.php
│
└── reports/ (⏳ A CRIAR)
    ├── ⏳ professional.blade.php
    └── ⏳ general.blade.php
```

---

## 🎯 Roadmap / Ordem de Implementação

### Fase 1: Gestão de Profissionais ⏳
**Prioridade:** ALTA
**Status:** Não iniciado

1. ✅ Migration: adicionar campos em `users`
2. ✅ Migration: criar `professional_settings`
3. ✅ Model: `ProfessionalSetting`
4. ✅ Controller: `ProfessionalController`
5. ✅ Views: CRUD de profissionais
6. ✅ Menu: adicionar link para Profissionais
7. ✅ Validações e permissões básicas

**Estimativa:** 1 sessão de desenvolvimento

---

### Fase 2: Horários de Atendimento ⏳
**Prioridade:** ALTA
**Status:** Não iniciado

1. ✅ Migration: criar `professional_schedules`
2. ✅ Model: `ProfessionalSchedule`
3. ✅ Controller: `ProfessionalScheduleController`
4. ✅ View: Interface de configuração de horários semanais
5. ✅ Validação: impedir conflitos de horários
6. ✅ Integração: calendário considerar horários do profissional

**Estimativa:** 1-2 sessões de desenvolvimento

---

### Fase 3: Bloqueios e Exceções ⏳
**Prioridade:** ALTA
**Status:** Não iniciado

1. ✅ Migration: criar `professional_schedule_exceptions`
2. ✅ Model: `ProfessionalScheduleException`
3. ✅ Controller: `ProfessionalExceptionController`
4. ✅ Views: cadastro de bloqueios/férias/exceções
5. ✅ Lógica: aplicar exceções no calendário
6. ✅ Timeline: mostrar horários bloqueados

**Estimativa:** 1 sessão de desenvolvimento

---

### Fase 4: Associação Profissional-Paciente ⏳
**Prioridade:** MÉDIA
**Status:** Não iniciado

1. ✅ Migration: criar `professional_patient_assignments`
2. ✅ Model: `ProfessionalPatientAssignment`
3. ✅ View: interface de associação
4. ✅ Validação: apenas profissionais associados podem agendar
5. ✅ Filtros: no cadastro de sessão, mostrar apenas profissionais do paciente

**Estimativa:** 1 sessão de desenvolvimento

---

### Fase 5: Filtros e Visualizações ⏳
**Prioridade:** MÉDIA
**Status:** Não iniciado

1. ✅ Dropdown: filtro por profissional no calendário
2. ✅ Cores: aplicar cor personalizada do profissional nos eventos
3. ✅ Timeline: filtrar por profissional
4. ✅ View: modo "multi-profissional" (timeline comparativa)

**Estimativa:** 1 sessão de desenvolvimento

---

### Fase 6: Sistema de Permissões ⏳
**Prioridade:** MÉDIA
**Status:** Não iniciado

1. ✅ Instalar: `spatie/laravel-permission`
2. ✅ Configurar: roles e permissions
3. ✅ Middleware: proteger rotas por role
4. ✅ Views: mostrar/esconder elementos por permissão
5. ✅ Testes: validar acessos

**Estimativa:** 1 sessão de desenvolvimento

---

### Fase 7: Notificações ⏳
**Prioridade:** BAIXA
**Status:** Não iniciado

1. ✅ Jobs: criar jobs de envio de lembretes
2. ✅ Scheduler: configurar cron jobs
3. ✅ Emails: templates de notificação
4. ✅ SMS: integração com gateway (Twilio, etc.)
5. ✅ Preferências: permitir usuário escolher como receber

**Estimativa:** 2 sessões de desenvolvimento

---

### Fase 8: Relatórios ⏳
**Prioridade:** BAIXA
**Status:** Não iniciado

1. ✅ Views: dashboards
2. ✅ Queries: otimizar consultas de relatórios
3. ✅ Exportação: PDF, Excel
4. ✅ Gráficos: integrar biblioteca (Chart.js)

**Estimativa:** 2-3 sessões de desenvolvimento

---

## 📝 Changelog

### [1.0.0] - 2024-11-18

#### ✅ Adicionado
- Sistema base de sessões (CRUD completo)
- Integração com FullCalendar v6.1.10
- Interface de calendário com visualizações múltiplas
- Modais AJAX para criar/editar sessões
- Timeline visual de horários (grade 4 colunas)
- Sistema de cores por status
- Divisores de período (manhã/tarde/noite)
- Tooltips com detalhes completos
- Helpers para multi-tenancy (`tenant_route`, etc.)
- Menu de navegação (Sessões > Agenda, Histórico)

#### 🔧 Modificado
- Helpers de roteamento para suportar domain-based tenancy
- Controller SessionController para incluir parâmetro `$tenant`

#### 🐛 Corrigido
- Erro de parâmetro faltante nas rotas tenant
- Sintaxe de `@json()` com funções helper
- Type error no route model binding

---

## 🔄 Próximos Passos (Sessão Atual)

### Objetivo Imediato: Gestão de Profissionais

**Tarefa 1:** Preparar estrutura de banco de dados
- [ ] Criar migration para adicionar campos em `users`
- [ ] Criar migration para `professional_settings`
- [ ] Rodar migrations

**Tarefa 2:** Criar Models
- [ ] Atualizar model `User` com novos campos
- [ ] Criar model `ProfessionalSetting`
- [ ] Definir relacionamentos

**Tarefa 3:** Criar Controller
- [ ] Criar `ProfessionalController`
- [ ] Implementar métodos CRUD
- [ ] Aplicar validações

**Tarefa 4:** Criar Views
- [ ] `professionals/index.blade.php`
- [ ] `professionals/create.blade.php`
- [ ] `professionals/edit.blade.php`
- [ ] Adicionar menu

---

## 📌 Notas Importantes

### Multi-tenancy
- **SEMPRE** validar `tenant_id` em todas as queries
- **SEMPRE** usar `tenant_route()` para gerar URLs
- **SEMPRE** incluir `$tenant` como primeiro parâmetro em rotas com model binding
- **SEMPRE** aplicar scope global ou trait `HasTenant` nos models

### Padrões de Código
- Controllers devem ter métodos com `$tenant` antes de model binding
- Views devem usar `tenant_route()` ao invés de `route()`
- Models relacionados a tenant devem ter trait `HasTenant`
- Sempre usar soft deletes em tabelas principais

### Segurança
- Validar permissões antes de mostrar/executar ações
- Não permitir acesso cross-tenant
- Sanitizar inputs
- Usar CSRF tokens em formulários

---

## 🤝 Convenções

### Nomenclatura
- **Controllers:** Singular (ProfessionalController, SessionController)
- **Models:** Singular (TreatmentSession, ProfessionalSetting)
- **Tabelas:** Plural (treatment_sessions, professional_settings)
- **Rotas:** Plural em português (profissionais, sessoes)
- **Views:** Plural (professionals/, sessions/)

### Commits
```
feat: adiciona nova funcionalidade
fix: corrige bug
refactor: refatora código
docs: atualiza documentação
style: formatação
test: adiciona testes
```

---

## 📚 Referências

- [Laravel 10 Documentation](https://laravel.com/docs/10.x)
- [FullCalendar v6 Documentation](https://fullcalendar.io/docs/v6)
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- [AdminLTE 3](https://adminlte.io/docs/3.0/)

---

## 🆘 Troubleshooting Comum

### Erro: "Missing required parameter for Route"
**Causa:** Usando `route()` ao invés de `tenant_route()`
**Solução:** Substituir por `tenant_route('nome.rota', $parametros)`

### Erro: "Argument must be of type Model, string given"
**Causa:** Falta parâmetro `$tenant` no controller
**Solução:** Adicionar `$tenant` como primeiro parâmetro do método

### Erro: "Undefined function tenant_id()"
**Causa:** Helper não carregado
**Solução:** Verificar se `app/helpers.php` está no `composer.json` autoload

---

**Documento mantido por:** Claude Code
**Última revisão:** 18/11/2024 23:45
