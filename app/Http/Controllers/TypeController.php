<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Type;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $keyword2 = $request->input('keyword2');
        $keyword3 = $request->input('keyword3');

        $types = Type::query();

        if ($keyword) {
            $types = $types->where(column: 'nama', operator: 'like', value: "%{$keyword}%");
        } 
        if ($keyword2) {
            $types = $types->where('tipe', 'like', "%{$keyword2}%");
        }  
        if ($keyword3) {
            $types = $types->where('ukuran', 'like', "%{$keyword3}%");
        }


        // $types = Type::where('nama', 'like', "%{$keyword}%")->orderBy('nama');

        $types = $types->paginate(2);
        return view('types.index', compact('types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:35',
            'tipe' => 'required|string',
            'ukuran' => 'required|numeric|max:50'
        ], [
            'nama.required' => 'Nama type wajib diisi.',
            'nama.string' => 'Nama type harus string',
            'nama.max' => 'Nama type tidak boleh lebih dari 35 karakter',
            'tipe.required' => 'Tipe type harus diisi.',
            'tipe.string' => 'Type harus berupa string.',
            'ukuran.required' => 'Ukuran wajib diisi',
            'ukuran.numeric' => 'Ukuran harus berupa angka',
            'uluran.max' => 'Ukuran tidak boleh lebih dari angka 50'
        ]);

        Type::create($validatedData);
        return redirect('/types')->with('success', 'Type berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $type = Type::findOrFail($id);
        return view('types.show', compact('type'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $type = Type::findOrFail($id);
        return view('types.edit', compact('type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:35',
            'tipe' => 'required|string',
            'ukuran' => 'required|numeric|max:50'
        ], [
            'nama.required' => 'Nama type wajib diisi.',
            'nama.string' => 'Nama type harus string',
            'nama.max' => 'Nama type tidak boleh lebih dari 35 karakter',
            'tipe.required' => 'Tipe type harus diisi.',
            'tipe.string' => 'Type harus berupa string.',
            'ukuran.required' => 'Ukuran wajib diisi',
            'ukuran.numeric' => 'Ukuran harus berupa angka',
            'uluran.max' => 'Ukuran tidak boleh lebih dari 50 angka'
        ]);

        $type = Type::findOrFail($id);
        $type->update($validatedData);
        return redirect('/types')->with('success', 'Type berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $type = Type::findOrFail($id);
        $type->delete();

        return redirect('/types')->with('success', 'type berhasil dihapus!');
    }
}
