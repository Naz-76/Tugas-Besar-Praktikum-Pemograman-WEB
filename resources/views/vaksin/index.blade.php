@extends('layouts.app')

@section('title', 'Data Stok Vaksin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">💉 Data Stok Vaksin</h4>
        <small class="text-muted">Sistem Informasi Posyandu</small>
    </div>

    <a href="/vaksin/add" class="btn btn-primary shadow-sm">
        ➕ Tambah Jenis Vaksin
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Vaksin</th>
                    <th class="text-center">Stok (Dosis)</th>
                    <th width="180" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vaksins as $data)
                    <tr>
                        <td class="fw-semibold">{{ $data->nama_vaksin }}</td>
                        <td class="text-center">
                            <span class="badge bg-success fs-6">
                                {{ $data->stok }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="/vaksin/{{ $data->id }}/edit" class="btn btn-warning btn-sm">
                                ✏️ Edit
                            </a>

                            <form action="/vaksin/{{ $data->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data vaksin ini?')"
                                >
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            📭 Data vaksin belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
