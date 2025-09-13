@extends('layouts.app')

@section('content')
    <h2>Detail Color</h2>
    <div>
        <strong>Nama color:</strong> {{ $color->nama }}<br>
        <strong>warna:</strong> {{ $color->warna }}<br>
       
    </div>
    <br>
    <a href="{{ route('colors.index') }}" class="btn btn-primary">Kembali ke Daftar color</a>
@endsection