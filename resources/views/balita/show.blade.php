@extends('layouts.app')

@section('title', 'Riwayat Perkembangan Balita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            📊 Riwayat Perkembangan Balita
        </h4>
        <small class="text-muted">
            {{ $balita->nama_balita }}
        </small>
    </div>

    <a href="/balita" class="btn btn-outline-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="row g-4">

    {{-- INFO BALITA --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">

                @if($balita->foto_anak)
                    <img
                        src="{{ asset('uploads/balita/'.$balita->foto_anak) }}"
                        class="rounded-circle mb-3"
                        width="130"
                        height="130"
                        style="object-fit: cover;"
                    >
                @else
                    <div class="mb-3 text-muted">
                        Tidak ada foto
                    </div>
                @endif

                <h5 class="fw-bold mb-1">
                    {{ $balita->nama_balita }}
                </h5>

                <span class="badge bg-info mb-3">
                    {{ $balita->usia }}
                </span>

                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item">
                        <strong>NIK</strong><br>
                        {{ $balita->nik_balita }}
                    </li>
                    <li class="list-group-item">
                        <strong>Nama Ibu</strong><br>
                        {{ $balita->ibu->name }}
                    </li>
                </ul>

            </div>
        </div>
    </div>

    {{-- RIWAYAT PENIMBANGAN --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">
                📈 Riwayat Penimbangan (Antropometri)
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Berat (kg)</th>
                                <th class="text-center">Tinggi (cm)</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balita->penimbangan as $timbang)
                                <tr>
                                    <td>
                                        {{ $timbang->tgl_timbang }}
                                    </td>
                                    <td class="text-center fw-semibold">
                                        {{ $timbang->berat_badan }}
                                    </td>
                                    <td class="text-center fw-semibold">
                                        {{ $timbang->tinggi_badan }}
                                    </td>
                                    <td>
                                        {{ $timbang->keterangan ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="text-center text-muted py-4">
                                        Belum ada data penimbangan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
