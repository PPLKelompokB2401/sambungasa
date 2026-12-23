@extends('layouts.dashboard')

@section('title', 'Laporan Dampak & Dokumentasi Kegiatan')

@section('content')
<div class="mb-6">
    <h1 style="font-size: 22px; font-weight: 700;">Laporan Dampak & Dokumentasi Kegiatan</h1>
    <p class="text-sm text-muted">Catat ringkasan pelaksanaan kegiatan relawan atau pemanfaatan bantuan di sekolah 3T.</p>
</div>

<div class="card mb-6" style="max-width: 760px;">
    <div class="card-header"><h3 style="font-size: 16px;">Buat Laporan Dampak Baru</h3></div>
    <div class="card-body">
        <form action="{{ route('impact-reports.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label required">Judul Laporan Kegiatan</label>
                <input type="text" name="title" class="form-control" required placeholder="contoh: Pelatihan Literasi Kelas 1-3 di SDN Waisilip">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date" name="activity_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Peserta / Penerima Manfaat</label>
                    <input type="number" min="0" name="participants_count" class="form-control" value="0">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label required">Ringkasan Dampak & Dokumentasi</label>
                <textarea name="summary" class="form-textarea" required placeholder="Tuliskan hasil kegiatan, jumlah siswa terbantu, dan catatan lapangan..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Simpan Laporan Dampak</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 style="font-size: 16px;">Riwayat Laporan Dampak Saya</h3></div>
    <div class="card-body">
        @forelse($reports as $rep)
            <div class="pb-3 mb-3" style="border-bottom: 1px solid var(--border);">
                <div class="d-flex justify-between align-center">
                    <strong>{{ $rep->title }}</strong>
                    <span class="text-xs text-muted">{{ $rep->activity_date?->format('d M Y') }} • {{ $rep->participants_count }} penerima manfaat</span>
                </div>
                <p class="text-sm text-muted mt-1 mb-0">{{ $rep->summary }}</p>
            </div>
        @empty
            <div class="text-sm text-muted text-center py-4">Belum ada laporan dampak yang dibuat.</div>
        @endforelse
    </div>
</div>
@endsection
