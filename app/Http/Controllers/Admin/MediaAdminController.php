<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaAdminController extends Controller
{
    public function index()
    {
        $media = Media::latest()->get();
        return view('admin.media.index', compact('media'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'short_description' => 'nullable',
        'url' => 'nullable',
        'author' => 'nullable',
        'published_date' => 'nullable|date',
        'image' => 'nullable|image'
    ]);

    if ($request->hasFile('image')) {
        $filename = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('reckon_product/images/media'), $filename);
        $data['image'] = $filename;
    }

    Media::create($data);

    return redirect()->route('admin.media.index')->with('success', 'Media added successfully');
}

    public function edit($id)
    {
        $media = Media::findOrFail($id);
        return view('admin.media.edit', compact('media'));
    }

   public function update(Request $request, $id)
{
    $media = Media::findOrFail($id);

    $data = $request->validate([
        'title' => 'required',
        'short_description' => 'nullable',
        'url' => 'nullable',
        'author' => 'nullable',
        'published_date' => 'nullable|date',
        'image' => 'nullable|image'
    ]);

    if ($request->hasFile('image')) {
        $filename = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('reckon_product/images/media'), $filename);
        $data['image'] = $filename;
    }

    $media->update($data);

    return redirect()->route('admin.media.index')->with('success', 'Media updated successfully');
}


    public function destroy($id)
    {
        Media::findOrFail($id)->delete();
        return back()->with('success', 'Media deleted successfully');
    }

    public function toggleStatus($id)
    {
        $media = Media::findOrFail($id);
        $media->status = !$media->status;
        $media->save();

        return back()->with('success', 'Status updated');
    }
}

