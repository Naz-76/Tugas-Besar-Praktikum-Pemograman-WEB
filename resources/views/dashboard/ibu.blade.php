@extends('layouts.ibu')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Selamat Datang, Ibu {{ Auth::user()->name }}!</h4>
        <a href="{{ route('password.edit') }}" class="btn btn-warning btn-sm shadow-sm">
            🔒 Ganti Password Akun
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    {{-- Cek apakah ada data anak yang terhubung --}}
    @if(isset($semua_anak) && $semua_anak->count() > 0)
        @foreach($semua_anak as $anak)
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Profil Anak: <strong>{{ $anak->nama_balita }}</strong></h5>
            </div>
            <div class="card-body">
                <p class="text-muted">NIK: {{ $anak->nik_balita }} | Tgl Lahir: {{ $anak->tgl_lahir }}</p>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-info text-white py-2">📈 Riwayat Penimbangan</div>
                            <div class="card-body p-0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Berat</th>
                                            <th>Tinggi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Mengambil relasi penimbangan langsung dari model balita --}}
                                        @forelse($anak->penimbangan as $p)
                                        <tr>
                                            <td>{{ $p->tgl_timbang }}</td>
                                            <td>{{ $p->berat_badan }} kg</td>
                                            <td>{{ $p->tinggi_badan }} cm</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada data penimbangan</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-success text-white py-2">💉 Riwayat Imunisasi</div>
                            <div class="card-body p-0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jenis Vaksin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Mengambil relasi imunisasi langsung dari model balita --}}
                                        @forelse($anak->imunisasi as $i)
                                        <tr>
                                            <td>{{ $i->tgl_imunisasi }}</td>
                                            <td>{{ $i->vaksin->nama_vaksin ?? 'Vaksin Terhapus' }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">Belum ada data imunisasi</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> {{-- End Row --}}
            </div>
        </div>
        @endforeach
    @else
        <div class="alert alert-info border-0 shadow-sm text-center">
            <p class="mb-0">Anda belum memiliki data balita terkait. Silakan hubungi petugas Posyandu untuk menghubungkan akun.</p>
        </div>
    @endif
</div>
@endsection