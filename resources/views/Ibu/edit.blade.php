@extends('layouts.app')

@section('title', 'Edit Data Ibu')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">✏️ Edit Data Ibu</h4>
    <small class="text-muted">
        Perbarui informasi data ibu Posyandu
    </small>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="/ibu/{{ $ibu->id_profil }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIK Ibu</label>
                    <input
                        type="text"
                        name="nik_ibu"
                        value="{{ $ibu->nik_ibu }}"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Ibu</label>
                    <input
                        type="text"
                        name="nama_ibu"
                        value="{{ $ibu->name }}"
                        class="form-control"
                        required
                    >
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input
                        type="text"
                        name="no_hp"
                        value="{{ $ibu->no_hp }}"
                        class="form-control"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea
                        name="alamat"
                        rows="3"
                        class="form-control"
                        required
                    >{{ $ibu->alamat }}</textarea>
            </div>
            <div class="mt-4">
                <h6>Daftar Anak Terhubung:</h6>
                <ul>
                    {{-- Pastikan memanggil $ibu->anak --}}
                    @forelse($ibu->anak as $a)
                        <li>{{ $a->nama_balita }} (NIK: {{ $a->nik_balita }})</li>
                    @empty
                        <li class="text-danger">Tidak ada anak yang terhubung di sistem Admin.</li>
                    @endforelse
                </ul>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="/ibu" class="btn btn-outline-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    💾 Update Data
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
