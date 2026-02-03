@extends('layouts.app')

@section('content')

<div class="container mt-3">

    <div class="card shadow-sm border-0" style="border-radius:16px;background:#fffaf3;">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0" style="color:#7a5c3a;">Dashboard Admin</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr style="background:#e8dccb;color:#5a3f26;">
                            <th style="width:18%">Siswa</th>
                            <th style="width:14%">Kategori</th>
                            <th>Isi</th>
                            <th style="width:12%">Status</th>
                            <th style="width:10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td>{{ $d->user->username ?? '-' }}</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background:#efe4d5;color:#5a3f26;">
                                    {{ $d->kategori }}
                                </span>
                            </td>

                            <td style="white-space:normal">
                                {{ $d->isi }}
                            </td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background:#b89b7a;color:white;">
                                    {{ $d->status }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.detail',$d->id) }}"
                                   class="btn btn-sm px-3"
                                   style="background:#a0896f;color:white;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
