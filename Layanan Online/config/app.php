<?php

return [
    'name' => env('APP_NAME', 'Layanan Online BKPSDM'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8002'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
    'locale' => env('APP_LOCALE', 'id'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'id'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'survey_url' => env('SURVEY_APP_URL', 'http://localhost:8001/form'),
    'admin_url' => env('ADMIN_APP_URL', 'http://localhost:8000'),
    'wa_bot_url' => env('WA_BOT_URL', 'http://127.0.0.1:3000/send'),
];
