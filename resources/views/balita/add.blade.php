@extends('layouts.app')

@section('title', 'Tambah Data Balita')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">👶 Tambah Data Balita</h4>
    <small class="text-muted">
        Input data balita baru ke sistem Posyandu
    </small>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="/balita" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIK Balita</label>
                    <input
                        type="text"
                        name="nik_balita"
                        class="form-control"
                        placeholder="Masukkan NIK balita"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Balita</label>
                    <input
                        type="text"
                        name="nama_balita"
                        class="form-control"
                        placeholder="Masukkan nama balita"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <label>Pilih Ibu (Hanya Ibu yang sudah terdaftar):</label>
                <select name="user_id" class="form-control select2" required>
                    <option value="">-- Pilih Nama Ibu / NIK Ibu --</option>
                    @foreach($users_ibu as $ibu)
                        <option value="{{ $ibu->id }}">{{ $ibu->name }} (NIK: {{ $ibu->nik }})</option>
                    @endforeach
                </select>
                <small class="text-muted text-info">*Jika nama Ibu tidak ada, buat akun Ibu dulu di menu Data Ibu.</small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tempat Lahir</label>
                    <input
                        type="text"
                        name="tempat_lahir"
                        class="form-control"
                        placeholder="Contoh: Garut"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input
                        type="date"
                        name="tgl_lahir"
                        class="form-control"
                        required
                    >
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Foto Anak</label>
                    <input
                        type="file"
                        name="foto_anak"
                        class="form-control"
                        accept="image/*"
                    >
                    <small class="text-muted">
                        Opsional (jpg, png)
                    </small>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="/balita" class="btn btn-outline-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-success px-4">
                    💾 Simpan Data
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
