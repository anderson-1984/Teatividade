<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Patient;
use App\Models\Guardian;
use App\Models\User;
use App\Models\HealthInsurance;
use Carbon\Carbon;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar tenant (sem global scope pois estamos em CLI)
        $tenant = Tenant::withoutGlobalScope('tenant')->first();

        if (!$tenant) {
            $this->command->error('Nenhum tenant encontrado!');
            return;
        }

        // Bindar tenant no container para que tenant_id() funcione
        app()->instance('tenant', $tenant);

        $this->command->info("Criando pacientes para: {$tenant->name}");

        // Buscar profissionais
        $professionals = User::where('tenant_id', $tenant->id)
            ->where('role', 'therapist')
            ->get();

        if ($professionals->isEmpty()) {
            $this->command->error('Nenhum profissional encontrado!');
            return;
        }

        // Buscar planos de saúde
        $healthInsurances = HealthInsurance::where('tenant_id', $tenant->id)->get();

        $patientsData = $this->getPatientsData();

        foreach ($patientsData as $index => $data) {
            // Criar responsável
            $guardian = Guardian::create([
                'tenant_id' => $tenant->id,
                'name' => $data['guardian']['name'],
                'email' => $data['guardian']['email'],
                'phone' => $data['guardian']['phone'],
                'occupation' => $data['guardian']['occupation'],
            ]);

            // Selecionar plano de saúde aleatoriamente
            $hasHealthInsurance = $index % 3 != 0;
            $healthInsurance = null;
            $healthInsuranceNumber = null;

            if ($hasHealthInsurance && $healthInsurances->count() > 0) {
                $healthInsurance = $healthInsurances->random();
                $healthInsuranceNumber = str_pad(rand(100000, 999999), 12, '0', STR_PAD_LEFT);
            }

            // Criar paciente
            $patient = Patient::create([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'birth_date' => $data['birth_date'],
                'gender' => $data['gender'],
                'diagnosis' => $data['diagnosis'],
                'medications' => $data['medications'],
                'allergies' => $data['allergies'],
                'medical_history' => $data['medical_history'],
                'admission_date' => $data['admission_date'],
                'health_insurance_id' => $healthInsurance?->id,
                'health_insurance_number' => $healthInsuranceNumber,
                'is_active' => true,
            ]);

            // Vincular responsável
            $patient->guardians()->attach($guardian->id, [
                'relationship' => $data['guardian']['relationship'],
                'is_primary' => true,
                'can_authorize' => true,
            ]);

            // Atribuir profissionais
            $numProfessionals = rand(1, 2);
            $assignedProfessionals = $professionals->random(min($numProfessionals, $professionals->count()));

            foreach ($assignedProfessionals as $professional) {
                $patient->professionals()->attach($professional->id);
            }

            $age = Carbon::parse($data['birth_date'])->age;
            $this->command->info("✓ {$data['name']} ({$age} anos) - {$assignedProfessionals->pluck('name')->implode(', ')}");
        }

        $this->command->info("\n✅ " . count($patientsData) . " pacientes criados com sucesso!");
    }

    private function getPatientsData(): array
    {
        return [
            [
                'name' => 'Gabriel Santos Silva',
                'birth_date' => '2018-03-15',
                'gender' => 'Masculino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 2',
                'medications' => 'Risperidona 0.5mg - 2x ao dia',
                'allergies' => null,
                'medical_history' => 'Diagnóstico aos 3 anos. Apresenta dificuldades na comunicação verbal e interação social.',
                'admission_date' => '2023-01-10',
                'guardian' => [
                    'name' => 'Maria Santos Silva',
                    'email' => 'maria.santos@email.com',
                    'phone' => '(11) 98765-1111',
                    'occupation' => 'Professora',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Ana Clara Oliveira',
                'birth_date' => '2017-07-22',
                'gender' => 'Feminino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 1, TDAH',
                'medications' => 'Metilfenidato 10mg - pela manhã',
                'allergies' => 'Alergia a dipirona',
                'medical_history' => 'Diagnóstico de TEA aos 4 anos. TDAH diagnosticado aos 6 anos. Boa evolução com terapia ABA.',
                'admission_date' => '2022-06-15',
                'guardian' => [
                    'name' => 'Carlos Roberto Oliveira',
                    'email' => 'carlos.oliveira@email.com',
                    'phone' => '(11) 98765-2222',
                    'occupation' => 'Engenheiro',
                    'relationship' => 'Pai',
                ],
            ],
            [
                'name' => 'Lucas Pereira Costa',
                'birth_date' => '2019-11-08',
                'gender' => 'Masculino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 3',
                'medications' => 'Aripiprazol 5mg - 1x ao dia, Melatonina 3mg - antes de dormir',
                'allergies' => null,
                'medical_history' => 'TEA severo com ausência de fala funcional. Usa comunicação alternativa (PECS).',
                'admission_date' => '2023-05-20',
                'guardian' => [
                    'name' => 'Juliana Pereira Costa',
                    'email' => 'juliana.costa@email.com',
                    'phone' => '(11) 98765-3333',
                    'occupation' => 'Advogada',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Sofia Rodrigues Lima',
                'birth_date' => '2016-04-30',
                'gender' => 'Feminino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 1',
                'medications' => null,
                'allergies' => null,
                'medical_history' => 'TEA leve. Boa comunicação verbal, dificuldades em interação social e rigidez comportamental.',
                'admission_date' => '2021-09-01',
                'guardian' => [
                    'name' => 'Patricia Rodrigues Lima',
                    'email' => 'patricia.lima@email.com',
                    'phone' => '(11) 98765-4444',
                    'occupation' => 'Dentista',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Pedro Henrique Alves',
                'birth_date' => '2018-12-20',
                'gender' => 'Masculino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 2, Atraso no Desenvolvimento Motor',
                'medications' => 'Risperidona 1mg - 1x ao dia',
                'allergies' => null,
                'medical_history' => 'TEA moderado. Começou a andar aos 2 anos. Apresenta estereotipias motoras frequentes.',
                'admission_date' => '2022-11-10',
                'guardian' => [
                    'name' => 'André Luiz Alves',
                    'email' => 'andre.alves@email.com',
                    'phone' => '(11) 98765-5555',
                    'occupation' => 'Comerciante',
                    'relationship' => 'Pai',
                ],
            ],
            [
                'name' => 'Isabela Martins Souza',
                'birth_date' => '2020-02-14',
                'gender' => 'Feminino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 2',
                'medications' => null,
                'allergies' => 'Alergia a lactose',
                'medical_history' => 'Diagnóstico recente (2 anos). Comunicação não-verbal, uso intenso de gestos.',
                'admission_date' => '2024-01-15',
                'guardian' => [
                    'name' => 'Fernanda Martins Souza',
                    'email' => 'fernanda.souza@email.com',
                    'phone' => '(11) 98765-6666',
                    'occupation' => 'Psicóloga',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Miguel Ferreira Santos',
                'birth_date' => '2017-09-05',
                'gender' => 'Masculino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 1, Síndrome de Asperger',
                'medications' => null,
                'allergies' => null,
                'medical_history' => 'Alto funcionamento. Interesse intenso em astronomia. Dificuldades sociais e sensibilidade sensorial.',
                'admission_date' => '2022-03-08',
                'guardian' => [
                    'name' => 'Roberto Ferreira Santos',
                    'email' => 'roberto.santos@email.com',
                    'phone' => '(11) 98765-7777',
                    'occupation' => 'Médico',
                    'relationship' => 'Pai',
                ],
            ],
            [
                'name' => 'Valentina Costa Ribeiro',
                'birth_date' => '2019-06-18',
                'gender' => 'Feminino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 2',
                'medications' => 'Melatonina 1mg - antes de dormir',
                'allergies' => null,
                'medical_history' => 'TEA com hiperfoco em desenhos animados. Ecolalia presente. Melhorias significativas na atenção compartilhada.',
                'admission_date' => '2023-08-22',
                'guardian' => [
                    'name' => 'Camila Costa Ribeiro',
                    'email' => 'camila.ribeiro@email.com',
                    'phone' => '(11) 98765-8888',
                    'occupation' => 'Arquiteta',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Enzo Gabriel Nascimento',
                'birth_date' => '2018-08-30',
                'gender' => 'Masculino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 3, Epilepsia',
                'medications' => 'Valproato de Sódio 500mg - 2x ao dia, Risperidona 2mg - 1x ao dia',
                'allergies' => null,
                'medical_history' => 'TEA severo com comorbidade epiléptica. Crises controladas com medicação. Comunicação muito limitada.',
                'admission_date' => '2021-04-12',
                'guardian' => [
                    'name' => 'Beatriz Nascimento Silva',
                    'email' => 'beatriz.nascimento@email.com',
                    'phone' => '(11) 98765-9999',
                    'occupation' => 'Enfermeira',
                    'relationship' => 'Mãe',
                ],
            ],
            [
                'name' => 'Laura Vitória Campos',
                'birth_date' => '2016-01-25',
                'gender' => 'Feminino',
                'diagnosis' => 'Transtorno do Espectro Autista (TEA) - Nível 1',
                'medications' => null,
                'allergies' => null,
                'medical_history' => 'TEA leve. Excelente memória visual. Dificuldades em compreensão de linguagem figurada e sarcasmo.',
                'admission_date' => '2020-10-05',
                'guardian' => [
                    'name' => 'Sandra Campos Oliveira',
                    'email' => 'sandra.campos@email.com',
                    'phone' => '(11) 98765-0000',
                    'occupation' => 'Administradora',
                    'relationship' => 'Mãe',
                ],
            ],
        ];
    }
}
