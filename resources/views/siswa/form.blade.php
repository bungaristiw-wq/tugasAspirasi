@extends('layouts.app')

@section('content')
<h4>Form Aspirasi</h4>

<form action="{{ route('siswa.simpan') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-2">
    <label>Kategori</label>
    <select name="kategori" class="form-control">
        <option value="">-- Pilih --</option>
        <option>Fasilitas</option>
        <option>Kebersihan</option>
        <option>Keamanan</option>
    </select>
</div>

<div class="mb-2">
    <label>Isi Aspirasi</label>
    <textarea name="isi" class="form-control"></textarea>
</div>

<div class="mb-2">
    <label>Foto (opsional)</label>
    <input type="file" name="foto" class="form-control">
</div>

<button class="btn btn-success">Kirim</button>

<a href="{{ route('siswa.histori') }}" class="btn btn-secondary">Histori</a>
@endsection
