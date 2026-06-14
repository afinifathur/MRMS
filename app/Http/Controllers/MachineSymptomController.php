<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMachineSymptomRequest;
use App\Http\Requests\UpdateMachineSymptomRequest;
use App\Models\Machine;
use App\Models\MachineSymptom;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MachineSymptomController extends Controller
{
    public function index(Machine $machine): View
    {
        $symptoms = $machine->symptoms()
            ->with('reporter')
            ->latest('symptom_date')
            ->paginate(10);

        return view('machine-symptoms.index', [
            'machine' => $machine,
            'symptoms' => $symptoms,
            'severityOptions' => MachineSymptom::severityOptions(),
            'statusOptions' => MachineSymptom::statusOptions(),
            'symptomTypeOptions' => MachineSymptom::symptomTypeOptions(),
        ]);
    }

    public function create(Machine $machine): View
    {
        return view('machine-symptoms.create', [
            'machine' => $machine,
            'machineSymptom' => new MachineSymptom([
                'symptom_date' => now()->format('Y-m-d\TH:i'),
                'severity' => 'medium',
                'status' => 'reported',
            ]),
            'symptomTypeOptions' => MachineSymptom::symptomTypeOptions(),
            'severityOptions' => MachineSymptom::severityOptions(),
            'statusOptions' => MachineSymptom::statusOptions(),
            'isReviewMode' => false,
        ]);
    }

    public function store(StoreMachineSymptomRequest $request, Machine $machine): RedirectResponse
    {
        $payload = $request->validated();
        $reporterId = auth()->id() ?? User::query()->where('status', 'active')->value('id');

        abort_if(blank($reporterId), 422, 'No active user is available to record the symptom report.');

        if ($request->hasFile('photo')) {
            $payload['photo_path'] = $request->file('photo')->store("machine-symptoms/{$machine->id}", 'public');
        }

        $machine->symptoms()->create([
            'reported_by' => $reporterId,
            'symptom_date' => $payload['symptom_date'],
            'severity' => $payload['severity'],
            'symptom_type' => $payload['symptom_type'],
            'description' => $payload['description'] ?? null,
            'photo_path' => $payload['photo_path'] ?? null,
            'status' => 'reported',
        ]);

        return to_route('machines.show', $machine)->with('success', 'Machine symptom reported successfully.');
    }

    public function edit(MachineSymptom $symptom): View
    {
        $symptom->load(['machine', 'reporter']);

        return view('machine-symptoms.edit', [
            'machine' => $symptom->machine,
            'machineSymptom' => $symptom,
            'symptomTypeOptions' => MachineSymptom::symptomTypeOptions(),
            'severityOptions' => MachineSymptom::severityOptions(),
            'statusOptions' => MachineSymptom::statusOptions(),
            'isReviewMode' => true,
        ]);
    }

    public function update(UpdateMachineSymptomRequest $request, MachineSymptom $symptom): RedirectResponse
    {
        $payload = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            if ($symptom->photo_path) {
                Storage::disk('public')->delete($symptom->photo_path);
            }

            $payload['photo_path'] = $request->file('photo')->store("machine-symptoms/{$symptom->machine_id}", 'public');
        }

        $symptom->update($payload);

        return to_route('machines.show', $symptom->machine)->with('success', 'Machine symptom updated successfully.');
    }
}
