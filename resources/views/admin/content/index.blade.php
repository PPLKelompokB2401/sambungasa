@extends('layouts.dashboard')

@section('title', 'Kelola Pengumuman, FAQ & Testimoni')

@section('content')
<div class="mb-6">
    <h1 style="font-size: 22px; font-weight: 700;">Kelola Konten Publik (Pengumuman, FAQ & Testimoni)</h1>
    <p class="text-sm text-muted">Atur pengumuman resmi, daftar FAQ publik, serta moderasi testimoni pengguna.</p>
</div>

<div class="grid grid-cols-2 gap-6 mb-6">
    <!-- Pengumuman -->
    <div class="card">
        <div class="card-header"><h3 style="font-size: 16px;">Tambah Pengumuman</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.content.announcements.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="form-group">
                    <label class="form-label required">Judul Pengumuman</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Isi Pengumuman</label>
                    <textarea name="content" class="form-textarea" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Terbitkan Pengumuman</button>
            </form>

            @foreach($announcements as $ann)
                <div class="p-3 mb-2 d-flex justify-between align-center" style="border: 1px solid var(--border); border-radius: var(--radius-sm);">
                    <div>
                        <strong class="text-sm">{{ $ann->title }}</strong>
                        <div class="text-xs text-muted">{{ Str::limit($ann->content, 80) }}</div>
                    </div>
                    <form action="{{ route('admin.content.announcements.destroy', $ann->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- FAQ -->
    <div class="card">
        <div class="card-header"><h3 style="font-size: 16px;">Tambah FAQ</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.content.faqs.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="form-group">
                    <label class="form-label required">Pertanyaan</label>
                    <input type="text" name="question" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Kategori</label>
                    <input type="text" name="category" class="form-control" value="Umum" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Jawaban</label>
                    <textarea name="answer" class="form-textarea" required></textarea>
                </div>
                <button type="submit" class="btn btn-dark btn-sm">Simpan FAQ</button>
            </form>

            @foreach($faqs as $faq)
                <div class="p-3 mb-2 d-flex justify-between align-center" style="border: 1px solid var(--border); border-radius: var(--radius-sm);">
                    <div>
                        <strong class="text-sm">{{ $faq->question }}</strong>
                        <div class="text-xs text-muted">{{ $faq->category }}</div>
                    </div>
                    <form action="{{ route('admin.content.faqs.destroy', $faq->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
