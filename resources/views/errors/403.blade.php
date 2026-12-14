@extends('layout.landing4')

@section('content')
    <section class="page-section">
        <div class="container text-center">
            <h1 class="display-1 fw-bold text-danger mt-5">403</h1>
            <h3 class="mb-3">Akses Ditolak</h3>
            <!--  pesan kenapa member tidak boleh masuk abort(403, '...') di RoleMiddleware  -->
            <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin.' }}</p>
            <!-- route dashboard sebagai pengarah admin ke dashboard admin, member ke beranda -->
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali</a>
        </div>
    </section>
@endsection