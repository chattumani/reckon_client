<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManagementTeam;

class ManagementAdminController extends Controller
{
    public function index()
    {
        $teams = ManagementTeam::all();
        return view('admin.management.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.management.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'designation' => 'required|string|max:100',
        'linkedin_url' => 'nullable|url|max:255',
        'instagram_url' => 'nullable|url|max:255',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    $data = $request->only(['name', 'designation', 'linkedin_url', 'instagram_url']);

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $fileName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('reckon_product/images/management'), $fileName);
        $data['image'] = $fileName;
    }

    \App\Models\ManagementTeam::create($data);

    return redirect()->route('admin.management.index')->with('success', 'Team member added successfully!');
}

public function edit($id)
{
    $team = ManagementTeam::findOrFail($id);
    return view('admin.management.edit', compact('team'));
}


public function update(Request $request, $id)
{
    $member = ManagementTeam::findOrFail($id);

    $data = $request->only(['name', 'designation', 'linkedin_url', 'instagram_url', 'status']);

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $fileName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('reckon_product/images/management'), $fileName);
        $data['image'] = $fileName;
    }

    $member->update($data);

    return redirect()->route('admin.management.index')->with('success', 'Updated successfully!');
}

public function destroy($id)
{
    ManagementTeam::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Member deleted successfully!');
}


}
