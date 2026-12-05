@extends('layout.admin')

@section('title', 'Data Kunjungan')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <!-- Form cari memakai GET, jadi tidak perlu csrf -->
        <form action="{{ route('admin.kunjungan.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   class="form-control" placeholder="Cari nama member...">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>

        <a href="{{ route('admin.kunjungan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kunjungan
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Member</th>
                            <th>Layanan</th>
                            <th>Biaya</th>
                            <th>Foto</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kunjungan as $item)
                            <tr>
                                <td>{{ $kunjungan->firstItem() + $loop->index }}</td>                                
                                <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->layanan }}</td>
                                <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                                <td> 
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto mobil" width="80" class="rounded">
                                    @else
                                        -
                                    @endif
                                </td>   <!-- foto ditampilkan   -->
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.kunjungan.edit', $item) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                        <!-- Hapus wajib lewat form POST + csrf + method DELETE  -->
                                        <form action="{{ route('admin.kunjungan.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus data kunjungan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tombol halaman 1, 2, 3 -->
            <div class="mt-3 d-flex justify-content-center">
                {{ $kunjungan->links() }}
            </div>
        </div>
    </div>
@endsection