<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;

class AcnooDepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:designations-create')->only('store');
        $this->middleware('permission:designations-read')->only('index');
        $this->middleware('permission:designations-update')->only('update', 'status');
        $this->middleware('permission:designations-delete')->only('destroy');
    }

    public function index()
    {
        $departments = Department::latest()->paginate(10);
        return view('pages.department.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Department::create($request->all());

        return response()->json([
            'message' => 'Department created cuccessfully.',
            'redirect' => route('departments.index'),
        ]);
    }

    public function update(Request $request, Department $designation)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $depertment = Department::find($request->id);
        $depertment->name = $request->name;
        $depertment->description = $request->description;
        $depertment->save();

        return redirect()->back()->with('success', 'Designation updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        return response()->json([
            'message' => 'Department deleted successfully.',
            'redirect' => route('departments.index'),
        ]);
    }
}
