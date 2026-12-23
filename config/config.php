<?php
declare(strict_types=1);

/**
 * Techno World BD — Configuration (cPanel Ready)
 * Update the db credentials below after creating your MySQL database in cPanel,
 * OR visit /install.php in your browser to configure automatically.
 */

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'technoworldbd.com';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$detectedBaseUrl = $scheme . '://' . $host . ($scriptDir !== '' && $scriptDir !== '.' ? $scriptDir : '');

$config = [
    'app' => [
        'name' => 'Techno World BD',
        'name_bn' => 'টেকনো ওয়ার্ল্ড বি.ডি',
        'url' => getenv('APP_URL') ?: $detectedBaseUrl,
        'timezone' => 'Asia/Dhaka',
        'debug' => false,
        'currency' => '৳',
        'developer_name' => 'Jainal Abedin',
        'developer_url' => 'https://jainalabedin.com',
        'company_name' => 'Dream Career IT Bangladesh',
        'company_url' => 'https://dcitbd.com',
    ],
    'db' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'database' => getenv('DB_NAME') ?: 'technowo_twbd',
        'username' => getenv('DB_USER') ?: 'technowo_twbd',
        'password' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'from_email' => getenv('MAIL_FROM') ?: 'contact@technoworldbd.com',
        'from_name' => 'Techno World BD',
    ],
    'google_oauth' => [
        'client_id' => getenv('GOOGLE_CLIENT_ID') ?: '',
        'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: '',
        'redirect_uri' => $detectedBaseUrl . '/auth/google/callback',
    ],
];

$GLOBALS['APP_CONFIG'] = $config;
