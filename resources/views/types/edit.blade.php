@extends('layouts.app')

@section('content')
<h2>Edit Produk</h2>
<form action="{{ route('types.update', $type->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="nama">Nama Type: </label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') ?? $type->nama  }}" required>
        @error('nama')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="tipe">Tipe: </label>
        <input type="text" class="form-control @error('tipe') is-invalid @enderror" id="tipe" name="tipe" value="{{ old('nama') ?? $type->tipe }}" required>
        @error('tipe')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="ukuran">Ukuran: </label>
        <input type="text" class="form-control @error('ukuran') is-invalid @enderror" id="ukuran" name="ukuran" value="{{ old('nama') ?? $type->ukuran }}" required>
        @error('ukuran')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection