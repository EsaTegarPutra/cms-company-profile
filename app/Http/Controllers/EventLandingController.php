<?php

namespace App\Http\Controllers;

use App\Models\EventLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventLandingController extends Controller
{
    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('poster')->store('events', 'public');

        EventLanding::create([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
            'poster' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil ditambahkan');
    }

    public function updateEvent(Request $request, $id)
    {
        $event = EventLanding::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            Storage::disk('public')->delete($event->poster);
            $event->poster = $request->file('poster')->store('events', 'public');
        }

        $event->title = $request->title;
        $event->date = $request->date;
        $event->description = $request->description;
        $event->updated_by = Auth::id();
        $event->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil diperbarui');
    }

    public function destroyEvent($id)
    {
        $event = EventLanding::findOrFail($id);

        Storage::disk('public')->delete($event->poster);
        $event->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil dihapus');
    }
}
