<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimelineEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TimelineAdminController extends Controller
{
    public function index()
    {
        $events = TimelineEvent::orderBy('sort_order')->paginate(20);

        return view('admin.timeline.index', compact('events'));
    }

    public function create()
    {
        return view('admin.timeline.form', ['event' => new TimelineEvent]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('timeline', 'public');
        }

        TimelineEvent::create($validated);

        return redirect()->route('admin.timeline.index')->with('success', 'Event created.');
    }

    public function edit(TimelineEvent $timeline)
    {
        return view('admin.timeline.form', ['event' => $timeline]);
    }

    public function update(Request $request, TimelineEvent $timeline)
    {
        $validated = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            if ($timeline->image) {
                Storage::disk('public')->delete($timeline->image);
            }
            $validated['image'] = $request->file('image')->store('timeline', 'public');
        }

        $timeline->update($validated);

        return redirect()->route('admin.timeline.index')->with('success', 'Event updated.');
    }

    public function destroy(TimelineEvent $timeline)
    {
        $timeline->delete();

        return redirect()->route('admin.timeline.index')->with('success', 'Event deleted.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title_en' => 'required|string|max:255',
            'title_dv' => 'nullable|string|max:255',
            'description_en' => 'required|string',
            'description_dv' => 'nullable|string',
            'year' => 'required|string|max:10',
            'image' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->input('sort_order', 0),
        ];
    }
}
