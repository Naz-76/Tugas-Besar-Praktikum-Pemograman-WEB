@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h4 class="mb-4 fw-bold">📊 Dashboard Posyandu</h4>

<div class="row g-4">

    <!-- TOTAL IBU -->
    <div class="col-md-3">
        <div class="card dashboard-card bg-gradient-primary text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-uppercase opacity-75">Total Ibu</div>
                    <h2 class="fw-bold mb-0">{{ $total_ibu }}</h2>
                </div>
                <div class="icon">
                    👩
                </div>
            </div>
        </div>
    </div>

    <!-- TOTAL BALITA -->
    <div class="col-md-3">
        <div class="card dashboard-card bg-gradient-success text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-uppercase opacity-75">Total Balita</div>
                    <h2 class="fw-bold mb-0">{{ $total_balita }}</h2>
                </div>
                <div class="icon">
                    🧒
                </div>
            </div>
        </div>
    </div>

    <!-- STOK VAKSIN -->
    <div class="col-md-3">
        <div class="card dashboard-card bg-gradient-warning text-dark shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-uppercase opacity-75">Stok Vaksin</div>
                    <h2 class="fw-bold mb-0">{{ $total_vaksin }}</h2>
                </div>
                <div class="icon">
                    💉
                </div>
            </div>
        </div>
    </div>

    <!-- PENIMBANGAN -->
    <div class="col-md-3">
        <div class="card dashboard-card bg-gradient-info text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-uppercase opacity-75">Penimbangan</div>
                    <h2 class="fw-bold mb-0">{{ $total_timbang }}</h2>
                </div>
                <div class="icon">
                    ⚖️
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .dashboard-card {
        border-radius: 16px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.15);
    }

    .icon {
        font-size: 3rem;
        opacity: 0.85;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #0dcaf0);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #198754, #20c997);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107, #ffda6a);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #0dcaf0, #6ea8fe);
    }
</style>
@endsection
