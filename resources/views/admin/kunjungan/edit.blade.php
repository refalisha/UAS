@extends('layout.landing4')

@section('content')
<section class="page-section">
    <div class="container mt-5">
        <h2 class="text-center text-uppercase text-secondary mb-4">Ubah Kunjungan</h2>

            <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.kunjungan.update', $kunjungan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.kunjungan._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>
@endsection