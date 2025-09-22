<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        $heroes = Hero::latest()->get();
        return view('hero.index', compact('heroes'));
    }

    public function create()
    {
        return view('hero.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'title' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('hero_images', 'public');
            $data['photo'] = $path;
        }

        Hero::create($data);

        return redirect()->route('hero.index')->with('success', 'Hero berhasil ditambahkan!');
    }

    public function show(Hero $hero)
    {
        return view('hero.show', compact('hero'));
    }

    public function edit(Hero $hero)
    {
        return view('hero.edit', compact('hero'));
    }

    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'title' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($hero->photo && Storage::disk('public')->exists($hero->photo)) {
                Storage::disk('public')->delete($hero->photo);
            }

            $path = $request->file('photo')->store('hero_images', 'public');
            $data['photo'] = $path;
        }

        $hero->update($data);

        return redirect()->route('hero.index')->with('success', 'Hero berhasil diperbarui!');
    }

    public function destroy(Hero $hero)
    {
        // Hapus foto jika ada
        if ($hero->photo && Storage::disk('public')->exists($hero->photo)) {
            Storage::disk('public')->delete($hero->photo);
        }

        $hero->delete();

        return redirect()->route('hero.index')->with('success', 'Hero berhasil dihapus!');
    }
}
