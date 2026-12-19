<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\EventTenant;
use App\Models\Tourist;
use App\Models\UmkmMerchant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $name) => Category::firstOrCreate(['name' => $name])->id;

        // ---- Objek wisata ----
        foreach ([
            ['Wisata Alam', 'Bukit Panorama', 'tempat', 'Kawasan Dataran Tinggi', 25000, 'Hamparan bukit dengan pemandangan matahari terbit dan udara sejuk.'],
            ['Wisata Alam', 'Desa Wisata Tenun', 'tempat', 'Kawasan Pedesaan Utara', 20000, 'Desa pengrajin tenun tradisional dengan kelas membuat kain.'],
            ['Wisata Sejarah', 'Benteng Tua', 'tempat', 'Pusat Kota Lama', 15000, 'Peninggalan bersejarah dengan pemandu wisata setiap hari.'],
            ['Wisata Alam', 'Air Terjun Sejuk', 'tempat', 'Kawasan Hutan Lindung', 10000, 'Air terjun bertingkat dengan jalur trekking ringan.'],
            ['Tari Tradisional', 'Sanggar Tari Nusantara', 'seni', 'Gedung Kesenian Daerah', 35000, 'Sanggar latihan dan pertunjukan tari tradisional harian.'],
        ] as [$category, $name, $type, $location, $price, $desc]) {
            Destination::create([
                'category_id' => $cat($category),
                'name' => $name,
                'type' => $type,
                'location' => $location,
                'ticket_price' => $price,
                'description' => $desc,
            ]);
        }

        // ---- Event seni budaya ----
        $tari = CulturalEvent::create([
            'category_id' => $cat('Tari Tradisional'),
            'title' => 'Pertunjukan Tari Daerah (KEN)',
            'venue' => 'Gedung Kesenian Daerah',
            'event_date' => now()->addDays(14)->toDateString(),
            'ticket_price' => 100000,
            'ticket_quota' => 35,
            'tenant_quota' => 5,
            'description' => 'Pertunjukan tari tradisional dalam rangkaian Karisma Event Nusantara.',
        ]);

        $festival = CulturalEvent::create([
            'category_id' => $cat('Festival'),
            'title' => 'Festival Kuliner Nusantara',
            'venue' => 'Lapangan Merdeka',
            'event_date' => now()->addDays(30)->toDateString(),
            'ticket_price' => 50000,
            'ticket_quota' => 200,
            'tenant_quota' => 10,
            'description' => 'Festival kuliner dan kriya lokal dengan bazar UMKM terkurasi.',
        ]);

        CulturalEvent::create([
            'category_id' => $cat('Tari Tradisional'),
            'title' => 'Pentas Musik Tradisional',
            'venue' => 'Balai Budaya',
            'event_date' => now()->addDays(45)->toDateString(),
            'ticket_price' => 75000,
            'ticket_quota' => 80,
            'tenant_quota' => 4,
            'description' => 'Pentas alat musik tradisional bersama maestro daerah.',
        ]);
                CulturalEvent::create([
            'category_id' => $cat('Festival'),
            'title' => 'Pasar Seni Rakyat',
            'venue' => 'Alun-Alun Kota',
            'event_date' => now()->addDays(60)->toDateString(),
            'ticket_price' => 30000,
            'ticket_quota' => 150,
            'tenant_quota' => 8,
            'description' => 'Pasar seni dengan pameran kriya dan pertunjukan jalanan.',
        ]);

        CulturalEvent::create([
            'category_id' => $cat('Festival'),
            'title' => 'Festival Budaya Tahun Lalu',
            'venue' => 'Lapangan Merdeka',
            'event_date' => now()->subDays(20)->toDateString(),
            'ticket_price' => 40000,
            'ticket_quota' => 0,
            'tenant_quota' => 6,
            'description' => 'Festival budaya yang telah selesai diselenggarakan.',
        ]);

        CulturalEvent::create([
            'category_id' => $cat('Tari Tradisional'),
            'title' => 'Lomba Tari Pelajar',
            'venue' => 'Gedung Kesenian Daerah',
            'event_date' => now()->subDays(60)->toDateString(),
            'ticket_price' => 20000,
            'ticket_quota' => 0,
            'tenant_quota' => 3,
            'description' => 'Lomba tari antar pelajar yang telah selesai.',
        ]);

        // ---- Tenant UMKM ----
        $merchants = [];
        foreach ([
            ['umkm1@tourismhub.test', 'Budi Santoso', 'Kopi Gayo WBI', 'kuliner', 'Rp 15.000 - 40.000', 'Kopi & Pastry', 'Jl. Merdeka No. 1', '081200000001'],
            ['umkm2@tourismhub.test', 'Siti Aminah', 'Tenun Nusantara', 'kriya', 'Rp 50.000 - 500.000', 'Kain tenun & souvenir', 'Jl. Pengrajin No. 7', '081200000002'],
            ['umkm3@tourismhub.test', 'Andi Pratama', 'Homestay Bukit', 'penginapan', 'Rp 200.000 - 400.000', 'Homestay keluarga', 'Jl. Bukit No. 3', '081200000003'],
        ] as [$email, $owner, $biz, $category, $range, $product, $address, $phone]) {
            $user = User::create([
                'name' => $owner,
                'email' => $email,
                'password' => 'password',
                'role' => 'umkm',
            ]);

            $merchants[] = UmkmMerchant::create([
                'user_id' => $user->id,
                'name' => $biz,
                'category' => $category,
                'price_range' => $range,
                'product_type' => $product,
                'address' => $address,
                'phone' => $phone,
            ]);
        }

        foreach ([
            [$tari, $merchants[0], 'A-01', 'approved'],
            [$tari, $merchants[1], 'A-02', 'approved'],
            [$tari, $merchants[2], null, 'pending'],
            [$festival, $merchants[0], 'B-01', 'approved'],
        ] as [$event, $merchant, $booth, $status]) {
            EventTenant::create([
                'cultural_event_id' => $event->id,
                'umkm_merchant_id' => $merchant->id,
                'booth_no' => $booth,
                'status' => $status,
            ]);
        }

        // ---- Akun wisatawan untuk uji ----
        $tourist = User::create([
            'name' => 'Wisatawan Demo',
            'email' => 'wisatawan@tourismhub.test',
            'password' => 'password',
            'role' => 'wisatawan',
        ]);

        Tourist::create([
            'user_id' => $tourist->id,
            'name' => 'Wisatawan Demo',
            'phone' => '081234567890',
            'origin_city' => 'Medan',
        ]);
    }
}