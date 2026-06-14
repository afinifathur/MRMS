<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\MachineDocumentController;
use App\Http\Controllers\MachineSymptomController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Models\Department;
use App\Models\Machine;
use App\Models\MachineSymptom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', function () {
    $recentSymptomReports = MachineSymptom::query()
        ->with(['machine', 'reporter'])
        ->latest('symptom_date')
        ->take(5)
        ->get();

    return view('dashboard', [
        'userCount' => User::count(),
        'roleCount' => Role::count(),
        'departmentCount' => Department::count(),
        'machineCount' => Machine::count(),
        'activeMachineCount' => Machine::where('status', 'active')->count(),
        'criticalMachineCount' => Machine::where('criticality', 'critical')->count(),
        'criticalSymptomCount' => MachineSymptom::where('severity', 'critical')->count(),
        'awaitingReviewCount' => MachineSymptom::where('status', 'reported')->count(),
        'recentSymptomReports' => $recentSymptomReports,
    ]);
})->name('dashboard');

Route::resource('roles', RoleController::class)->except('show');
Route::resource('departments', DepartmentController::class)->except('show');
Route::resource('users', UserController::class)->except('show');
Route::resource('machines', MachineController::class);

Route::resource('machines.documents', MachineDocumentController::class)
    ->shallow()
    ->except('show');

Route::resource('machines.symptoms', MachineSymptomController::class)
    ->shallow()
    ->only(['index', 'create', 'store']);

Route::get('/symptoms/{symptom}/edit', [MachineSymptomController::class, 'edit'])
    ->name('symptoms.edit');
Route::put('/symptoms/{symptom}', [MachineSymptomController::class, 'update'])
    ->name('symptoms.update');

Route::get('/machine-documents/{machineDocument}/preview', [MachineDocumentController::class, 'preview'])
    ->name('machine-documents.preview');
Route::get('/machine-documents/{machineDocument}/download', [MachineDocumentController::class, 'download'])
    ->name('machine-documents.download');
