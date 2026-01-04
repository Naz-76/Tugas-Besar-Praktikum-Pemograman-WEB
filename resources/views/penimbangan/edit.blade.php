@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0">✏️ Edit Data Penimbangan</h5>
        </div>
        <div class="card-body">
            <form action="/penimbangan/{{ $penimbangan->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Pilih Balita</label>
                    <select name="balita_id" class="form-control" required>
                        @foreach($balitas as $b)
                            <option value="{{ $b->id }}" {{ $b->id == $penimbangan->balita_id ? 'selected' : '' }}>
                                {{ $b->nama_balita }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="berat_badan" class="form-control" value="{{ $penimbangan->berat_badan }}" min="1" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_badan" class="form-control" value="{{ $penimbangan->tinggi_badan }}" min="1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Timbang</label>
                    <input type="date" name="tgl_timbang" class="form-control" value="{{ $penimbangan->tgl_timbang }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ $penimbangan->keterangan }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="/penimbangan" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection