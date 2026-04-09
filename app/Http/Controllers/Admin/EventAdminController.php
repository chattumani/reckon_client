<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventAdminController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'event_date' => 'required|date',
            'description' => 'nullable',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'description', 'event_date']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('reckon_product/images/events'), $name);
            $data['image'] = $name;
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event added successfully!');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'event_date' => 'required|date',
            'description' => 'nullable',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'description', 'event_date', 'status']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('reckon_product/images/events'), $name);
            $data['image'] = $name;
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully!');
    }

    public function destroy($id)
    {
        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $event = Event::findOrFail($id);
        $event->status = !$event->status;
        $event->save();

        return back()->with('success', 'Event status updated!');
    }
}
