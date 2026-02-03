@extends('layouts.app')

@section('content')

<div class="container mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 style="color:#7a5c3a;">Histori Aspirasi</h4>

        <a href="{{ route('siswa.form') }}"
           class="btn"
           style="background:#b89b7a;color:white;">
            + Aspirasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert" style="background:#e8dccb;color:#5a3f26;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="background:#fffaf3;">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead style="background:#e8dccb;color:#5a3f26;">
                    <tr class="text-center">
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Isi</th>
                        <th>Status</th>
                        <th>Umpan Balik</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center">
                            {{ $d->created_at->format('d-m-Y') }}
                        </td>
                        <td>{{ $d->kategori }}</td>
                        <td>{{ $d->isi }}</td>
                        <td class="text-center">
                            <span class="badge"
                                  style="background:#b89b7a;">
                                {{ $d->status }}
                            </span>
                        </td>
                        <td>{{ $d->umpan_balik ?? '-' }}</td>
                        <td class="text-center">

                            <a href="{{ route('siswa.edit', $d->id) }}"
                               class="btn btn-sm"
                               style="background:#d2b48c;color:#5a3f26;">
                                Edit
                            </a>

                            <form action="{{ route('siswa.hapus', $d->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm"
                                        style="background:#c97c5d;color:white;">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada aspirasi.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
