@extends('layouts.app')

@section('title', 'Tambah Stok Vaksin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">➕ Tambah Stok Vaksin</h5>
            </div>

            <div class="card-body">
                <form action="/vaksin" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Vaksin</label>
                        <input
                            type="text"
                            name="nama_vaksin"
                            class="form-control"
                            placeholder="Contoh: Polio, BCG, Campak"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Stok (Dosis)</label>
                        <input
                            type="number"
                            name="stok"
                            class="form-control"
                            min="0"
                            placeholder="Masukkan jumlah stok tersedia"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="/vaksin" class="btn btn-outline-secondary me-2">
                            ❌ Batal
                        </a>
                        <button type="submit" class="btn btn-success">
                            💾 Simpan Vaksin
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
