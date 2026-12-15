# JOBSHEET ASESMEN AKHIR SEMESTER (TERISI)
**SMKN 1 DEPOK • KONSENTRASI KEAHLIAN PPLG • TAHUN AJARAN 2026/2027**  
*Asesmen Berbasis Proyek (Project-Based Assessment) — Pengembangan Aplikasi Web*

---

## Informasi Pelaksanaan Asesmen

| Komponen | Keterangan |
| :--- | :--- |
| **Mata Pelajaran** | Konsentrasi Keahlian PPLG (Pemrograman Web) |
| **Kelas / Fase** | `XII PPLG [Isi Kelas] / Fase F` |
| **Bentuk Asesmen** | Penilaian Akhir Semester Berbasis Proyek (Mandiri) |
| **Basis Proyek** | Aplikasi Web Proyek PKL (Lanjutan / Penyempurnaan) — **FloraMetrics** |
| **Stack Teknologi** | HTML5, CSS3 (Tailwind CSS v4), JavaScript (Vite 8, Chart.js), PHP 8.3 (Laravel 13), SQLite / MySQL 8.0 (Laragon) |

---

## Checklist Pemenuhan Ketentuan Teknis & Produk Akhir (Bagian II & III)

### 1. Spesifikasi Teknis Aplikasi Web
- [x] **Arsitektur & Keamanan Backend:** Struktur modular Laravel (`app/Http/Controllers`, `app/Models`, `app/Services`, `resources/views`), autentikasi 3 role (`lead_analyst`, `researcher`, `sourcing_specialist`), hashing kata sandi Bcrypt (`Hash::make`), dan proteksi halaman internal melalui middleware `auth`.
- [x] **Basis Data Relasional (5 Tabel):** `users`, `botanical_categories`, `plant_analyses`, `analysis_notes`, dan `sourcing_batches` terhubung dengan Primary Key & Foreign Key, serta kueri `INNER JOIN`, `LEFT JOIN`, `WHERE`, dan `GROUP BY` pada `DashboardController`.
- [x] **Antarmuka & Modul Pelaporan:** Responsif (Tailwind CSS v4), validasi sisi klien & server, pencarian/filter multi-kriteria, switch view Kartu/Tabel, *Live Simulator*, ekspor CSV, serta mode cetak PDF (`@media print`).

### 2. Unggahan Repositori GitHub *(Siap diunggah)*
- [ ] **Visibilitas Repositori:** Buat repositori GitHub **Public** lalu *push* seluruh isi folder `D:\laragon\www\florametrics`.
- [x] **Berkas `database.sql`:** Sudah tersedia di root proyek (`D:\laragon\www\florametrics\database.sql`) beserta struktur 5 tabel & data sampel.
- [x] **Berkas `README.md`:** Sudah tersedia di root proyek memuat judul aplikasi, ringkasan fitur, daftar 3 akun uji tiap role, dan panduan instalasi Laragon.

### 3. Penyusunan & Penamaan Berkas Laporan PDF
- [x] **Isi Laporan Lengkap (Bab I–V & Lampiran):** Sudah disusun di `LAPORAN_PAS_FLORAMETRICS.md`.
- **Format Penamaan Berkas PDF:**  
  `PAS_XII-PPLG_[Kelas]_[NamaLengkap]_FloraMetrics.pdf`  
  *(Contoh: `PAS_XII-PPLG_1_BudiSantoso_FloraMetrics.pdf`)*

---

## V. LEMBAR VERIFIKASI & PENGESAHAN PAS (SIAP DIISI)

| Identitas Peserta Didik | Keterangan | Verifikasi & Penilaian Produk Akhir | Keterangan |
| :--- | :--- | :--- | :--- |
| **Nama Lengkap** | `[Isi Nama Lengkap Siswa]` | **Judul Aplikasi** | **FloraMetrics** — Web Analisis Pasar & Kelayakan Ekspor Tanaman |
| **NIS / NISN** | `[Isi NIS / NISN]` | **Tautan GitHub** | `[Kosong — akan diisi setelah repositori GitHub dibuat]` |
| **Kelas** | `XII PPLG [Isi Kelas]` | **Kelengkapan** | `[x] Laporan PDF` &nbsp; `[ ] Repo & SQL` *(centang setelah push GitHub)* |
| **Catatan Evaluasi Guru Pengampu** | *(Diisi oleh Guru Pengampu)* | **Nilai Akhir PAS** | `_________ / 100` *(Diisi oleh Guru Pengampu)* |
| | | **Status** | `[ ] Tuntas` &nbsp; `[ ] Perbaikan` *(Diisi oleh Guru Pengampu)* |

<br>

Depok, `15 Desember 2026` *(sesuaikan tanggal pengumpulan)*  
Guru Pengampu Mata Pelajaran,

<br><br>

**( Siska Rahmadani )**
