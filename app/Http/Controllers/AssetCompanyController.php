<?php

namespace App\Http\Controllers;

use App\Models\AssetCompany;
use App\Models\CategoryAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssetCompanyController extends Controller
{
    public function listAsset()
    {
        $categories = CategoryAsset::orderBy('category_name')->get();
        $assets = AssetCompany::orderBy('created_at', 'desc')->get();

        return view('admin.data.asset_company', compact('categories', 'assets'));
    }

    public function storeAsset(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',

            'type' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:category_assets,id',
            'location' => 'nullable|string|max:255',

            'price' => 'nullable|numeric|min:0',

            'discount_type' => 'nullable|in:percentage,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'is_featured' => 'nullable',
            'is_active' => 'nullable',
        ]);

        // Checkbox handling
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        // ===== THUMBNAIL =====
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('assets/thumbnails', 'public');
        }

        // ===== MULTIPLE PHOTOS =====
        if ($request->hasFile('photos')) {
            $photos = [];

            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('assets/photos', 'public');
            }

            $validated['photos'] = $photos;
        }

        $validated['created_by'] = Auth::id();

        AssetCompany::create($validated);

        return redirect()->back()->with('success', 'Aset berhasil ditambahkan');
    }

    public function updateAsset(Request $request, $id)
    {
        $asset = AssetCompany::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',

            'type' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:category_assets,id',
            'location' => 'nullable|string|max:255',

            'price' => 'nullable|numeric|min:0',

            'discount_type' => 'nullable|in:percentage,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'is_featured' => 'nullable',
            'is_active' => 'nullable',
        ]);

        // checkbox handling
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        // ===== THUMBNAIL =====
        if ($request->hasFile('thumbnail')) {
            if ($asset->thumbnail) {
                Storage::disk('public')->delete($asset->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('assets/thumbnails', 'public');
        }

        // ===== MULTIPLE PHOTOS =====
        if ($request->hasFile('photos')) {

            // hapus foto lama
            if ($asset->photos) {
                foreach ($asset->photos as $oldPhoto) {
                    Storage::disk('public')->delete($oldPhoto);
                }
            }

            $photos = [];
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('assets/photos', 'public');
            }

            $validated['photos'] = $photos;
        }

        $validated['updated_by'] = Auth::id();

        $asset->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Aset berhasil diperbarui');
    }

    public function destroyAsset($id)
    {
        $asset = AssetCompany::findOrFail($id);

        // hapus thumbnail
        if ($asset->thumbnail) {
            Storage::disk('public')->delete($asset->thumbnail);
        }

        // hapus galeri foto
        if ($asset->photos) {
            foreach ($asset->photos as $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $asset->delete();

        return redirect()
            ->back()
            ->with('success', 'Aset berhasil dihapus');
    }
}
