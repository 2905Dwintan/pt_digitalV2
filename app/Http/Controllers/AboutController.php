<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::first();
        return view('about.index', compact('about'));
    }

    public function create()
    {
        return view('about.create');
    }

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

    public function edit(About $about)
    {
        return view('about.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        $request->validate([
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            if ($about->photo && Storage::disk('public')->exists($about->photo)) {
                Storage::disk('public')->delete($about->photo);
            }

            $path = $request->file('photo')->store('about_images', 'public');
            $data['photo'] = $path;
        }

        $about->update($data);

        return redirect()->route('about.index')->with('success', 'About Us berhasil diperbarui!');
    }

            public function destroy($id)
{
              $about = About::findOrFail($id);
            if ($about->photo && Storage::disk('public')->exists($about->photo)) {
             Storage::disk('public')->delete($about->photo);
    }
                  $about->delete();
                  return redirect()->route('about.edit')
                 ->with('success', 'About Us berhasil dihapus!');
}

}
