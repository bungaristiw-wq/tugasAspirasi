@extends('layouts.app')

@section('content')
<h4>Histori Aspirasi</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Kategori</th>
    <th>Isi</th>
    <th>Status</th>
    <th>Umpan Balik</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->created_at }}</td>
    <td>{{ $d->kategori }}</td>
    <td>{{ $d->isi }}</td>
    <td>{{ $d->status }}</td>
    <td>{{ $d->umpan_balik }}</td>
</tr>
@endforeach
</table>
@endsection
