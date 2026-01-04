@extends('layouts.app')

@section('title', 'Laporan Imunisasi Balita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">💉 Laporan Imunisasi Balita</h4>
        <small class="text-muted">
            Daftar lengkap riwayat imunisasi dan status kesehatan terakhir
        </small>
    </div>

    <div>
        <a href="{{ route('imunisasi.add') }}" class="btn btn-success me-2">
            ➕ Input Imunisasi
        </a>
        <a href="{{ route('imunisasi.cetak') }}" class="btn btn-danger">
            🖨️ Cetak PDF
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-center">
                        <th width="60">No</th>
                        <th>NIK & Nama Balita</th>
                        <th>Alamat</th>
                        <th>Usia</th>
                        <th>BB / TB Terakhir</th>
                        <th>Vaksin</th>
                        <th>Tgl Imunisasi</th>
                        <th>Keterangan</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($imunisasis as $key => $data)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>

                            <td>
                                <div class="fw-semibold">{{ $data->balita->nik_balita }}</div>
                                <small class="text-muted">{{ $data->balita->nama_balita }}</small>
                            </td>

                            <td>{{ $data->balita->alamat ?? 'Garut' }}</td>

                            <td class="text-center">
                                <span class="badge bg-secondary">
                                    {{ $data->balita->usia }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($data->balita->penimbanganTerakhir)
                                    <span class="badge bg-info">
                                        {{ $data->balita->penimbanganTerakhir->berat_badan }} kg
                                    </span>
                                    /
                                    <span class="badge bg-success">
                                        {{ $data->balita->penimbanganTerakhir->tinggi_badan }} cm
                                    </span>
                                @else
                                    <em class="text-muted">Belum timbang</em>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $data->vaksin->nama_vaksin ?? 'Vaksin Terhapus/Tidak Ada' }}
                                </span>
                            </td>

                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($data->tgl_imunisasi)->translatedFormat('d F Y') }}
                            </td>

                            <td>{{ $data->keterangan ?? '-' }}</td>

                            <td class="text-center">
                                <form action="{{ route('imunisasi.delete', $data->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus riwayat imunisasi ini?')"
                                    >
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                📭 Data imunisasi belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
