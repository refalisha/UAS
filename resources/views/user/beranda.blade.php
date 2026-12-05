@extends('layout.landing')

@section('content')
    <section class="page-section">
        <div class="container text-center">
            <h2 class="mt-5">Halo, {{ Auth::user()->name }}</h2>
            <p>Ini beranda member (sementara).</p>
        </div>
    </section>
@endsection
