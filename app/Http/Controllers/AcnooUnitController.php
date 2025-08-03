<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Materials;
use Illuminate\Http\Request;
use Session;

class AcnooUnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:units-create')->only( 'store');
        $this->middleware('permission:units-read')->only('index');
        $this->middleware('permission:units-update')->only('edit', 'update');
        $this->middleware('permission:units-delete')->only('destroy');
    }

    public function index()
    {
        $units = Unit::latest()->paginate(10);
        return view('pages.accessory.units.index',compact('units'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:units',
        ]);

        $unit = Unit::create($request->all());

        sendNotification($unit->id, route('units.index'), __('New Units has been created.'));
        return response()->json([
            'message'   => __('Unit created successfully'),
            'redirect'  => route('units.index')
        ]);
    }

    public function edit(string $id)
    {
        $unit = Unit::findOrfail($id);

        return view('pages.accessory.units.edit',compact('unit'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:units,name,'.$id,
        ]);
        $unit = Unit::findOrfail($id);

        $unit->update($request->all());

        return response()->json([
            'message'   => __('Unit updated successfully'),
            'redirect'  => route('units.index')
        ]);
    }

    public function destroy(string $id)
    {
        $unit = Unit::findOrfail($id);

        $unit->delete();
        return response()->json([
            'message'   => __('Unit deleted successfully'),
            'redirect'  => route('units.index')
        ]);
    }

    public function materials(){
        $Materials = Materials::all();
        return view('pages.materials.index', compact('Materials'));
    }

    public function materials_save(Request $request){
        $request->validate([
            'name' => 'required',
        ]);
        
        Materials::create($request->all());
    
        return redirect()->route('materials.index')->with('success', 'Material created successfully!');
    }

    public function materials_edit($id) {
        $Materials = Materials::all();
        $editMaterial = Materials::findOrFail($id);
        return view('pages.materials.index', compact('Materials', 'editMaterial'));
    }
    
    public function materials_update(Request $request, $id) {
        $request->validate([
            'name' => 'required',
        ]);
        
        $material = Materials::findOrFail($id);
        $material->update($request->all());
    
        return redirect()->route('materials.index')->with('success', 'Material updated successfully!');
    }
    
    public function materials_delete($id) {
        $material = Materials::findOrFail($id);
        $material->delete();
    
        return redirect()->route('materials.index')->with('success', 'Material deleted successfully!');
    }
}
