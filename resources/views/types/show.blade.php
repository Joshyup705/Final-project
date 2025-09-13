@extends('layouts.app')

@section('content')
<h2>Detail Tipe</h2>
<div>
    <strong>Nama Tipe:</strong> {{ $type->nama }}<br>
    <strong>Tipe:</strong> {{ $type->tipe }}<br>
    <strong>Nomor ukuran:</strong> {{ $type->ukuran }}<br>


</div>
<br>
<a href="{{ route('types.index') }}" class="btn btn-primary">Kembali ke Daftar Tipe</a>
@endsection