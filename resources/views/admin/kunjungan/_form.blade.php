<div class="row g-3 mb-4">
    <!-- pilihan dari daftar member -->
    <div class="col-md-6">
        <label for="user_id" class="form-label">Member</label>
        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">-- Pilih member --</option>
            @foreach ($member as $item)
                <option value="{{ $item->id }}" @selected(old('user_id', $kunjungan->user_id) == $item->id)>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Tanggal kunjungan -->
    <div class="col-md-6">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal"
               value="{{ old('tanggal', $kunjungan->tanggal?->format('Y-m-d')) }}"
               class="form-control @error('tanggal') is-invalid @enderror">
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Layanan yang telah dilakukan -->
    <div class="col-md-6">
        <label for="layanan" class="form-label">Layanan</label>
        <input type="text" id="layanan" name="layanan" placeholder="Contoh: Ganti Oli, Servis Rem"
               value="{{ old('layanan', $kunjungan->layanan) }}"
               class="form-control @error('layanan') is-invalid @enderror">
        @error('layanan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

     <!-- Biaya total kunjungan  -->
    <div class="col-md-6">
        <label for="biaya" class="form-label">Biaya (Rp)</label>
        <input type="number" id="biaya" name="biaya" min="0"
               value="{{ old('biaya', $kunjungan->biaya) }}"
               class="form-control @error('biaya') is-invalid @enderror">
        @error('biaya')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    
    <!-- Foto mobil (boleh kosong, JPG/PNG maks 2 MB) -->
    <div class="col-md-6">
        <label for="foto" class="form-label">Foto Mobil (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    <!-- Saat edit tampilkan foto lama kalau ada  -->
        @if ($kunjungan->foto)
            <img src="{{ asset('storage/' . $kunjungan->foto) }}" alt="Foto mobil"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
    
    <!-- Catatan dari bengkel (boleh kosong)  -->
    <div class="col-12">
        <label for="catatan" class="form-label">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3"
                  class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $kunjungan->catatan) }}</textarea>
        @error('catatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>