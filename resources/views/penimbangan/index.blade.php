@extends('layouts.app')

@section('title', 'Data Penimbangan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">⚖️ Data Penimbangan Balita</h4>
        <small class="text-muted">Riwayat hasil penimbangan</small>
    </div>

    <a href="/penimbangan/add" class="btn btn-primary shadow-sm">
        ➕ Tambah Timbangan
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Nama Balita</th>
                    <th>Tanggal Timbang</th>
                    <th class="text-center">Berat (kg)</th>
                    <th class="text-center">Tinggi (cm)</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penimbangans as $data)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">
                            {{ $data->balita->nama_balita }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($data->tgl_timbang)->translatedFormat('d F Y') }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info">
                                {{ $data->berat_badan }} kg
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success">
                                {{ $data->tinggi_badan }} cm
                            </span>
                        </td>
                        <td>
                            {{ $data->keterangan ?? '-' }}
                        </td>
                        <td class="text-center">
                            <a href="/penimbangan/{{ $data->id }}/edit" class="btn btn-warning">Edit</a>

                            <form action="{{ route('penimbangan.delete', $data->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="d-inline btn btn-danger "
                                        onclick="return confirm('Hapus riwayat Penimbangan ini?')"
                                    >
                                        🗑️
                                    </button>
                            </form>
                        </td>
                        
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            📭 Data penimbangan belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
