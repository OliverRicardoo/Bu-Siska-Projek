# FloraMetrics — Botanical Market & Specimen Intelligence

Platform riset pasar tanaman hias dan evaluasi kelayakan ekspor berbasis **Laravel 13**, **Tailwind CSS v4**, dan **Chart.js** yang siap dijalankan di **Laragon**.

## Fitur Utama
- **Ringkasan Intelijen & Grafik Interaktif (`/`)**: KPI total spesimen, prioritas ekspor, rata-rata skor kelayakan, grafik bubble *Viability vs Margin*, performa per kategori botani (kueri SQL relasional `INNER JOIN`, `LEFT JOIN`, `GROUP BY`, `WHERE`), serta top 3 rekomendasi.
- **Lab Input Analisis dengan Live Simulator (`/analyses/create`)**: Simulator real-time di sisi kanan menghitung *Gross Margin (%)*, *Net Profit (IDR)*, dan *Viability Score (0–100)* beserta status rekomendasi (`Prioritas Ekspor`, `Watchlist Riset`, `Tahan / Marjin Tipis`) saat peneliti mengisi form.
- **Dossier Spesimen, Radar 5 Dimensi & Batch Sourcing (`/analyses/{id}`)**: Visualisasi 5 sumbu, rincian arbitrase IDR–USD, checklist kesiapan ekspor, pencatatan batch pengadaan supplier (`sourcing_batches`), galeri bukti lightbox, cetak PDF (`@media print`), dan catatan kolaborasi tim (`analysis_notes`).
- **Katalog Multi-Tampilan & Filter (`/analyses`)**: Pencarian teks, filter kategori/rekomendasi/watchlist, switch tampilan **Kartu** vs **Tabel**, dan ekspor **CSV**.
- **Matriks Peluang 4-Kuadran (`/matrix`) & Perbandingan (`/compare`)**: Pemetaan *Google Trends vs Margin* dan perbandingan 2–4 tanaman secara berdampingan.

## Struktur Tabel Basis Data (5 Tabel Relasional)
1. `users` — Data akun dan peran tim (`lead_analyst`, `researcher`, `sourcing_specialist`)
2. `botanical_categories` — Master kategori botani beserta karakteristik perawatan & pengiriman
3. `plant_analyses` — Data inti riset pasar, harga lokal/global, tren, dan skor kelayakan
4. `analysis_notes` — Catatan review dan diskusi kolaborasi tim per spesimen
5. `sourcing_batches` — Rencana dan status batch pengadaan supplier/karantina ekspor

## Akun Tim Riset (Seeder & `database.sql`)
- **Lead Botanical Analyst**: `nadia@florametrics.test` / `password`
- **Market Researcher**: `dimas@florametrics.test` / `password`
- **Sourcing & Export Specialist**: `rina@florametrics.test` / `password`

## Panduan Instalasi Lokal (Laragon)
1. Letakkan folder proyek di `D:\laragon\www\florametrics`.
2. Jalankan `composer install` dan `npm install && npm run build`.
3. Jalankan `php artisan key:generate` dan `php artisan storage:link`.
4. **Opsi SQLite (Default Siap Pakai)**: jalankan `php artisan migrate --seed`.
5. **Opsi MySQL / MariaDB Laragon**: impor berkas **`database.sql`** yang ada di root proyek ke phpMyAdmin/HeidiSQL (database `florametrics`), lalu sesuaikan `DB_CONNECTION=mysql` dan `DB_DATABASE=florametrics` pada `.env`.
6. Buka Laragon &rarr; klik **Start All**, lalu akses `http://florametrics.test` (atau jalankan `php artisan serve`).
