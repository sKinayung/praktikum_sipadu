@extends('layouts.app')
@section('title', 'Ajukan Layanan')
@section('content')
<h3 class="fw-bold mb-3">Ajukan Layanan</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('warga.pengajuan.store') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Jenis Layanan <span class="text-danger">*</span></label>
                <select name="jenis_layanan_id" id="jenis_layanan_id"
                    class="form-select @error('jenis_layanan_id') is-invalid @enderror"
                    onchange="tampilkanPersyaratan()" required>
                    <option value="">-- Pilih layanan --</option>
                    @foreach ($layanans as $l)
                    <option value="{{ $l->id }}"
                        data-persyaratan="{{ $l->persyaratan }}"
                        data-estimasi="{{ $l->estimasi_hari }}"
                        @selected(old('jenis_layanan_id')==$l->id)>{{ $l->nama_layanan }}</option>
                    @endforeach
                </select>
                @error('jenis_layanan_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="infoPersyaratan" class="alert alert-info small mt-2 mb-0 d-none">
                    <strong>Persyaratan:</strong>
                    <div id="teksPersyaratan" style="white-space: pre-line"></div>
                    <strong>Estimasi selesai:</strong> <span id="teksEstimasi"></span> hari kerja
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                <textarea name="keperluan" rows="3" maxlength="500"
                    class="form-control @error('keperluan') is-invalid @enderror"
                    placeholder="Contoh: Untuk persyaratan melamar pekerjaan"
                    required>{{ old('keperluan') }}</textarea>
                @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Berkas Persyaratan
                    <small class="text-muted">
                        (PDF/JPG/PNG, maks. 2 MB; gabungkan semua persyaratan menjadi
                        satu file PDF jika lebih dari satu)
                    </small>
                </label>
                <input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png"
                    class="form-control @error('berkas') is-invalid @enderror">
                @error('berkas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('warga.pengajuan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send"></i> Kirim Pengajuan
            </button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    // Menampilkan persyaratan sesuai layanan yang dipilih
    function tampilkanPersyaratan() {
        const pilihan = document.getElementById('jenis_layanan_id');
        const opsi = pilihan.options[pilihan.selectedIndex];
        const kotak = document.getElementById('infoPersyaratan');
        if (!opsi.value) {
            kotak.classList.add('d-none');
            return;
        }
        document.getElementById('teksPersyaratan').textContent =
            opsi.dataset.persyaratan || '-';
        document.getElementById('teksEstimasi').textContent = opsi.dataset.estimasi;
        kotak.classList.remove('d-none');
    }
    tampilkanPersyaratan();
</script>
@endpush