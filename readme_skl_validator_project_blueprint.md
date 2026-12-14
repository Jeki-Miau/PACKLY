# SKL-Validator: Automated Multi-Artifact Linter & Submission Hub

Platform manajemen dan validasi otomatis berbasis web untuk mengatasi problematika pengumpulan proyek digital/SKL (Syarat Kelulusan) dan UKK (Uji Kompetensi Keahlian) bagi murid jurusan IT (RPL, TKJ, DKV).

---

## 1. Latar Belakang & Problematika (Hasil Riset)

Berdasarkan riset terhadap kendala yang dihadapi murid IT saat mengumpulkan proyek digital SKL, ditemukan lima akar masalah utama:

1. **Kegagalan Standarisasi Multi-Artefak:** Murid sering salah dalam format penamaan file, mengunggah video demonstrasi berukuran ratusan MB tanpa kompresi, atau lupa melampirkan komponen wajib sesuai rubrik sekolah.
2. **Hilangnya Jejak Dokumentasi Revisi (*Before-After*):** Murid kesulitan menyusun bab revisi pasca-sidang karena tidak menyimpan tangkapan layar (*screenshot*) kondisi aplikasi sebelum diperbaiki maupun riwayat perubahan kode.
3. **Ketidakadilan Kerja Kelompok (*Free Rider*):** Guru pembimbing kesulitan mengukur kontribusi nyata masing-masing anggota tim secara objektif dan mencegah penumpukan pekerjaan di akhir tenggat (*prokrastinasi*).
4. **Dilema Integritas AI & Orisinalitas Karya:** Ketergantungan terhadap *copy-paste* kode dari AI tanpa pemahaman serta potensi sengketa keaslian karya saat sidang berlangsung.
5. **Kendala Infrastruktur & Koordinasi Jarak Jauh:** Keterbatasan spesifikasi laptop murid, koneksi internet yang tidak stabil saat mengunggah file besar, serta bentrok jadwal bimbingan tatap muka akibat pelaksanaan PKL di luar kota.

---

## 2. Perbandingan 5 Pilar Solusi Inovatif

Untuk menjawab masalah di atas, dirancang 5 modul solusi dengan analisis *trade-off* sebagai berikut:

| Modul Solusi | Masalah yang Diatasi | Fitur Utama | Prioritas & Peran |
| :--- | :--- | :--- | :--- |
| **1. Mesin Validasi & Otomatisasi Multi-Artefak** | Salah nama file, ukuran video membengkak, dokumen revisi berantakan. | *Auto-Bundler & Linter* (validasi metadata video, *auto-rename* baku, kompresi server-side) & Generator Laporan Revisi otomatis. | **MVP Utama (Painkiller)** |
| **2. Pelacak Milestone & Anti Free Rider** | Prokrastinasi dan anggota kelompok yang menumpang nama. | Integrasi Webhook GitHub/GitLab & Figma untuk menarik metrik kontribusi asli + pengingat otomatis WhatsApp/Email. | **Fase 2 (Khusus Proyek Tim)** |
| **3. Proof-of-Work & Transparansi AI** | *Copy-paste* AI mentah dan sengketa keaslian karya. | *AI Prompt & Debugging Log* serta pencatatan riwayat pengerjaan berbasis *timestamp*. | **Fase 2 (Validasi Sidang)** |
| **4. Mode Ringan & Offline-First** | Laptop spek pas-pasan dan koneksi internet putus-nyambung. | Antarmuka hemat RAM dan *Chunked Upload & Resume* (unggah terpotong agar tidak mengulang dari 0%). | **Infrastruktur Pendukung** |
| **5. Dasbor Verifikasi Berlapis** | Koordinasi bimbingan jarak jauh saat PKL dan birokrasi manual. | Bimbingan asinkron berbasis tiket komentar dan Kartu Kelayakan Sidang Digital ber-QR Code. | **Fase 1 (Adopsi Manajemen)** |

> **Catatan Arsitektur Penting:** Kompresi video tidak dilakukan di sisi peramban (*browser*) murid karena berisiko membuat laptop berspesifikasi rendah mengalami *crash*. Sebagai gantinya, klien melakukan *Chunked Upload* dan pemrosesan video dijalankan secara asinkron di *server* (*Background Queue Worker*).

---

## 3. Fokus Pengembangan Utama: Modul 1 (SKL-Validator)

**SKL-Validator** bertindak sebagai *Automated CI/CD Pipeline* untuk berkas ujian murid sebelum dinyatakan layak sidang atau lulus.

### Fitur Inti & Fitur Tingkat Lanjut (*Advance*)
* **Automated Live-URL & GitHub Health Check:** Memastikan tautan *Live Demo* merespons status `HTTP 200 OK` dan repositori GitHub bersifat publik serta memiliki `README.md`.
* **Deep Video & Audio Stream Linter (`FFprobe`):** Memeriksa durasi video sesuai rubrik, resolusi minimal 720p, serta **mendeteksi keberadaan trek audio** agar murid tidak mengumpulkan video demo bisu.
* **Server-Side Transcoder & Identity Watermark (`FFmpeg`):** Mengompresi video ke format H.264 (CRF 26–28) dan menyematkan *watermark* otomatis (NISN, Nama Murid, Tanggal Unggah) untuk mencegah klaim ulang video antarangkatan.
* **Git Commit Diff & Automated Revision Report:** Menarik potongan kode yang berubah (*git diff*) langsung dari GitHub API berdasarkan *Commit SHA* dan merendernya bersama gambar *before-after* ke dalam dokumen laporan berformat `.docx` dan `.pdf`.
* **One-Click ZIP Archiver & SHA-256 Manifest:** Mengubah nama seluruh berkas sesuai pola baku sekolah (misal: `[NISN]_[Nama]_[Proyek].zip`) dan menyertakan `manifest.json` berisi *checksum* SHA-256 untuk keutuhan arsip akreditasi.
* **Dynamic Rule Engine:** Antarmuka bagi Ketua Program Keahlian (Kaprog) untuk mengatur pola penamaan, batas durasi video, dan syarat artefak tiap jurusan tanpa mengubah kode.

---

## 4. Arsitektur Teknis & Tech Stack

### Alur Pemrosesan (*Asynchronous Pipeline*)
```text
[Browser Murid: Pre-check JS + Chunked Upload]
       │ (Potongan file 2-5 MB)
       ▼
[Laravel Endpoint: Chunk Assembler] ──► Temporary Storage
       │
       ▼ (Dispatch ke Queue Worker)
┌──────────────────────────────────────────────────────────┐
│  1. InspectVideoArtifactJob : Cek FFprobe & HTTP URL     │
│  2. TranscodeAndWatermarkJob: Kompres H.264 + Watermark  │
│  3. GenerateRevisionReportJob: Tarik Git Diff -> PDF/DOCX│
│  4. BuildSubmissionBundleJob: Auto-Rename + ZIP + SHA256 │
└──────────────────────────────────────────────────────────┘
       │
       ▼
[Permanent Storage: Google Drive Institusi / S3]
```

### Tumpukan Teknologi (*Tech Stack*)
* **Backend Framework:** Laravel 11/12 (Queues, Jobs, Filesystem Abstraction)
* **Frontend & UI:** Blade / Inertia + Tailwind CSS (Antarmuka ringan *status-driven*)
* **Media Processing:** `pbmedia/laravel-ffmpeg` (FFmpeg & FFprobe)
* **Document Generator:** `phpoffice/phpword` & `spatie/browsershot`
* **Integrasi API:** GitHub REST API, Google OAuth, Google Drive API (`flysystem-google-drive-ext`)

---

## 5. Skema Database Utama (ERD)

1. **`submission_rules`**: Menyimpan konfigurasi aturan per jurusan (`department_code`, `naming_pattern`, `max_video_mb`, `min_video_sec`, `max_video_sec`, `required_artifacts` JSON).
2. **`projects`**: Data induk proyek murid (`user_id`, `rule_id`, `title`, `repo_url`, `live_url`, `status`, `readiness_score`).
3. **`project_artifacts`**: Menyimpan berkas unggahan dan hasil validasi (`project_id`, `type`, `original_filename`, `standardized_filename`, `storage_path`, `sha256_hash`, `linter_status`, `linter_notes`).
4. **`revision_tickets`**: Log revisi sidang (`project_id`, `examiner_name`, `issue_description`, `before_image_path`, `after_image_path`, `github_commit_sha`, `code_diff_snippet`, `is_resolved`).

---

## 6. Rencana Eksekusi MVP (4 Minggu)

* **Minggu 1 — Fondasi & Rule Engine:** Autentikasi Google OAuth, migrasi database, dan halaman admin untuk konfigurasi aturan pengumpulan per jurusan.
* **Minggu 2 — Chunked Upload & Basic Linter:** Implementasi unggah file besar tahan putus koneksi, pengecekan status URL *Live Demo*, dan validasi repositori GitHub.
* **Minggu 3 — Queue Worker FFmpeg & Bundler:** Pemrosesan latar belakang untuk validasi trek audio video, kompresi H.264, *watermarking*, serta pembuatan arsip ZIP otomatis.
* **Minggu 4 — Generator Laporan Revisi & Uji Coba:** Integrasi penarik *Git Diff* menjadi dokumen PDF/DOCX siap cetak dan uji coba percontohan (*pilot project*) pada satu kelas/angkatan.