<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\rm_category;

class RmCategoryController extends Controller
{
    public function index()
    {
        $category = rm_category::orderBy('id', 'desc')->get();
        return view('pages.accessory.category.index', compact('category'));;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data = new rm_category;
        $data->name = $request->name;
        $data->description = $request->description;
        $result = $data->save();
        if ($result) {
            return redirect()->route('rm.category.index')->with('message', 'Designation created cuccessfully.');
        } else {
            return response()->json([
                'error' => 'Something went wrong.',
                'redirect' => route('rm.category.index'),
            ]);
        }
    }

    public function edit($id)
    {
        $edit = rm_category::findOrFail($id);
        return view('pages.accessory.category.edit', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data = rm_category::findOrFail($id);
        $data->name = $request->name;
        $data->description = $request->description;
        $result = $data->update();
        if ($result) {
            return response()->json([
                'message' => 'ategory updated cuccessfully.',
                'redirect' => route('rm.category.index'),
            ]);
        } else {
            return response()->json([
                'error' => 'Something went wrong.',
                'redirect' => route('rm.category.index'),
            ]);
        }
    }

    public function destroy($id)
    {
        $data = rm_category::findOrFail($id);
        if ($data) {
            $data->delete();
            return response()->json([
                'message' => 'Deleteed successfully.',
                'redirect' => route('rm.category.index'),
            ]);
        }else{
            return response()->json([
                'error' => 'Something went wrong.',
                'redirect' => route('rm.category.index'),
            ]);
        }

    }
}
