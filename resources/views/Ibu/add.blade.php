@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Menampilkan Error agar tidak blank kalau validasi gagal --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4">
        <h4 class="fw-bold mb-0">➕ Tambah Data Ibu & Akun</h4>
        <small class="text-muted">Input data profil ibu sekaligus akun loginnya</small>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="/ibu" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NIK Ibu</label>
                        <input type="text" name="nik" class="form-control" placeholder="Masukkan NIK" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Ibu</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="08..." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Akun</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="/ibu" class="btn btn-outline-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary text-white">Simpan Data & Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection