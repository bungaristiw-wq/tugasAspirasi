@extends('layouts.app')

@section('content')

<div class="container mt-3">

    <div class="card shadow-sm border-0" style="background:#fffaf3;">
        <div class="card-body">

            <h4 class="mb-3" style="color:#7a5c3a;">
                {{ isset($a) ? 'Edit Aspirasi' : 'Form Aspirasi' }}
            </h4>

            <form
                action="{{ isset($a) ? route('siswa.update', $a->id) : route('siswa.simpan') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                @if(isset($a))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="fw-semibold" style="color:#5a3f26;">Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="Fasilitas" {{ isset($a) && $a->kategori == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="Kebersihan" {{ isset($a) && $a->kategori == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                        <option value="Keamanan" {{ isset($a) && $a->kategori == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="fw-semibold" style="color:#5a3f26;">Isi Aspirasi</label>
                    <textarea name="isi"
                              class="form-control"
                              rows="4"
                              required>{{ isset($a) ? $a->isi : '' }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn"
                            style="background:#b89b7a;color:white;">
                        {{ isset($a) ? 'Update' : 'Kirim' }}
                    </button>

                    <a href="{{ route('siswa.histori') }}"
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
