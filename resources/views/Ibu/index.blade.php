@extends('layouts.app')

@section('title', 'Data Ibu Posyandu')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">👩‍🍼 Data Ibu Posyandu</h4>
        <small class="text-muted">
            Daftar ibu terdaftar pada Posyandu
        </small>
    </div>

    <a href="/ibu/add" class="btn btn-primary shadow-sm">
        ➕ Tambah Ibu
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIK</th>
                    <th>Nama Ibu</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ibus as $data)
                    <tr>
                        <td>{{ $data->nik_ibu }}</td>
                        <td class="fw-semibold">{{ $data->nama_ibu }}</td>
                        <td>{{ $data->no_hp }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td class="text-center">
                            <a href="/ibu/{{ $data->id }}/edit"
                               class="btn btn-warning btn-sm me-1">
                                ✏️ Edit
                            </a>

                            <form action="/ibu/{{ $data->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data ibu ini?')"
                                    class="btn btn-danger btn-sm">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            📭 Data ibu belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
