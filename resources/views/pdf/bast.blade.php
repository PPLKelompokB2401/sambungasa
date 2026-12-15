<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $bast->bast_number }} | Berita Acara Serah Terima SambungAsa</title>
    <style>
        @page {
            margin: 18mm 18mm 18mm 18mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1F1F1F;
            margin: 0;
            padding: 0;
        }
        .kop-table {
            width: 100%;
            border-bottom: 3px solid #801826;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-logo {
            width: 48px;
            height: 48px;
            background-color: #801826;
            color: #FFFFFF;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            line-height: 48px;
            border-radius: 6px;
        }
        .kop-title {
            font-size: 17px;
            font-weight: bold;
            color: #801826;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .kop-subtitle {
            font-size: 10px;
            color: #555555;
            margin: 2px 0 0 0;
        }
        .doc-header {
            text-align: center;
            margin-bottom: 16px;
        }
        .doc-header h1 {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 4px 0;
            color: #111111;
        }
        .doc-number {
            font-size: 11px;
            font-weight: bold;
            color: #333333;
        }
        .section-box {
            margin-bottom: 12px;
        }
        .party-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 12px 0;
        }
        .party-table td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .party-label {
            width: 175px;
            color: #444444;
        }
        .party-colon {
            width: 14px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px 0;
        }
        .items-table th {
            background-color: #801826;
            color: #FFFFFF;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #801826;
            font-size: 10px;
        }
        .items-table td {
            padding: 7px 8px;
            border: 1px solid #CCCCCC;
            vertical-align: top;
            font-size: 10.5px;
        }
        .verification-box {
            background-color: #FAF7F2;
            border: 1px solid #D9CBB8;
            border-left: 4px solid #801826;
            padding: 9px 12px;
            margin: 14px 0 18px 0;
            font-size: 9.5px;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        .sig-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            padding: 4px 8px;
        }
        .sig-space {
            height: 62px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10.5px;
        }
        .sig-role {
            font-size: 9.5px;
            color: #555555;
        }
        .mono {
            font-family: 'DejaVu Sans Mono', monospace;
        }
    </style>
</head>
<body>
    @php
        $handoverDate = $bast->handover_date;
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $dayName = $days[$handoverDate->dayOfWeek] ?? '';
        $monthName = $months[(int) $handoverDate->format('n')] ?? $handoverDate->format('F');
        $formattedDateId = $handoverDate->format('d') . ' ' . $monthName . ' ' . $handoverDate->format('Y');
        $school = $pledge->need->schoolProfile;
        $contributor = $pledge->contributorProfile;
    @endphp

    <!-- Kop Surat -->
    <table class="kop-table" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 58px; vertical-align: middle;">
                <div class="kop-logo">SA</div>
            </td>
            <td style="vertical-align: middle;">
                <div class="kop-title">PLATFORM GOTONG ROYONG PENDIDIKAN SAMBUNGASA (WILAYAH 3T)</div>
                <p class="kop-subtitle">
                    Sistem Transparansi & Akuntabilitas Penyaluran Bantuan Pendidikan Non-Tunai<br>
                    Fokus Wilayah: Papua • Kalimantan • Sulawesi | Mendukung SDGs 10: Berkurangnya Kesenjangan
                </p>
            </td>
        </tr>
    </table>

    <!-- Title -->
    <div class="doc-header">
        <h1>Berita Acara Serah Terima (BAST) Bantuan Pendidikan</h1>
        <div class="doc-number">Nomor: <span class="mono">{{ $bast->bast_number }}</span></div>
    </div>

    <!-- Opening -->
    <div class="section-box">
        Pada hari ini, <strong>{{ $dayName }}</strong> tanggal <strong>{{ $formattedDateId }}</strong>, bertempat di <strong>{{ $bast->handover_location }}</strong>, kami yang bertanda tangan di bawah ini:
    </div>

    <!-- Parties -->
    <table class="party-table">
        <tr>
            <td class="party-label"><strong>I. PIHAK PERTAMA (Penyerah)</strong></td>
            <td class="party-colon"></td>
            <td></td>
        </tr>
        <tr>
            <td class="party-label">Nama Lengkap / PIC</td>
            <td class="party-colon">:</td>
            <td><strong>{{ $bast->donor_representative }}</strong></td>
        </tr>
        <tr>
            <td class="party-label">Instansi / Kategori Mitra</td>
            <td class="party-colon">:</td>
            <td>{{ $bast->donor_organization ?: ucfirst($contributor->contributor_type) . ' (Kontributor SambungAsa)' }}</td>
        </tr>
        <tr>
            <td class="party-label">Kontak / Email Terdaftar</td>
            <td class="party-colon">:</td>
            <td>{{ $contributor->user->email }} {{ $contributor->phone ? '• Telp: ' . $contributor->phone : '' }}</td>
        </tr>
    </table>

    <table class="party-table">
        <tr>
            <td class="party-label"><strong>II. PIHAK KEDUA (Penerima)</strong></td>
            <td class="party-colon"></td>
            <td></td>
        </tr>
        <tr>
            <td class="party-label">Nama Sekolah 3T</td>
            <td class="party-colon">:</td>
            <td><strong>{{ $school->school_name }}</strong> (NPSN: {{ $school->npsn ?: '—' }})</td>
        </tr>
        <tr>
            <td class="party-label">Nama Perwakilan Penerima</td>
            <td class="party-colon">:</td>
            <td><strong>{{ $bast->school_representative }}</strong>, <em>{{ $bast->school_representative_role }}</em></td>
        </tr>
        <tr>
            <td class="party-label">Wilayah & Alamat Sekolah</td>
            <td class="party-colon">:</td>
            <td>
                {{ $school->address }}, {{ $school->district ? 'Distrik/Kec. ' . $school->district . ', ' : '' }}
                {{ $school->regency?->name }}, {{ $school->province?->name }}
                @if($school->latitude && $school->longitude)
                    <br><span class="mono" style="font-size: 9.5px; color: #555;">Koordinat Geografis: {{ $school->latitude }}, {{ $school->longitude }}</span>
                @endif
            </td>
        </tr>
    </table>

    <div class="section-box">
        Dengan disaksikan oleh Pengelola Platform <strong>SambungAsa</strong>, Pihak Pertama telah menyerahkan kepada Pihak Kedua, dan Pihak Kedua telah menerima bantuan pendidikan non-tunai dengan rincian sebagai berikut:
    </div>

    <!-- Assistance Details Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 18%;">Kode Pelacakan</th>
                <th style="width: 28%;">Uraian Kebutuhan / Bantuan</th>
                <th style="width: 18%;">Kategori & Jenis</th>
                <th style="width: 12%;">Jumlah</th>
                <th style="width: 24%;">Kondisi & Catatan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="mono"><strong>{{ $pledge->tracking_code }}</strong></td>
                <td>
                    <strong>{{ $pledge->need->title }}</strong><br>
                    <span style="font-size: 9.5px; color: #555;">{{ $bast->item_summary }}</span>
                </td>
                <td>
                    {{ $pledge->need->category?->name ?? 'Pendidikan' }}<br>
                    <span style="font-size: 9.5px; color: #555;">{{ $pledge->need->assistance_type === 'material' ? 'Barang Fisik (Material)' : 'Relawan / Pelatihan' }}</span>
                </td>
                <td><strong>{{ $pledge->quantity }} {{ $pledge->need->unit }}</strong></td>
                <td>{{ $bast->condition_notes ?: 'Diterima lengkap dalam kondisi baik dan layak pakai.' }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-box">
        <strong>Pernyataan Resmi:</strong><br>
        1. Penyaluran bantuan dilaksanakan secara langsung tanpa perantara transaksi uang melalui platform SambungAsa.<br>
        2. Pihak Kedua menyatakan telah memeriksa kuantitas dan kondisi bantuan tersebut di atas serta bertanggung jawab menggunakannya sepenuhnya untuk mendukung kegiatan belajar-mengajar di {{ $school->school_name }}.<br>
        3. Berita Acara Serah Terima ini dibuat secara sah sebagai dokumen pertanggungjawaban publik dan arsip transparansi platform SambungAsa.
    </div>

    <!-- Digital Validation Stamp -->
    <div class="verification-box">
        <strong>VALIDASI DOKUMEN DIGITAL SAMBUNGASA</strong><br>
        Kode Verifikasi: <span class="mono"><strong>{{ $bast->verification_code }}</strong></span> &nbsp;|&nbsp;
        Diterbitkan Otomatis: {{ $bast->generated_at->format('d/m/Y H:i') }} WIB &nbsp;|&nbsp;
        Pengesah Platform: {{ $bast->generator?->name ?? 'Administrator SambungAsa' }}
    </div>

    <!-- Signatures -->
    <table class="sig-table">
        <tr>
            <td>
                <strong>PIHAK PERTAMA</strong><br>
                Donatur / Mitra Kontributor
                <div class="sig-space"></div>
                <div class="sig-name">{{ $bast->donor_representative }}</div>
                <div class="sig-role">{{ $bast->donor_organization ?: 'Kontributor SambungAsa' }}</div>
            </td>
            <td>
                <strong>MENGETAHUI / PENGESAH</strong><br>
                Pengelola Platform SambungAsa
                <div class="sig-space"></div>
                <div class="sig-name">{{ $bast->generator?->name ?? 'Administrator SambungAsa' }}</div>
                <div class="sig-role">Administrator Verifikator 3T</div>
            </td>
            <td>
                <strong>PIHAK KEDUA</strong><br>
                Perwakilan Penerima Sekolah 3T
                <div class="sig-space"></div>
                <div class="sig-name">{{ $bast->school_representative }}</div>
                <div class="sig-role">{{ $bast->school_representative_role }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
