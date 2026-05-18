<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Website Portofolio Personal',
                'slug' => 'website-portofolio-personal',
                'category' => 'Web Application',
                'excerpt' => 'Website portofolio responsif dengan halaman Home, Showcase Project, Contact, dan admin panel.',
                'description' => 'Website ini dibuat menggunakan Laravel, Livewire, Blade, Filament v3, MariaDB, dan Docker. Fitur utama meliputi pengelolaan profil, skill, project, progress project, serta pesan kontak dari pengunjung.',
                'tech_stack' => [
                    'Laravel',
                    'Livewire',
                    'Blade',
                    'Filament v3',
                    'MariaDB',
                    'Docker',
                ],
                'status' => 'in_progress',
                'progress_percentage' => 80,
                'repository_url' => 'https://github.com/username/portfolio',
                'demo_url' => null,
                'thumbnail_path' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Sistem Informasi CRUD',
                'slug' => 'sistem-informasi-crud',
                'category' => 'CRUD Application',
                'excerpt' => 'Aplikasi CRUD sederhana menggunakan Laravel dan Filament.',
                'description' => 'Project ini menerapkan konsep MVC menggunakan Laravel, MariaDB sebagai database, dan Filament v3 sebagai admin panel untuk mengelola data secara dinamis.',
                'tech_stack' => [
                    'Laravel',
                    'Filament v3',
                    'MariaDB',
                ],
                'status' => 'done',
                'progress_percentage' => 100,
                'repository_url' => null,
                'demo_url' => null,
                'thumbnail_path' => null,
                'is_featured' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                [
                    'slug' => $project['slug'],
                ],
                $project
            );
        }
    }
}