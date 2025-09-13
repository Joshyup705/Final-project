@extends('layouts.app')

@section('content')
<h2>Create Produk</h2>
<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="nama">Nama Produk: </label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
        @error('nama')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="harga">Harga: </label>
        <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" required>
        @error('harga')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="deskripsi">Deskripsi: </label>
        <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="type_id">Tipe: </label>
        <select name="type_id" id="type_id" class="form-control @error('type_id') is-invalid @enderror">
            @foreach($types as $type)
                <option value="{{ $type->id }}">{{ $type->nama }}</option>
            @endforeach
        </select>
        @error('type_id')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <div class="form-group">
        <label for="color_id">color: </label>
        <select name="color_id" id="color_id" class="form-control @error('color_id') is-invalid @enderror">
            @foreach ($colors as $color )
            <option value="{{  $color-> id }}">{{  $color->nama }}</option>            
            @endforeach
        </select>
        @error('color_id')
        <div class="invalid-feedback">
            <small>{{ $message }}</small>
        </div>
        @enderror
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection