<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $histories = History::latest()->get();
        return view('history.index', compact('histories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('history.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'required|boolean',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('history_images', 'public');
            $data['photo'] = $path;
        }

        History::create($data);

        return redirect()->route('history.index')->with('success', 'History item berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(History $history)
    {
        return view('history.edit', compact('history'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, History $history)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'required|boolean',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($history->photo && Storage::disk('public')->exists($history->photo)) {
                Storage::disk('public')->delete($history->photo);
            }

            $path = $request->file('photo')->store('history_images', 'public');
            $data['photo'] = $path;
        }

        $history->update($data);

        return redirect()->route('history.index')->with('success', 'History item berhasil diperbarui!');
    }

    public function toggleStatus(History $history)
    {
        $history->update(['active' => !$history->active]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(History $history)
    {
        // Hapus foto jika ada
        if ($history->photo && Storage::disk('public')->exists($history->photo)) {
            Storage::disk('public')->delete($history->photo);
        }

        $history->delete();

        return redirect()->route('history.index')->with('success', 'History item berhasil dihapus!');
    }
}
