@extends('layouts.app')

@section('title', 'Tambah Data Penimbangan')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">➕ Tambah Data Penimbangan & Antropometri</h5>
            </div>

            <div class="card-body">
                <form action="/penimbangan" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Balita</label>
                        <select name="balita_id" class="form-select" required>
                            <option value="">-- Pilih Balita --</option>
                            @foreach ($data_balita as $balita)
                                <option value="{{ $balita->id }}">
                                    {{ $balita->nama_balita }} (Ibu: {{ $balita->ibu->name ?? 'Tidak Ada Data' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Timbang</label>
                        <input
                            type="date"
                            name="tgl_timbang"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Berat Badan (kg)</label>
                            <input
                                type="number"
                                step="0.01"
                                name="berat_badan"
                                class="form-control"
                                placeholder="Contoh: 10.5"
                                min="0"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tinggi Badan (cm)</label>
                            <input
                                type="number"
                                step="0.01"
                                name="tinggi_badan"
                                class="form-control"
                                placeholder="Contoh: 75.2"
                                min="0"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan / Catatan</label>
                        <textarea
                            name="keterangan"
                            class="form-control"
                            rows="3"
                            placeholder="Isi catatan jika ada..."
                        ></textarea>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="/penimbangan" class="btn btn-outline-secondary me-2">
                            ❌ Batal
                        </a>
                        <button type="submit" class="btn btn-info text-white">
                            💾 Simpan Timbangan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
