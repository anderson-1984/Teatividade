<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\HealthInsurance;

class HealthInsuranceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $healthInsurances = [
            'Particular',
            'Unimed',
            'Bradesco Saúde',
            'Amil',
            'SulAmérica',
            'NotreDame Intermédica',
            'Hapvida',
            'Porto Seguro Saúde',
        ];

        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            foreach ($healthInsurances as $insurance) {
                HealthInsurance::withoutGlobalScope('tenant')->firstOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'name' => $insurance,
                    ],
                    [
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command->info('Planos de saúde criados com sucesso para todos os tenants!');
    }
}
