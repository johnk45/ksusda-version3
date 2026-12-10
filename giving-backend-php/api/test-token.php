<?php
// Show errors so nothing is silent
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<pre>";

// 1. Resolve config path and confirm it exists
$configPath = __DIR__ . '/../config.php';
echo "Looking for config at: " . realpath($configPath) . "\n";
echo "Config file exists? " . (file_exists($configPath) ? "YES" : "NO") . "\n";

if (!file_exists($configPath)) {
    die("STOP: config.php not found at that path. Fix the folder structure.\n");
}

// 2. Load it
require_once $configPath;

// 3. Confirm constants
echo "ENV defined?        " . (defined('ENV') ? "YES (" . ENV . ")" : "NO") . "\n";
echo "API_BASE defined?   " . (defined('API_BASE') ? "YES (" . API_BASE . ")" : "NO") . "\n";
echo "CONSUMER_KEY set?   " . (defined('CONSUMER_KEY') ? "YES" : "NO") . "\n";
echo "CONSUMER_SECRET?    " . (defined('CONSUMER_SECRET') ? "YES" : "NO") . "\n";
echo "SHORTCODE set?      " . (defined('SHORTCODE') ? "YES (" . SHORTCODE . ")" : "NO") . "\n";
echo "PASSKEY set?        " . (defined('PASSKEY') ? "YES" : "NO") . "\n\n";

if (!defined('API_BASE')) {
    die("STOP: API_BASE still undefined after loading config. Your config.php is not the one being loaded.\n");
}

// 4. Get token
$credentials = base64_encode(CONSUMER_KEY . ":" . CONSUMER_SECRET);
$ch = curl_init(API_BASE . '/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

echo "HTTP status: " . $httpCode . "\n";
if ($curlErr) {
    echo "cURL error: " . $curlErr . "\n";
}
echo "Raw response:\n" . $response . "\n";
echo "</pre>";