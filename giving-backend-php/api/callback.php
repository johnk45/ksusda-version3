<?php
// This URL receives POST data from Safaricom (not your frontend)
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['Body']['stkCallback'])) {
    $callback = $data['Body']['stkCallback'];
    $checkoutId = $callback['CheckoutRequestID'];
    $resultCode = $callback['ResultCode'];
    $resultDesc = $callback['ResultDesc'];

    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);

    if ($resultCode == 0) {
        // Success
        $metadata = $callback['CallbackMetadata']['Item'];
        $receipt = '';
        $amount = 0;
        $transDate = '';

        foreach ($metadata as $item) {
            if ($item['Name'] == 'MpesaReceiptNumber') $receipt = $item['Value'];
            if ($item['Name'] == 'Amount') $amount = $item['Value'];
            if ($item['Name'] == 'TransactionDate') $transDate = date('Y-m-d H:i:s', strtotime($item['Value']));
        }

        $stmt = $pdo->prepare("UPDATE mpesa_transactions SET status = 'success', mpesa_receipt_number = ?, transaction_date = ?, result_code = ?, result_desc = ? WHERE checkout_request_id = ?");
        $stmt->execute([$receipt, $transDate, $resultCode, $resultDesc, $checkoutId]);

    } else {
        // Failed/Cancelled
        $stmt = $pdo->prepare("UPDATE mpesa_transactions SET status = 'failed', result_code = ?, result_desc = ? WHERE checkout_request_id = ?");
        $stmt->execute([$resultCode, $resultDesc, $checkoutId]);
    }
}
// Always return a success response to Safaricom so they stop retrying
header('Content-Type: application/json');
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);