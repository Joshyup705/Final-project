@extends('layouts.app')

@section('content')
<h2>Detail Produk</h2>
<div>
    <strong>Nama:</strong> {{ $product->nama }}<br>
    <strong>Harga:</strong> {{ $product->harga }}<br>
    <strong>Deskrips:</strong> {{ $product->deskripsi }}<br>
    <strong>Tipe:</strong> {{ $product->type->nama }}<br>
    <strong>Color:</strong> {{ $product->color->nama }}<br>

</div>
<br>
<a href="{{ route('products.index') }}" class="btn btn-primary">Kembali ke Daftar Produk</a>
@endsection