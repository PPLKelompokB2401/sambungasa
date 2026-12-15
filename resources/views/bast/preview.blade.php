@extends('layouts.dashboard')

@section('title', 'Pratinjau Dokumen BAST: ' . $bast->bast_number)

@section('content')
<div class="d-flex justify-between align-center flex-wrap gap-3 mb-4 no-print">
    <div>
        <h1 style="font-size: 20px; font-weight: 700;">Pratinjau Berita Acara Serah Terima (BAST)</h1>
        <p class="text-xs text-muted">Nomor Resmi: <strong style="font-family: var(--font-mono);">{{ $bast->bast_number }}</strong> • Kode Verifikasi: <strong style="font-family: var(--font-mono);">{{ $bast->verification_code }}</strong></p>
    </div>
    <div class="d-flex align-center gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.pledges.show', $pledge->id) }}" class="btn btn-outline btn-sm">← Kembali ke Kelola Pledge</a>
        @elseif(auth()->user()->isSchool())
            <a href="{{ route('school.pledges.show', $pledge->id) }}" class="btn btn-outline btn-sm">← Kembali ke Bantuan Masuk</a>
        @else
            <a href="{{ route('contributor.pledges.show', $pledge->id) }}" class="btn btn-outline btn-sm">← Kembali ke Pelacakan</a>
        @endif
        <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">🖨 Cetak Halaman</button>
        <a href="{{ route('bast.download', $pledge->id) }}" target="_blank" class="btn btn-primary btn-sm">⬇ Unduh BAST Resmi (PDF)</a>
    </div>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto; background: #FFFFFF; padding: 36px 42px; box-shadow: var(--elevation-2);">
    @include('pdf.bast', ['bast' => $bast, 'pledge' => $pledge])
</div>

<style>
    @media print {
        .navbar, .sidebar, .no-print {
            display: none !important;
        }
        .main-content {
            padding: 0 !important;
        }
        .card {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
    }
</style>
@endsection
