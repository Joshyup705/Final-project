@extends('layouts.app')

@section('content')
    <h2>Daftar tipe</h2>
    <form action="{{ route('types.index') }}" method="GET">
    <input type="text" name="keyword" placeholder="Cari NAMA Type..." value="{{ request('keyword') }}" >
    <input type="text" name="keyword2" placeholder="Cari TIPE Type..." value="{{ request('keyword2') }}">
    <input type="text" name="keyword3" placeholder="Cari UKURAN Type..." value="{{ request('keyword3') }}">
    <button type="submit">Cari</button>
</form>
</form>
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Ukuran</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($types as $type)
                <tr>
                    <td>{{ $type->nama }}</td>
                    <td>{{ $type->tipe }}</td>
                    <td>{{ $type->ukuran }}</td>
                    <td>
                        <a href="{{ route('types.show', $type->id) }}" class="btn btn-info">Detail</a>
                        @if(Auth::check())
                        <a href="{{ route('types.edit', $type->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('types.destroy', $type->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tipe ini?')">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $types->appends(request()->input())->links() }}
    @if(Auth::check())
    <a href="{{ route('types.create') }}" class="btn btn-success">Tambah tipe Baru</a>
    @endif
@endsection