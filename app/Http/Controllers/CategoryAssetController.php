<?php

namespace App\Http\Controllers;

use App\Models\CategoryAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryAssetController extends Controller
{
    public function listCategory()
    {
        $categories = CategoryAsset::orderBy('created_at', 'desc')->get();

        return view('admin.data.category_aset', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate(
            [
                'category_name' => 'required|string|max:255',
                'category_description' => 'required|string',
            ],
            [
                'category_name.required' => 'Nama kategori wajib diisi',
                'category_description.required' => 'Deskripsi wajib diisi',
            ]
        );


        $validated['created_by'] = Auth::id();

        CategoryAsset::create($validated);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan'
        ]);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = CategoryAsset::findOrFail($id);

        $validated = $request->validate(
            [
                'category_name' => 'required|string|max:255',
                'category_description' => 'required|string',
            ],
            [
                'category_name.required' => 'Nama kategori wajib diisi',
                'category_description.required' => 'Deskripsi wajib diisi',
            ]
        );

        $validated['updated_by'] = Auth::id();

        $category->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diupdate'
        ]);
    }

    public function destroyCategory($id)
    {
        $category = CategoryAsset::with('assets')->findOrFail($id);

        $category->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
