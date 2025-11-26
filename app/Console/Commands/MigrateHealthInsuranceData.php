<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Patient;
use App\Models\HealthInsurance;
use App\Models\Tenant;

class MigrateHealthInsuranceData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'patients:migrate-health-insurance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atribui plano "Particular" para pacientes sem plano de saúde definido';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando migração de planos de saúde...');

        $tenants = Tenant::all();
        $totalUpdated = 0;

        foreach ($tenants as $tenant) {
            // Busca o plano "Particular" para este tenant
            $particularPlan = HealthInsurance::withoutGlobalScope('tenant')
                ->where('tenant_id', $tenant->id)
                ->where('name', 'Particular')
                ->first();

            if (!$particularPlan) {
                $this->warn("Plano 'Particular' não encontrado para tenant: {$tenant->name}. Criando...");
                $particularPlan = HealthInsurance::withoutGlobalScope('tenant')->create([
                    'tenant_id' => $tenant->id,
                    'name' => 'Particular',
                    'is_active' => true,
                ]);
            }

            // Atualiza pacientes sem plano definido
            $updated = Patient::withoutGlobalScope('tenant')
                ->where('tenant_id', $tenant->id)
                ->whereNull('health_insurance_id')
                ->update(['health_insurance_id' => $particularPlan->id]);

            if ($updated > 0) {
                $this->info("Tenant '{$tenant->name}': {$updated} paciente(s) atualizado(s)");
                $totalUpdated += $updated;
            }
        }

        if ($totalUpdated > 0) {
            $this->info("✓ Migração concluída! Total: {$totalUpdated} paciente(s) atualizado(s)");
        } else {
            $this->info('✓ Nenhum paciente precisou ser atualizado.');
        }

        return Command::SUCCESS;
    }
}
