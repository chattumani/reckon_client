<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;

class CareerAdminController extends Controller
{
    public function index()
    {
        $careers = Career::latest()->get();
        return view('admin.career.index', compact('careers'));
    }

    public function create()
    {
        return view('admin.career.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        Career::create($request->only('title', 'location', 'description', 'status'));

        return redirect()->route('admin.career.index')->with('success', 'Career Opening Added Successfully!');
    }

    public function edit($id)
    {
        $career = Career::findOrFail($id);
        return view('admin.career.edit', compact('career'));
    }

    public function update(Request $request, $id)
    {
        $career = Career::findOrFail($id);
        $career->update($request->only('title', 'location', 'description', 'status'));

        return redirect()->route('admin.career.index')->with('success', 'Career Updated Successfully!');
    }

    public function destroy($id)
    {
        Career::findOrFail($id)->delete();
        return redirect()->route('admin.career.index')->with('success', 'Career Deleted Successfully!');
    }
}
