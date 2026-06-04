<?php

namespace App\Http\Controllers;

use App\Models\BannerLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerLandingController extends Controller
{
    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('banners', 'public');

        BannerLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil ditambahkan');
    }

    public function updateBanner(Request $request, $id)
    {
        $banner = BannerLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($banner->picture);
            $banner->picture = $request->file('picture')->store('banners', 'public');
        }

        $banner->title = $request->title;
        $banner->updated_by = Auth::id();
        $banner->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil diperbarui');
    }

    public function destroyBanner($id)
    {
        $banner = BannerLanding::findOrFail($id);

        Storage::disk('public')->delete($banner->picture);
        $banner->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil dihapus');
    }
}
