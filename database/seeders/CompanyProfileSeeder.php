<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CompanyProfile::create([
            'name' => 'PT Incube Digital Solusi',
            'description' => 'Perusahaan IT konsultan dan pengembangan web terpercaya yang menyediakan solusi digital untuk bisnis Anda.',
            'address' => 'Jakarta, Indonesia',
            'email' => 'info@incubesolution.com',
            'phone' => '+62 21 1234 5678'
        ]);
    }
}