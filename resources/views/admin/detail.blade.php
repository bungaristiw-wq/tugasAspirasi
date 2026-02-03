@extends('layouts.app')

@section('content')

<div class="container mt-3">

    <div class="card shadow-sm border-0" style="border-radius:16px;background:#fffaf3;">
        <div class="card-body">

            <h4 class="mb-3" style="color:#7a5c3a;">Detail Aspirasi</h4>

            <form action="{{ route('admin.update',$a->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <span class="fw-semibold" style="color:#5a3f26;">Kategori</span>
                <div class="mt-1">
                    <span class="badge px-3 py-2"
                          style="background:#efe4d5;color:#5a3f26;">
                        {{ $a->kategori }}
                    </span>
                </div>
            </div>

            <div class="mb-3">
                <span class="fw-semibold" style="color:#5a3f26;">Isi Aspirasi</span>
                <div class="mt-2 p-3 rounded"
                     style="background:#f8f4ee;color:#5a3f26;">
                    {{ $a->isi }}
                </div>
            </div>

            @if($a->foto)
            <div class="mb-3">
                <span class="fw-semibold d-block mb-2" style="color:#5a3f26;">Foto</span>
                <img src="{{ asset('storage/'.$a->foto) }}"
                     class="img-fluid rounded"
                     style="max-width:240px;border:1px solid #e8dccb;">
            </div>
            @endif

            <div class="mb-3">
                <label class="fw-semibold" style="color:#5a3f26;">Status</label>
                <select name="status" class="form-control">
                    <option value="Diajukan" {{ $a->status == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="Diproses" {{ $a->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai"  {{ $a->status == 'Selesai'  ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="fw-semibold" style="color:#5a3f26;">Umpan Balik</label>
                <textarea name="umpan_balik"
                          class="form-control"
                          rows="4">{{ $a->umpan_balik }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn"
                        style="background:#b89b7a;color:white;">
                    Update
                </button>

                <a href="{{ route('admin.dashboard') }}"
                   class="btn"
                   style="background:#e8dccb;color:#5a3f26;">
                    Kembali
                </a>
            </div>

            </form>

        </div>
    </div>

</div>

@endsection
