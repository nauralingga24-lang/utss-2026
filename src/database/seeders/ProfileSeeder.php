<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->update([
            'is_active' => false,
        ]);

        Profile::query()->updateOrCreate(
            [
                'email' => 'lingga@gmail.com',
            ],
            [
                'name' => 'Lingga Naura Rediana',
                'title' => 'Mahasiswa',
                'photo_path' => null,
                'location' => 'Wallet',
                'short_bio' => 'Saya Adalah Fullstack Developer',
                'about' => 'Saya Adalah Mahasiswa Semester 4',
                'github_url' => 'https://github.com/nauralingga24-lang',
                'linkedin_url' => 'https://www.instagram.com/lnrraa_?igsh=MWs3YmV6OGd0anJicg==',
                'website_url' => null,
                'is_active' => true,
            ]
        );
    }
}