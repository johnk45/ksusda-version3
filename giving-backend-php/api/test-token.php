<?php
require_once __DIR__ . '/../config.php';
$credentials = base64_encode(CONSUMER_KEY . ":" . CONSUMER_SECRET);
$ch = curl_init(API_BASE . '/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
header('Content-Type: application/json');
echo $response;