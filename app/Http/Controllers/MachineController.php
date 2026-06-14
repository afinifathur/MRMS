<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMachineRequest;
use App\Http\Requests\UpdateMachineRequest;
use App\Models\Department;
use App\Models\Machine;
use App\Models\MachineDocument;
use App\Models\MachineSymptom;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MachineController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $machines = Machine::query()
            ->with(['department'])
            ->when($search, function ($query, $search) {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('controller', 'like', "%{$search}%");
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('machines.index', compact('machines', 'search'));
    }

    public function create(): View
    {
        return view('machines.create', [
            'machine' => new Machine(),
            'departments' => Department::query()->where('is_active', true)->orderBy('name')->get(),
            'statusOptions' => Machine::statusOptions(),
            'criticalityOptions' => Machine::criticalityOptions(),
        ]);
    }

    public function store(StoreMachineRequest $request): RedirectResponse
    {
        $machine = Machine::create($request->validated());

        return to_route('machines.show', $machine)->with('success', 'Machine created successfully.');
    }

    public function show(Machine $machine): View
    {
        $machine->load([
            'department',
            'documents' => fn ($query) => $query->with('uploader')->latest(),
            'symptoms' => fn ($query) => $query->with('reporter')->latest('symptom_date'),
        ]);

        $recentSymptoms = $machine->symptoms->take(5);
        $timelineItems = $this->buildTimeline($machine);

        return view('machines.show', compact('machine', 'recentSymptoms', 'timelineItems'));
    }

    public function edit(Machine $machine): View
    {
        return view('machines.edit', [
            'machine' => $machine,
            'departments' => Department::query()->where('is_active', true)->orderBy('name')->get(),
            'statusOptions' => Machine::statusOptions(),
            'criticalityOptions' => Machine::criticalityOptions(),
        ]);
    }

    public function update(UpdateMachineRequest $request, Machine $machine): RedirectResponse
    {
        $machine->update($request->validated());

        return to_route('machines.show', $machine)->with('success', 'Machine updated successfully.');
    }

    public function destroy(Machine $machine): RedirectResponse
    {
        $machine->delete();

        return to_route('machines.index')->with('success', 'Machine deleted successfully.');
    }

    private function buildTimeline(Machine $machine): Collection
    {
        $createdItem = collect([
            [
                'date' => $machine->created_at,
                'title' => 'Machine created',
                'description' => $machine->code . ' was registered in the machine master.',
                'badge' => 'Primary',
                'icon' => 'bi-cpu',
            ],
        ]);

        $documentItems = $machine->documents->map(function (MachineDocument $document) {
            return [
                'date' => $document->created_at,
                'title' => 'Document uploaded',
                'description' => ($document->title ?: $document->original_name) . ' was added to the machine passport.',
                'badge' => 'Info',
                'icon' => 'bi-folder2-open',
            ];
        });

        $symptomItems = $machine->symptoms->map(function (MachineSymptom $symptom) {
            return [
                'date' => $symptom->symptom_date,
                'title' => 'Symptom reported',
                'description' => sprintf(
                    '%s reported %s with %s severity.',
                    $symptom->reporter?->name ?? 'System',
                    MachineSymptom::symptomTypeOptions()[$symptom->symptom_type] ?? $symptom->symptom_type,
                    MachineSymptom::severityOptions()[$symptom->severity] ?? $symptom->severity
                ),
                'badge' => 'Warning',
                'icon' => 'bi-activity',
            ];
        });

        return $createdItem
            ->merge($documentItems)
            ->merge($symptomItems)
            ->sortByDesc('date')
            ->values();
    }
}
