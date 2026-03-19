<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Contract;

class EmployeeController extends Controller
{
    // Vista
    public function view()
    {
        return view('trabajadores');
    }

    public function index()
    {
        $employees = Employee::where('active', 1)
            ->with('contracts.project')
            ->get();

        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'position' => 'required|max:100',
            'project_id' => 'required|exists:projects,id'
        ]);

        $employee = Employee::create([
            'name' => $request->name,
            'position' => $request->position
        ]);

        Contract::create([
            'employee_id' => $employee->id,
            'project_id' => $request->project_id,
            'start_date' => now()
        ]);

        return response()->json(['success' => true]);
    }
    public function destroy($id)
    {
        $emp = Employee::findOrFail($id);
        $emp->active = 0;
        $emp->save();

        return response()->json(['success' => true]);
    }
    public function update(Request $request, $id)
{
    $emp = Employee::findOrFail($id);

    $emp->update([
        'name' => $request->name,
        'position' => $request->position
    ]);

    $contract = $emp->contracts()->first();

    if ($contract) {
        $contract->update([
            'project_id' => $request->project_id
        ]);
    }

    return response()->json(['success' => true]);
}
}