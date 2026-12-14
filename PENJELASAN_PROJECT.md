# Panduan Santai Mengenal Project **SKL-Validator** (`packly`) 🚀

Halo! Selamat datang di panduan **paling santai dan anti-pusing** buat memahami isi project ini. Nggak perlu jago ngoding atau paham istilah IT yang ribet—di sini semuanya dijelasin pakai bahasa sehari-hari!

---

## 1. Kenalan Dulu: Ini Aplikasi Apa Sih?

Secara singkat, project ini bernama **SKL-Validator** (dibangun pakai teknologi web bernama **Laravel**).

Kalau dibayangin di dunia nyata, aplikasi ini tuh kayak **"Asisten Pribadi + Satpam Otomatis"** buat anak-anak SMK jurusan IT (**RPL, TKJ, DKV**) pas mereka mau ngumpulin tugas akhir atau syarat kelulusan (**SKL** / **UKK**).

Biasanya, pas musim pengumpulan tugas akhir, murid dan guru sering pusing gara-gara hal-hal sepele:
- Salah kasih nama file (misalnya dinamain `tugas_final_beneran_fix2.mp4`, padahal sekolah minta format `[NISN]_[NAMA]_[PROYEK]`).
- Ngumpulin video demo yang ukurannya kegedean (ratusan MB), burem, atau **nggak ada suaranya (bisu)**.
- Ngaku udah bikin website, tapi pas dibuka guru penguji ternyata **link-nya mati / error**.
- Internet di rumah putus-nyambung, jadi pas upload file gede gagal melulu dan harus ngulang dari `0%`.
- Abis sidang dapet revisi, eh pas disuruh bikin laporan revisi malah bingung karena lupa screenshot tampilan **sebelum** dan **sesudah** diperbaiki.

Nah, **SKL-Validator** hadir buat membereskan semua drama itu secara otomatis!

---

## 2. Siapa Aja yang Pakai Aplikasi Ini?

Di dalam aplikasi ini ada **3 peran (role)** utama, lengkap dengan akun demo yang bisa langsung dicoba:

1. **Murid (`Student`)**
   - *Contoh akun demo:* `rafi.rpl@smk-it.sch.id` (RPL) atau `nadia.tkj@smk-it.sch.id` (TKJ).
   - *Kerjanya:* Bikin data proyek, masukin link website & GitHub, upload video/dokumen, ngecek skor kesiapan, beresin revisi dari penguji, lalu download paket tugas rapi + Kartu QR Kelayakan Sidang.
2. **Guru Penguji (`Examiner`)**
   - *Contoh akun demo:* `penguji@smk-it.sch.id`.
   - *Kerjanya:* Ngelihat daftar proyek murid yang masuk, ngecek apakah semuanya udah lolos pengecekan otomatis, ngasih catatan revisi kalau ada yang kurang, dan nge-klik tombol **ACC / Layak Sidang**.
3. **Kaprog / Ketua Program Keahlian (`Kaprog`)**
   - *Contoh akun demo:* `kaprog@smk-it.sch.id`.
   - *Kerjanya:* Jadi "bos pengatur aturan". Kaprog bisa ngatur syarat kelulusan tiap jurusan (RPL, TKJ, DKV) lewat halaman **Rule Engine**—misalnya batas ukuran video, durasi minimal, format nama file, sampai file apa aja yang wajib dikumpulin—tanpa harus ngoding ulang!

---

## 3. Fitur-Fitur Kerennya (Versi Bahasa Manusia Biasa)

### A. Simulator Cek Kelayakan di Halaman Depan (`/`)
Sebelum login pun, pengunjung udah bisa nyobain **Simulator** di halaman depan. Tinggal masukin jurusan, durasi video, ukuran file, dan link proyek, nanti sistem langsung ngasih skor: **Layak Sidang**, **Perlu Perbaikan**, atau **Ditolak**.

### B. Upload File Gede Anti-Gagal (*Chunked & Resumable Upload*)
Pernah kesel lagi upload file 150 MB eh Wi-Fi mati di 90% terus harus ngulang dari awal?
Di aplikasi ini, file gede otomatis **dipotong-potong kecil** pas dikirim ke server. Kalau koneksi putus, bagian yang udah masuk tetap aman—tinggal lanjutin sisanya aja! Selain itu, laptop spek pas-pasan juga nggak bakal lemot atau *crash* karena kerja beratnya dipindah ke server, bukan di browser murid.

### C. "Satpam Otomatis" (*Health Check & Video Linter*)
Begitu murid masukin link dan upload file, sistem otomatis ngejalanin pemeriksaan ketat:
- **Cek Link Website (*Live URL*):** Sistem bakal "ngetuk pintu" website murid dan pastiin statusnya `HTTP 200 OK` (nyala lancar), bukan halaman error atau link lokal (`localhost`).
- **Cek Gudang Kode (*GitHub*):** Sistem ngecek apakah repositori GitHub-nya terbuka untuk umum (*public*) dan punya file panduan `README.md`.
- **Cek Video Pakai "Kaca Pembesar" (`FFprobe` & `FFmpeg`):**
  - Ngecek apakah ukuran MB dan durasinya sesuai aturan jurusan.
  - Ngecek resolusinya minimal **720p** (biar nggak burem pas ditonton penguji).
  - Ngecek **apakah ada trek suaranya** (biar murid nggak ngumpulin video demo bisu).
  - Bisa otomatis **mengompres (mengecilkan)** ukuran video di server dan menempelkan **Watermark Identitas** (NISN, Nama Murid, Tanggal) di video, supaya videonya nggak bisa dicuri atau diklaim ulang oleh adik kelas angkatan berikutnya!

### D. "Tukang Bungkus Kado" Sekali Klik (*One-Click ZIP Bundler*)
Kalau semua berkas udah siap, murid tinggal klik satu tombol untuk bikin **Bundle ZIP**:
- Semua nama file otomatis diubah jadi rapi sesuai pola sekolah (contoh: `[0074819201]_RAFI_PRATAMA_SMART_CANTEEN.zip`).
- Laporan revisi PDF otomatis ikut dimasukin ke dalam ZIP.
- Di dalamnya juga diselipin file `manifest.json` yang berisi kode sidik jari digital (**SHA-256**) untuk menjamin semua file itu asli dan nggak pernah diutak-atik (bagus banget buat arsip akreditasi sekolah).

### E. Tiket Revisi + Cetak Laporan Word & PDF Otomatis
Pas sidang atau bimbingan, penguji bisa bikin **Tiket Revisi**. Nah, murid tinggal:
1. Upload foto tampilan **Sebelum (*Before*)** dan **Sesudah (*After*)** diperbaiki.
2. Masukin kode perubahan dari GitHub (*Commit SHA*), nanti sistem bisa narik catatan perubahan kodenya (*Git Diff*) secara otomatis.
3. Klik export—voilà! Jadi deh dokumen **Laporan Revisi** resmi berformat **PDF** atau **Microsoft Word (`.docx`)** yang siap cetak!

### F. Kartu Kelayakan Sidang Digital + QR Code (`/verify/{token}`)
Begitu semua revisi kelar dan penguji nge-klik **Approve**, murid dapet **Kartu Kelayakan Sidang Digital** yang ada **QR Code**-nya.
Siapa pun (guru piket, penguji, atau panitia) tinggal scan QR Code itu pakai kamera HP, dan langsung kebuka halaman verifikasi publik yang nunjukin kalau proyek murid tersebut memang **resmi lolos dan asli**.

---

## 4. Alur Singkat dari Awal Sampai Lulus

Biar makin kebayang, ini urutan kejadiannya dari awal sampai akhir:

1. **Login / Pilih Demo:** Murid masuk ke aplikasi (bisa pakai akun sendiri atau klik tombol Demo Login di halaman `/login`).
2. **Buat Proyek:** Murid pilih jurusannya (`RPL`, `TKJ`, atau `DKV`), isi judul proyek, link GitHub, dan link Live Demo.
3. **Cek Kesehatan & Upload Berkas:** Murid klik cek link/GitHub, lalu upload file wajib (video demo, dokumentasi, source code, atau poster/presentasi untuk DKV).
4. **Sistem Memeriksa Otomatis:** Satpam otomatis ngasih skor kesiapan (`0–100`) dan ngasih tahu kalau ada yang kurang (misal: video kependekan atau tidak ada suara).
5. **Revisi (Kalau Ada):** Penguji ngasih tiket revisi -> Murid perbaiki, upload foto *Before-After*, dan cetak laporan revisi PDF/DOCX.
6. **ACC & Kartu QR:** Penguji klik setuju -> Murid dapet **Bundle ZIP** rapi dan **Kartu QR Layak Sidang**. Selesai! 🎉

---

## 5. Mengintip "Isi Dapur" Project (Biar Nggak Bingung Sama Nama Folder)

Kalau kamu buka folder project ini, ada banyak folder dengan nama bahasa Inggris. Anggap aja aplikasi ini kayak sebuah **Restoran**:

| Nama Folder / File | Perannya (Analogi Restoran) |
| :--- | :--- |
| `routes/web.php` | **Buku Menu & Resepsionis:** Mengatur kalau pengguna buka alamat URL tertentu (misal `/login` atau `/projects`), harus diarahkan ke bagian mana. |
| `app/Http/Controllers/` | **Pelayan:** Menerima permintaan dari pengguna (klik tombol, kirim form), lalu nyuruh koki bekerja dan nganterin hasilnya balik ke layar. |
| `app/Services/` | **Koki Utama:** Tempat kerja berat yang sebenarnya terjadi—ada `HealthCheckService` (cek link & GitHub), `MediaInspectorService` (cek video), `ChunkUploadService` (gabungin potongan file), `BundleBuilderService` (bikin ZIP), dan `RevisionReportService` (bikin PDF, Word DOCX, & QR Code). |
| `app/Jobs/` | **Asisten Koki di Belakang Layar:** Ngerjain tugas yang makan waktu lama (seperti cek video & bikin watermark) di belakang layar supaya tampilan web nggak nge-freeze. |
| `app/Models/` & `database/` | **Gudang & Buku Catatan:** Tempat nyimpen data pengguna, data proyek, file yang diupload, aturan jurusan, dan tiket revisi. |
| `resources/views/` | **Ruang Makan (Tampilan Web):** File HTML/Blade yang dilihat langsung oleh mata pengguna di browser. |
| `readme_skl_validator_project_blueprint.md` | **Cetak Biru (Blueprint):** Dokumen perencanaan awal kenapa dan bagaimana sistem ini dirancang. |

---

*Dibuat agar siapa pun—termasuk yang paling anti sama istilah teknis—bisa langsung paham fungsi, manfaat, dan cara kerja project **SKL-Validator** ini!* 😊
