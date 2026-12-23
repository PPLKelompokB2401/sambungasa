@extends('layouts.dashboard')

@section('title', 'Kebutuhan Dipantau (Bookmark)')

@section('content')
<div class="mb-6">
    <h1 style="font-size: 22px; font-weight: 700;">Kebutuhan Dipantau (Bookmark)</h1>
    <p class="text-sm text-muted">Daftar kebutuhan sekolah 3T yang Anda tandai untuk dipantau perkembangannya.</p>
</div>

<div class="grid grid-cols-3 gap-6">
    @forelse($bookmarks as $bm)
        <div class="card d-flex flex-column">
            <div class="card-body flex-1">
                <span class="badge badge-neutral mb-2">{{ $bm->need->category?->name ?? 'Pendidikan' }}</span>
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 6px;">
                    <a href="{{ route('public.needs.show', $bm->need->id) }}" style="color: var(--text-primary); text-decoration: none;">{{ $bm->need->title }}</a>
                </h3>
                <div class="text-xs text-muted mb-3">
                    {{ $bm->need->schoolProfile->school_name }} ({{ $bm->need->schoolProfile->regency?->name }})
                </div>
                <div class="text-xs font-bold text-primary">Progres: {{ $bm->need->progress_percentage }}%</div>
            </div>
            <div class="card-footer d-flex justify-between align-center">
                <a href="{{ route('public.needs.show', $bm->need->id) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                <form action="{{ route('needs.bookmark.toggle', $bm->need->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card p-6 text-center text-muted" style="grid-column: span 3;">
            Belum ada kebutuhan yang Anda tandai. Jelajahi direktori kebutuhan untuk menandai kebutuhan sekolah 3T.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $bookmarks->links() }}</div>
@endsection
