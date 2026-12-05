<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Rizqi Bagas Wicaksono',
                'tagline' => 'Pengembang Full-Stack & Rekayasa AI',
                'bio' => 'Seorang web developer yang passionate dalam membangun aplikasi web yang user-friendly dan scalable. Memiliki pengalaman dalam menggunakan Laravel, PHP, dan modern frontend technologies.',
                'email' => 'rizqibagaswicaksonoo@gmail.com',
                'github' => 'https://github.com/GaassXX',
                'linkedin' => 'https://linkedin.com',
                'location' => 'Jakarta, Indonesia',
                'years_experience' => 1,
                'total_projects' => 5,
                'availability' => 'Available for work',
                'skills' => ['PHP', 'Laravel', 'Livewire', 'Filament', 'HTML', 'CSS', 'JavaScript', 'Tailwind CSS', 'MySQL', 'Docker'],
                'skill_percentages' => [
                    ['name' => 'PHP & Laravel', 'percentage' => 88],
                    ['name' => 'Livewire & Filament', 'percentage' => 85],
                    ['name' => 'Tailwind CSS & UI/UX', 'percentage' => 82],
                    ['name' => 'MySQL / MariaDB', 'percentage' => 80],
                ],
            ]
        );
    }
}
