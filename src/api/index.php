<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// 1. Ensure writable /tmp directories exist on Vercel's read-only filesystem
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap_cache',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// 2. Fallback to ephemeral /tmp SQLite database if no external DB is configured on Vercel
$hasExternalDb = !empty(getenv('DB_HOST')) || !empty(getenv('DB_URL'));
if (!$hasExternalDb) {
    $sqlitePath = '/tmp/database.sqlite';
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$sqlitePath}");
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $sqlitePath;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $sqlitePath;

    if (!file_exists($sqlitePath) && class_exists('PDO')) {
        try {
            $pdo = new PDO('sqlite:' . $sqlitePath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec('
                CREATE TABLE IF NOT EXISTS profiles (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    tagline TEXT NULL,
                    bio TEXT NOT NULL,
                    about_detail TEXT NULL,
                    cv_url TEXT NULL,
                    photo TEXT NULL,
                    email TEXT NOT NULL,
                    github TEXT NULL,
                    linkedin TEXT NULL,
                    whatsapp TEXT NULL,
                    location TEXT NULL,
                    instagram TEXT NULL,
                    skills TEXT NOT NULL,
                    skill_percentages TEXT NULL,
                    years_experience INTEGER DEFAULT 1,
                    total_projects INTEGER DEFAULT 0,
                    availability TEXT DEFAULT "Available for work",
                    created_at TEXT NULL,
                    updated_at TEXT NULL
                );
                CREATE TABLE IF NOT EXISTS projects (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    slug TEXT NULL,
                    thumbnail TEXT NULL,
                    description TEXT NOT NULL,
                    problem_analysis TEXT NOT NULL,
                    solution TEXT NULL,
                    features TEXT NULL,
                    tech_stack TEXT NOT NULL,
                    diagram TEXT NULL,
                    flowchart TEXT NULL,
                    erd_diagram TEXT NULL,
                    use_case TEXT NULL,
                    document TEXT NULL,
                    github_url TEXT NULL,
                    demo_url TEXT NULL,
                    status TEXT DEFAULT "planning",
                    progress INTEGER DEFAULT 0,
                    is_final_project INTEGER DEFAULT 0,
                    created_at TEXT NULL,
                    updated_at TEXT NULL
                );
                CREATE TABLE IF NOT EXISTS experiences (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    company TEXT NULL,
                    period TEXT NOT NULL,
                    description TEXT NULL,
                    "order" INTEGER DEFAULT 0,
                    created_at TEXT NULL,
                    updated_at TEXT NULL
                );
                CREATE TABLE IF NOT EXISTS contacts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    email TEXT NOT NULL,
                    subject TEXT NOT NULL,
                    message TEXT NOT NULL,
                    is_read INTEGER DEFAULT 0,
                    created_at TEXT NULL,
                    updated_at TEXT NULL
                );
            ');

            $count = (int) $pdo->query('SELECT COUNT(*) FROM profiles')->fetchColumn();
            if ($count === 0) {
                $stmt = $pdo->prepare('
                    INSERT INTO profiles (
                        name, tagline, bio, email, github, linkedin, location,
                        skills, skill_percentages, years_experience, total_projects, availability
                    ) VALUES (
                        :name, :tagline, :bio, :email, :github, :linkedin, :location,
                        :skills, :skill_percentages, :years_experience, :total_projects, :availability
                    )
                ');
                $stmt->execute([
                    ':name' => 'Rizqi Bagas Wicaksono',
                    ':tagline' => 'Pengembang Full-Stack & Rekayasa AI',
                    ':bio' => 'Seorang web developer yang passionate dalam membangun aplikasi web yang user-friendly dan scalable. Memiliki pengalaman dalam menggunakan Laravel, PHP, dan modern frontend technologies.',
                    ':email' => 'rizqibagaswicaksonoo@gmail.com',
                    ':github' => 'https://github.com/GaassXX',
                    ':linkedin' => 'https://linkedin.com',
                    ':location' => 'Jakarta, Indonesia',
                    ':skills' => json_encode(['PHP', 'Laravel', 'Livewire', 'Filament', 'HTML', 'CSS', 'JavaScript', 'Tailwind CSS', 'MySQL', 'Docker']),
                    ':skill_percentages' => json_encode([
                        ['name' => 'PHP & Laravel', 'percentage' => 88],
                        ['name' => 'Livewire & Filament', 'percentage' => 85],
                        ['name' => 'Tailwind CSS & UI/UX', 'percentage' => 82],
                        ['name' => 'MySQL / MariaDB', 'percentage' => 80],
                    ]),
                    ':years_experience' => 1,
                    ':total_projects' => 5,
                    ':availability' => 'Available for work',
                ]);
            }
        } catch (Throwable) {
            // If SQLite setup fails, let PortfolioData fallback handle it gracefully.
        }
    }
}

// 3. Serve committed public storage files directly (avoids symlink issues on Vercel)
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($uriPath, '/storage/')) {
    $relative = ltrim(substr($uriPath, strlen('/storage/')), '/');
    $baseDir = realpath(__DIR__ . '/../storage/app/public');
    $filePath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $relative) : false;

    if ($baseDir && $filePath && str_starts_with($filePath, $baseDir . DIRECTORY_SEPARATOR) && is_file($filePath)) {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
        ];
        $mime = $mimeMap[$ext] ?? (@mime_content_type($filePath) ?: 'application/octet-stream');
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: public, max-age=86400');
        readfile($filePath);
        exit;
    }

    http_response_code(404);
    exit;
}

// 4. Boot Laravel with writable /tmp storage path
define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');

$app->handleRequest(Request::capture());
