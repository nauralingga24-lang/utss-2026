<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::query()->updateOrCreate(
            [
                'email' => 'visitor@example.com',
                'subject' => 'Contoh Pesan Kontak',
            ],
            [
                'name' => 'Visitor Demo',
                'message' => 'Ini adalah contoh pesan kontak dari halaman contact website portofolio.',
                'is_read' => false,
            ]
        );
    }
}