<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about = About::first();
        return view('about.index', compact('about'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('about_images', 'public');
            $data['photo'] = $path;
        }

        About::create($data);

        return redirect()->route('about.index')->with('success', 'About Us berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $About)
    {
        return view('about.edit', compact('About'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $About)
    {
        $request->validate([
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($About->photo && Storage::disk('public')->exists($About->photo)) {
                Storage::disk('public')->delete($About->photo);
            }

            $path = $request->file('photo')->store('about_images', 'public');
            $data['photo'] = $path;
        }

        $About->update($data);

        return redirect()->route('about.index')->with('success', 'About Us berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $About)
    {
        // Hapus foto jika ada
        if ($About->photo && Storage::disk('public')->exists($About->photo)) {
            Storage::disk('public')->delete($About->photo);
        }

        $About->delete();

        return redirect()->route('about.index')->with('success', 'About Us berhasil dihapus!');
    }
}
