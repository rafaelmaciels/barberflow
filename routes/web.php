<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Public\PublicBookingController;
use App\Http\Controllers\Public\QueueController;
use App\Http\Controllers\Settings\SettingController;
use App\Http\Controllers\Installation\InstallationController;
use Illuminate\Support\Facades\Route;

// Rotas de Instalação (Livres de autenticação e de bloqueio, exceto se já instalado)
Route::prefix('install')->name('installation.')->group(function () {
    Route::get('/', [InstallationController::class, 'index'])->name('index');
    Route::get('/database', [InstallationController::class, 'database'])->name('database');
    Route::post('/database', [InstallationController::class, 'setupDatabase'])->name('setupDatabase');
    Route::get('/migrations', [InstallationController::class, 'migrations'])->name('migrations');
    Route::get('/smtp', [InstallationController::class, 'smtp'])->name('smtp');
    Route::post('/smtp', [InstallationController::class, 'setupSmtp'])->name('setupSmtp');
    Route::get('/company', [InstallationController::class, 'company'])->name('company');
    Route::post('/company', [InstallationController::class, 'setupCompany'])->name('setupCompany');
    Route::get('/admin', [InstallationController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallationController::class, 'setupAdmin'])->name('setupAdmin');
    Route::get('/complete', [InstallationController::class, 'complete'])->name('complete');
    
    // Rota de atualização (Web Updater)
    Route::get('/update', [InstallationController::class, 'update'])->name('update');
});

// Rota Pública (Módulo 5: Agendamento Público)
Route::get('/', [PublicBookingController::class, 'index'])->name('public.booking');
Route::post('/agendar', [PublicBookingController::class, 'store'])->name('public.booking.store');
Route::get('/api/available-times', [PublicBookingController::class, 'getAvailableTimes'])->name('api.available-times');
Route::get('/api/queue-live', [PublicBookingController::class, 'getLiveQueue'])->name('api.queue-live');

// Rota Pública/TV (Módulo 6: Fila de Atendimento)
Route::get('/fila', [QueueController::class, 'index'])->name('queue.index');
Route::get('/fila/dados', [QueueController::class, 'data'])->name('queue.data');

// Rotas Autenticadas
Route::middleware(['auth'])->group(function () {
    // Dashboard (Módulo 3: Métricas)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::post('/dashboard/youtube', [DashboardController::class, 'saveYoutubeLink'])->name('dashboard.youtube');
    // Rotas de Administração (apenas admin)
    Route::middleware(['can:admin'])->group(function () {
        // Módulo de Usuários
        Route::resource('users', \App\Http\Controllers\Users\UserController::class)->except(['show']);
        
        // Módulo 1: Configurações
        Route::get('/settings', [\App\Http\Controllers\Settings\SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [\App\Http\Controllers\Settings\SettingsController::class, 'update'])->name('settings.update');

        // Módulo 2: Barbeiros
        Route::resource('barbers', \App\Http\Controllers\Barbers\BarberController::class);

        // Módulo 3: Serviços
        Route::resource('services', \App\Http\Controllers\Services\ServiceController::class);

        // Módulo de Bloqueios de Agenda
        Route::get('/blocked-times', [\App\Http\Controllers\Dashboard\BlockedTimeController::class, 'index'])->name('blocked-times.index');
        Route::post('/blocked-times', [\App\Http\Controllers\Dashboard\BlockedTimeController::class, 'store'])->name('blocked-times.store');
        Route::delete('/blocked-times/{id}', [\App\Http\Controllers\Dashboard\BlockedTimeController::class, 'destroy'])->name('blocked-times.destroy');
    });

    // Módulo 4: Agenda (Acessível por admins e employees)
    Route::get('appointments/api', [\App\Http\Controllers\Appointments\AppointmentController::class, 'apiEvents'])->name('appointments.api');
    Route::post('appointments/{id}/status', [\App\Http\Controllers\Appointments\AppointmentController::class, 'updateStatus'])->name('appointments.status.update');
    Route::resource('appointments', \App\Http\Controllers\Appointments\AppointmentController::class);

    // Módulo de Relatórios (Plano C)
    Route::get('/reports', [\App\Http\Controllers\Dashboard\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [\App\Http\Controllers\Dashboard\ReportController::class, 'export'])->name('reports.export');

    // Módulo 7: Financeiro
    Route::resource('finance', \App\Http\Controllers\Finance\FinancialController::class)->except(['edit', 'update', 'show']);

});

// Inclui as rotas de autenticação
require __DIR__.'/auth.php';

// ROTA TEMPORÁRIA PARA TESTAR O BANCO DE DADOS (FASE 3)
Route::get('/test-db', function () {
    // 1. Cria um barbeiro
    $barber = \App\Models\Barber::create([
        'nome' => 'João Teste',
        'email' => 'joao' . rand(1, 9999) . '@teste.com',
        'telefone' => '11999999999'
    ]);

    // 2. Cria um serviço
    $service = \App\Models\Service::create([
        'nome' => 'Corte de Cabelo Teste',
        'duracao' => 30,
        'valor' => 45.00
    ]);

    // 3. Cria um agendamento vinculando os dois
    $appointment = \App\Models\Appointment::create([
        'cliente_nome' => 'Cliente Feliz',
        'cliente_whatsapp' => '11988888888',
        'barber_id' => $barber->id,
        'service_id' => $service->id,
        'data' => date('Y-m-d'),
        'hora' => '14:00:00'
    ]);

    // 4. Retorna os dados para provar que os relacionamentos estão funcionando
    return response()->json([
        'mensagem' => 'Tudo funcionando perfeitamente!',
        'agendamento' => $appointment->load('barber', 'service')
    ]);
});

// Rota para forçar migrações (Útil para Railway gratuito sem console)
Route::get('/force-migrate', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        return response("Migrações e Seeders concluídos com sucesso!<br><pre>" . $output . "</pre>");
    } catch (\Exception $e) {
        return response("Erro nas migrações:<br><pre>" . $e->getMessage() . "</pre>");
    }
});

// Rota para popular o banco com dados de teste
Route::get('/populate-demo', function () {
    try {
        // Criar 3 Barbeiros
        $barbers = [];
        for ($i = 1; $i <= 3; $i++) {
            $barbers[] = \App\Models\Barber::create([
                'nome' => 'Barbeiro ' . $i,
                'email' => 'barbeiro' . $i . '@teste.com',
                'telefone' => '1199999999' . $i,
                'ativo' => true
            ]);
        }

        // Criar 4 Serviços
        $services = [];
        $nomesServicos = ['Corte Clássico', 'Barba Terapia', 'Corte + Barba', 'Platinado'];
        $valores = [40, 35, 70, 120];
        foreach ($nomesServicos as $index => $nome) {
            $services[] = \App\Models\Service::create([
                'nome' => $nome,
                'duracao' => 30,
                'valor' => $valores[$index],
                'ativo' => true
            ]);
        }

        // Criar 25 Agendamentos Aleatórios para hoje
        for ($i = 0; $i < 25; $i++) {
            $b = $barbers[array_rand($barbers)];
            $s = $services[array_rand($services)];
            $h = rand(9, 17);
            $m = rand(0, 1) == 0 ? '00' : '30';
            $time = sprintf('%02d:%s:00', $h, $m);
            
            \App\Models\Appointment::create([
                'cliente_nome' => 'Cliente Demo ' . rand(1000, 9999),
                'cliente_whatsapp' => '119' . rand(10000000, 99999999),
                'service_id' => $s->id,
                'barber_id' => $b->id,
                'data' => date('Y-m-d'),
                'hora' => $time,
                'status' => 'agendado'
            ]);
        }

        return response("Banco de dados populado com sucesso! Foram criados 3 Barbeiros, 4 Serviços e 25 Agendamentos.");
    } catch (\Exception $e) {
        return response("Erro ao popular banco:<br><pre>" . $e->getMessage() . "</pre>");
    }
});
