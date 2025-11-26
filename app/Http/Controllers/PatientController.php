<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\HealthInsurance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PatientController extends Controller
{
    /**
     * Listagem de pacientes
     */
    public function index($tenant, Request $request)
    {
        $query = Patient::with(['guardians', 'healthInsurance']);

        // Filtro por plano de saúde
        if ($request->filled('health_insurance_id')) {
            $query->where('health_insurance_id', $request->health_insurance_id);
        }

        // Filtro por busca geral (nome)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $patients = $query->orderBy('name')->paginate(20)->withQueryString();

        // Busca todos os planos de saúde para o filtro
        $healthInsurances = HealthInsurance::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('tenant.patients.index', compact('patients', 'healthInsurances'));
    }

    /**
     * Formulário de cadastro
     */
    public function create($tenant)
    {
        $patient = new Patient(); // para reaproveitar a mesma view

        return view('tenant.patients.form', compact('patient'));
    }

    /**
     * Salvar novo paciente
     */


    public function store(Request $request, $tenant)
    {

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'birth_date'              => 'required|date_format:d/m/Y|before:today',
            'gender'                  => 'nullable|in:Masculino,Feminino,Outro',
            'cpf'                     => 'nullable|string|max:14',
            'health_insurance_id'     => 'nullable|exists:health_insurances,id',
            'health_insurance_number' => 'nullable|string|max:255',
            'diagnosis'               => 'nullable|string',
            'medications'             => 'nullable|string',
            'allergies'               => 'nullable|string',
            'medical_history'         => 'nullable|string',
            'admission_date'          => 'nullable|date_format:d/m/Y',
            'notes'                   => 'nullable|string',
        ]);

        // 🔄 Converte datas BR -> Y-m-d
        $validated['birth_date'] = Carbon::createFromFormat('d/m/Y', $validated['birth_date'])
            ->format('Y-m-d');

        if (!empty($validated['admission_date'])) {
            $validated['admission_date'] = Carbon::createFromFormat('d/m/Y', $validated['admission_date'])
                ->format('Y-m-d');
        }

        $patient = Patient::create($validated);

        return redirect()
            ->to(tenant_route('patients.show', $patient))
            ->with('success', 'Paciente cadastrado com sucesso!');
    }


    /**
     * Visualizar detalhes do paciente
     */
    public function show($tenant, Patient $paciente)
    {
        $patient = $paciente->load(['guardians', 'professionals', 'healthInsurance']);

        return view('tenant.patients.show', compact('patient'));
    }

    /**
     * Formulário de edição
     */
    public function edit($tenant, Patient $paciente)
    {
        $patient = $paciente;

        return view('tenant.patients.form', compact('patient'));
    }

    /**
     * Atualizar paciente
     */
    public function update(Request $request, $tenant, Patient $paciente)
    {
        $patient = $paciente;

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'birth_date'              => 'required|date_format:d/m/Y|before:today',
            'gender'                  => 'nullable|in:Masculino,Feminino,Outro',
            'cpf'                     => 'nullable|string|max:14',
            'health_insurance_id'     => 'nullable|exists:health_insurances,id',
            'health_insurance_number' => 'nullable|string|max:255',
            'diagnosis'               => 'nullable|string',
            'medications'             => 'nullable|string',
            'allergies'               => 'nullable|string',
            'medical_history'         => 'nullable|string',
            'admission_date'          => 'nullable|date_format:d/m/Y',
            'discharge_date'          => 'nullable|date_format:d/m/Y|after:admission_date',
            'is_active'               => 'boolean',
            'notes'                   => 'nullable|string',
        ]);

        // 🔄 Converte datas BR -> Y-m-d
        $validated['birth_date'] = Carbon::createFromFormat('d/m/Y', $validated['birth_date'])
            ->format('Y-m-d');

        if (!empty($validated['admission_date'])) {
            $validated['admission_date'] = Carbon::createFromFormat('d/m/Y', $validated['admission_date'])
                ->format('Y-m-d');
        }

        if (!empty($validated['discharge_date'])) {
            $validated['discharge_date'] = Carbon::createFromFormat('d/m/Y', $validated['discharge_date'])
                ->format('Y-m-d');
        }

        $patient->update($validated);

        return redirect()
            ->to(tenant_route('patients.show', $patient))
            ->with('success', 'Paciente atualizado com sucesso!');
    }


    /**
     * Excluir paciente
     */
    public function destroy($tenant, Patient $paciente)
    {
        $paciente->delete();

        return redirect()
            ->to(tenant_route('patients.index'))
            ->with('success', 'Paciente excluído com sucesso!');
    }
}
