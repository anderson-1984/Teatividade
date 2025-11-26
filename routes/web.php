<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\HealthInsuranceController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityCategoryController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\ProfessionalScheduleController;
use App\Http\Controllers\ProfessionalUnavailabilityController;

/*
|--------------------------------------------------------------------------
| Tenant Routes (Subdomínios) - DEVEM VIR PRIMEIRO
|--------------------------------------------------------------------------
| Rotas acessíveis apenas em subdomínios (ex: clinica.teatividade.com.br)
*/

// Usa o domínio configurado no .env (padrão: localhost)
$baseDomain   = env('TENANT_DOMAIN', 'localhost');
$tenantDomain = '{tenant}.' . $baseDomain;

// Debug route - OUTSIDE domain group, no middleware
Route::get('/debug-request', function () {
    return response()->json([
        'message' => 'Debug info',
        'host' => request()->getHost(),
        'http_host' => $_SERVER['HTTP_HOST'] ?? 'not set',
        'server_name' => $_SERVER['SERVER_NAME'] ?? 'not set',
        'url' => request()->url(),
        'full_url' => request()->fullUrl(),
        'path' => request()->path(),
        'method' => request()->method(),
        'route_exists' => Route::has('patients.edit'),
        'all_server_vars' => $_SERVER,
    ]);
});

// 🔹 Rotas do TENANT (subdomínios)
Route::domain($tenantDomain)->group(function () {

    // Test route - no middleware
    // Route::get('/test', function () {
    //     return response()->json([
    //         'message' => 'Domain routing works!',
    //         'tenant_param' => request()->route('tenant'),
    //         'host' => request()->getHost(),
    //         'url' => request()->url(),
    //         'full_url' => request()->fullUrl(),
    //     ]);
    // });

    // Test route - only tenant middleware
    // Route::get('/test-tenant', function () {
    //     $tenant = tenant();
    //     return response()->json([
    //         'message' => 'Tenant middleware works!',
    //         'tenant_id' => $tenant ? $tenant->id : null,
    //         'tenant_name' => $tenant ? $tenant->name : null,
    //         'tenant_subdomain' => $tenant ? $tenant->subdomain : null,
    //     ]);
    // })->middleware('tenant');

    // Test route - tenant + auth middleware
    // Route::get('/test-auth', function () {
    //     $tenant = tenant();
    //     $user = auth()->user();
    //     return response()->json([
    //         'message' => 'Auth middleware works!',
    //         'tenant_id' => $tenant ? $tenant->id : null,
    //         'user_id' => $user ? $user->id : null,
    //         'user_name' => $user ? $user->name : null,
    //     ]);
    // })->middleware(['tenant', 'auth']);

    Route::middleware(['tenant', 'auth'])->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('tenant.dashboard');

        // Pacientes
        Route::resource('pacientes', PatientController::class)
        ->names([
            'index' => 'patients.index',
            'create' => 'patients.create',
            'store' => 'patients.store',
            'show' => 'patients.show',
            'edit' => 'patients.edit',
            'update' => 'patients.update',
            'destroy' => 'patients.destroy',
        ]);

        Route::prefix('atividades')->group(function () {

            // Biblioteca
            Route::get('/', [ActivityController::class, 'index'])->name('activities.index');

            // Criar atividade
            Route::get('/criar', [ActivityController::class, 'create'])->name('activities.create');
            Route::post('/criar', [ActivityController::class, 'store'])->name('activities.store');

            // Categorias (CRUD simples) - DEVE VIR ANTES DAS ROTAS DINÂMICAS
            Route::resource('categorias', ActivityCategoryController::class)
                ->names([
                    'index'   => 'activities.categories.index',
                    'create'  => 'activities.categories.create',
                    'store'   => 'activities.categories.store',
                    'edit'    => 'activities.categories.edit',
                    'update'  => 'activities.categories.update',
                    'destroy' => 'activities.categories.destroy',
                ])
                ->except(['show']);

            // Editar, visualizar e excluir - ROTAS DINÂMICAS DEVEM VIR POR ÚLTIMO
            Route::get('/{activity}', [ActivityController::class, 'show'])->name('activities.show');
            Route::get('/{activity}/editar', [ActivityController::class, 'edit'])->name('activities.edit');
            Route::put('/{activity}', [ActivityController::class, 'update'])->name('activities.update');
            Route::delete('/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
        });

        // Planos de Saúde
        Route::get('planos-saude/all', [HealthInsuranceController::class, 'getAll'])
            ->name('health-insurances.all');
        Route::post('planos-saude', [HealthInsuranceController::class, 'store'])
            ->name('health-insurances.store');
        Route::resource('planos-saude', HealthInsuranceController::class)
            ->except(['store'])
            ->names([
                'index' => 'health-insurances.index',
                'create' => 'health-insurances.create',
                'show' => 'health-insurances.show',
                'edit' => 'health-insurances.edit',
                'update' => 'health-insurances.update',
                'destroy' => 'health-insurances.destroy',
            ]);

        // Sessões
        Route::prefix('sessoes')->group(function () {
            // Agenda e Histórico
            Route::get('/', [SessionController::class, 'index'])->name('sessions.index');
            Route::get('/historico', [SessionController::class, 'history'])->name('sessions.history');

            // API endpoints para FullCalendar
            Route::get('/events', [SessionController::class, 'events'])->name('sessions.events');
            Route::post('/events', [SessionController::class, 'storeEvent'])->name('sessions.store-event');
            Route::put('/{session}/update-event', [SessionController::class, 'updateEvent'])->name('sessions.update-event');
            Route::delete('/{session}/delete-event', [SessionController::class, 'destroyEvent'])->name('sessions.destroy-event');

            // Actions
            Route::post('/{session}/start', [SessionController::class, 'start'])->name('sessions.start');
            Route::post('/{session}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
            Route::post('/{session}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
            Route::post('/{session}/no-show', [SessionController::class, 'noShow'])->name('sessions.no-show');

            // CRUD
            Route::get('/criar', [SessionController::class, 'create'])->name('sessions.create');
            Route::post('/criar', [SessionController::class, 'store'])->name('sessions.store');
            Route::get('/{session}', [SessionController::class, 'show'])->name('sessions.show');
            Route::get('/{session}/editar', [SessionController::class, 'edit'])->name('sessions.edit');
            Route::put('/{session}', [SessionController::class, 'update'])->name('sessions.update');
            Route::delete('/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');
        });

        // Disponibilidade - Visão Geral
        Route::get('horarios', [ProfessionalScheduleController::class, 'overview'])->name('schedules.overview');
        Route::get('indisponibilidades', [ProfessionalUnavailabilityController::class, 'overview'])->name('unavailabilities.overview');

        // API - Indisponibilidades (para mini calendário)
        Route::get('api/indisponibilidades', [ProfessionalUnavailabilityController::class, 'apiGetUnavailabilities'])->name('unavailabilities.api');

        // API - Horários de trabalho (para mini calendário)
        Route::get('api/horarios', [ProfessionalScheduleController::class, 'apiGetSchedules'])->name('schedules.api');

        // Profissionais
        Route::prefix('profissionais')->group(function () {
            Route::get('/', [ProfessionalController::class, 'index'])->name('professionals.index');
            Route::get('/criar', [ProfessionalController::class, 'create'])->name('professionals.create');
            Route::post('/criar', [ProfessionalController::class, 'store'])->name('professionals.store');
            Route::get('/{professional}', [ProfessionalController::class, 'show'])->name('professionals.show');
            Route::get('/{professional}/editar', [ProfessionalController::class, 'edit'])->name('professionals.edit');
            Route::put('/{professional}', [ProfessionalController::class, 'update'])->name('professionals.update');
            Route::delete('/{professional}', [ProfessionalController::class, 'destroy'])->name('professionals.destroy');

            // Horários de trabalho
            Route::prefix('{professional}/horarios')->group(function () {
                Route::get('/', [ProfessionalScheduleController::class, 'index'])->name('professionals.schedules.index');
                Route::get('/criar', [ProfessionalScheduleController::class, 'create'])->name('professionals.schedules.create');
                Route::post('/criar', [ProfessionalScheduleController::class, 'store'])->name('professionals.schedules.store');
                Route::post('/criar-multiplos', [ProfessionalScheduleController::class, 'bulkStore'])->name('professionals.schedules.bulk-store');
                Route::get('/{schedule}/editar', [ProfessionalScheduleController::class, 'edit'])->name('professionals.schedules.edit');
                Route::put('/{schedule}', [ProfessionalScheduleController::class, 'update'])->name('professionals.schedules.update');
                Route::delete('/{schedule}', [ProfessionalScheduleController::class, 'destroy'])->name('professionals.schedules.destroy');
            });

            // Indisponibilidades (férias, bloqueios, etc)
            Route::prefix('{professional}/indisponibilidades')->group(function () {
                Route::get('/', [ProfessionalUnavailabilityController::class, 'index'])->name('professionals.unavailabilities.index');
                Route::get('/criar', [ProfessionalUnavailabilityController::class, 'create'])->name('professionals.unavailabilities.create');
                Route::post('/criar', [ProfessionalUnavailabilityController::class, 'store'])->name('professionals.unavailabilities.store');
                Route::get('/{unavailability}', [ProfessionalUnavailabilityController::class, 'show'])->name('professionals.unavailabilities.show');
                Route::get('/{unavailability}/editar', [ProfessionalUnavailabilityController::class, 'edit'])->name('professionals.unavailabilities.edit');
                Route::put('/{unavailability}', [ProfessionalUnavailabilityController::class, 'update'])->name('professionals.unavailabilities.update');
                Route::delete('/{unavailability}', [ProfessionalUnavailabilityController::class, 'destroy'])->name('professionals.unavailabilities.destroy');
            });
        });

        // Gestão de Atendentes (apenas admin)
        Route::prefix('atendentes')->middleware('auth')->group(function () {
            Route::get('/', [\App\Http\Controllers\AttendantProfessionalController::class, 'index'])->name('attendants.index');
            Route::get('/{attendant}/vincular', [\App\Http\Controllers\AttendantProfessionalController::class, 'edit'])->name('attendants.edit');
            Route::put('/{attendant}/vincular', [\App\Http\Controllers\AttendantProfessionalController::class, 'update'])->name('attendants.update');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Landing Page Routes (Domínio Principal)
|--------------------------------------------------------------------------
*/

Route::get('/',        [LandingPageController::class, 'index'])->name('home');
Route::get('/planos',  [LandingPageController::class, 'plans'])->name('plans');
Route::get('/sobre',   [LandingPageController::class, 'about'])->name('about');
Route::get('/contato', [LandingPageController::class, 'contact'])->name('contact');

// Registro de novo tenant
Route::get('/registrar',  [RegistrationController::class, 'showForm'])->name('register.form');
Route::post('/registrar', [RegistrationController::class, 'register'])->name('register.submit');

// Login
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
