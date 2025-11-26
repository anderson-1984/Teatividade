<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Exibe o dashboard do tenant
     */
    public function index($tenant = null)
    {
        $tenantModel = tenant();

        return view('tenant.dashboard', [
            'tenant' => $tenantModel,
            'trialDaysLeft' => $tenantModel->trial_ends_at ? now()->diffInDays($tenantModel->trial_ends_at, false) : 0,
        ]);
    }
}
