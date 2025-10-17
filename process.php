<?php
header('Content-Type: application/json');

// Get raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

$cash = $data['cash'] ?? null;
$quantity = $data['quantity'] ?? null;
$price = $data['price'] ?? null;

// Check for empty fields
if (empty($cash) || empty($quantity)) {
    echo json_encode([
        "status" => "error",
        "message" => "Please fill in all fields."
    ]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode([
        "status" => "error",
        "message" => "Insufficient funds!"
    ]);
} else {
    $change = $cash - $total;
    echo json_encode([
        "status" => "success",
        "message" => "Transaction successful!",
        "change" => $change
    ]);
}
?>
