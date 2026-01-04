@extends('layouts.app')

@section('title', 'Input Data Imunisasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">💉 Input Data Imunisasi</h4>
        <small class="text-muted">
            Pencatatan imunisasi balita dan pengurangan stok vaksin
        </small>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="/imunisasi" method="POST">
            @csrf

            <div class="row">
                <!-- BALITA -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Balita</label>
                    <select name="balita_id" class="form-select" required>
                        <option value="">-- Pilih Balita --</option>
                        @foreach ($data_balita as $balita)
                            <option value="{{ $balita->id }}">
                                {{ $balita->nama_balita }} (Usia: {{ $balita->usia }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- VAKSIN -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jenis Vaksin</label>
                    <select name="vaksin_id" class="form-select" required>
                        <option value="">-- Pilih Vaksin --</option>
                        @foreach ($data_vaksin as $vaksin)
                            <option value="{{ $vaksin->id }}">
                                {{ $vaksin->nama_vaksin }} (Stok: {{ $vaksin->stok }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">
                        Hanya vaksin dengan stok tersedia yang dapat dipilih
                    </small>
                </div>
            </div>

            <div class="row">
                <!-- TANGGAL -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Tanggal Imunisasi</label>
                    <input
                        type="date"
                        name="tgl_imunisasi"
                        class="form-control"
                        value="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <!-- DOSIS -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Dosis Ke-</label>
                    <input
                        type="number"
                        name="dosis_ke"
                        class="form-control"
                        min="1"
                        max="5"
                        placeholder="Contoh: 1"
                        required
                    >
                </div>
            </div>

            <!-- KETERANGAN -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="3"
                    placeholder="Contoh: Kondisi sehat, tidak demam"
                ></textarea>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="/imunisasi" class="btn btn-outline-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-success px-4">
                    💾 Simpan & Potong Stok
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
