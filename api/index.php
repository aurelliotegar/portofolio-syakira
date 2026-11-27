<?php

// Prepare writable directories and database for Vercel Serverless environment
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || !empty(getenv('VERCEL'))) {
    $dirs = [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    // Copy SQLite database to writable /tmp
    $sourceDb = __DIR__ . '/../database/database.sqlite';
    $targetDb = '/tmp/database.sqlite';
    if (file_exists($sourceDb) && !file_exists($targetDb)) {
        @copy($sourceDb, $targetDb);
    }
    if (file_exists($targetDb)) {
        putenv("DB_DATABASE={$targetDb}");
        $_ENV['DB_DATABASE'] = $targetDb;
        $_SERVER['DB_DATABASE'] = $targetDb;
    }
}

require __DIR__ . '/../public/index.php';
