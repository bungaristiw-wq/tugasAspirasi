@extends('layouts.app')

@section('content')
<h4>Detail Aspirasi</h4>

<form action="{{ route('admin.update',$a->id) }}" method="POST">
@csrf

<p><b>Kategori:</b> {{ $a->kategori }}</p>
<p><b>Isi:</b> {{ $a->isi }}</p>

@if($a->foto)
<img src="{{ asset('storage/'.$a->foto) }}" width="200">
@endif

<div class="mb-2">
    <label>Status</label>
    <select name="status" class="form-control">
        <option>{{ $a->status }}</option>
        <option>Diajukan</option>
        <option>Diproses</option>
        <option>Selesai</option>
    </select>
</div>

<div class="mb-2">
    <label>Umpan Balik</label>
    <textarea name="umpan_balik" class="form-control">{{ $a->umpan_balik }}</textarea>
</div>

<button class="btn btn-success">Update</button>
<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>

</form>
@endsection
