<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['company_name' => 'Lensa Alam Indonesia'],
            [
                'tagline' => 'Mengabadikan Keindahan Alam Nusantara Secara Autentik',
                'description' => 'Lensa Alam Indonesia adalah studio kreatif dan galeri fotografi alam yang berdedikasi mendokumentasikan kekayaan lanskap, ekosistem bahari, pegunungan vulkanik, serta satwa endemik Indonesia melalui karya visual berkualitas tinggi.',
                'vision' => 'Menjadi pusat kurasi fotografi alam terdepan di Indonesia yang menginspirasi kepedulian terhadap kelestarian lingkungan dan pariwisata berkelanjutan.',
                'mission' => "1. Menghadirkan dokumentasi visual alam Indonesia berstandar internasional.\n2. Mendukung fotografer lokal melalui ruang pamer digital dan ekspedisi kolaboratif.\n3. Mengedukasi masyarakat mengenai pentingnya konservasi alam melalui penceritaan visual.",
                'email' => 'halo@lensaalam.id',
                'phone' => '+62 812-3456-7890',
                'address' => 'Jl. Rimba Nusantara No. 45, Kota Bogor, Jawa Barat',
                'founded_year' => '2021',
                'logo' => 'danau-toba.jpg',
            ]
        );
    }
}
