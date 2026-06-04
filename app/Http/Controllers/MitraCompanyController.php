<?php

namespace App\Http\Controllers;

use App\Models\MitraCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MitraCompanyController extends Controller
{
    public function listMitra()
    {
        $mitras = MitraCompany::orderBy('created_at', 'desc')->get();

        return view('admin.data.mitra_company', compact('mitras'));
    }

    public function storeMitra(Request $request)
    {
        $validated = $request->validate([
            'mitra_name' => 'required|string|max:255',
            'mitra_description' => 'required|string',
            'mitra_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('mitra_logo')) {
            $validated['mitra_logo'] = $request->file('mitra_logo')
                ->store('mitra_logos', 'public');
        }

        $validated['created_by'] = Auth::id();

        MitraCompany::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Mitra berhasil ditambahkan');
    }

    public function updateMitra(Request $request, $id)
    {
        $mitra = MitraCompany::findOrFail($id);

        $validated = $request->validate([
            'mitra_name' => 'required|string|max:255',
            'mitra_description' => 'required|string',
            'mitra_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('mitra_logo')) {
            if ($mitra->mitra_logo) {
                Storage::disk('public')->delete($mitra->mitra_logo);
            }

            $validated['mitra_logo'] = $request->file('mitra_logo')
                ->store('mitra_logos', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $mitra->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Mitra berhasil diperbarui');
    }

    public function destroyMitra($id)
    {
        $mitra = MitraCompany::findOrFail($id);

        if ($mitra->mitra_logo) {
            Storage::disk('public')->delete($mitra->mitra_logo);
        }

        $mitra->delete();

        return redirect()
            ->back()
            ->with('success', 'Mitra berhasil dihapus');
    }
}
