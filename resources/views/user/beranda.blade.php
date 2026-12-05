@extends('layout.landing')

@section('content')
    <!-- Bagian atas sapaan dan jumlah kunjungan -->
    <header class="masthead bg-primary text-white text-center">
        <div class="container d-flex align-items-center flex-column">
            <h1 class="masthead-heading text-uppercase mb-0">Halo, {{ Auth::user()->name }}</h1>
            <div class="divider-custom divider-light">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>
            <p class="masthead-subheading font-weight-light mb-0">
                Kamu sudah datang ke bengkel ini sebanyak {{ $jumlah }} kali
            </p>
        </div>
    </header>
    
    <!-- Reservasi servis: form kirim reservasi dan daftar reservasi milik member -->
    <section class="page-section pb-0">
        <div class="container">
            <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Reservasi Servis</h2>
            <div class="divider-custom">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>

            <!-- Pesan hijau setelah reservasi terkirim -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- Form reservasi -->
                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Buat Reservasi</h5>
                            <form action="{{ route('user.reservasi.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="tanggal" class="form-label">Tanggal datang</label>
                                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}"
                                           class="form-control @error('tanggal') is-invalid @enderror">
                                    @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="layanan" class="form-label">Layanan</label>
                                    <select id="layanan" name="layanan" class="form-select @error('layanan') is-invalid @enderror">
                                        <option value="">-- Pilih layanan --</option>
                                        @foreach (['Ganti Oli', 'Tune Up', 'Servis Rem', 'Spooring Balancing', 'Ganti Ban', 'Cuci Mobil'] as $pilihan)
                                            <option value="{{ $pilihan }}" @selected(old('layanan') == $pilihan)>{{ $pilihan }}</option>
                                        @endforeach
                                    </select>
                                    @error('layanan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="catatan" class="form-label">Catatan (opsional)</label>
                                    <textarea id="catatan" name="catatan" rows="3" class="form-control"
                                              placeholder="Contoh: rem bunyi saat diinjak">{{ old('catatan') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Kirim Reservasi</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Daftar reservasi milik member -->
                <div class="col-lg-7">
                    <h5 class="mb-3">Reservasi Saya</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reservasi as $item)
                                    <tr>
                                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                                        <td>{{ $item->layanan }}</td>
                                        <td>
                                            @if ($item->status == 'menunggu')
                                                <span class="badge text-bg-warning">Menunggu</span>
                                            @else
                                                <span class="badge text-bg-success">Dikonfirmasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada reservasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian bawah: riwayat servis hanya dilihat tidak bisa diubah oleh member -->
    <section class="page-section">
        <div class="container">
            <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Riwayat Servis</h2>
            <div class="divider-custom">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Biaya</th>
                            <th>Foto</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                                <td>{{ $item->layanan }}</td>
                                <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto mobil" width="80" class="rounded">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->catatan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada riwayat servis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection