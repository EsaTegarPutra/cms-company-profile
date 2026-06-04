<?php

namespace App\Http\Controllers;

use App\Models\BaganLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BaganLandingController extends Controller
{
    public function storeBagan(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('bagans', 'public');

        BaganLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil ditambahkan');
    }

    public function updateBagan(Request $request, $id)
    {
        $bagan = BaganLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($bagan->picture);
            $bagan->picture = $request->file('picture')->store('galleries', 'public');
        }

        $bagan->title = $request->title;
        $bagan->updated_by = Auth::id();
        $bagan->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil diperbarui');
    }

    public function destroyBagan($id)
    {
        $bagan = BaganLanding::findOrFail($id);

        Storage::disk('public')->delete($bagan->picture);
        $bagan->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil dihapus');
    }
}
