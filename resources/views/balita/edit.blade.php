@extends('layouts.app')

@section('title', 'Edit Data Balita')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">✏️ Edit Data Balita</h4>
    <small class="text-muted">
        Perbarui data balita yang sudah terdaftar
    </small>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="/balita/{{ $balita->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Balita</label>
                    <input
                        type="text"
                        name="nama_balita"
                        class="form-control"
                        value="{{ $balita->nama_balita }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Ibu</label>
                    <select name="ibu_id" class="form-select" required>
                        @foreach ($data_ibu as $ibu)
                            <option value="{{ $ibu->id }}"
                                {{ $ibu->id == $balita->ibu_id ? 'selected' : '' }}>
                                {{ $ibu->nama_ibu }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tempat Lahir</label>
                    <input
                        type="text"
                        name="tempat_lahir"
                        class="form-control"
                        value="{{ $balita->tempat_lahir }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input
                        type="date"
                        name="tgl_lahir"
                        class="form-control"
                        value="{{ $balita->tgl_lahir }}"
                        required
                    >
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" {{ $balita->jenis_kelamin == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="P" {{ $balita->jenis_kelamin == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Foto Anak</label>

                    @if ($balita->foto_anak)
                        <div class="mb-2">
                            <img
                                src="{{ asset('uploads/balita/' . $balita->foto_anak) }}"
                                class="img-thumbnail"
                                width="120"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        name="foto_anak"
                        class="form-control"
                        accept="image/*"
                    >
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah foto
                    </small>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="/balita" class="btn btn-outline-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    🔄 Update Data
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
