<?php

namespace App\Http\Controllers;

use App\Models\GalleryLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryLandingController extends Controller
{
    public function storeGallery(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('galleries', 'public');

        GalleryLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil ditambahkan');
    }

    public function updateGallery(Request $request, $id)
    {
        $gallery = GalleryLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($gallery->picture);
            $gallery->picture = $request->file('picture')->store('galleries', 'public');
        }

        $gallery->title = $request->title;
        $gallery->updated_by = Auth::id();
        $gallery->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil diperbarui');
    }

    public function destroyGallery($id)
    {
        $gallery = GalleryLanding::findOrFail($id);

        Storage::disk('public')->delete($gallery->picture);
        $gallery->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil dihapus');
    }
}
