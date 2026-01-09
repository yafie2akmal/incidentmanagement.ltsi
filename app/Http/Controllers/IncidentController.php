<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = Incident::latest()->get();
        return view('incidents.index', compact('incidents'));
    }

    public function create()
    {
        return view('incidents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'raised_by' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'incident_date' => 'nullable|date',
            'incident_time' => 'nullable',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'manual_subcategory' => 'nullable|string|max:255',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'state' => 'required|in:New,In Progress,Resolved,Closed',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:255',
        ]);

        // 🔑 LOGIKA SUBCATEGORY
        $finalSubcategory =
            ($request->category === 'Other' || $request->subcategory === 'Other')
            ? $request->manual_subcategory
            : $request->subcategory;

        Incident::create([
            'incident_number' => Incident::generateIncidentNumber(),
            'raised_by' => $request->raised_by,
            'received_by' => auth()->user()->email ?? 'system',
            'location' => $request->location,
            'is_major' => $request->boolean('is_major'),
            'sla_breached' => $request->boolean('sla_breached'),
            'incident_date' => $request->incident_date,
            'incident_time' => $request->incident_time,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'category' => $request->category,
            'subcategory' => $finalSubcategory,
            'priority' => $request->priority,
            'state' => $request->state,
        ]);

        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident successfully created.');
    }

    public function edit(Incident $incident)
    {
        return view('incidents.edit', compact('incident'));
    }

    public function update(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'raised_by' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'priority' => 'required',
            'state' => 'required',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:255',
        ]);

        $incident->update($validated);

        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident updated.');
    }

    public function destroy(Incident $incident)
    {
        $incident->delete();

        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident deleted.');
    }
}
