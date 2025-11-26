# Planejamento Sistema Multi-Tenancy - NeuroRastro

## 📋 Informações do Projeto

**Sistema:** Plataforma SaaS para Clínicas de Saúde Mental
**Público-alvo:**
- Psicólogos e Psicopedagogos
- Terapeutas Ocupacionais
- Fonoaudiólogos
- Profissionais ABA (Applied Behavior Analysis)

**Escala:** Grande (100-1000+ clínicas)
**Customização:** Moderada
**Isolamento:** Básico (LGPD compliant)
**Modelo de Cobrança:** Por uso/escalável

---

## 🏗️ Arquitetura Multi-Tenancy Recomendada

### **Decisão: Single Database com Schema Separation (Híbrido)**

#### ✅ Justificativa

Considerando os requisitos:
- **Escala grande**: Single database é mais gerenciável até 500-800 tenants
- **Customização moderada**: Não requer databases separados
- **Isolamento básico**: LGPD pode ser atendida com soft-delete e row-level security
- **Custo-benefício**: Melhor para escalabilidade horizontal com baixo custo operacional

#### 📊 Modelo Híbrido Proposto

```
┌─────────────────────────────────────────────────────────┐
│  SINGLE DATABASE (PostgreSQL recomendado)               │
│                                                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐ │
│  │ Public Schema│  │ Tenant Schema│  │ Tenant Schema│ │
│  │              │  │   Clinic 1   │  │   Clinic 2   │ │
│  │ - tenants    │  │              │  │              │ │
│  │ - users      │  │ - patients   │  │ - patients   │ │
│  │ - plans      │  │ - sessions   │  │ - sessions   │ │
│  │ - subscr.    │  │ - reports    │  │ - reports    │ │
│  └──────────────┘  └──────────────┘  └──────────────┘ │
└─────────────────────────────────────────────────────────┘
```

**Para clínicas grandes (>1000 profissionais):**
→ Opção de migração para **Database dedicado** (modelo premium)

---

## 🌐 Landing Page & Fluxo de Registro

### Estrutura de Domínios

```
┌─────────────────────────────────────────────────────────┐
│  DOMÍNIO PRINCIPAL (Landing Page)                       │
│  https://neurorastro.com.br                            │
│                                                         │
│  - Página inicial (blog/institucional)                 │
│  - Sobre o sistema                                     │
│  - Planos e preços                                     │
│  - Botão "Começar Agora" / "Criar Conta"              │
│  - Blog com artigos sobre saúde mental                 │
│  - Área de contato/suporte                            │
└─────────────────────────────────────────────────────────┘
                          ↓
              [Usuário clica em "Registrar"]
                          ↓
┌─────────────────────────────────────────────────────────┐
│  FORMULÁRIO DE REGISTRO                                 │
│                                                         │
│  1. Dados da Clínica:                                  │
│     - Nome da clínica                                  │
│     - Subdomínio (clinica-exemplo)                     │
│     - CNPJ                                             │
│     - Telefone                                         │
│                                                         │
│  2. Dados do Administrador:                            │
│     - Nome completo                                    │
│     - Email                                            │
│     - CPF                                              │
│     - Senha                                            │
│     - Especialidade (opcional)                         │
│                                                         │
│  3. Plano Selecionado:                                 │
│     - Trial gratuito (30 dias)                         │
│     - Basic / Pro / Enterprise                         │
└─────────────────────────────────────────────────────────┘
                          ↓
              [Sistema processa registro]
                          ↓
┌─────────────────────────────────────────────────────────┐
│  TENANT CRIADO AUTOMATICAMENTE                          │
│                                                         │
│  ✅ Tenant criado no banco                             │
│  ✅ Schema criado                                       │
│  ✅ Usuário admin criado                               │
│  ✅ Email de boas-vindas enviado                       │
│  ✅ Dados de exemplo (seeders) criados                 │
└─────────────────────────────────────────────────────────┘
                          ↓
              [Auto-login e redirecionamento]
                          ↓
┌─────────────────────────────────────────────────────────┐
│  SUBDOMÍNIO DO TENANT                                   │
│  https://clinica-exemplo.neurorastro.com.br            │
│                                                         │
│  → Dashboard da clínica                                │
│  → Tour guiado de boas-vindas (onboarding)             │
│  → Opção de configurar clínica                         │
│  → Convite para adicionar profissionais                │
└─────────────────────────────────────────────────────────┘
```

### Componentes da Landing Page

#### 1. **Hero Section**
- Título impactante: "A plataforma completa para sua clínica de saúde mental"
- Subtítulo explicativo
- CTA principal: "Começar Teste Gratuito"
- Screenshot do dashboard

#### 2. **Funcionalidades (Features)**
- Cards com funcionalidades principais
- Ícones representativos
- Benefícios por especialidade

#### 3. **Planos e Preços**
- Tabela comparativa de planos
- Trial gratuito em destaque
- Botão de ação em cada plano

#### 4. **Depoimentos/Cases**
- Depoimentos de clínicas (quando houver)
- Estatísticas de uso

#### 5. **Blog/Artigos**
- Últimos artigos sobre:
  - Gestão de clínicas
  - LGPD na saúde
  - Dicas por especialidade
  - Novidades do sistema

#### 6. **FAQ**
- Perguntas frequentes
- Como funciona o trial
- Segurança e LGPD
- Suporte

#### 7. **Footer**
- Links úteis
- Redes sociais
- Termos de uso / Política de privacidade
- Contato

### Fluxo de Onboarding (Pós-Registro)

#### Etapa 1: Tour Guiado (Modal/Overlay)
```
Passo 1: "Bem-vindo ao NeuroRastro!"
  → Explicação rápida do dashboard

Passo 2: "Configure sua clínica"
  → Link para configurações (logo, horários, etc)

Passo 3: "Cadastre seu primeiro paciente"
  → Botão para ir ao CRUD de pacientes

Passo 4: "Convide sua equipe"
  → Formulário para enviar convites por email

Passo 5: "Agende a primeira sessão"
  → Acesso ao calendário
```

#### Etapa 2: Checklist Inicial (Dashboard)
```
☐ Configurar informações da clínica
☐ Adicionar logo e personalização
☐ Cadastrar primeiro profissional
☐ Cadastrar primeiro paciente
☐ Agendar primeira sessão
☐ Explorar relatórios
```

### Tabelas Adicionais Necessárias

#### Tabela: `onboarding_progress`
```sql
- id (uuid)
- tenant_id (fk)
- step (string) - configurar_clinica, adicionar_profissional, etc
- completed (boolean)
- completed_at
- created_at, updated_at
```

#### Tabela: `blog_posts` (Landing Page)
```sql
- id
- title
- slug
- excerpt
- content (html)
- featured_image
- author
- category (gestao|lgpd|especialidades|novidades)
- is_published
- published_at
- views_count
- created_at, updated_at
```

#### Tabela: `invitations` (Convite de Profissionais)
```sql
- id (uuid)
- tenant_id (fk)
- email
- role (professional|tenant_admin)
- token (hash único)
- invited_by (user_id)
- accepted_at
- expires_at
- created_at, updated_at
```

---

## 🗄️ Estrutura de Dados

### 1. Public Schema (Dados Compartilhados)

#### Tabela: `tenants` (Clínicas)
```sql
- id (uuid)
- name (nome da clínica)
- subdomain (clinica-exemplo)
- database_type (single|dedicated)
- schema_name (tenant_1, tenant_2...)
- status (active|suspended|trial)
- plan_id
- settings (jsonb) - configurações gerais
- created_at, updated_at
```

#### Tabela: `users` (Usuários globais)
```sql
- id (uuid)
- tenant_id (fk)
- email (único global)
- password
- name
- role (super_admin|tenant_admin|professional)
- professional_type (psychologist|occupational_therapist|speech_therapist|aba_analyst)
- is_active
- email_verified_at
- created_at, updated_at
```

#### Tabela: `plans`
```sql
- id
- name (Basic, Pro, Enterprise)
- max_professionals
- max_patients
- max_storage_gb
- features (jsonb)
- price_monthly
- created_at, updated_at
```

#### Tabela: `subscriptions`
```sql
- id
- tenant_id (fk)
- plan_id (fk)
- status (active|trial|canceled|expired)
- trial_ends_at
- current_period_start
- current_period_end
- created_at, updated_at
```

---

### 2. Tenant Schema (Dados Isolados por Clínica)

#### Tabela: `patients` (Pacientes)
```sql
- id (uuid)
- tenant_id (para garantir isolamento)
- registration_number (matrícula única da clínica)
- name
- birthdate
- cpf (criptografado)
- gender
- phone
- email
- address (jsonb)
- legal_guardian (jsonb) - para menores
- diagnosis (text)
- medical_history (text)
- notes (text)
- assigned_professionals (jsonb) - array de professional_ids
- status (active|inactive|discharged)
- created_by (user_id)
- created_at, updated_at, deleted_at
```

#### Tabela: `sessions` (Sessões/Atendimentos)
```sql
- id (uuid)
- tenant_id
- patient_id (fk)
- professional_id (fk -> users)
- session_type (individual|group|evaluation|home_visit)
- specialty (psychology|occupational_therapy|speech_therapy|aba)
- scheduled_at (data/hora agendada)
- duration_minutes
- status (scheduled|in_progress|completed|canceled|no_show)
- location (room/address)
- notes (anotações da sessão)
- evolution_report (text) - relatório de evolução
- attachments (jsonb) - PDFs, imagens
- created_at, updated_at, deleted_at
```

#### Tabela: `treatment_plans` (Planos de Tratamento)
```sql
- id (uuid)
- tenant_id
- patient_id (fk)
- professional_id (fk)
- specialty
- title
- objectives (jsonb) - objetivos terapêuticos
- strategies (text)
- frequency (sessões por semana)
- estimated_duration_weeks
- status (draft|active|completed|canceled)
- start_date
- end_date
- review_notes (text)
- created_at, updated_at
```

#### Tabela: `assessments` (Avaliações/Testes)
```sql
- id (uuid)
- tenant_id
- patient_id (fk)
- professional_id (fk)
- assessment_type (initial|periodic|discharge)
- specialty
- test_name (WISC-V, CARS, DENVER II, etc)
- scores (jsonb)
- interpretation (text)
- recommendations (text)
- files (jsonb) - laudos em PDF
- assessed_at
- created_at, updated_at
```

#### Tabela: `reports` (Relatórios/Laudos)
```sql
- id (uuid)
- tenant_id
- patient_id (fk)
- professional_id (fk)
- report_type (laudo|relatorio_evolucao|atestado)
- title
- content (text/html)
- template_id (fk - opcional)
- generated_at
- signed_at
- signature (digital signature hash)
- pdf_path
- created_at, updated_at
```

#### Tabela: `schedules` (Agenda dos Profissionais)
```sql
- id (uuid)
- tenant_id
- professional_id (fk)
- day_of_week (0-6)
- start_time
- end_time
- room
- is_available
- created_at, updated_at
```

#### Tabela: `financial_transactions` (Financeiro)
```sql
- id (uuid)
- tenant_id
- patient_id (fk)
- session_id (fk - opcional)
- type (payment|refund|discount)
- amount
- status (pending|paid|overdue|canceled)
- payment_method (cash|card|pix|insurance)
- due_date
- paid_at
- notes
- created_at, updated_at
```

---

## 🔐 Segurança e LGPD

### Estratégias de Isolamento

1. **Row-Level Security (RLS)**
```sql
-- Exemplo PostgreSQL
CREATE POLICY tenant_isolation ON patients
  USING (tenant_id = current_setting('app.current_tenant')::uuid);
```

2. **Middleware de Tenant**
```php
// Detecta tenant por subdomínio ou header
TenantMiddleware::class
  - Identifica tenant (subdomain/token)
  - Configura tenant_id na sessão
  - Aplica filtro global em queries
```

3. **Dados Sensíveis Criptografados**
- CPF, RG → Laravel Crypt
- Dados médicos → AES-256
- Arquivos → Storage criptografado

4. **Soft Deletes Obrigatório**
- Todas as tabelas principais usam `deleted_at`
- Auditoria completa de exclusões
- Retenção conforme LGPD (5 anos após última consulta)

5. **Audit Log**
```sql
activity_logs:
  - tenant_id
  - user_id
  - action (created|updated|deleted|viewed)
  - model (Patient, Session, etc)
  - record_id
  - changes (jsonb)
  - ip_address
  - created_at
```

---

## 🎨 Funcionalidades por Especialidade

### Para Todos os Profissionais (Core)
- ✅ Gestão de pacientes
- ✅ Agendamento de sessões
- ✅ Prontuário eletrônico
- ✅ Relatórios e laudos
- ✅ Controle financeiro básico

### Psicólogos / Psicopedagogos
- 📊 Aplicação de testes psicológicos (WISC, WAIS, TAT, etc)
- 📝 Plano terapêutico individualizado
- 🧠 Registro de técnicas (TCC, Psicanálise, etc)
- 👨‍👩‍👧 Atendimento familiar

### Terapeutas Ocupacionais
- 🎯 Avaliação de AVDs (Atividades de Vida Diária)
- 🖐️ Registro de atividades motoras
- 🏠 Plano de adaptação ambiental
- 📈 Evolução de habilidades funcionais

### Fonoaudiólogos
- 🗣️ Avaliação de linguagem
- 👂 Audiometria e testes auditivos
- 📊 Protocolo de disfagia
- 🎤 Registro de evolução vocal

### Profissionais ABA
- 📋 Registro de comportamentos-alvo
- 📊 Coleta de dados ABC (Antecedente-Comportamento-Consequência)
- 📈 Gráficos de evolução comportamental
- 🎯 Programas de ensino individualizados
- ⏱️ Cronômetro de sessão com registro de tentativas

---

## 📦 Pacotes Laravel Recomendados

### Multi-Tenancy
```bash
composer require spatie/laravel-multitenancy
```

### Autenticação & Permissões
```bash
composer require spatie/laravel-permission
composer require laravel/sanctum
```

### Auditoria
```bash
composer require spatie/laravel-activitylog
```

### PDF / Relatórios
```bash
composer require barryvdh/laravel-dompdf
```

### Filas (para escalabilidade)
```bash
# Usar Redis + Horizon
composer require laravel/horizon
```

---

## 🚀 Implementação em Fases

### Fase 1: Fundação & Landing Page (MVP - 5-7 semanas)
- [x] Configuração AdminLTE
- [ ] **Landing Page pública**
  - [ ] Hero section com CTA
  - [ ] Página de planos e preços
  - [ ] Blog básico (posts estáticos inicial)
  - [ ] Footer com links úteis
- [ ] **Fluxo de Registro (Tenant Creation)**
  - [ ] Formulário multi-step de registro
  - [ ] Validação de subdomínio único
  - [ ] Criação automática de tenant + schema
  - [ ] Auto-login após registro
  - [ ] Redirecionamento para subdomínio
- [ ] Sistema de autenticação multi-tenant
- [ ] Middleware de detecção de tenant (subdomain)
- [ ] CRUD de clínicas (tenants) - admin
- [ ] CRUD de usuários/profissionais
- [ ] Sistema de convites (email)
- [ ] CRUD de pacientes básico
- [ ] **Onboarding/Tour guiado**
  - [ ] Modal de boas-vindas
  - [ ] Checklist no dashboard

### Fase 2: Core Features (6-8 semanas)
- [ ] Prontuário eletrônico
- [ ] Registro de sessões
- [ ] Planos de tratamento
- [ ] Upload de arquivos
- [ ] Busca e filtros avançados

### Fase 3: Especialidades (8-10 semanas)
- [ ] Módulo Psicologia (testes, protocolos)
- [ ] Módulo Terapia Ocupacional
- [ ] Módulo Fonoaudiologia
- [ ] Módulo ABA (registro comportamental)

### Fase 4: Avançado (6-8 semanas)
- [ ] Geração de relatórios/laudos
- [ ] Assinatura digital
- [ ] Sistema financeiro completo
- [ ] Dashboard analytics
- [ ] Notificações (email/SMS)

### Fase 5: Escalabilidade (4-6 semanas)
- [ ] Otimização de queries
- [ ] Cache (Redis)
- [ ] Filas assíncronas
- [ ] API REST completa
- [ ] Testes automatizados

---

## 🔧 Stack Técnico Recomendada

### Backend
- **Framework:** Laravel 10.x
- **Database:** PostgreSQL 15+ (suporte a schemas e RLS)
- **Cache:** Redis
- **Queue:** Redis + Horizon
- **Storage:** S3-compatible (MinIO local / AWS S3 produção)

### Frontend
- **Template:** AdminLTE 3
- **JS:** Alpine.js (leve, integra com Livewire)
- **Build:** Vite
- **Datepickers:** Flatpickr
- **Gráficos:** Chart.js

### DevOps
- **Containers:** Docker + Docker Compose
- **CI/CD:** GitHub Actions
- **Monitoring:** Laravel Telescope (dev) + Sentry (prod)

---

## 📊 Métricas de Sucesso

### Performance
- Tempo de resposta < 200ms (queries)
- Suporte a 10.000+ requisições/min
- 99.9% uptime

### Escalabilidade
- Suportar 1000 tenants na mesma infraestrutura
- Possibilidade de shard horizontal (múltiplos DBs)

### Segurança
- 100% LGPD compliant
- Auditoria completa de acessos
- Backups automáticos diários

---

## 💡 Próximos Passos

1. ✅ Planejamento concluído
2. ✅ Revisão e aprovação do plano (incluindo Landing Page)
3. ⏳ Configurar estrutura de migrations
4. ⏳ Criar landing page pública
5. ⏳ Implementar fluxo de registro de tenant
6. ⏳ Implementar autenticação multi-tenant
7. ⏳ Criar middleware de detecção de tenant
8. ⏳ Desenvolver sistema de convites
9. ⏳ Criar tour de onboarding
10. ⏳ Desenvolver CRUDs básicos (tenants, users, patients)

---

**Documento criado em:** 2025-11-13
**Última atualização:** 2025-11-13
**Versão:** 1.1 (adicionado Landing Page e Onboarding)
**Autor:** Sistema NeuroRastro
