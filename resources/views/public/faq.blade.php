@extends('layouts.app')

@section('title', 'FAQ & Panduan Penggunaan | SambungAsa')

@section('content')
<div class="container py-8" style="max-width: 900px;">
    <div class="mb-6">
        <span class="kicker-label">Bantuan & Panduan</span>
        <h1 style="font-size: 30px; font-weight: 800;">Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <p class="text-sm text-muted mt-1">Panduan lengkap mengenai alur bantuan non-tunai, verifikasi sekolah 3T, dan pelacakan BAST di SambungAsa.</p>
    </div>

    @forelse($faqs as $category => $items)
        <div class="card mb-6">
            <div class="card-header">
                <h2 style="font-size: 17px; font-weight: 700; margin: 0;">{{ $category }}</h2>
            </div>
            <div class="card-body">
                @foreach($items as $faq)
                    <div class="pb-4 mb-4" style="border-bottom: 1px solid var(--border);">
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">{{ $faq->question }}</h3>
                        <p class="text-sm text-dark" style="line-height: 1.6; margin: 0;">{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card p-6 text-center text-muted">
            Belum ada data FAQ yang dipublikasikan.
        </div>
    @endforelse
</div>
@endsection
