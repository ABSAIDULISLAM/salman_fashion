<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\rm_category;
use App\Models\raw_material;
use App\Models\Unit;

class RawMaterialController extends Controller
{
    public function index()
    {
        $code = 'RM-'.mt_rand(0001, 9999);
        $category = rm_category::orderBy('id', 'desc')->get();
        $unit = Unit::orderBy('id', 'desc')->where('status',1)->get();
        $material = raw_material::orderBy('id', 'desc')->paginate(20);
        return view('pages.accessory.raw_material.index', compact('category','code','unit','material'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'code' => 'required|max:255',
            'category' => 'required|max:255',
            'unit' => 'required|max:255',
            'rate_per_unite'=> 'required|max:255',
            'opening_stock'=> 'required',
            'alert_level'=> 'required',
        ]);

        $data = new raw_material;
        $data->name = $request->name;
        $data->code = $request->code;
        $data->category_id = $request->category;
        $data->unit_id = $request->unit;
        $data->rate_per_unite = $request->rate_per_unite;
        $data->opening_stock = $request->opening_stock;
        $data->alert_level = $request->alert_level;

        $result = $data->save();
        if ($result) {
            return redirect()->route('rm.material.index')->with('message', 'Raw Material Added Successfully.');

        } else {
            return redirect()->route('rm.material.index')->with('error', 'Something went wrong.');
        }
    }

    public function edit($id)
    {
        $edit = raw_material::findOrFail($id);
        $category = rm_category::orderBy('id', 'desc')->get();
        $unit = Unit::orderBy('id', 'desc')->where('status',1)->get();
        return view('pages.accessory.raw_material.edit', compact('edit','category','unit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'code' => 'required|max:255',
            'category' => 'required|max:255',
            'unit' => 'required|max:255',
            'rate_per_unite'=> 'required|max:255',
            'opening_stock'=> 'required',
            'alert_level'=> 'required',
        ]);

        $data = raw_material::findOrFail($id);
        $data->name = $request->name;
        $data->code = $request->code;
        $data->category_id = $request->category;
        $data->unit_id = $request->unit;
        $data->rate_per_unite = $request->rate_per_unite;
        $data->opening_stock = $request->opening_stock;
        $data->alert_level = $request->alert_level;

        $result = $data->update();
        if ($result) {
            return redirect()->route('rm.material.index')->with('message', 'Raw Material updated Successfully.');

        } else {
            return redirect()->route('rm.material.index')->with('error', 'Something went wrong.');
        }
    }

    public function destroy($id)
    {
        $data = raw_material::findOrFail($id);
        if ($data) {
            $data->delete();
            return response()->json([
                'message' => 'Deleteed successfully.',
                'redirect' => route('rm.material.index'),
            ]);
        }else{
            return response()->json([
                'error' => 'Something went wrong.',
                'redirect' => route('rm.material.index'),
            ]);
        }

    }
}
