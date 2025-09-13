<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Color;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $keyword2 = $request->input('keyword2');
        $keyword3 = $request->input('keyword3');

        $colors = Color::query();

        if ($keyword) {
            $colors = $colors->where(column: 'nama', operator: 'like', value: "%{$keyword}%");
        } 
        
        if ($keyword2) {
            $colors = $colors->where('warna', 'like', "%{$keyword2}%");
        } 

        // $colors = Color::where('nama', 'like', "%{$keyword}%")->orderBy('nama');

        $colors = $colors->paginate(2);
        return view('colors.index', compact('colors'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('colors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'warna' => 'required|string|max:15',
        ], [
            'nama.required' => 'Nama color wajib diisi.',
            'nama.string' => 'Nama color harus string',
            'nama.max' => 'Nama color tidak boleh lebih dari 50 karakter',
            'warna.required' => 'Nama color wajib diisi.',
            'warna.string' => 'Nama color harus string',
            'warna.max' => 'Nama color tidak boleh lebih dari 15 karakter',
        ]);

        Color::create($validatedData);
        return redirect('/colors')->with('success', 'Color berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $color = Color::findOrFail($id);
        return view('colors.show', compact('color'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $color = Color::findOrFail($id);
        return view('colors.edit', compact('color'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'warna' => 'required|string|max:15',
        ], [
            'nama.required' => 'Nama color wajib diisi.',
            'nama.string' => 'Nama color harus string',
            'nama.max' => 'Nama color tidak boleh lebih dari 50 karakter',
            'warna.required' => 'Nama color wajib diisi.',
            'warna.string' => 'Nama color harus string',
            'warna.max' => 'Nama color tidak boleh lebih dari 15 karakter',
        ]);

        $color = Color::findOrFail($id);
        $color->update($validatedData);
        return redirect('/colors')->with('success', 'Color berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $color = Color::findOrFail($id);
        $color->delete();

        return redirect('/colors')->with('success', 'Color berhasil dihapus!');
    }
}
