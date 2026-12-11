<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // 1. Read & validate input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) throw new Exception('Invalid JSON payload');

    $phone      = $input['phoneNumber']      ?? null;
    $amount     = $input['amount']           ?? null;
    $offerings  = $input['offerings']        ?? [];

    if (!$phone || !$amount) throw new Exception('Missing phoneNumber or amount');

    // 2. Open DB
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // 3. Insert pending row — matches YOUR column names
    $stmt = $pdo->prepare(
        "INSERT INTO mpesa_transactions (phone, amount, donation_breakdown, status)
         VALUES (?, ?, ?, 'pending')"
    );
    $stmt->execute([$phone, $amount, json_encode($offerings)]);
    $rowId = (int) $pdo->lastInsertId();

    // 4. Get OAuth token
    $credentials = base64_encode(CONSUMER_KEY . ':' . CONSUMER_SECRET);
    $ch = curl_init(API_BASE . '/oauth/v1/generate?grant_type=client_credentials');
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER     => ['Authorization: Basic ' . $credentials],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
    ]);
    $tokenRaw = curl_exec($ch);
    $tokenErr = curl_error($ch);
    curl_close($ch);
    if ($tokenErr) throw new Exception('OAuth cURL error: ' . $tokenErr);

    $tokenRes = json_decode($tokenRaw, true);
    if (empty($tokenRes['access_token'])) throw new Exception('No access token: ' . $tokenRaw);
    $accessToken = $tokenRes['access_token'];

    // 5. Build STK payload                                    
    date_default_timezone_set('Africa/Nairobi');
    $timestamp = date('YmdHis');
    $password  = base64_encode(SHORTCODE . PASSKEY . $timestamp);

    $accountRef = $input['accountReference'] ?? 'KSUSDA-OFFERING';
    $desc       = $input['transactionDesc']  ?? 'Tithe & Offerings';

    $payload = [
        'BusinessShortCode' => SHORTCODE,
        'Password'          => $password,
        'Timestamp'         => $timestamp,
        'TransactionType'   => 'CustomerPayBillOnline',
        'Amount'            => (int) ceil($amount),
        'PartyA'            => $phone,
        'PartyB'            => SHORTCODE,
        'PhoneNumber'       => $phone,
        'CallBackURL'       => CALLBACK_URL,
        'AccountReference'  => substr($accountRef, 0, 12),
        'TransactionDesc'   => substr($desc, 0, 60),
    ];

    // 6. Fire STK push
    $ch = curl_init(API_BASE . '/mpesa/stkpush/v1/processrequest');
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ],
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
    ]);
    $stkRaw = curl_exec($ch);
    $stkErr = curl_error($ch);
    curl_close($ch);

    file_put_contents(
        __DIR__ . '/stkpush-log.txt',
        date('c') . "  ROW={$rowId}  RAW=" . $stkRaw . "  ERR=" . $stkErr . "\n",
        FILE_APPEND
    );

    if ($stkErr) throw new Exception('STK cURL error: ' . $stkErr);
    $result = json_decode($stkRaw, true);
    if (!is_array($result)) throw new Exception('Non-JSON STK response: ' . $stkRaw);

    // 7. Check STK failure
    if (empty($result['CheckoutRequestID'])) {
        $msg = $result['errorMessage'] ?? $result['ResponseDescription'] ?? 'STK push rejected';
        $pdo->prepare("UPDATE mpesa_transactions SET status='failed', result_desc=? WHERE id=?")
            ->execute([$msg, $rowId]);
        echo json_encode(['success' => false, 'message' => $msg, 'raw' => $result]);
        exit;
    }

    // 8. Save CheckoutRequestID — YOUR column names
    $pdo->prepare(
        "UPDATE mpesa_transactions
         SET checkout_request_id = ?, merchant_request_id = ?
         WHERE id = ?"
    )->execute([
        $result['CheckoutRequestID'],
        $result['MerchantRequestID'] ?? null,
        $rowId,
    ]);

    echo json_encode(['success' => true, 'data' => [
        'checkoutRequestId' => $result['CheckoutRequestID'],
        'merchantRequestId' => $result['MerchantRequestID'] ?? null,
        'rowId'             => $rowId,
    ]]);

} catch (Throwable $e) {
    file_put_contents(
        __DIR__ . '/stkpush-log.txt',
        date('c') . "  FATAL: " . $e->getMessage() . "\n",
        FILE_APPEND
    );
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}