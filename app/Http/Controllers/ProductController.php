<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Type;
use App\Models\Color;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $keyword2 = $request->input('keyword2');
        $keyword3 = $request->input('keyword3');

        $products = Product::query();

        if ($keyword) {
            $products = $products->where(column: 'nama', operator: 'like', value: "%{$keyword}%");
        } 
        if ($keyword2) {
            $products = $products->where('harga', 'like', "%{$keyword2}%");
        }
        if ($keyword3) {
            $products = $products->where('deskripsi', 'like', "%{$keyword3}%");
        }


        // $products = Product::where('nama', 'like', "%{$keyword}%")->orderBy('nama');

        $products = $products->paginate(2);

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = Type::all();
        $colors = Color::all();
        return view('products.create', compact('types', 'colors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:35',
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string',
            'type_id' => 'required|string',
            'color_id' => 'required|string|max:20'
        ], [
            'nama.required' => 'Nama product wajib diisi.',
            'nama.string' => 'Nama product harus string',
            'nama.max' => 'Nama product tidak boleh lebih dari 35 karakter',
            'harga.required' => 'harga product harus diisi.',
            'harga.numeic' => 'Jenis harus berupa angka.',
            'deskripsi.required' => 'Deskripsi product wajib diisi.',
            'deskripsi.string' => 'Deskripsi product harus string',
            'type.required' => 'Type product wajib diisi.',
            'type.string' => 'Type product harus string',
            'color.required' => 'Color product wajib diisi.',
            'color.string' => 'Color product harus string',
            'color.max' => 'Color tidak boleh lebih dari 20 karakter',
        ]);

        Product::create($validatedData);
        return redirect('/products')->with('success', 'Product berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $types = Type::all();
        $colors = Color::all();
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product', 'types', 'colors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:35',
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string',
            'type_id' => 'required|string',
            'color_id' => 'required|string|max:20'
        ], [
            'nama.required' => 'Nama product wajib diisi.',
            'nama.string' => 'Nama product harus string',
            'nama.max' => 'Nama product tidak boleh lebih dari 35 karakter',
            'harga.required' => 'harga product harus diisi.',
            'harga.numeic' => 'Jenis harus berupa angka.',
            'deskripsi.required' => 'Deskripsi product wajib diisi.',
            'deskripsi.string' => 'Deskripsi product harus string',
            'type.required' => 'Type product wajib diisi.',
            'type.string' => 'Type product harus string',
            'color.required' => 'Color product wajib diisi.',
            'color.string' => 'Color product harus string',
            'color.max' => 'Color tidak boleh lebih dari 20 karakter',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validatedData);
        return redirect('/products')->with('success', 'Product berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/products')->with('success', 'Product berhasil dihapus!');
    }
}
