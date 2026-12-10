<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$checkoutId = $_GET['id'] ?? '';
if (!$checkoutId) {
    echo json_encode(['success' => false, 'message' => 'Missing id']);
    exit;
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare(
        "SELECT status, result_code, result_desc, mpesa_receipt
         FROM mpesa_transactions WHERE checkout_request_id = ?"
    );
    $stmt->execute([$checkoutId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Not found']);
        exit;
    }

    $resultCode = ($row['status'] === 'success') ? 0
                : (($row['status'] === 'failed')  ? ($row['result_code'] ?? 1) : null);

    echo json_encode([
        'success' => true,
        'data' => [
            'ResultCode'         => $resultCode,
            'ResultDesc'         => $row['result_desc'] ?? 'Pending',
            'mpesaReceiptNumber' => $row['mpesa_receipt'],
        ],
    ]);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}