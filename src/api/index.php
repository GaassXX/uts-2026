<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// 1. Ensure writable /tmp directories exist on Vercel's read-only filesystem
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/app/public',
    '/tmp/storage/app/private',
    '/tmp/storage/app/livewire-tmp',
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
$needsMigrateAndSeed = false;

if (!$hasExternalDb) {
    $sqlitePath = '/tmp/database.sqlite';
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$sqlitePath}");
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $sqlitePath;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $sqlitePath;

    if (!file_exists($sqlitePath)) {
        @touch($sqlitePath);
        $needsMigrateAndSeed = true;
    } elseif (class_exists('PDO')) {
        try {
            $pdo = new PDO('sqlite:' . $sqlitePath);
            $hasUsersTable = (bool) $pdo
                ->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")
                ->fetchColumn();
            if (!$hasUsersTable) {
                $needsMigrateAndSeed = true;
            }
        } catch (Throwable) {
            $needsMigrateAndSeed = true;
        }
    }
}

// 3. Serve uploaded (/tmp) or committed storage files directly (avoids symlink issues on Vercel)
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($uriPath, '/storage/')) {
    $relative = ltrim(substr($uriPath, strlen('/storage/')), '/');
    $candidateDirs = [
        '/tmp/storage/app/public',
        __DIR__ . '/../storage/app/public',
    ];

    foreach ($candidateDirs as $rawBaseDir) {
        $baseDir = realpath($rawBaseDir);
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

// 5. Auto-migrate & seed ephemeral SQLite on cold start when no external DB is set
if ($needsMigrateAndSeed) {
    try {
        $kernel = $app->make(Kernel::class);
        $kernel->call('migrate', ['--force' => true]);
        $kernel->call('db:seed', ['--force' => true]);
    } catch (Throwable $e) {
        error_log('Vercel SQLite migrate/seed error: ' . $e->getMessage());
    }
}

$app->handleRequest(Request::capture());
