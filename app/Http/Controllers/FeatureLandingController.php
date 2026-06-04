<?php

namespace App\Http\Controllers;

use App\Models\FeatureLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeatureLandingController extends Controller
{
    public function storeFeature(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
        ]);

        FeatureLanding::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'icon' => $request->icon,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'feature'])
            ->with('success', 'Feature berhasil ditambahkan');
    }


    public function updateFeature(Request $request, $id)
    {
        $feature = FeatureLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
        ]);

        $feature->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'icon' => $request->icon,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'feature'])
            ->with('success', 'Feature berhasil diperbarui');
    }


    public function destroyFeature($id)
    {
        FeatureLanding::findOrFail($id)->delete();

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'feature'])
            ->with('success', 'Feature berhasil dihapus');
    }

}
