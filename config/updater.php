<?php

return [
    'fallback_version' => env('APP_VERSION', '1.0.0'),

    'github_owner' => env('UPDATER_GITHUB_OWNER', 'Alaz-Development'),
    'github_repo' => env('UPDATER_GITHUB_REPO', 'alaz-development.github.io'),
    'github_token' => env('UPDATER_GITHUB_TOKEN'),

    'asset_pattern' => env('UPDATER_ASSET_PATTERN', 'alaz-web-*-update.zip'),
    'checksum_pattern' => env('UPDATER_CHECKSUM_PATTERN', 'alaz-web-*-update.zip.sha256'),
    'allow_zipball_fallback' => (bool) env('UPDATER_ALLOW_ZIPBALL_FALLBACK', true),
    'cache_minutes' => (int) env('UPDATER_CACHE_MINUTES', 15),

    'protected_paths' => [
        '.env',
        '.env.backup',
        '.env.local',
        '.env.production',
        '.git',
        '.github',
        'storage',
        'public/storage',
        'public/app-ads.txt',
        'app-ads.txt',
    ],

    'app_installed' => (bool) env('APP_INSTALLED', false),
    'enforce_installer_in_tests' => false,
];
