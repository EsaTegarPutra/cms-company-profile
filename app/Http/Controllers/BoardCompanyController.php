<?php

namespace App\Http\Controllers;

use App\Models\BoardCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BoardCompanyController extends Controller
{
    public function listBoard()
    {
        $boards = BoardCompany::orderBy('created_at', 'desc')->get();

        return view('admin.data.pengurus', compact('boards'));
    }

    public function storeBoard(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('board', 'public');
        }

        $validated['created_by'] = Auth::id();

        BoardCompany::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Pengurus berhasil ditambahkan');
    }

    public function updateBoard(Request $request, $id)
    {
        $board = BoardCompany::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($board->photo) {
                Storage::disk('public')->delete($board->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('board', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $board->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Pengurus berhasil diperbarui');
    }

    public function destroyBoard($id)
    {
        $board = BoardCompany::findOrFail($id);

        if ($board->photo) {
            Storage::disk('public')->delete($board->photo);
        }

        $board->delete();

        return redirect()
            ->back()
            ->with('success', 'Pengurus berhasil dihapus');
    }
}
