@extends('layouts.app')

@section('title', 'Edit Data Vaksin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">✏️ Edit Data Vaksin</h5>
            </div>

            <div class="card-body">
                <form action="/vaksin/{{ $vaksin->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Vaksin</label>
                        <input
                            type="text"
                            name="nama_vaksin"
                            class="form-control"
                            value="{{ $vaksin->nama_vaksin }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Stok (Dosis)</label>
                        <input
                            type="number"
                            name="stok"
                            class="form-control"
                            value="{{ $vaksin->stok }}"
                            min="0"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="/vaksin" class="btn btn-outline-secondary me-2">
                            ❌ Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            💾 Update Vaksin
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
