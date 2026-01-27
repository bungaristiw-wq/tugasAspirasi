@extends('layouts.app')

@section('content')
<h4>Dashboard Admin</h4>

<table class="table table-bordered">
<tr>
    <th>Siswa</th>
    <th>Kategori</th>
    <th>Isi</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->user->username ?? '-' }}</td>
    <td>{{ $d->kategori }}</td>
    <td>{{ $d->isi }}</td>
    <td>{{ $d->status }}</td>
    <td>
        <a href="{{ route('admin.detail',$d->id) }}" class="btn btn-sm btn-primary">
            Detail
        </a>
    </td>
</tr>
@endforeach
</table>
@endsection
