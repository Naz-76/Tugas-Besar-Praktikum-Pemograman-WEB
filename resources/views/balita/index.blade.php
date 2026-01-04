@extends('layouts.app')

@section('title', 'Daftar Balita Posyandu')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">👶 Daftar Balita Posyandu</h4>
        <small class="text-muted">
            Data balita yang terdaftar di posyandu
        </small>
    </div>

    <a href="/balita/add" class="btn btn-primary">
        + Tambah Balita
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama Balita</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Usia</th>
                        <th>Nama Ibu</th>
                        <th>Jenis Kelamin</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($balitas as $data)
                        <tr>
                            <td>
                                @if ($data->foto_anak)
                                    <img
                                        src="{{ asset('uploads/balita/' . $data->foto_anak) }}"
                                        class="rounded"
                                        width="60"
                                        height="60"
                                        style="object-fit: cover;"
                                    >
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $data->nama_balita }}
                            </td>

                            <td>{{ $data->tempat_lahir }}</td>

                            <td>{{ $data->tgl_lahir }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $data->usia }}
                                </span>
                            </td>

                            <td>{{ $data->ibu->name ?? 'Belum Terhubung' }}</td>

                            <td>
                                <span class="badge {{ $data->jenis_kelamin == 'L' ? 'bg-primary' : 'bg-danger' }}">
                                    {{ $data->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="/balita/{{ $data->id }}" class="btn btn-info text-white">
                                        Detail
                                    </a>

                                    <a href="/balita/{{ $data->id }}/edit" class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form action="/balita/{{ $data->id }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Data balita belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
