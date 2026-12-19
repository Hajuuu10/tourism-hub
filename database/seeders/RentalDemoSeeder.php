<?php

namespace Database\Seeders;

use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\RentalItem;
use Illuminate\Database\Seeder;

class RentalDemoSeeder extends Seeder
{
    /**
     * Data contoh barang sewa (tanpa foto; admin bisa mengunggah foto lewat menu
     * "Sewa Alat & Kendaraan"). Aman dijalankan ulang: tidak membuat data ganda.
     */
    public function run(): void
    {
        $dest = fn (string $name) => Destination::where('name', $name)->value('id');
        $event = fn (string $title) => CulturalEvent::where('title', $title)->value('id');

        $rows = [
            ['d', 'Bukit Panorama', 'Motor Matic 125cc', 'motor', 80000, 'hari', 6, 'Pos Penyewaan, area parkir Bukit Panorama', -3.5952, 98.6722, 'Termasuk 2 helm dan jas hujan. Jaminan KTP.'],
            ['d', 'Bukit Panorama', 'Sepeda Gunung', 'sepeda', 15000, 'jam', 10, 'Pos Penyewaan, area parkir Bukit Panorama', -3.5952, 98.6722, 'Dilengkapi helm dan botol minum.'],
            ['d', 'Desa Wisata Tenun', 'Sepeda Keliling Desa', 'sepeda', 10000, 'jam', 8, 'Balai Desa Wisata Tenun', null, null, 'Rute keliling desa sekitar 5 km.'],
            ['d', 'Air Terjun Sejuk', 'Peralatan Trekking (Tongkat + Jas Hujan)', 'peralatan', 20000, 'hari', 15, 'Loket masuk Air Terjun Sejuk', null, null, 'Cocok untuk jalur trekking ringan.'],
            ['d', 'Benteng Tua', 'Kamera Mirrorless + Lensa Kit', 'kamera', 150000, 'hari', 3, 'Kios Foto, gerbang utama Benteng Tua', null, null, 'Termasuk baterai cadangan dan SD card 64GB.'],
            ['e', 'Festival Kuliner Nusantara', 'Kamera Action Camera', 'kamera', 75000, 'hari', 4, 'Booth Sewa, pintu masuk Lapangan Merdeka', null, null, 'Termasuk casing waterproof dan tongsis.'],
            ['e', 'Pertunjukan Tari Daerah (KEN)', 'Kursi Lipat Portabel', 'peralatan', 10000, 'hari', 20, 'Pos Informasi, Gedung Kesenian Daerah', null, null, 'Praktis untuk menonton pertunjukan.'],
        ];

        foreach ($rows as [$kind, $place, $name, $type, $price, $unit, $stock, $pickup, $lat, $lng, $desc]) {
            $placeId = $kind === 'd' ? $dest($place) : $event($place);
            if (! $placeId) {
                continue;
            }

            RentalItem::firstOrCreate(
                [
                    'name' => $name,
                    'destination_id' => $kind === 'd' ? $placeId : null,
                    'cultural_event_id' => $kind === 'e' ? $placeId : null,
                ],
                [
                    'rental_type' => $type,
                    'price' => $price,
                    'price_unit' => $unit,
                    'stock' => $stock,
                    'pickup_location' => $pickup,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'description' => $desc,
                    'is_active' => true,
                ]
            );
        }
    }
}
