<?php

namespace App\Support;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Throwable;

class PortfolioData
{
    /**
     * Fetch the primary profile from the database, falling back to defaults if unavailable.
     */
    public static function profile(): Profile
    {
        try {
            $profile = Profile::first();
            if ($profile instanceof Profile) {
                return $profile;
            }
        } catch (Throwable) {
            // Fall back to default profile when database is not configured or migrated yet.
        }

        return new Profile([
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
        ]);
    }

    /**
     * Fetch featured projects safely.
     */
    public static function featuredProjects(int $limit = 3): Collection
    {
        try {
            return Project::latest()->take($limit)->get();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Fetch paginated projects safely with search and status filters.
     */
    public static function paginateProjects(string $search = '', string $filterStatus = '', int $perPage = 9): LengthAwarePaginator
    {
        try {
            return Project::query()
                ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                }))
                ->when($filterStatus, fn ($q) => $q->where('status', $filterStatus))
                ->latest()
                ->paginate($perPage);
        } catch (Throwable) {
            return new LengthAwarePaginator([], 0, $perPage);
        }
    }

    /**
     * Fetch ordered experiences safely.
     */
    public static function experiences(): Collection
    {
        try {
            return Experience::orderBy('order')->get();
        } catch (Throwable) {
            return collect();
        }
    }
}
