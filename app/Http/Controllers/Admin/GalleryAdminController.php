<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryAdminController extends Controller
{
    public function index()
    {
        $gallery = Gallery::orderBy('id', 'DESC')->get();
        return view('admin.gallery.index', compact('gallery'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
            'title' => 'nullable|string',
        ]);

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/gallery'), $filename);

        Gallery::create([
            'title' => $request->title,
            'image' => $filename,
            'status' => 1
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Image added successfully');
    }

    public function edit($id)
    {
        $data = Gallery::findOrFail($id);
        return view('admin.gallery.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Gallery::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/gallery'), $filename);

            $data->image = $filename;
        }

        $data->title = $request->title;
        $data->save();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery updated');
    }

    public function destroy($id)
    {
        Gallery::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }

    public function toggleStatus($id)
    {
        $data = Gallery::findOrFail($id);
        $data->status = !$data->status;
        $data->save();

        return back();
    }
}
