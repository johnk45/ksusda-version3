<?php
// Debug logger FIRST — proves Safaricom reached you
file_put_contents(
    __DIR__ . '/callback-log.txt',
    date('c') . " " . file_get_contents('php://input') . "\n",
    FILE_APPEND
);

require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['Body']['stkCallback'])) {
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback']);
    exit;
}

$cb            = $data['Body']['stkCallback'];
$checkoutId    = $cb['CheckoutRequestID']      ?? null;
$merchantId    = $cb['MerchantRequestID']       ?? null;
$resultCode    = $cb['ResultCode']              ?? null;
$resultDesc    = $cb['ResultDesc']              ?? '';
$rawJson       = json_encode($data);

if (!$checkoutId) {
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Missing CheckoutRequestID']);
    exit;
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    if ((string)$resultCode === '0') {
        // Extract metadata from Safaricom
        $receipt = null;
        $amount  = null;
        $phone   = null;
        $txDate  = null;

        $items = $cb['CallbackMetadata']['Item'] ?? [];
        foreach ($items as $item) {
            $name = $item['Name'] ?? '';
            $val  = $item['Value'] ?? null;
            if ($name === 'MpesaReceiptNumber') $receipt = $val;
            if ($name === 'Amount')             $amount  = $val;
            if ($name === 'PhoneNumber')        $phone   = $val;
            if ($name === 'TransactionDate')    {
                // Format 20251204143012 → YYYY-MM-DD HH:MM:SS
                $txDate = preg_match('/^\d{14}$/', (string)$val)
                    ? substr($val, 0, 4) . '-' . substr($val, 4, 2) . '-' . substr($val, 6, 2)
                      . ' ' . substr($val, 8, 2) . ':' . substr($val, 10, 2) . ':' . substr($val, 12, 2)
                    : null;
            }
        }

        $stmt = $pdo->prepare(
            "UPDATE mpesa_transactions
             SET status = 'success',
                 mpesa_receipt = ?,
                 result_code = ?,
                 result_desc = ?,
                 raw_callback = ?
             WHERE checkout_request_id = ?"
        );
        $stmt->execute([$receipt, $resultCode, $resultDesc, $rawJson, $checkoutId]);

    } else {
        $stmt = $pdo->prepare(
            "UPDATE mpesa_transactions
             SET status = 'failed',
                 result_code = ?,
                 result_desc = ?,
                 raw_callback = ?
             WHERE checkout_request_id = ?"
        );
        $stmt->execute([$resultCode, $resultDesc, $rawJson, $checkoutId]);
    }

    echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);

} catch (Throwable $e) {
    file_put_contents(
        __DIR__ . '/callback-log.txt',
        date('c') . "  DB ERROR: " . $e->getMessage() . "\n",
        FILE_APPEND
    );
    // Still return success to Safaricom so it doesn't retry forever
    echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted (DB error logged)']);
}