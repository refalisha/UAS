@extends('layout.admin')
@section('title', 'Dashboard')
@section('content')
<p>Selamat datang di halaman admin Bengkel Member.</p>
<div class="row">
    <!-- kotak 1 jumlah member -->
        <div class="col-xl-6 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="small">Jumlah Member</div>
                    <div class="fs-2 fw-bold">{{ $jumlahMember }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">Akun pelanggan terdaftar</span>
                    <div class="small text-white"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>

        <!-- Kotak 2 jumlah kunjungan -->
        <div class="col-xl-6 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="small">Jumlah Kunjungan</div>
                    <div class="fs-2 fw-bold">{{ $jumlahKunjungan }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.kunjungan.index') }}">Lihat Data Kunjungan</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        </div>

@endsection