<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Teknik Memotret Golden Hour di Kaldera Gunung Bromo',
                'slug' => 'teknik-memotret-golden-hour-di-kaldera-gunung-bromo',
                'author' => 'Raden Arya Wicaksana',
                'category' => 'Tips Fotografi',
                'image' => 'bromo-sunrise.jpg',
                'content' => "Memotret matahari terbit di Penanjakan Bromo membutuhkan persiapan matang sejak dini hari. Suhu udara yang dapat turun hingga 5 derajat Celcius menuntut perlindungan ekstra pada baterai kamera.\n\nGunakan tripod yang kokoh untuk menjaga ketajaman gambar pada kecepatan rana lambat (slow shutter speed) saat cahaya fajar masih redup. Filter Graduated Neutral Density (GND) sangat membantu menyeimbangkan eksposur antara langit yang mulai terang dan lembah pasir yang masih gelap.\n\nDengan komposisi rule of thirds yang menempatkan kerucut Gunung Semeru di latar belakang, Anda akan mendapatkan kedalaman visual yang dramatis.",
                'published_at' => '2026-10-15',
            ],
            [
                'title' => 'Etika Fotografi Satwa Liar di Taman Nasional Komodo',
                'slug' => 'etika-fotografi-satwa-liar-di-taman-nasional-komodo',
                'author' => 'Bima Satria Nugraha',
                'category' => 'Konservasi',
                'image' => 'komodo-dragon.jpg',
                'content' => "Fotografi satwa liar bukan sekadar mengejar bidikan terbaik, melainkan juga tentang menghormati ruang hidup hewan di habitat aslinya. Di Taman Nasional Komodo, menjaga jarak aman minimal 5 hingga 10 meter adalah aturan mutlak.\n\nGunakan lensa telefoto (200mm ke atas) agar Anda dapat menangkap detail sisik dan ekspresi komodo tanpa mengganggu perilaku alaminya. Selalu ikuti arahan ranger resmi taman nasional dan hindari penggunaan lampu kilat (flash) yang dapat mengejutkan satwa.",
                'published_at' => '2026-10-18',
            ],
            [
                'title' => 'Menangkap Kelembutan Tirai Air Terjun Tumpak Sewu',
                'slug' => 'menangkap-kelembutan-tirai-air-terjun-tumpak-sewu',
                'author' => 'Fajar Santoso',
                'category' => 'Eksplorasi Alam',
                'image' => 'tumpak-sewu.jpg',
                'content' => "Air Terjun Tumpak Sewu di Lumajang menawarkan panorama setengah lingkaran yang megah. Tantangan terbesar bagi fotografer di dasar lembah adalah cipratan air (spray) yang terus-menerus mengenai elemen depan lensa.\n\nBawalah kain microfiber berdaya serap tinggi dan pelindung hujan (rain cover) untuk kamera Anda. Untuk menghasilkan efek aliran air selembut sutra, atur ISO serendah mungkin (ISO 100), bukaan diafragma f/11–f/16, dan kecepatan rana sekitar 1/4 hingga 1 detik.",
                'published_at' => '2026-10-20',
            ],
            [
                'title' => 'Pesona Terumbu Karang dan Karst Kepulauan Raja Ampat',
                'slug' => 'pesona-terumbu-karang-dan-karst-kepulauan-raja-ampat',
                'author' => 'Dian Kartika Putri',
                'category' => 'Eksplorasi Alam',
                'image' => 'raja-ampat.jpg',
                'content' => "Kepulauan Raja Ampat di Papua Barat Daya merupakan jantung segitiga terumbu karang dunia. Dari sudut pandang udara maupun puncak bukit karst seperti Piaynemo dan Misool, gradasi warna biru laut dan hijaunya pulau karang menciptakan simfoni visual yang tiada duanya.\n\nPenggunaan filter Circular Polarizer (CPL) sangat disarankan untuk mengurangi pantulan cahaya matahari di permukaan laut sehingga kejernihan terumbu karang di perairan dangkal tetap terekam sempurna.",
                'published_at' => '2026-10-22',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
