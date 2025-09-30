<?php

namespace App\Http\Controllers;

use App\Models\SocialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SocialMediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socialMedias = SocialMedia::latest()->get();
        return view('social-media.index', compact('socialMedias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('social-media.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_account' => 'required|string|max:255',
            'link' => 'required|url',
            'platform' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'required|boolean',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('social_media_images', 'public');
            $data['photo'] = $path;
        }

        SocialMedia::create($data);

        return redirect()->route('social-media.index')->with('success', 'Social media berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // dd($socialMedia);
        $socialMedia = SocialMedia::find($id);
        return view('social-media.edit', compact('socialMedia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SocialMedia $socialMedia)
    {
        $request->validate([
            'name_account' => 'required|string|max:255',
            'link' => 'required|url',
            'platform' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'required|boolean',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($socialMedia->photo && Storage::disk('public')->exists($socialMedia->photo)) {
                Storage::disk('public')->delete($socialMedia->photo);
            }

            $path = $request->file('photo')->store('social_media_images', 'public');
            $data['photo'] = $path;
        }

        $socialMedia->update($data);

        return redirect()->route('social-media.index')->with('success', 'Social media berhasil diperbarui!');
    }

    public function toggleStatus(SocialMedia $socialMedia)
    {
        $socialMedia->update(['active' => !$socialMedia->active]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialMedia $socialMedia)
    {
        // Hapus foto jika ada
        if ($socialMedia->photo && Storage::disk('public')->exists($socialMedia->photo)) {
            Storage::disk('public')->delete($socialMedia->photo);
        }

        $socialMedia->delete();

        return redirect()->route('social-media.index')->with('success', 'Social media berhasil dihapus!');
    }
}
