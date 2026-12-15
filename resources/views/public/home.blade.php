@extends('layouts.app')

@section('title', 'SambungAsa | Menghubungkan Sekolah 3T dengan Bantuan Pendidikan')
@section('meta_description', 'SambungAsa memfasilitasi kebutuhan sekolah di wilayah 3T Papua, Kalimantan, dan Sulawesi dengan donatur, relawan, dan organisasi peduli pendidikan.')

@section('content')
<!-- 1. Hero Editorial Section (Inspired by Kita Bahagia Hero) -->
<section class="hero-editorial">
    <div class="container text-center" style="max-width: 980px;">
        <!-- Emblem / Brand Tag -->
        <div class="hero-emblem">
            <span>✦</span>
            <span>GOTONG ROYONG PENDIDIKAN 3T</span>
            <span>✦</span>
        </div>

        <!-- Location / Context Stamp -->
        <div class="hero-meta-tag">
            <span>PAPUA • KALIMANTAN • SULAWESI, TAPAL BATAS NUSANTARA</span>
        </div>

        <!-- Editorial Serif Headline -->
        <h1 class="hero-headline">
            Setiap Anak di Pelosok Berhak Atas <em>Harapan Pendidikan yang Layak.</em>
        </h1>

        <!-- Subtitle -->
        <p class="hero-subtitle">
            SambungAsa adalah jembatan digital yang menghubungkan sekolah-sekolah di wilayah Tertinggal, Terdepan, dan Terluar (3T) dengan donatur dan relawan untuk menyalurkan fasilitas fisik dan misi mengajar secara transparan tanpa perantara uang.
        </p>

        <!-- CTA Buttons -->
        <div class="d-flex justify-center align-center flex-wrap gap-3 mb-4">
            <a href="{{ route('public.needs.index') }}" class="btn-hero-gold">
                Telusuri Kebutuhan Sekolah 3T →
            </a>
            <a href="{{ route('register', ['role' => 'contributor']) }}" class="btn-hero-outline">
                Daftar Jadi Donatur / Relawan
            </a>
        </div>

        <!-- Integrated Pill Search Bar -->
        <div class="hero-search-wrap">
            <form action="{{ route('public.needs.index') }}" method="GET" class="d-flex align-center flex-1" style="width: 100%;">
                <input type="text" 
                       name="search" 
                       class="hero-search-input" 
                       placeholder="Cari buku ensiklopedia, laptop ANBK, relawan matematika, atau nama sekolah...">
                <button type="submit" class="hero-search-btn" title="Cari Kebutuhan">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- 2. "Jejak SambungAsa" & Sticky Note Counters + Polaroid Gallery (Inspired by Screenshot 2) -->
<section class="jejak-section">
    <div class="container">
        <div class="grid grid-cols-2 gap-8 align-center">
            <!-- Left: Narrative & Sticky Notes -->
            <div>
                <span class="kicker-label">Jejak SambungAsa</span>
                <h2 class="organic-title">
                    Catatan gotong royong, ditulis bareng relawan.
                </h2>
                <p style="font-size: 15.5px; line-height: 1.7; color: var(--text-secondary); margin-bottom: 20px;">
                    SambungAsa lahir sebagai ruang bagi siapa pun: tempat menyalurkan kepedulian secara nyata langsung ke ruang kelas di pelosok nusantara, tanpa perantara uang dan tanpa birokrasi berbelit.
                </p>
                <div class="mb-4">
                    <a href="{{ route('public.regions.index') }}" style="color: var(--primary); font-weight: 700; font-size: 14.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        Kenal lebih jauh tentang sebaran wilayah 3T →
                    </a>
                </div>

                <!-- 3 Sticky Notes with Washi Tape -->
                <div class="sticky-note-grid">
                    <!-- Note 1 -->
                    <div class="sticky-note">
                        <div class="washi-tape salmon"></div>
                        <div class="sticky-number">{{ $stats['total_schools'] }}+</div>
                        <div class="sticky-desc">sekolah 3T terverifikasi</div>
                    </div>

                    <!-- Note 2 -->
                    <div class="sticky-note">
                        <div class="washi-tape gold"></div>
                        <div class="sticky-number">{{ $stats['total_items_delivered'] }}+</div>
                        <div class="sticky-desc">unit barang & bantuan fisik</div>
                    </div>

                    <!-- Note 3 -->
                    <div class="sticky-note">
                        <div class="washi-tape teal"></div>
                        <div class="sticky-number">{{ $stats['total_regions_3t'] }}+</div>
                        <div class="sticky-desc">kabupaten 3T terjangkau</div>
                    </div>
                </div>
            </div>

            <!-- Right: Polaroid Photo Collage -->
            <div class="polaroid-gallery">
                <!-- Main Polaroid (User Classroom Photo) -->
                <div class="polaroid-item polaroid-main">
                    <div class="polaroid-tape red"></div>
                    <img src="{{ asset('images/hero-classroom.jpg') }}" alt="Relawan Pengajar dan Siswa Sekolah 3T" style="width: 100%; height: 260px; object-fit: cover;">
                    <div style="padding-top: 10px; font-family: var(--font-sans); font-size: 12px; font-weight: 600; color: #4A3A3D;">
                        Aktivitas belajar penuh tawa di tapal batas.
                    </div>
                </div>

                <!-- Secondary Polaroid (Overlapping) -->
                <div class="polaroid-item polaroid-secondary">
                    <div class="polaroid-tape yellow"></div>
                    <img src="{{ asset('images/volunteer-kids.jpg') }}" alt="Senyum Anak Pelosok Nusantara" style="width: 100%; height: 180px; object-fit: cover;">
                    <div style="padding-top: 8px; font-family: var(--font-sans); font-size: 11px; font-weight: 600; color: #4A3A3D;">
                        Senyum ceria adik-adik penerima bantuan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Category Chip Filter Bar -->
<section style="padding: 12px 0 36px; background-color: var(--bg);">
    <div class="container">
        <div class="d-flex justify-between align-center mb-3">
            <div>
                <h3 style="font-size: 19px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px;">
                    Kategori Kebutuhan Pendidikan
                </h3>
                <p class="text-xs text-muted">Telusuri bantuan sesuai kapasitas & minat kerelawanan Anda.</p>
            </div>
            <a href="{{ route('public.needs.index') }}" style="color: var(--primary); font-size: 13.5px; font-weight: 600; text-decoration: none;">
                Lihat Semua Kebutuhan →
            </a>
        </div>

        <div class="chip-bar" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 8px;">
            <a href="{{ route('public.needs.index') }}" class="chip active" style="background-color: var(--primary); color: #fff; border-radius: var(--radius-pill); padding: 7px 18px; font-size: 13px; font-weight: 600; text-decoration: none;">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.needs.index', ['category' => $cat->slug]) }}" class="chip" style="background-color: #FFFFFF; color: var(--text-primary); border: 1px solid var(--border); border-radius: var(--radius-pill); padding: 7px 18px; font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Kebutuhan Terdekat / Prioritas Mendesak (Inspired by Screenshot 3) -->
<section style="padding: 10px 0 70px; background-color: var(--bg);">
    <div class="container">
        <!-- Section Title & Header Button -->
        <div class="d-flex justify-between align-center mb-5">
            <div>
                <span class="kicker-label">Prioritas Mendesak</span>
                <h2 style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin: 0; letter-spacing: -0.01em;">
                    Kebutuhan Terdekat Sekolah 3T
                </h2>
            </div>
            <a href="{{ route('public.needs.index') }}" class="btn-nav-gold" style="padding: 9px 24px;">
                Lihat Semua Kebutuhan
            </a>
        </div>

        <!-- Big Rounded White Container Card -->
        <div class="kegiatan-container">
            <div class="grid grid-cols-3 gap-6 align-stretch">
                <!-- Left Highlight Banner -->
                <div class="highlight-banner-card">
                    <div>
                        <div class="d-inline-flex align-center gap-1 mb-3" style="background: rgba(43, 166, 64, 0.12); color: var(--success); padding: 4px 12px; border-radius: var(--radius-pill); font-size: 11px; font-weight: 700;">
                            <span>✓</span> AKUNTABILITAS FISIK
                        </div>
                        <h3 style="font-size: 22px; font-weight: 800; line-height: 1.3; color: #163622; margin-bottom: 12px;">
                            Penyaluran Langsung & Transparan.
                        </h3>
                        <p style="font-size: 13.5px; line-height: 1.6; color: #325840; margin-bottom: 20px;">
                            Bantuan fisik dan relawan mengajar disalurkan langsung ke alamat sekolah 3T terverifikasi dengan kode unik resmi (<code style="background: rgba(255,255,255,0.7); padding: 2px 6px; border-radius: 4px; font-weight: 700;">SA-XXXX</code>). Tanpa perantara uang.
                        </p>
                    </div>

                    <div>
                        <a href="{{ route('register', ['role' => 'contributor']) }}" class="btn btn-primary btn-sm mb-2" style="width: 100%; border-radius: var(--radius-pill); font-weight: 700;">
                            Daftar Jadi Donatur / Relawan
                        </a>
                        <div class="text-center mt-2">
                            <a href="{{ route('public.statistics') }}" class="text-xs" style="color: #2F5C3E; font-weight: 600; text-decoration: underline;">
                                Pelajari Alur Dokumen BAST →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Cards: 2 Urgent Needs -->
                @forelse($urgentNeeds->take(2) as $need)
                    <div class="urgent-need-card">
                        <div class="urgent-need-thumb">
                            <img src="{{ asset('images/hero-classroom.jpg') }}" alt="{{ $need->title }}">
                            <div class="urgent-badge-overlay">
                                <span class="badge {{ $need->priority == 'mendesak' ? 'badge-danger' : 'badge-warning' }}" style="font-size: 11px; font-weight: 700;">
                                    {{ ucfirst($need->priority) }}
                                </span>
                                <span class="badge badge-neutral" style="font-size: 11px; background: rgba(0,0,0,0.6); color: #fff;">
                                    {{ $need->category->name }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 d-flex flex-column flex-1">
                            <h4 style="font-size: 16px; font-weight: 700; line-height: 1.35; margin-bottom: 8px;">
                                <a href="{{ route('public.needs.show', $need->id) }}" style="color: var(--text-primary); text-decoration: none;">
                                    {{ $need->title }}
                                </a>
                            </h4>

                            <div class="text-xs text-muted mb-2 d-flex align-center gap-1">
                                <span>🏫</span>
                                <strong>{{ $need->schoolProfile->school_name }}</strong>
                                <span>• {{ $need->schoolProfile->regency?->name ?? '3T' }}</span>
                            </div>

                            <p class="text-xs text-muted mb-4 flex-1" style="line-height: 1.5;">
                                {{ Str::limit($need->description, 100) }}
                            </p>

                            <!-- Progress Bar -->
                            <div class="mt-auto">
                                <div class="d-flex justify-between align-center text-xs mb-1">
                                    <span class="font-medium text-dark">
                                        {{ $need->quantity_fulfilled }} dari {{ $need->quantity_required ?? '—' }} {{ $need->unit }}
                                    </span>
                                    <span class="font-bold text-primary">
                                        {{ $need->progress_percentage }}%
                                    </span>
                                </div>
                                <div class="progress-bar-wrap" style="height: 6px; border-radius: 9999px;">
                                    <div class="progress-fill" style="width: {{ $need->progress_percentage }}%; background: var(--primary);"></div>
                                </div>
                                <div class="d-flex justify-between align-center mt-3 pt-2" style="border-top: 1px solid var(--border);">
                                    <span class="text-xs text-muted">
                                        Sisa: <strong>{{ $need->getRemainingQuantity() }} {{ $need->unit }}</strong>
                                    </span>
                                    <a href="{{ route('public.needs.show', $need->id) }}" class="btn btn-primary btn-sm" style="padding: 4px 14px; font-size: 12px; border-radius: var(--radius-pill);">
                                        Beri Bantuan →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: span 2; display: flex; align-items: center; justify-content: center; padding: 40px;" class="text-muted text-sm">
                        Saat ini belum ada kebutuhan mendesak yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- 5. "Bagaimana SambungAsa Bekerja?" (Program Spotlight, Inspired by Screenshot 4) -->
<section style="padding: 20px 0 70px; background-color: var(--bg);">
    <div class="container">
        <!-- Section Kicker & Title -->
        <div class="mb-5">
            <span class="kicker-label">Sistem Akuntabilitas</span>
            <h2 style="font-size: 32px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.02em;">
                Mau mulai dari yang <span style="text-decoration: underline; text-decoration-color: var(--accent-coral); text-underline-offset: 6px;">dekat</span>, yang seru, atau yang berdampak?
            </h2>
        </div>

        <!-- Wide Spotlight Card in Soft Blush -->
        <div class="program-spotlight-card">
            <div class="grid grid-cols-2 gap-8 align-center">
                <!-- Left: Flow & Steps -->
                <div>
                    <h3 style="font-size: 26px; font-weight: 800; color: var(--primary); margin-bottom: 12px;">
                        Alur Transparansi Gotong Royong
                    </h3>
                    <p style="font-size: 14.5px; line-height: 1.6; color: var(--text-secondary); margin-bottom: 28px;">
                        SambungAsa bukan marketplace dan tidak memproses donasi uang tunai. Seluruh bantuan disalurkan langsung dalam bentuk fisik dan relawan mengajar terverifikasi.
                    </p>

                    <!-- Compact Step 1 -->
                    <div class="step-item-compact">
                        <div class="step-item-title">1. Pilih Kebutuhan Riil</div>
                        <div class="step-item-desc">
                            Telusuri katalog kebutuhan fasilitas, buku, atau pelatihan yang telah diverifikasi lokasi 3T-nya oleh tim kurator dan Dapodik resmi.
                        </div>
                    </div>

                    <!-- Compact Step 2 -->
                    <div class="step-item-compact">
                        <div class="step-item-title">2. Ajukan Komitmen (Pledge)</div>
                        <div class="step-item-desc">
                            Tentukan jumlah unit barang atau durasi misi relawan. Sistem menghasilkan kode pelacakan unik otomatis (<code class="font-mono" style="background: rgba(255,255,255,0.8); padding: 2px 6px; border-radius: 4px; font-weight: 700; color: var(--primary); font-size: 12px;">SA-202610-XXXX</code>) dan mengunci kuota agar tidak over-pledge.
                        </div>
                    </div>

                    <!-- Compact Step 3 -->
                    <div class="step-item-compact">
                        <div class="step-item-title">3. Salurkan & Pantau BAST</div>
                        <div class="step-item-desc">
                            Kirim barang langsung ke alamat sekolah. Unggah resi pengiriman dan dokumen Berita Acara Serah Terima (BAST). Pihak sekolah mengonfirmasi foto serah terima secara publik.
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <a href="{{ route('public.needs.index') }}" class="btn-hero-gold" style="padding: 10px 24px; font-size: 13.5px;">
                            Kenali Kebutuhan Sekolah →
                        </a>
                    </div>
                </div>

                <!-- Right: Rounded Photo Spotlight -->
                <div style="position: relative;">
                    <div style="border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 16px 40px rgba(45, 12, 18, 0.12); border: 4px solid #FFFFFF;">
                        <img src="{{ asset('images/hero-classroom.jpg') }}" alt="Misi Relawan Mengajar SambungAsa" style="width: 100%; height: 380px; object-fit: cover; display: block;">
                    </div>
                    <!-- Floating Pill Badge -->
                    <div style="position: absolute; bottom: 20px; left: 20px; background: rgba(38, 10, 14, 0.88); backdrop-filter: blur(8px); padding: 8px 18px; border-radius: var(--radius-pill); color: #FFFBF7; font-size: 12px; font-weight: 700; border: 1px solid rgba(255,255,255,0.2);">
                        ✦ 100% Verifikasi Fisik & BAST Publik
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. "Cerita yang Dibawa Pulang Relawan" (Dark Cards, Inspired by Screenshot 5) -->
<section style="padding: 20px 0 70px; background-color: var(--bg);">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex justify-between align-center mb-5">
            <div>
                <span class="kicker-label">Jejak Inspirasi</span>
                <h2 style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin: 0; letter-spacing: -0.01em;">
                    Cerita yang dibawa pulang relawan.
                </h2>
            </div>
            <a href="{{ route('public.statistics') }}" class="btn-nav-gold" style="padding: 8px 22px;">
                Semua Kisah
            </a>
        </div>

        <!-- 3 Dark Wine Cards -->
        <div class="grid grid-cols-3 gap-6">
            <!-- Story 1 -->
            <div class="dark-story-card">
                <div class="dark-story-img">
                    <img src="{{ asset('images/hero-classroom.jpg') }}" alt="Kisah Mahakam Ulu">
                </div>
                <div class="d-flex align-center gap-1 mb-2" style="font-size: 11.5px; color: var(--accent-gold); font-weight: 600;">
                    <span>●</span> SDN 02 Long Apari, Mahakam Ulu
                </div>
                <p class="dark-story-quote">
                    “Melihat binar mata mereka saat pertama kali memegang buku cerita bergambar baru adalah momen yang tak akan pernah kami lupakan seumur hidup.”
                </p>
                <div class="dark-story-footer">
                    <span>Misi Baca Tapal Batas</span>
                    <span>3 menit →</span>
                </div>
            </div>

            <!-- Story 2 -->
            <div class="dark-story-card">
                <div class="dark-story-img">
                    <img src="{{ asset('images/volunteer-kids.jpg') }}" alt="Kisah Miangas">
                </div>
                <div class="d-flex align-center gap-1 mb-2" style="font-size: 11.5px; color: var(--accent-gold); font-weight: 600;">
                    <span>●</span> SMPN Satap Miangas, Sulawesi Utara
                </div>
                <p class="dark-story-quote">
                    “Awalnya kami hanya berencana mengajar seminggu, tapi ketulusan anak-anak dan warga membuat kami merasa menemukan keluarga baru di pulau terdepan.”
                </p>
                <div class="dark-story-footer">
                    <span>Relawan Sains & Literasi</span>
                    <span>4 menit →</span>
                </div>
            </div>

            <!-- Story 3 -->
            <div class="dark-story-card">
                <div class="dark-story-img">
                    <img src="{{ asset('images/hero-classroom.jpg') }}" alt="Kisah Mappi Papua">
                </div>
                <div class="d-flex align-center gap-1 mb-2" style="font-size: 11.5px; color: var(--accent-gold); font-weight: 600;">
                    <span>●</span> SD YPK Kepi, Mappi, Papua Selatan
                </div>
                <p class="dark-story-quote">
                    “Paket laptop donatur membuat anak-anak kami akhirnya bisa mengikuti simulasi ANBK tanpa harus menyewa perahu menyeberang sungai selama 6 jam.”
                </p>
                <div class="dark-story-footer">
                    <span>Penyaluran Komputer ANBK</span>
                    <span>5 menit →</span>
                </div>
            </div>
        </div>

        <!-- Right Callout Link -->
        <div class="text-right mt-4" style="text-align: right;">
            <span style="font-family: var(--font-serif); font-style: italic; font-size: 15px; color: var(--text-secondary); margin-right: 8px;">
                Kisah berikutnya bisa dari kamu.
            </span>
            <a href="{{ route('public.needs.index') }}" style="color: var(--primary); font-weight: 700; font-size: 14px; text-decoration: none;">
                Cari Kebutuhan Sekolah →
            </a>
        </div>
    </div>
</section>

<!-- 7. Big Emotional Quote Hero Card (Inspired by Screenshot 6) -->
<section style="padding: 10px 0 70px; background-color: var(--bg);">
    <div class="container">
        <div class="grid grid-cols-2 gap-8 align-center">
            <!-- Left Headline & Nav -->
            <div>
                <h2 style="font-family: var(--font-sans); font-size: 40px; font-weight: 800; line-height: 1.15; color: var(--text-primary); letter-spacing: -0.02em; margin-bottom: 16px;">
                    Yang dibawa pulang bukan cuma foto.
                </h2>
                <p style="font-size: 16px; line-height: 1.6; color: var(--text-secondary); max-width: 440px; margin-bottom: 28px;">
                    Cerita dari relawan dan pihak sekolah yang sudah terlibat dalam gerakan gotong royong pendidikan 3T. Setiap langkah kecil menyalakan harapan besar.
                </p>

                <!-- Indicator Pill -->
                <div class="d-inline-flex align-center gap-2" style="background: rgba(128, 24, 38, 0.08); padding: 6px 16px; border-radius: var(--radius-pill); font-size: 13px; font-weight: 700; color: var(--primary);">
                    <span>←</span>
                    <span>→</span>
                    <span style="margin-left: 8px; color: var(--text-secondary); font-weight: 600;">1 / 5 Cerita Terpilih</span>
                </div>
            </div>

            <!-- Right: Big Terracotta Card -->
            <div>
                <div class="quote-hero-card">
                    <span class="quote-mark-giant">“</span>
                    <p class="quote-text-large">
                        Aku senang banget bisa ketemu teman-teman baru dan punya pengalaman mengajar langsung di sekolah 3T. Ketulusan anak-anak di sana menyadarkan kami betapa berharganya akses pendidikan yang setara bagi masa depan bangsa.
                    </p>
                    <div class="quote-author">
                        <strong style="color: #FFFBF7;">Talitha & Tim Relawan</strong>
                        <span style="opacity: 0.7;">—</span>
                        <span style="color: rgba(255, 255, 255, 0.85);">Misi Edukasi SambungAsa Papua</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Sekolah 3T Terdaftar per Wilayah (Geographic Focus) -->
<section style="padding: 10px 0 60px; background-color: var(--bg);">
    <div class="container">
        <div class="d-flex justify-between align-center mb-6">
            <div>
                <span class="kicker-label">Fokus Geografis</span>
                <h2 style="font-size: 26px; font-weight: 800; color: var(--text-primary); margin: 0; letter-spacing: -0.01em;">
                    Sekolah 3T Terdaftar per Wilayah
                </h2>
                <p class="text-xs text-muted mt-1">Mendukung sekolah di pulau terluar dan pedalaman Papua, Kalimantan, & Sulawesi.</p>
            </div>
            <a href="{{ route('public.schools.index') }}" class="btn-nav-outline" style="border-color: var(--primary); color: var(--primary);">
                Buka Direktori Sekolah →
            </a>
        </div>

        <div class="grid grid-cols-4 gap-6">
            @foreach($schools as $sch)
                <div class="card p-4" style="border-radius: var(--radius-lg); border: 1px solid var(--border); background: #FFFFFF; transition: transform 0.2s, box-shadow 0.2s;">
                    <div class="d-flex justify-between align-center mb-2">
                        <span class="badge badge-success" style="font-size: 10px; font-weight: 700;">✓ Terverifikasi 3T</span>
                        <span class="badge badge-neutral" style="font-size: 10px;">{{ $sch->regency?->island ?? 'Nusantara' }}</span>
                    </div>
                    <h4 style="font-size: 15px; font-weight: 700; margin-bottom: 6px; line-height: 1.3;">
                        <a href="{{ route('public.schools.show', $sch->id) }}" style="color: var(--text-primary); text-decoration: none;">
                            {{ $sch->school_name }}
                        </a>
                    </h4>
                    <div class="text-xs text-muted mb-2">
                        📍 {{ $sch->regency?->name }}, {{ $sch->regency?->island }}
                    </div>
                    <div class="text-xs text-muted">
                        {{ $sch->student_count ?? 0 }} Murid • NPSN: {{ $sch->npsn ?: '—' }}
                    </div>
                    <div class="mt-3 pt-3" style="border-top: 1px solid var(--border);">
                        <a href="{{ route('public.schools.show', $sch->id) }}" class="text-xs font-bold" style="color: var(--primary); text-decoration: none;">
                            Lihat Kebutuhan Sekolah →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
