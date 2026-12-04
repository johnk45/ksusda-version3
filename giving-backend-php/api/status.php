<?php
$checkoutId = $_GET['id'];
$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
$stmt = $pdo->prepare("SELECT status, result_code, result_desc, mpesa_receipt_number FROM mpesa_transactions WHERE checkout_request_id = ?");
$stmt->execute([$checkoutId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    // Mimic Safaricom's response format for your JS
    $resultCode = ($row['status'] === 'success') ? 0 : ($row['result_code'] ?? 1);
    echo json_encode([
        'success' => true,
        'data' => [
            'ResultCode' => $resultCode,
            'ResultDesc' => $row['result_desc'] ?? 'Pending',
            'mpesaReceiptNumber' => $row['mpesa_receipt_number']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Transaction not found']);
}