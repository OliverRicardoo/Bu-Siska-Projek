<?php

namespace Database\Seeders;

use App\Models\AnalysisNote;
use App\Models\BotanicalCategory;
use App\Models\PlantAnalysis;
use App\Models\SourcingBatch;
use App\Models\User;
use App\Services\PlantScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $scorer = new PlantScoringService();

        $nadia = User::updateOrCreate(
            ['email' => 'nadia@florametrics.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => 'lead_analyst',
                'specialty' => 'Aroids & Rare Variegata',
            ]
        );

        $dimas = User::updateOrCreate(
            ['email' => 'dimas@florametrics.test'],
            [
                'name' => 'Dimas Pratama',
                'password' => Hash::make('password'),
                'role' => 'researcher',
                'specialty' => 'Anthurium & Endemic Flora',
            ]
        );

        $rina = User::updateOrCreate(
            ['email' => 'rina@florametrics.test'],
            [
                'name' => 'Rina Sari',
                'password' => Hash::make('password'),
                'role' => 'sourcing_specialist',
                'specialty' => 'Hoya, Caudex & Karantina Ekspor',
            ]
        );

        $categorySeed = [
            'Aroid' => ['typical_care' => 'mudah', 'shipping_note' => 'Bungkus akar dengan sphagnum moss lembap & kertas kraft.'],
            'Variegata' => ['typical_care' => 'sedang', 'shipping_note' => 'Jaga suhu kotak 18–24°C agar bagian putih tidak browning.'],
            'Anthurium' => ['typical_care' => 'sedang', 'shipping_note' => 'Lindungi helai daun beludru dengan tisu lembut dan penyangga.'],
            'Hoya' => ['typical_care' => 'sulit', 'shipping_note' => 'Gunakan ventilasi cukup dan hindari kelembapan berlebih.'],
            'Caudex & Succulent' => ['typical_care' => 'mudah', 'shipping_note' => 'Kirim kondisi bare-root kering agar umbi aman 14+ hari.'],
            'Orchid' => ['typical_care' => 'sedang', 'shipping_note' => 'Gunakan ekspres udara; lindungi batang lunak dari benturan.'],
            'Fern & Moss' => ['typical_care' => 'sedang', 'shipping_note' => 'Kelembapan tinggi terkontrol wajib dipertahankan selama transit.'],
            'Carnivorous' => ['typical_care' => 'sulit', 'shipping_note' => 'Kirim dalam media moss bebas mineral dan kemasan tertutup.'],
        ];

        $categoryMap = [];
        foreach ($categorySeed as $catName => $meta) {
            $cat = BotanicalCategory::updateOrCreate(
                ['name' => $catName],
                [
                    'slug' => Str::slug($catName),
                    'typical_care' => $meta['typical_care'],
                    'shipping_note' => $meta['shipping_note'],
                ]
            );
            $categoryMap[$catName] = $cat->id;
        }

        if (PlantAnalysis::count() > 0) {
            return;
        }

        $specimens = [
            [
                'user_id' => $nadia->id,
                'researcher_name' => $nadia->name,
                'common_name' => 'Anthurium Papillilaminum Hybrid',
                'scientific_name' => 'Anthurium papillilaminum × luxurians',
                'category' => 'Anthurium',
                'origin_region' => 'Bogor, Jawa Barat',
                'research_date' => now()->subDays(1)->toDateString(),
                'care_difficulty' => 'sedang',
                'shipping_resilience' => 'high',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 380000,
                'local_price_max_idr' => 520000,
                'global_price_min_usd' => 95.00,
                'global_price_max_usd' => 145.00,
                'estimated_logistics_idr' => 165000,
                'primary_marketplace' => 'Palmstreet',
                'global_listing_url' => 'https://www.etsy.com/search?q=anthurium+papillilaminum+hybrid',
                'local_supplier_url' => 'https://tokopedia.com',
                'google_trends_score' => 84,
                'trend_direction' => 'surging',
                'monthly_search_volume' => 14800,
                'keyword_competition' => 'low',
                'local_stock_status' => 'scarce',
                'workflow_status' => 'approved',
                'is_watchlisted' => true,
                'competitive_advantage' => 'Daun beludru gelap dengan urat kontras tinggi sangat diminati kolektor US & EU; indukan stabil dari greenhouse Bogor.',
                'risk_notes' => 'Perlu aklimatisasi sphagnum moss 5 hari sebelum pengepakan agar akar tidak busuk saat transit.',
                'summary_analysis' => 'Kombinasi margin bersih >65% dengan kompetisi keyword yang masih rendah menjadikan kultivar ini kandidat ekspor prioritas kuartal ini.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => true,
                    'root_medium_sterile' => true,
                    'packaging_tested' => true,
                ],
            ],
            [
                'user_id' => $dimas->id,
                'researcher_name' => $dimas->name,
                'common_name' => 'Monstera Burle Marx Flame',
                'scientific_name' => 'Monstera sp. Burle Marx Flame',
                'category' => 'Aroid',
                'origin_region' => 'Batu, Jawa Timur',
                'research_date' => now()->subDays(2)->toDateString(),
                'care_difficulty' => 'mudah',
                'shipping_resilience' => 'high',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 240000,
                'local_price_max_idr' => 320000,
                'global_price_min_usd' => 58.00,
                'global_price_max_usd' => 82.00,
                'estimated_logistics_idr' => 140000,
                'primary_marketplace' => 'Etsy',
                'global_listing_url' => 'https://www.etsy.com/search?q=monstera+burle+marx+flame',
                'local_supplier_url' => 'https://shopee.co.id',
                'google_trends_score' => 78,
                'trend_direction' => 'growing',
                'monthly_search_volume' => 22400,
                'keyword_competition' => 'medium',
                'local_stock_status' => 'moderate',
                'workflow_status' => 'approved',
                'is_watchlisted' => true,
                'competitive_advantage' => 'Stok kultur jaringan lokal mulai stabil dengan harga modal jauh lebih rendah dibanding harga pasar US.',
                'risk_notes' => 'Harga pasar global mulai terkoreksi karena masuknya suplai TC Thailand; fokus pada ukuran dewasa berdaun belah.',
                'summary_analysis' => 'Sangat layak untuk volume menengah dengan fokus pada spesimen berfenestrasi yang memiliki nilai jual 2x lipat dari ukuran bibit.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => true,
                    'root_medium_sterile' => true,
                    'packaging_tested' => false,
                ],
            ],
            [
                'user_id' => $rina->id,
                'researcher_name' => $rina->name,
                'common_name' => 'Hoya Undulata Borneo Silver',
                'scientific_name' => 'Hoya undulata (Silver Splash)',
                'category' => 'Hoya',
                'origin_region' => 'Pontianak, Kalimantan Barat',
                'research_date' => now()->subDays(3)->toDateString(),
                'care_difficulty' => 'sulit',
                'shipping_resilience' => 'medium',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 190000,
                'local_price_max_idr' => 280000,
                'global_price_min_usd' => 65.00,
                'global_price_max_usd' => 95.00,
                'estimated_logistics_idr' => 135000,
                'primary_marketplace' => 'Etsy',
                'global_listing_url' => 'https://www.etsy.com/search?q=hoya+undulata',
                'local_supplier_url' => null,
                'google_trends_score' => 69,
                'trend_direction' => 'growing',
                'monthly_search_volume' => 6400,
                'keyword_competition' => 'low',
                'local_stock_status' => 'endemic_rare',
                'workflow_status' => 'reviewed',
                'is_watchlisted' => true,
                'competitive_advantage' => 'Spesies endemik Kalimantan dengan corak daun bergelombang dan splash perak; sangat langka di pasar kolektor Eropa.',
                'risk_notes' => 'Sensitif terhadap kelembapan berlebih dalam kotak kedap; wajib menggunakan silica pack terkontrol dan vent-hole.',
                'summary_analysis' => 'Potensi margin tinggi dan kompetisi sangat rendah, tetapi memerlukan SOP karantina dan pengiriman khusus.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => false,
                    'root_medium_sterile' => true,
                    'packaging_tested' => false,
                ],
            ],
            [
                'user_id' => $nadia->id,
                'researcher_name' => $nadia->name,
                'common_name' => 'Philodendron Spiritus Sancti',
                'scientific_name' => 'Philodendron spiritus-sancti',
                'category' => 'Aroid',
                'origin_region' => 'Lembang, Jawa Barat',
                'research_date' => now()->subDays(4)->toDateString(),
                'care_difficulty' => 'mudah',
                'shipping_resilience' => 'high',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 350000,
                'local_price_max_idr' => 450000,
                'global_price_min_usd' => 48.00,
                'global_price_max_usd' => 70.00,
                'estimated_logistics_idr' => 145000,
                'primary_marketplace' => 'Palmstreet',
                'global_listing_url' => 'https://www.etsy.com/search?q=philodendron+spiritus+sancti',
                'local_supplier_url' => 'https://tokopedia.com',
                'google_trends_score' => 61,
                'trend_direction' => 'stable',
                'monthly_search_volume' => 18500,
                'keyword_competition' => 'high',
                'local_stock_status' => 'abundant',
                'workflow_status' => 'reviewed',
                'is_watchlisted' => false,
                'competitive_advantage' => 'Nama legendaris dengan pengenalan merek tinggi di kalangan pembeli pemula hingga menengah.',
                'risk_notes' => 'Persaingan harga di Etsy dan Palmstreet sangat ketat akibat banjir suplai massal.',
                'summary_analysis' => 'Margin masih positif tetapi kompetisi tinggi membuat biaya akuisisi pembeli mahal. Pantau sebagai pelengkap bundling.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => true,
                    'root_medium_sterile' => false,
                    'packaging_tested' => false,
                ],
            ],
            [
                'user_id' => $rina->id,
                'researcher_name' => $rina->name,
                'common_name' => 'Stephania Nova (Kaweesakii)',
                'scientific_name' => 'Stephania kaweesakii',
                'category' => 'Caudex & Succulent',
                'origin_region' => 'Malang, Jawa Timur',
                'research_date' => now()->subDays(5)->toDateString(),
                'care_difficulty' => 'mudah',
                'shipping_resilience' => 'high',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 140000,
                'local_price_max_idr' => 210000,
                'global_price_min_usd' => 45.00,
                'global_price_max_usd' => 68.00,
                'estimated_logistics_idr' => 110000,
                'primary_marketplace' => 'Etsy',
                'global_listing_url' => 'https://www.etsy.com/search?q=stephania+nova+caudex',
                'local_supplier_url' => null,
                'google_trends_score' => 73,
                'trend_direction' => 'seasonal',
                'monthly_search_volume' => 9200,
                'keyword_competition' => 'low',
                'local_stock_status' => 'scarce',
                'workflow_status' => 'approved',
                'is_watchlisted' => true,
                'competitive_advantage' => 'Bentuk umbi bulat estetis dan daun gelap bergurat perak cocok untuk interior minimalis Jepang/Skandinavia.',
                'risk_notes' => 'Pastikan dokumen CITES/asal budidaya lengkap (bukan cabutan alam) untuk kelancaran bea cukai.',
                'summary_analysis' => 'Ketahanan kirim luar biasa karena dapat dikirim kondisi dorman tanpa media tanam, menekan ongkos kirim dan risiko layu.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => false,
                    'root_medium_sterile' => true,
                    'packaging_tested' => true,
                ],
            ],
            [
                'user_id' => $dimas->id,
                'researcher_name' => $dimas->name,
                'common_name' => 'Macodes Petola Jewel Orchid',
                'scientific_name' => 'Macodes petola',
                'category' => 'Orchid',
                'origin_region' => 'Garut, Jawa Barat',
                'research_date' => now()->subDays(6)->toDateString(),
                'care_difficulty' => 'sedang',
                'shipping_resilience' => 'low',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 75000,
                'local_price_max_idr' => 120000,
                'global_price_min_usd' => 24.00,
                'global_price_max_usd' => 36.00,
                'estimated_logistics_idr' => 130000,
                'primary_marketplace' => 'Etsy',
                'global_listing_url' => 'https://www.etsy.com/search?q=macodes+petola+jewel+orchid',
                'local_supplier_url' => 'https://shopee.co.id',
                'google_trends_score' => 64,
                'trend_direction' => 'stable',
                'monthly_search_volume' => 11200,
                'keyword_competition' => 'medium',
                'local_stock_status' => 'moderate',
                'workflow_status' => 'reviewed',
                'is_watchlisted' => false,
                'competitive_advantage' => 'Kilau urat daun keemasan sangat fotogenik untuk konten video singkat terrarium.',
                'risk_notes' => 'Batang lunak rentan patah dan membusuk jika pengiriman lebih dari 7 hari.',
                'summary_analysis' => 'Harga jual global relatif rendah sehingga biaya karantina menggerus profit; hanya menarik jika dijual dalam paket terrarium.',
                'export_checklist' => [
                    'phytosanitary_ready' => false,
                    'tissue_culture_verified' => true,
                    'root_medium_sterile' => true,
                    'packaging_tested' => false,
                ],
            ],
            [
                'user_id' => $nadia->id,
                'researcher_name' => $nadia->name,
                'common_name' => 'Monstera Adansonii Mint Variegata',
                'scientific_name' => 'Monstera adansonii var. mint',
                'category' => 'Variegata',
                'origin_region' => 'Depok, Jawa Barat',
                'research_date' => now()->subDays(7)->toDateString(),
                'care_difficulty' => 'sedang',
                'shipping_resilience' => 'medium',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 280000,
                'local_price_max_idr' => 390000,
                'global_price_min_usd' => 75.00,
                'global_price_max_usd' => 110.00,
                'estimated_logistics_idr' => 140000,
                'primary_marketplace' => 'PlantStory',
                'global_listing_url' => 'https://www.etsy.com/search?q=monstera+adansonii+mint',
                'local_supplier_url' => 'https://tokopedia.com',
                'google_trends_score' => 81,
                'trend_direction' => 'surging',
                'monthly_search_volume' => 13600,
                'keyword_competition' => 'low',
                'local_stock_status' => 'scarce',
                'workflow_status' => 'approved',
                'is_watchlisted' => true,
                'competitive_advantage' => 'Corak mint marmer stabil dan tidak mudah gosong dibanding varian albo putih penuh.',
                'risk_notes' => 'Perlu seleksi genetik ketat agar tunas baru tetap membawa pola mint yang merata.',
                'summary_analysis' => 'Permintaan pasar kolektor meningkat tajam dengan margin atraktif. Layak masuk lini unggulan Q4.',
                'export_checklist' => [
                    'phytosanitary_ready' => true,
                    'tissue_culture_verified' => false,
                    'root_medium_sterile' => true,
                    'packaging_tested' => true,
                ],
            ],
            [
                'user_id' => $dimas->id,
                'researcher_name' => $dimas->name,
                'common_name' => 'Microsorum Thailandicum (Blue Oil Fern)',
                'scientific_name' => 'Microsorum thailandicum',
                'category' => 'Fern & Moss',
                'origin_region' => 'Cianjur, Jawa Barat',
                'research_date' => now()->subDays(9)->toDateString(),
                'care_difficulty' => 'sedang',
                'shipping_resilience' => 'low',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 95000,
                'local_price_max_idr' => 140000,
                'global_price_min_usd' => 32.00,
                'global_price_max_usd' => 44.00,
                'estimated_logistics_idr' => 135000,
                'primary_marketplace' => 'Etsy',
                'global_listing_url' => 'https://www.etsy.com/search?q=blue+oil+fern',
                'local_supplier_url' => null,
                'google_trends_score' => 57,
                'trend_direction' => 'declining',
                'monthly_search_volume' => 4100,
                'keyword_competition' => 'medium',
                'local_stock_status' => 'moderate',
                'workflow_status' => 'draft',
                'is_watchlisted' => false,
                'competitive_advantage' => 'Efek iridescence biru metalik unik di bawah pencahayaan lembut.',
                'risk_notes' => 'Daun paku mudah kering saat transit lintas benua dan tren pencarian mulai melandai.',
                'summary_analysis' => 'Disarankan untuk fokus penjualan domestik atau pasar regional Asia Tenggara saja.',
                'export_checklist' => [
                    'phytosanitary_ready' => false,
                    'tissue_culture_verified' => false,
                    'root_medium_sterile' => true,
                    'packaging_tested' => false,
                ],
            ],
        ];

        foreach ($specimens as $idx => $item) {
            $item['category_id'] = $categoryMap[$item['category']] ?? null;
            $metrics = $scorer->evaluate($item);
            $plant = PlantAnalysis::create(array_merge($item, $metrics));

            if ($plant->recommendation === 'strong_buy') {
                AnalysisNote::create([
                    'plant_analysis_id' => $plant->id,
                    'user_id' => $nadia->id,
                    'author_name' => $nadia->name,
                    'note_type' => 'approval',
                    'body' => 'Skor kelayakan di atas ambang batas prioritas. Siapkan 15-20 unit indukan terseleksi untuk batch uji coba minggu depan.',
                ]);

                SourcingBatch::create([
                    'plant_analysis_id' => $plant->id,
                    'user_id' => $rina->id,
                    'batch_code' => 'FM-2026-0' . ($idx + 1),
                    'supplier_name' => 'Greenhouse Mitra ' . ($plant->origin_region ?: 'Jawa Barat'),
                    'target_qty' => 20,
                    'agreed_unit_cost_idr' => $plant->local_price_min_idr,
                    'status' => $idx === 0 ? 'ready_export' : 'quarantine',
                    'target_ship_date' => now()->addDays(7 + $idx)->toDateString(),
                ]);
            }
        }
    }
}
