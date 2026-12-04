<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php'; // Your DB & API credentials

// 1. Get input from frontend
$input = json_decode(file_get_contents('php://input'), true);
$phone = $input['phoneNumber']; // Expects 2547XXXXXXXX
$amount = $input['amount'];
$accountRef = $input['accountReference'];
$desc = $input['transactionDesc'];
$offerings = $input['offerings']; // Array of items

// 2. Save Pending Transaction to DB
$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
$stmt = $pdo->prepare("INSERT INTO mpesa_transactions (phone_number, amount, account_reference, transaction_desc, status, offerings_json) VALUES (?, ?, ?, ?, 'pending', ?)");
$stmt->execute([$phone, $amount, $accountRef, $desc, json_encode($offerings)]);

// 3. Get OAuth Token from Safaricom
$credentials = base64_encode(CONSUMER_KEY . ":" . CONSUMER_SECRET);
$ch = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($ch), true);
$accessToken = $response['access_token'];

// 4. Generate Password & Timestamp
date_default_timezone_set('Africa/Nairobi');
$timestamp = date('YmdHis');
$password = base64_encode(SHORTCODE . PASSKEY . $timestamp);

// 5. Send STK Push Request
$ch = curl_init(API_BASE . '/mpesa/stkpush/v1/processrequest');
$curl_post_data = [
    'BusinessShortCode' => SHORTCODE,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => SHORTCODE,
    'PhoneNumber' => $phone,
    'CallBackURL' => 'https://yourdomain.com/giving-backend-php/api/callback.php', // MUST BE PUBLIC HTTPS
    'AccountReference' => $accountRef,
    'TransactionDesc' => $desc
];

$ch = curl_init($stkUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken, 'Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = json_decode(curl_exec($ch), true);

// 6. Update DB with CheckoutRequestID for polling later
if (isset($result['CheckoutRequestID'])) {
    $update = $pdo->prepare("UPDATE mpesa_transactions SET checkout_request_id = ?, merchant_request_id = ? WHERE id = ?");
    $update->execute([$result['CheckoutRequestID'], $result['MerchantRequestID'], $pdo->lastInsertId()]);
}

// 7. Return response to frontend
echo json_encode(['success' => true, 'data' => $result]);