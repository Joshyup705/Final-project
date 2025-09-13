@extends('layouts.app')

@section('content')
<h2>Daftar Produk</h2>
<form action="{{ route('products.index') }}" method="GET">
    <input type="text" name="keyword" placeholder="Cari NAMA Product..." value="{{ request('keyword') }}" >
    <input type="text" name="keyword2" placeholder="Cari HARGA Product.." value="{{ request('keyword2') }}">
    <input type="text" name="keyword3" placeholder="Cari DESKRIPSI Product..." value="{{ request('keyword3') }}">
    <button type="submit">Cari</button>
</form>
</form>
<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Detail</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
        <tr>
            <td>{{ $product->nama }}</td>
            <td>{{ $product->harga }}</td>
            <td>{{ $product->deskripsi }}</td>
            <td>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">Detail</a>
                @if(Auth::check())
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $products->appends(request()->input())->links() }}
@if(Auth::check())
<a href="{{ route('products.create') }}" class="btn btn-success">Tambah Produk Baru</a>
@endif
@endsection