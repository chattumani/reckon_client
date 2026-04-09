<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogAdminController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'short_description' => 'required',
            'full_text' => 'required',
            'status' => 'required'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/blogs'), $imageName);
        }

        Blog::create([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $imageName,
            'short_description' => $request->short_description,
            'full_text' => $request->full_text,
            'status' => $request->status
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog added successfully');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'short_description' => 'required',
            'full_text' => 'required',
            'status' => 'required'
        ]);

        $imageName = $blog->image;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/blogs'), $imageName);
        }

        $blog->update([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $imageName,
            'short_description' => $request->short_description,
            'full_text' => $request->full_text,
            'status' => $request->status
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog updated successfully');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog deleted successfully');
    }
	public function toggleStatus($id)
{
    $blog = Blog::findOrFail($id);

    $blog->status = $blog->status === 'Active' ? 'Inactive' : 'Active';
    $blog->save();

    return redirect()->route('admin.blog.index')->with('success', 'Blog status updated successfully.');
}

}

