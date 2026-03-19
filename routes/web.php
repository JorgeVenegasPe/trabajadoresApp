<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Models\Project;

Route::get('/trabajadores', [EmployeeController::class, 'view']);
Route::post('/trabajadores', [EmployeeController::class, 'store']);
Route::put('/trabajadores/{id}', [EmployeeController::class, 'update']);
Route::delete('/trabajadores/{id}', [EmployeeController::class, 'destroy']);


Route::get('/proyectos', function () {
    return Project::all();
});