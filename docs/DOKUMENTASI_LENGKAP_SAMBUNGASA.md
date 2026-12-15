# Dokumentasi Lengkap Aplikasi Web **SambungAsa**

> Dokumen ini merupakan rangkuman menyeluruh mengenai konsep aplikasi, *tech stack*, daftar kebutuhan fungsional (**F-01 s/d F-24** beserta fitur pengembangan lanjutan), struktur database, alur pengguna, serta panduan teknis **SambungAsa**.

---

## 1. Tentang Website SambungAsa

**SambungAsa** adalah platform web responsif berbasis transparansi dan gotong royong yang menghubungkan **sekolah-sekolah di wilayah Tertinggal, Terdepan, dan Terluar (3T)** di Indonesia—dengan fokus prioritas pada **Papua, Kalimantan, dan Sulawesi**—bersama **donatur, relawan pengajar, dan organisasi mitra**.

### Prinsip & Batasan Utama Platform
* **Bukan Marketplace & Non-Tunai**: SambungAsa **tidak memproses transaksi uang, pembayaran, ataupun donasi dana tunai**. Seluruh bantuan disalurkan langsung dalam bentuk **barang fisik (material)** maupun **misi relawan/pelatihan (non-material)** ke sekolah sasaran.
* **Transparansi & Akuntabilitas**: Setiap komitmen bantuan (*pledge*) memiliki kode pelacakan unik (`SA-YYYYMM-XXXX`), riwayat status bertahap, arsip bukti privat (resi, foto serah terima), serta dokumen resmi **Berita Acara Serah Terima (BAST)** dalam format PDF.
* **Dampak Sosial**: Mendukung **SDGs 10: Berkurangnya Kesenjangan** melalui pemerataan akses fasilitas dan tenaga pendidik di daerah tapal batas.
* **Mode Online Database (Non-PWA)**: Fitur mode offline/PWA (**F-23**) secara eksplisit dikeluarkan dari cakupan sistem agar seluruh status kuota, pelacakan, dan verifikasi selalu akurat secara *real-time* ke database server.

---

## 2. Tech Stack & Spesifikasi Teknis

| Komponen | Teknologi / Versi | Keterangan |
|---|---|---|
| **Bahasa Pemrograman** | **PHP ^8.1** (berjalan di **PHP 8.1.10** via Laragon) | Backend logic, Eloquent ORM, Blade rendering |
| **Framework Backend** | **Laravel 10.50.4** | MVC, Routing, Auth, Middleware, Validation, Mail |
| **Database** | **MySQL** (`sambungasa` & `sambungasa_test`) | 15 tabel relasional dengan *foreign key* & transaksi DB |
| **Frontend & Styling** | **Laravel Blade + Vanilla CSS** (`public/css/sambungasa.css`) | Ringan (~16KB+ custom CSS), responsif, desain editorial hangat |
| **Peta Interaktif** | **Leaflet.js 1.9.4 + OpenStreetMap & Nominatim** | Pemilihan titik koordinat sekolah (`latitude`, `longitude`) |
| **Generator PDF** | **barryvdh/laravel-dompdf ^3.1** | Pembuatan dokumen resmi BAST format A4 PDF otomatis |
| **Notifikasi Email** | **Laravel Mail (SMTP / Log / Array)** | Pengiriman email otomatis saat aktivitas penting terjadi |
| **Pengujian Otomatis** | **PHPUnit 10.5** (`php artisan test`) | **47 test cases (160 assertions)** |

---

## 3. Daftar Kebutuhan Fungsional (F-01 s/d F-24)

Total terdapat **24 Functional Requirements (F-01 s/d F-24)** dengan **23 fitur aktif terimplementasi** dan **1 fitur dikecualikan sesuai scope (F-23)**:

| ID | Nama Fitur | Deskripsi Singkat | Status |
|:---:|---|---|:---:|
| **F-01** | **Manajemen Profil Sekolah 3T** | Sekolah mengisi profil, NPSN, alamat, jumlah guru/siswa, serta memilih koordinat `latitude` & `longitude` melalui **peta interaktif Leaflet**. | `DONE` |
| **F-02** | **Profil Donatur / Relawan / Organisasi** | Kontributor melengkapi identitas, kontak, data organisasi/yayasan, serta keahlian/ketersediaan relawan. | `DONE` |
| **F-03** | **Verifikasi Akun Pengguna** | Admin meninjau akun pendaftar, menyetujui (`active`), menolak dengan alasan (`rejected`), atau menonaktifkan sementara (`suspended`). | `DONE` |
| **F-04** | **Verifikasi Lokasi 3T Sekolah** | Admin memvalidasi lokasi sekolah terhadap referensi wilayah 3T resmi (`regions`) dan memverifikasi titik koordinat pada peta. | `DONE` |
| **F-05** | **CRUD Kebutuhan Sekolah** | Sekolah terverifikasi dapat membuat, mengubah, menutup, atau menghapus daftar kebutuhan (penghapusan diblokir jika ada *pledge* aktif). | `DONE` |
| **F-06** | **Kategorisasi Kebutuhan** | Pengelompokan kebutuhan (Buku, Komputer/IT, Fasilitas, Pelatihan, Relawan, Lainnya) melalui tabel `need_categories`. | `DONE` |
| **F-07** | **Prioritas Kebutuhan** | Penetapan tingkat urgensi kebutuhan: `rendah`, `sedang`, `tinggi`, dan `mendesak`. | `DONE` |
| **F-08** | **Pencarian & Filter Kebutuhan** | Pencarian kata kunci serta filter berdasarkan wilayah/pulau, kategori, dan tingkat prioritas pada direktori publik. | `DONE` |
| **F-09** | **Halaman Detail Kebutuhan Publik** | Menampilkan detail kebutuhan, profil sekolah terverifikasi, progres pemenuhan, dan modal pengajuan komitmen bantuan. | `DONE` |
| **F-10** | **Pengajuan Bantuan (Pledge)** | Donatur/relawan mengajukan komitmen jumlah bantuan, catatan, dan estimasi waktu penyaluran (dilengkapi *pessimistic locking* anti *over-pledge*). | `DONE` |
| **F-11** | **Verifikasi Pengajuan Bantuan** | Admin meninjau komitmen bantuan yang masuk untuk disetujui (`verified`) atau ditolak dengan alasan (`rejected`). | `DONE` |
| **F-12** | **Manajemen Status Bantuan** | Alur status terkontrol (*state machine*): `submitted` → `verified` → `in_delivery` → `received` → `completed`. | `DONE` |
| **F-13** | **Upload Bukti Penyaluran Privat** | Unggah resi pengiriman, foto serah terima, dan BAST (maks 5MB; JPG/PNG/PDF) ke `storage/app/private/evidence/` dengan proteksi anti-IDOR (`403`). | `DONE` |
| **F-14** | **Konfirmasi Penerimaan Sekolah** | Pihak sekolah mengonfirmasi bantuan fisik/kegiatan telah tiba beserta nama penerima dan kondisi barang. | `DONE` |
| **F-15** | **Pembaruan Otomatis Kebutuhan** | Akumulasi `quantity_fulfilled` dan perubahan status kebutuhan menjadi `fulfilled` secara otomatis saat bantuan selesai (`completed`). | `DONE` |
| **F-16** | **Kode Tracking Unik** | Pembuatan kode pelacakan unik otomatis berformat `SA-YYYYMM-XXXX` pada setiap komitmen bantuan. | `DONE` |
| **F-17** | **Dashboard Statistik & Dampak** | Halaman statistik publik (`/statistics`) yang menghitung agregasi riil langsung dari database. | `DONE` |
| **F-18** | **Manajemen Referensi Wilayah 3T** | Katalog direktori provinsi dan kabupaten/kota sasaran 3T (`/regions`) di Papua, Kalimantan, dan Sulawesi. | `DONE` |
| **F-19** | **Direktori Sekolah Publik** | Daftar sekolah 3T terverifikasi (`/schools`) beserta detail profil, peta lokasi, dan kebutuhan aktifnya. | `DONE` |
| **F-20** | **Manajemen Pengguna oleh Admin** | Portal admin untuk pencarian, filter status/peran, verifikasi, suspend, dan aktivasi ulang akun pengguna. | `DONE` |
| **F-21** | **Notifikasi Internal & Email Otomatis** | Notifikasi *in-app* pada `/notifications` sekaligus **pengiriman email otomatis** (`ActivityNotificationMail`) untuk seluruh aktivitas penting. | `DONE` |
| **F-22** | **Laporan & Ekspor CSV** | Rekapitulasi laporan penyaluran di portal admin dengan filter multi-kriteria dan ekspor CSV (UTF-8 BOM + sanitasi *formula injection*). | `DONE` |
| **F-23** | **Mode Offline (PWA Cache)** | Service worker, manifest PWA, dan IndexedDB offline cache. | **EXCLUDED** |
| **F-24** | **Audit Trail (Log Aktivitas)** | Pencatatan seluruh aktivitas penting (user, aksi, entitas, IP address, user agent, waktu) pada `/admin/activity-logs`. | `DONE` |

### Fitur Pengembangan Lanjutan (Terintegrasi)
1. **Peta Interaktif Lokasi Sekolah (`Leaflet.js`)**: Pemilih koordinat interaktif di [`school/profile.blade.php`](file:///c:/Users/Dale%20Carnegie/Downloads/SambungAsa/resources/views/school/profile.blade.php) dengan fitur klik/geser pin, pencarian Nominatim, deteksi GPS, dan tampilan peta *read-only* di profil publik & verifikasi admin.
2. **Notifikasi Email Otomatis**: Dipicu otomatis melalui [`EmailNotificationService.php`](file:///c:/Users/Dale%20Carnegie/Downloads/SambungAsa/app/Services/EmailNotificationService.php) saat `Notification` dibuat.
3. **Pembuatan Dokumen BAST PDF Otomatis**: Melalui [`BastGeneratorService.php`](file:///c:/Users/Dale%20Carnegie/Downloads/SambungAsa/app/Services/BastGeneratorService.php) & [`BastController.php`](file:///c:/Users/Dale%20Carnegie/Downloads/SambungAsa/app/Http/Controllers/BastController.php) (dapat dibuat 1-klik oleh admin maupun otomatis saat komitmen berstatus `completed`), lengkap dengan nomor surat resmi, kode verifikasi digital, arsip privat, pratinjau cetak, dan unduhan PDF.

---

## 4. Kebutuhan Non-Fungsional (NF-01 s/d NF-10)

* **NF-01 (Performa)**: CSS ringan tanpa *runtime bundler* berat, paginasi daftar 10–15 item per halaman.
* **NF-02 (Online Mode)**: Seluruh status transaksi dan kuota kebutuhan tervalidasi langsung ke database server.
* **NF-03 (Keamanan)**: Password hashing Bcrypt, proteksi CSRF, Eloquent parameterized queries, proteksi IDOR pada berkas bukti & BAST, serta sanitasi CSV *formula injection*.
* **NF-04 (Keandalan Transaksi)**: Penggunaan `DB::transaction` dan `lockForUpdate()` saat pengajuan *pledge* untuk mencegah *race condition*.
* **NF-05 (Skalabilitas)**: Data wilayah (`regions`) dan kategori (`need_categories`) dinamis berbasis relasi database.
* **NF-06 & NF-07 (Kompatibilitas & Responsif)**: Mendukung peramban modern serta tampilan responsif desktop, tablet, dan ponsel.
* **NF-08 (Privasi Data)**: Dokumen bukti & BAST disimpan di `storage/app/private/evidence/` dan hanya dapat diakses oleh pihak berwenang.
* **NF-09 (Usability)**: Seluruh antarmuka, label, validasi, dan notifikasi menggunakan Bahasa Indonesia.
* **NF-10 (Maintainability)**: Struktur MVC rapi, migrasi terurut, dokumentasi lengkap, dan *automated test suite*.

---

## 5. Struktur Database & Model Eloquent

Database MySQL (`sambungasa`) memiliki **15 tabel** (termasuk tabel bawaan Laravel & tabel domain SambungAsa) dengan **13 Model Eloquent** utama di `app/Models/`:

1. `users` (`User`) — Akun pengguna dengan peran `admin`, `school`, `contributor` dan status `pending`, `active`, `rejected`, `suspended`.
2. `regions` (`Region`) — Referensi provinsi & kabupaten/kota beserta penanda wilayah 3T (`is_3t`, `island`).
3. `school_profiles` (`SchoolProfile`) — Data sekolah 3T, NPSN, alamat, `latitude`, `longitude`, dan status verifikasi 3T.
4. `contributor_profiles` (`ContributorProfile`) — Data donatur perorangan, relawan, atau organisasi/CSR.
5. `volunteer_profiles` (`VolunteerProfile`) — Kualifikasi pendidikan, keahlian, dan ketersediaan relawan.
6. `need_categories` (`NeedCategory`) — Kategori bantuan pendidikan.
7. `needs` (`Need`) — Daftar kebutuhan sekolah (`quantity_required`, `quantity_fulfilled`, `priority`, `status`).
8. `pledges` (`Pledge`) — Komitmen bantuan dengan `tracking_code` unik (`SA-YYYYMM-XXXX`) dan status penyaluran.
9. `tracking_logs` (`TrackingLog`) — Riwayat kronologis perpindahan status dan lokasi bantuan.
10. `evidence_files` (`EvidenceFile`) — Arsip privat resi, foto dokumentasi, laporan kegiatan, dan BAST.
11. `bast_documents` (`BastDocument`) — Metadata resmi dokumen BAST otomatis (`bast_number`, `verification_code`, `handover_date`, dll).
12. `notifications` (`Notification`) — Notifikasi *in-app* dan pemicu pengiriman email otomatis.
13. `activity_logs` (`ActivityLog`) — Jejak audit sistem (aksi, entitas, IP address, user agent).

---

## 6. Peran Pengguna (Roles) & Alur Utama

1. **Publik (Tanpa Login)**:
   * Melihat beranda (`/`), mencari kebutuhan (`/needs`), melihat direktori sekolah (`/schools`), wilayah 3T (`/regions`), dan statistik dampak (`/statistics`).
2. **Pengelola Sekolah 3T (`role: school`)**:
   * Mendaftar → Melengkapi profil & memilih koordinat peta (`/school/profile`) → Diverifikasi Admin sebagai sekolah 3T → Mengajukan kebutuhan (`/school/needs`) → Memantau bantuan masuk & mengonfirmasi penerimaan (`/school/pledges`) → Mengunggah foto/bukti & mengunduh BAST resmi.
3. **Donatur / Relawan / Organisasi (`role: contributor`)**:
   * Mendaftar → Melengkapi profil (`/contributor/profile`) → Memilih kebutuhan & mengajukan komitmen bantuan (*pledge*) → Mengunggah resi pengiriman/dokumentasi → Memantau pelacakan & mengunduh BAST resmi.
4. **Administrator (`role: admin`)**:
   * Memverifikasi akun pengguna (`/admin/users`) & lokasi sekolah 3T (`/admin/schools`) → Memoderasi kebutuhan (`/admin/needs`) → Menyetujui/memantau *pledge* & transisi status (`/admin/pledges`) → Menerbitkan BAST PDF otomatis → Mengakses laporan CSV (`/admin/reports`) & audit log (`/admin/activity-logs`).

---

## 7. Panduan Menjalankan & Pengujian

* **Menjalankan Server Lokal (Laragon PHP 8.1)**:
  ```bash
  .\artisan.bat serve --port=8001
  ```
  Atau dengan IP spesifik:
  ```bash
  .\artisan.bat serve --host=10.211.129.76 --port=8000
  ```
* **Menjalankan Migrasi Database**:
  ```bash
  .\artisan.bat migrate
  ```
* **Menjalankan Pengujian Otomatis (`PHPUnit`)**:
  ```bash
  .\artisan.bat test
  ```
  *(Status terakhir: **47 passed, 160 assertions**).*
