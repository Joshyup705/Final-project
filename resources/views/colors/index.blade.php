@extends('layouts.app')

@section('content')
<h2>Daftar Color</h2>
<form action="{{ route('colors.index') }}" method="GET">
    <input type="text" name="keyword" placeholder="Cari NAMA color..." value="{{ request('keyword') }}" >
    <input type="text" name="keyword2" placeholder="Cari WARNA color..." value="{{ request('keyword2') }}">
    <button type="submit">Cari</button>
</form>
</form>
<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Warna</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($colors as $color)
        <tr>
            <td>{{ $color->nama }}</td>
            <td>{{ $color->warna }}</td>
            <td>
                <a href="{{ route('colors.show', $color->id) }}" class="btn btn-info">Detail</a>
                @if(Auth::check())
                <a href="{{ route('colors.edit', $color->id) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('colors.destroy', $color->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus color ini?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $colors->appends(request()->input())->links() }}
@if(Auth::check())
<a href="{{ route('colors.create') }}" class="btn btn-success">Tambah color Baru</a>
@endif
@endsection