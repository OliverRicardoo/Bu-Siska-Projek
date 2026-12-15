# LAPORAN PENILAIAN AKHIR SEMESTER (PROJECT-BASED)
**SMKN 1 DEPOK • KONSENTRASI KEAHLIAN PPLG • TAHUN AJARAN 2026/2027**  
*Dokumentasi Pengembangan Aplikasi Web Berbasis Proyek PKL: Analisis Sistem, Desain, Implementasi, dan Pengujian*

---

## A. IDENTITAS PROYEK & PENYUSUN

| Komponen Identitas | Keterangan Data |
| :--- | :--- |
| **Judul Aplikasi / Proyek** | **FloraMetrics** — Sistem Informasi Riset Pasar & Analisis Kelayakan Ekspor Tanaman Hias Berbasis Web |
| **Sumber / Basis Proyek** | Proyek Aplikasi Web PKL (Lanjutan / Penyempurnaan Mandiri) |
| **Mata Pelajaran** | Konsentrasi Keahlian PPLG (Pemrograman Web) — Penilaian Akhir Semester (Project-Based) |
| **Stack Teknologi** | HTML5, CSS3 (Tailwind CSS v4), JavaScript (Vite 8, Chart.js), PHP 8.3 (Laravel 13), SQLite / MySQL 8.0 (Laragon) |
| **Nama Siswa / Developer** | `[Isi Nama Lengkap Siswa]` |
| **NIS / NISN** | `[Isi Nomor Induk Siswa / NISN]` |
| **Kelas / Fase** | `XII PPLG [Isi Kelas] / Fase F` |
| **Guru Pengampu / Penguji** | Siska Rahmadani |
| **Satuan Pendidikan** | SMKN 1 Depok |

---

## B. RINGKASAN EKSEKUTIF (ABSTRAK)

Pencatatan riset pasar tanaman hias untuk peluang ekspor selama ini masih sering dilakukan secara manual dengan formulir statis tanpa perhitungan margin otomatis maupun pelacakan kesiapan karantina, sehingga menyulitkan tim dalam menentukan prioritas pengadaan (*sourcing*). Untuk mengatasi kendala tersebut, dikembangkan aplikasi web **FloraMetrics** yang menghadirkan kalkulator arbitrase harga IDR–USD secara *real-time*, mesin penilai kelayakan (*Viability Score* 0–100), pemetaan matriks 4-kuadran, perbandingan spesimen berdampingan, serta manajemen *batch* pengadaan. Aplikasi ini mendukung tiga peran pengguna (*Lead Botanical Analyst*, *Market Researcher*, dan *Sourcing & Export Specialist*) dengan arsitektur Laravel 13, Tailwind CSS v4, Chart.js, serta basis data relasional 5 tabel. Berdasarkan pengujian otomatis PHPUnit dan skenario *Black Box Testing*, seluruh fitur inti dan keamanan akses mencapai tingkat keberhasilan 100% (8 dari 8 skenario lulus).

---

## BAB I. ANALISIS SISTEM (REQUIREMENT & PROBLEM ANALYSIS)

### 1.1 Ringkasan Permasalahan & Solusi

| Aspek Analisis | Uraian Kondisi & Analisis |
| :--- | :--- |
| **Kondisi Saat Ini (As-Is)** | Riset pasar tanaman ekspor dicatat terpisah melalui formulir input sederhana dan dokumen *spreadsheet* tanpa kalkulasi margin otomatis, skor kelayakan terukur, maupun pencatatan *batch* pengadaan supplier. |
| **Permasalahan Utama** | Peneliti harus menghitung konversi kurs USD–IDR, biaya karantina, dan persentase margin secara manual; data tren Google Trends dan kompetisi *keyword* hanya berupa tangkapan layar gambar sehingga sulit disaring, dibandingkan, atau diekspor. |
| **Pihak Terdampak** | Tim Peneliti Pasar (*Market Researcher*), Analis Utama (*Lead Botanical Analyst*), dan Tim Pengadaan/Ekspor (*Sourcing Specialist*). |
| **Dampak Operasional** | Keputusan pemilihan tanaman prioritas memakan waktu lama, berisiko salah hitung margin keuntungan bersih, dan menyulitkan koordinasi status kesiapan dokumen *phytosanitary* antaranggota tim. |
| **Solusi yang Diusulkan (To-Be)** | Membangun aplikasi web **FloraMetrics** berbasis Laravel yang memiliki *Live Viability & Margin Simulator*, sistem skoring otomatis 5 parameter, katalog multi-tampilan (Kartu & Tabel), radar kelayakan 5 dimensi, matriks peluang 4-kuadran, catatan diskusi tim, pencatatan *batch* supplier, cetak PDF, dan ekspor CSV. |

### 1.2 Ruang Lingkup Proyek (Project Scope)

- **Termasuk dalam Proyek (In Scope):**
  1. Autentikasi multi-role (`login`, `register`, `logout`) dengan proteksi rute berbasis sesi (*middleware* `auth`).
  2. Dashboard ringkasan KPI dan grafik interaktif (*Bubble Chart* Viability vs Margin dan *Bar Chart* performa per kategori).
  3. Pengelolaan data analisis spesimen tanaman (CRUD lengkap) disertai unggah foto bukti riset dan simulator perhitungan profit & *Viability Score* *real-time*.
  4. Dossier lengkap spesimen: grafik *Radar* 5 dimensi, rincian arbitrase harga, checklist kesiapan ekspor, catatan review tim, dan pencatatan *batch* pengadaan supplier.
  5. Fitur lanjutan: filter & pencarian katalog, switch tampilan Kartu/Tabel, perbandingan hingga 4 spesimen, matriks 4-kuadran, ekspor CSV, dan cetak laporan (`@media print`).
- **Tidak Termasuk dalam Proyek (Out of Scope):**
  1. Integrasi *scraping* atau penarikan API otomatis langsung dari Etsy/Google Trends/e-Rank secara *real-time* (data tren dan harga diinput terstruktur oleh peneliti).
  2. Integrasi gerbang pembayaran (*payment gateway*) atau sistem akuntansi keuangan perusahaan secara penuh.

### 1.3 Identifikasi Aktor / Role Pengguna

| No | Aktor / Role | Deskripsi Peran | Kebutuhan Utama Sistem |
| :---: | :--- | :--- | :--- |
| 1 | **Lead Botanical Analyst** (`lead_analyst`) | Analis senior yang memvalidasi kualitas riset pasar dan menetapkan prioritas komoditas ekspor. | Monitoring dashboard KPI & matriks peluang, menyetujui/mengarsipkan status *workflow*, membandingkan spesimen, dan memberikan catatan persetujuan. |
| 2 | **Market Researcher** (`researcher`) | Peneliti lapangan/pasar yang mengumpulkan data harga lokal vs global, tren pencarian, dan foto bukti. | Input riset baru via Lab Simulator, unggah foto bukti, mengedit data riset, mencari/menyaring katalog, dan mengekspor laporan CSV/PDF. |
| 3 | **Sourcing & Export Specialist** (`sourcing_specialist`) | Spesialis pengadaan nursery dan dokumen karantina ekspor. | Memantau tanaman berstatus *Watchlist* / *Strong Buy*, memperbarui checklist kesiapan ekspor (*Phytosanitary*, media tanam, uji *packing*), dan mencatat *batch* pengadaan supplier. |

### 1.4 Spesifikasi Kebutuhan Perangkat Lunak (SRS)

#### A. Kebutuhan Fungsional (Functional Requirements)

| Kode | Role | Kebutuhan Fungsional | Prioritas | Kriteria Penerimaan (Acceptance Criteria) |
| :--- | :--- | :--- | :--- | :--- |
| **FR-01** | Semua Role | Autentikasi Login, Registrasi & Logout | Must | Pengguna dapat masuk menggunakan kredensial valid, akun baru dapat dibuat, dan pengguna tanpa sesi otomatis dialihkan ke `/login`. |
| **FR-02** | Semua Role | Dashboard Intelijen & Visualisasi Grafik | Must | Sistem menampilkan KPI ringkasan, *Bubble Chart* Viability vs Margin yang dapat diklik, serta grafik performa per kategori botani dari database. |
| **FR-03** | Semua Role | Pengelolaan Data Analisis Tanaman (CRUD + Upload Media) | Must | Pengguna dapat menambah, melihat, mengubah, dan menghapus data spesimen serta mengunggah foto bukti ke `storage/public`. |
| **FR-04** | Semua Role | Kalkulator Profit & Viability Score Otomatis | Must | Sistem menghitung *Gross Margin (%)*, *Net Profit (IDR)*, *Viability Score (0–100)*, dan label rekomendasi secara sinkron di klien (JS) dan server (`PlantScoringService`). |
| **FR-05** | Semua Role | Pencarian, Filter Multi-Kriteria & Switch View | Must | Pengguna dapat mencari teks, menyaring kategori/rekomendasi/watchlist, mengurutkan data, serta beralih antara tampilan Kartu dan Tabel. |
| **FR-06** | Lead / Sourcing | Checklist Kesiapan Ekspor, Catatan Tim & Batch Supplier | Must | Pengguna dapat memperbarui checklist karantina, mengirim catatan diskusi, dan mencatat *batch* pengadaan supplier dengan kode unik. |
| **FR-07** | Semua Role | Perbandingan Spesimen & Matriks 4-Kuadran | Should | Pengguna dapat membandingkan 2–4 spesimen secara berdampingan pada halaman `/compare` dan melihat pemetaan kuadran di `/matrix`. |
| **FR-08** | Semua Role | Ekspor Laporan CSV & Cetak Dossier PDF | Should | Pengguna dapat mengunduh data terfilter ke format `.csv` (UTF-8 BOM) dan mencetak dossier spesimen melalui mode cetak CSS. |

#### B. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Kode | Kategori | Spesifikasi & Standar Teknis |
| :--- | :--- | :--- |
| **NFR-01** | Keamanan | Kata sandi dienkripsi dengan Bcrypt (`Hash::make`), seluruh form POST/PUT/PATCH/DELETE dilindungi token CSRF (`@csrf`), dan seluruh rute internal diproteksi middleware `auth`. |
| **NFR-02** | Validasi & Integritas Data | Validasi input dilakukan di sisi klien (atribut HTML5 & JavaScript) dan sisi server (`$request->validate()`), serta relasi antar tabel dijaga dengan *Foreign Key* (`ON DELETE CASCADE` / `SET NULL`). |
| **NFR-03** | Antarmuka & Performa | Antarmuka responsif berbasis Tailwind CSS v4 (mobile & desktop) dengan aset CSS/JS yang dibundel lokal melalui Vite tanpa ketergantungan CDN skrip eksternal. |

---

## BAB II. DESAIN SISTEM (SYSTEM & DATABASE DESIGN)

### 2.1 Arsitektur Struktur Folder Proyek

Aplikasi dibangun menggunakan struktur modular standar framework **Laravel 13**:

```text
florametrics/
├── app/
│   ├── Http/Controllers/       # AuthController, DashboardController, PlantAnalysisController
│   ├── Models/                 # User, BotanicalCategory, PlantAnalysis, AnalysisNote, SourcingBatch
│   └── Services/               # PlantScoringService (logika skoring & perhitungan margin)
├── database/
│   ├── migrations/             # Skema relasional tabel users, categories, analyses, notes, batches
│   ├── seeders/                # DatabaseSeeder (data akun demo, kategori, spesimen, dan batch)
│   └── database.sqlite         # File basis data lokal SQLite siap pakai
├── public/
│   ├── build/                  # Hasil kompilasi Vite (CSS Tailwind v4 & Chart.js)
│   └── storage/                # Symlink ke storage/app/public untuk file gambar bukti riset
├── resources/
│   ├── css/app.css             # Konfigurasi Tailwind v4, tema warna editorial & @media print
│   ├── js/app.js               # Inisialisasi Chart.js & preview unggah gambar
│   └── views/                  # Template Blade (layouts, auth, dashboard, analyses)
├── routes/web.php              # Definisi rute publik (login/register) & rute terproteksi auth
├── tests/Feature/              # Pengujian otomatis PHPUnit (ExampleTest, PlantAnalysisTest)
├── database.sql                # Berkas ekspor struktur & data sampel MySQL/MariaDB
└── README.md                   # Dokumentasi instalasi Laragon, fitur, dan akun demo
```

### 2.2 Alur Sistem (Flowchart)

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka URL FloraMetrics]
    B --> C{Sudah Login / Sesi Aktif?}
    C -- Tidak --> D[Redirect ke Halaman Login]
    D --> E[Input Email & Password / Klik Demo]
    E --> F{Validasi Kredensial?}
    F -- Gagal --> D
    F -- Berhasil --> G[Buat Sesi Auth & Cek Role User]
    C -- Ya --> G
    G --> H[Tampilkan Dashboard Intelijen & KPI]
    H --> I{Pilih Menu Workspace}
    I -- Lab Input Baru --> J[Isi Form Riset & Simulasi Skor Real-Time]
    J --> K[Validasi Input & Hitung Skor Server]
    K --> L[(Simpan ke DB & Upload Bukti)]
    I -- Katalog & Dossier --> M[Cari/Filter, Lihat Radar, Checklist, Catatan & Batch]
    I -- Matriks & Bandingkan --> N[Analisis 4-Kuadran & Komparasi Spesimen]
    I -- Pelaporan --> O[Ekspor CSV Terfilter / Cetak Dossier PDF]
    I -- Keluar --> P[Hapus Sesi Logout]
    L --> M
    M --> H
    N --> H
    O --> H
    P --> Q([Selesai])
```

### 2.3 Entity Relationship Diagram (ERD)

Basis data **FloraMetrics** terdiri dari **5 tabel relasional utama** dengan Primary Key (PK) dan Foreign Key (FK):

```mermaid
erDiagram
    users ||--o{ plant_analyses : "membuat (user_id)"
    users ||--o{ analysis_notes : "menulis (user_id)"
    users ||--o{ sourcing_batches : "mengelola (user_id)"
    botanical_categories ||--o{ plant_analyses : "mengelompokkan (category_id)"
    plant_analyses ||--o{ analysis_notes : "memiliki (plant_analysis_id)"
    plant_analyses ||--o{ sourcing_batches : "memiliki (plant_analysis_id)"

    users {
        bigint id PK
        string name
        string email UK
        string role
        string specialty
        string password
    }
    botanical_categories {
        bigint id PK
        string name UK
        string slug UK
        string typical_care
        string shipping_note
    }
    plant_analyses {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string researcher_name
        string common_name
        string scientific_name
        string category
        date research_date
        bigint local_price_min_idr
        bigint local_price_max_idr
        decimal global_price_min_usd
        decimal global_price_max_usd
        decimal estimated_margin_pct
        bigint estimated_net_profit_idr
        tinyint google_trends_score
        tinyint viability_score
        string recommendation
        string workflow_status
    }
    analysis_notes {
        bigint id PK
        bigint plant_analysis_id FK
        bigint user_id FK
        string author_name
        string note_type
        text body
    }
    sourcing_batches {
        bigint id PK
        bigint plant_analysis_id FK
        bigint user_id FK
        string batch_code UK
        string supplier_name
        int target_qty
        bigint agreed_unit_cost_idr
        string status
        date target_ship_date
    }
```

### 2.4 Kamus Data (Data Dictionary)

| Nama Tabel | Nama Field | Tipe Data | Length | Keterangan & Relasi |
| :--- | :--- | :--- | :---: | :--- |
| `users` | `id` (PK) | BIGINT UNSIGNED | - | Primary key, auto increment. |
| `users` | `name` | VARCHAR | 255 | Nama lengkap peneliti/pengguna. |
| `users` | `email` | VARCHAR | 255 | Email unik untuk autentikasi login. |
| `users` | `role` | VARCHAR | 255 | Peran akun (`lead_analyst`, `researcher`, `sourcing_specialist`). |
| `users` | `password` | VARCHAR | 255 | Hash kata sandi terenkripsi Bcrypt. |
| `botanical_categories` | `id` (PK) | BIGINT UNSIGNED | - | Primary key, auto increment. |
| `botanical_categories` | `name` | VARCHAR | 80 | Nama kategori botani unik (misal: `Anthurium`, `Variegata`). |
| `botanical_categories` | `slug` | VARCHAR | 90 | Slug URL unik kategori. |
| `botanical_categories` | `typical_care` | VARCHAR | 60 | Tingkat perawatan umum (`mudah`, `sedang`, `sulit`). |
| `plant_analyses` | `id` (PK) | BIGINT UNSIGNED | - | Primary key, auto increment. |
| `plant_analyses` | `user_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `users.id` (`ON DELETE SET NULL`). |
| `plant_analyses` | `category_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `botanical_categories.id` (`ON DELETE SET NULL`). |
| `plant_analyses` | `common_name` | VARCHAR | 255 | Nama populer / kultivar tanaman. |
| `plant_analyses` | `local_price_min_idr` | BIGINT UNSIGNED | - | Estimasi harga beli minimal di supplier lokal (IDR). |
| `plant_analyses` | `global_price_min_usd` | DECIMAL | 10,2 | Estimasi harga jual minimal pasar global (USD). |
| `plant_analyses` | `estimated_margin_pct` | DECIMAL | 6,2 | Persentase margin kotor hasil kalkulasi otomatis. |
| `plant_analyses` | `estimated_net_profit_idr` | BIGINT | - | Estimasi keuntungan bersih per unit (IDR). |
| `plant_analyses` | `google_trends_score` | TINYINT UNSIGNED | - | Skor tren pencarian Google Trends (0–100). |
| `plant_analyses` | `viability_score` | TINYINT UNSIGNED | - | Skor kelayakan komersial keseluruhan (0–100). |
| `plant_analyses` | `recommendation` | VARCHAR | 255 | Klasifikasi otomatis (`strong_buy`, `watchlist`, `hold`). |
| `plant_analyses` | `export_checklist` | JSON | - | Status 4 poin kesiapan ekspor (phytosanitary, media, packing, kultur). |
| `analysis_notes` | `id` (PK) | BIGINT UNSIGNED | - | Primary key, auto increment. |
| `analysis_notes` | `plant_analysis_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `plant_analyses.id` (`ON DELETE CASCADE`). |
| `analysis_notes` | `user_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `users.id` (`ON DELETE SET NULL`). |
| `analysis_notes` | `note_type` | VARCHAR | 255 | Jenis catatan (`review`, `sourcing`, `warning`, `approval`). |
| `analysis_notes` | `body` | TEXT | - | Isi catatan review tim. |
| `sourcing_batches` | `id` (PK) | BIGINT UNSIGNED | - | Primary key, auto increment. |
| `sourcing_batches` | `plant_analysis_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `plant_analyses.id` (`ON DELETE CASCADE`). |
| `sourcing_batches` | `user_id` (FK) | BIGINT UNSIGNED | - | Foreign key merujuk ke `users.id` (`ON DELETE SET NULL`). |
| `sourcing_batches` | `batch_code` | VARCHAR | 40 | Kode unik batch pengadaan (misal: `FM-2026-01`). |
| `sourcing_batches` | `target_qty` | INT UNSIGNED | - | Kuota jumlah unit tanaman yang dipesan. |
| `sourcing_batches` | `agreed_unit_cost_idr` | BIGINT UNSIGNED | - | Harga kesepakatan per unit dengan supplier (IDR). |
| `sourcing_batches` | `status` | VARCHAR | 30 | Status pengadaan (`planned`, `quarantine`, `ready_export`, `shipped`). |

### 2.5 Perancangan Antarmuka (Wireframe / Mockup UI)

*(Catatan: Saat menyusun PDF akhir, lampirkan tangkapan layar aplikasi nyata untuk 3 halaman utama berikut)*:

1. **Halaman Login (`auth/login.blade.php`)**: Tata letak 2 kolom (*split card*) — sisi kiri panel *Deep Botanical Emerald* berisi ringkasan nilai platform (*Viability Engine*, *5-Axis Radar*, *CSV*), sisi kanan form login dengan tombol cepat *Akses Demo Tim Riset*.
2. **Halaman Dashboard Utama (`dashboard.blade.php`)**: *Sticky Top Navbar* (Ringkasan, Katalog Riset, Matriks Peluang, Bandingkan, tombol `+ Lab Riset Baru`), diikuti 4 kartu KPI, 2 panel grafik Chart.js sejajar (7:5), deretan *Top 3 Spesimen Rekomendasi*, serta panel riset & catatan terbaru.
3. **Halaman Lab Input & Dossier (`analyses/create.blade.php` & `analyses/show.blade.php`)**: Form 4 langkah di kolom kiri (8 kolom) yang berdampingan dengan panel *Live Viability & Margin Simulator* lengket (*sticky*) di kolom kanan (4 kolom); serta halaman Dossier dengan *Radar Chart* 5 dimensi, tabel arbitrase, checklist karantina, *batch* supplier, galeri bukti, dan catatan tim.

---

## BAB III. IMPLEMENTASI SISTEM (DEVELOPMENT & CODE ANALYSIS)

### 3.1 Lingkungan Pengembangan (Development Environment)

| Komponen Lingkungan | Spesifikasi yang Digunakan |
| :--- | :--- |
| **Sistem Operasi** | Windows 11 64-bit |
| **Web Server & Database** | Laragon (Apache `httpd-2.4.54`, PHP `8.3.12 NTS`, MySQL `8.0.30` / SQLite `3`) |
| **Code Editor & Tools** | Visual Studio Code, Composer `2.4.1`, Node.js `v24.13.0`, Git, Browser Chrome/Edge |
| **Teknologi Frontend & Backend** | Laravel `13.x`, Blade Template Engine, Tailwind CSS `v4`, Vite `v8.4`, Chart.js |

### 3.2 Implementasi Autentikasi Multi-Role & Session Guard

Seluruh rute internal pada `routes/web.php` dilindungi menggunakan *middleware* `auth` milik Laravel, sedangkan rute autentikasi berada di dalam grup `guest`. Verifikasi kredensial pada `AuthController` menggunakan `Auth::attempt()` dengan hash Bcrypt dan regenerasi sesi untuk mencegah *session fixation*.

```php
// Cuplikan Kode Session Guard & Route Protection (routes/web.php)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('analyses', PlantAnalysisController::class)
        ->parameters(['analyses' => 'plantAnalysis']);
});
```

### 3.3 Implementasi Modul Master Data (CRUD)

Modul manajemen spesimen tanaman diimplementasikan pada `PlantAnalysisController` dengan alur lengkap:
- **Read & Pagination (`index`)**: Menampilkan daftar spesimen dengan fitur pencarian kata kunci (`common_name`, `scientific_name`, `researcher_name`, `origin_region`), filter kategori, status rekomendasi, *watchlist*, pengurutan skor/margin/tanggal, paginasi 9 data per halaman (`paginate(9)->withQueryString()`), serta pilihan tampilan Kartu atau Tabel.
- **Create & Update (`store` / `update`)**: Memvalidasi seluruh input numerik & URL, menyinkronkan `category_id` dari tabel `botanical_categories`, menyimpan lampiran gambar bukti ke `storage/app/public/florametrics/evidence`, serta memanggil `PlantScoringService` untuk memperbarui skor kelayakan.
- **Delete (`destroy`)**: Menghapus rekaman dari basis data sekaligus membersihkan file gambar bukti terkait di `Storage::disk('public')`.

### 3.4 Implementasi Modul Transaksi & Query Relasi

#### A. Query SQL Relasional (JOIN)

Pada `DashboardController.php`, agregasi performa tiap kategori botani menggabungkan tabel `plant_analyses`, `botanical_categories`, dan `sourcing_batches` menggunakan `INNER JOIN`, `LEFT JOIN`, `WHERE`, dan `GROUP BY`:

```sql
-- Query SQL Relasional Aktual pada DashboardController (agregasi performa & batch per kategori)
SELECT bc.name AS category,
       COUNT(DISTINCT pa.id) AS count,
       ROUND(AVG(pa.viability_score), 1) AS avg_score,
       COALESCE(SUM(sb.target_qty), 0) AS total_batch_qty
FROM plant_analyses AS pa
INNER JOIN botanical_categories AS bc ON bc.id = pa.category_id
LEFT JOIN sourcing_batches AS sb ON sb.plant_analysis_id = pa.id
WHERE pa.workflow_status != 'archived'
GROUP BY bc.id, bc.name
ORDER BY AVG(pa.viability_score) DESC;
```

#### B. Analisis Logika Bisnis Krusial (Code Snippet)

```php
// Cuplikan Logika Bisnis Inti: app/Services/PlantScoringService.php
$revenueIdr = $globalAvgUsd * $rate;
$totalCostIdr = $localAvg + $logistics;
$netProfitIdr = (int) round($revenueIdr - $totalCostIdr);
$marginPct = $revenueIdr > 0
    ? round((($revenueIdr - $totalCostIdr) / $revenueIdr) * 100, 2)
    : 0.0;

$viabilityScore = (int) max(0, min(100, round(
    $marginScore + $demandScore + $competitionScore + $scarcityScore + $shippingScore
)));

$recommendation = match (true) {
    $viabilityScore >= 72 && $marginPct >= 35 => 'strong_buy',
    $viabilityScore >= 48 && $marginPct >= 15 => 'watchlist',
    default => 'hold',
};
```

**Penjelasan Cara Kerja Kode:**  
Logika pada `PlantScoringService::evaluate()` menerima data harga modal lokal (rata-rata min–max IDR), estimasi biaya karantina/logistik, harga jual global (USD), dan kurs IDR, lalu menghitung pendapatan kotor (`$revenueIdr`), keuntungan bersih (`$netProfitIdr`), serta persentase margin (`$marginPct`). Selanjutnya, sistem menjumlahkan 5 komponen bobot terstandar—yaitu Margin Profit (maks. 35 poin), Tren & Arah Google Trends (maks. 25 poin), Celah Kompetisi Keyword (maks. 15 poin), Kelangkaan Stok Lokal (maks. 15 poin), dan Ketahanan Pengiriman (maks. 10 poin)—menjadi `viability_score` skala 0–100. Berdasarkan ambang batas skor dan margin, sistem otomatis menetapkan status rekomendasi `strong_buy` (Prioritas Ekspor), `watchlist` (Watchlist Riset), atau `hold` (Tahan / Marjin Tipis) sehingga mencegah kesalahan penilaian subjektif peneliti.

### 3.5 Implementasi Interaktivitas Frontend & Modul Pelaporan

1. **Live Simulator Real-Time & Preview Gambar (`_form.blade.php`, `app.js`)**: Setiap perubahan angka harga, kurs, skor tren, maupun pilihan kelangkaan langsung memperbarui tampilan *Viability Score*, *Net Profit*, dan *Gross Margin* di panel kanan tanpa *reload* halaman, serta menampilkan pratinjau foto sebelum diunggah.
2. **Visualisasi Chart.js**: Grafik *Bubble* (Dashboard), *Bar* Kategori (Dashboard), *Radar 5 Sumbu* (Dossier Spesimen), *Grouped Bar* (Perbandingan), dan *Scatter 4-Kuadran* (Matriks Peluang).
3. **Pelaporan Siap Cetak & Ekspor CSV**: Aturan `@media print` di `resources/css/app.css` menyembunyikan elemen navigasi dan form saat tombol **Cetak / PDF** ditekan, sedangkan endpoint `/analyses/export/csv` mengalirkan berkas CSV berformat UTF-8 BOM agar kolom rupiah, skor, dan nama ilmiah terbaca rapi di Microsoft Excel.

---

## BAB IV. PENGUJIAN SISTEM (BLACK BOX TESTING)

### 4.1 Identitas & Lingkungan Pengujian

| Parameter Pengujian | Keterangan |
| :--- | :--- |
| **Nama Aplikasi yang Diuji** | FloraMetrics — Sistem Informasi Riset Pasar & Kelayakan Ekspor Tanaman |
| **Alamat / URL Pengujian** | `http://florametrics.test` (Laragon) / `http://127.0.0.1:8010` |
| **Tanggal Pengujian** | 15 Desember 2026 |
| **Perangkat, OS & Browser** | PC Windows 11 64-bit, PHP 8.3.12, Laravel 13, PHPUnit 12.5, Google Chrome / Edge |
| **Akun Uji yang Digunakan** | `nadia@florametrics.test` (Lead Analyst), `dimas@florametrics.test` (Researcher), `rina@florametrics.test` (Sourcing Specialist) — Password: `password` |

### 4.2 Tabel Skenario & Hasil Pengujian (Test Case Execution)

| Kode | Modul / Fitur | Skenario & Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Proteksi Session Guard | Mengakses URL `/` atau `/analyses` secara langsung tanpa login terlebih dahulu. | Sistem menolak akses dan mengalihkan (redirect HTTP 302) ke halaman `/login`. | Pengguna otomatis diarahkan ke `/login`. | **Lulus** |
| **TC-02** | Autentikasi Login | Mengisi email `nadia@florametrics.test` dan password `password` lalu klik tombol Masuk. | Login berhasil, sesi dibuat, dan sistem mengarahkan ke halaman Dashboard (`/`). | Berhasil masuk dan menampilkan Dashboard FloraMetrics. | **Lulus** |
| **TC-03** | Input Analisis & Skoring Otomatis | Menginput spesimen `Alocasia Frydek Variegata` (modal Rp 150k–250k, jual $60–$80, Trends 85, kompetisi rendah, foto JPG). | Data tersimpan, foto masuk ke storage publik, sistem menghitung `viability_score` &ge; 80 dengan rekomendasi `Prioritas Ekspor`. | Data tersimpan sesuai perhitungan, rekomendasi `strong_buy`, file foto tersimpan. | **Lulus** |
| **TC-04** | Logika Penilaian Batas Bawah (`hold`) | Menginput spesimen dengan modal tinggi (Rp 250k–300k), harga global rendah ($15–$20), tren menurun, dan kompetisi tinggi. | Sistem mengklasifikasikan hasil sebagai `hold` dengan `viability_score` &lt; 40. | Skor di bawah 40 dan berstatus `hold`. | **Lulus** |
| **TC-05** | Checklist Ekspor, Catatan & Batch Sourcing | Mengubah workflow menjadi `approved`, mencentang checklist karantina, menambah catatan tim, dan mencatat batch supplier 25 unit. | Status workflow, JSON checklist, tabel `analysis_notes`, dan tabel `sourcing_batches` terperbarui di database. | Seluruh pembaruan tersimpan dan tampil pada halaman Dossier. | **Lulus** |
| **TC-06** | Edit, Watchlist & Hapus Data (CRUD) | Mengubah status watchlist, memperbarui nama spesimen via form edit, lalu menghapus spesimen tersebut. | Status watchlist berubah, perubahan nama tersimpan, dan data terhapus permanen setelah konfirmasi. | Operasi Update, Watchlist, dan Delete berjalan tanpa error. | **Lulus** |
| **TC-07** | Matriks Peluang & Perbandingan | Membuka halaman `/matrix` dan `/compare` dengan beberapa spesimen terpilih. | Grafik kuadran, grafik perbandingan skor/margin/trends, dan tabel komparasi tampil lengkap. | Kedua halaman merender kode 200 dengan data lengkap. | **Lulus** |
| **TC-08** | Ekspor Laporan CSV | Mengklik tombol Unduh CSV pada endpoint `/analyses/export/csv`. | Sistem mengunduh berkas `.csv` (`text/csv`) berisi seluruh kolom data hasil analisis. | File CSV berhasil diunduh dengan header `text/csv`. | **Lulus** |

### 4.3 Daftar Temuan Bug (Bug Report)

| No Bug | Test Case | Deskripsi Masalah | Langkah Mengulang (Reproduce) | Tingkat | Status |
| :---: | :---: | :--- | :--- | :---: | :---: |
| **BUG-01** | TC-01 | Pengujian awal bawaan Laravel (`ExampleTest`) mengharapkan rute `/` mengembalikan status 200 untuk tamu sebelum middleware `auth` diterapkan. | 1. Jalankan `php artisan test` setelah pemasangan *middleware* `auth` pada rute `/`. | Rendah | **Diperbaiki** (Pengujian diselaraskan untuk memverifikasi redirect `/login` status 302 dan `/login` status 200). |

*Catatan: Setelah perbaikan `BUG-01`, tidak ada bug ditemukan selama proses pengujian akhir.*

### 4.4 Rekapitulasi Hasil Pengujian

| Total Test Case | Jumlah Lulus (Pass) | Jumlah Gagal (Fail) | Persentase Kelulusan |
| :---: | :---: | :---: | :---: |
| **8** | **8** | **0** | **100%** (8 &divide; 8 &times; 100%) |

---

## BAB V. PENUTUP

### 5.1 Kesimpulan

Pengembangan dan penyempurnaan aplikasi web **FloraMetrics** berhasil mentransformasikan pencatatan riset tanaman manual menjadi sistem intelijen pasar yang terstruktur berbasis Laravel 13 dan Laragon. Melalui perancangan basis data relasional 5 tabel (`users`, `botanical_categories`, `plant_analyses`, `analysis_notes`, dan `sourcing_batches`), sistem mampu menjaga integritas data riset hingga pencatatan *batch* pengadaan supplier. Implementasi *Live Simulator*, mesin skoring otomatis `PlantScoringService`, grafik interaktif Chart.js, proteksi sesi multi-role, serta modul pelaporan CSV/PDF berjalan sesuai spesifikasi SRS. Hasil pengujian otomatis PHPUnit dan *Black Box Testing* menunjukkan seluruh 8 skenario uji lulus 100% tanpa galat fatal.

### 5.2 Saran Pengembangan Selanjutnya

- **Pengembangan Fitur Fungsional:** Penambahan fitur pengingat jadwal keberangkatan *batch* karantina otomatis, serta integrasi kurs mata uang asing harian secara otomatis.
- **Peningkatan Keamanan & Arsitektur:** Penambahan pencatatan riwayat aktivitas pengguna (*audit log*) pada setiap perubahan status *workflow*, serta pembatasan hak akses persetujuan status `approved` khusus untuk peran `lead_analyst` melalui Laravel Policy.

---

## LAMPIRAN

- **Lampiran 1:** Tangkapan Layar (*Screenshot*) Bukti Eksekusi Skenario Pengujian (*Black Box Testing*) — `[Lampirkan screenshot halaman Login, Dashboard, Katalog, Lab Simulator, Dossier Radar, Matriks, dan Compare saat ekspor ke PDF]`.
- **Lampiran 2:**
  - Tautan Repository Kode Sumber (GitHub): `[Kosong — akan diisi setelah repositori GitHub dibuat]`
  - Berkas Dump Basis Data MySQL/MariaDB: `database.sql` (tersedia pada direktori utama proyek `D:\laragon\www\florametrics\database.sql`).
