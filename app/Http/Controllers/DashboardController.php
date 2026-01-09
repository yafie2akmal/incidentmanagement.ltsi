<?php

namespace App\Http\Controllers;

use App\Models\Incident;

class DashboardController extends Controller
{
    /**
     * PUBLIC DASHBOARD (NO AUTH)
     */
    public function public()
    {
        return view('dashboard.public', [
            'totalIncidents' => Incident::count(),
            'newIncidents' => Incident::where('state', 'New')->count(),
            'inProgressIncidents' => Incident::where('state', 'In Progress')->count(),
            'resolvedIncidents' => Incident::where('state', 'Resolved')->count(),

            // Recent incidents (LIMITED, SAFE)
            'recentIncidents' => Incident::select(
                'incident_number',
                'short_description',
                'category',
                'priority',
                'state',
                'created_at'
            )
            ->latest()
            ->limit(5)
            ->get(),
        ]);
    }
}
