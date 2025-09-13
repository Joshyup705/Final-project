@extends('layouts.app')

@section('content')
<h2>Create Color</h2>
<form action="{{ route('colors.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="nama">Nama Color: </label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
        @error('nama')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="warna">Warna: </label>
        <input type="warna" class="form-control @error('warna') is-invalid @enderror" id="warna" name="warna" value="{{ old('warna') }}" required>
        @error('nomor')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection