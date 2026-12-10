<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Ekspedisi Fotografi Lanskap Bromo & Ijen',
                'category' => 'Ekspedisi Foto',
                'price' => 3500000,
                'duration' => '4 Hari 3 Malam',
                'image' => 'bromo-sunrise.jpg',
                'description' => 'Program pendampingan fotografi lapangan langsung bersama mentor profesional menuju titik pandang terbaik di Kaldera Bromo, Air Terjun Tumpak Sewu, dan Kawah Ijen. Termasuk transportasi lokal, akomodasi, dan sesi review hasil foto.',
                'is_featured' => true,
            ],
            [
                'name' => 'Workshop Fotografi Satwa Liar & Konservasi',
                'category' => 'Workshop',
                'price' => 1750000,
                'duration' => '2 Hari Intensif',
                'image' => 'orangutan-sumatra.jpg',
                'description' => 'Pelatihan intensif teknik memotret satwa liar di habitat alami, pengaturan fokus cepat, pemilihan lensa telefoto, serta pemahaman etika konservasi bersama fotografer alam berpengalaman.',
                'is_featured' => true,
            ],
            [
                'name' => 'Cetak Fine Art Kanvas Galeri (Ukuran A1)',
                'category' => 'Produk Cetak',
                'price' => 1250000,
                'duration' => 'Estimasi 5 Hari Kerja',
                'image' => 'raja-ampat.jpg',
                'description' => 'Layanan cetak karya fotografi pilihan dari koleksi Lensa Alam menggunakan tinta pigmen arsip 12 warna di atas kanvas katun museum-grade yang tahan pudar hingga puluhan tahun.',
                'is_featured' => true,
            ],
            [
                'name' => 'Lisensi Foto Komersial & Editorial',
                'category' => 'Lisensi Digital',
                'price' => 850000,
                'duration' => 'Akses Instan',
                'image' => 'danau-toba.jpg',
                'description' => 'Penyediaan file RAW dan JPEG resolusi penuh tanpa watermark untuk kebutuhan publikasi majalah, kampanye pariwisata, desain interior hotel, dan media cetak nasional.',
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}
