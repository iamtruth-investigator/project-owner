<?php
header("Content-Type: application/json");

require "db.php";
require "razorpay-php/Razorpay.php";

use Razorpay\Api\Api;

$data = json_decode(file_get_contents("php://input"), true);

$amount = $data['amount'];
$booking_id = $data['booking_id'];

$api = new Api("RAZORPAY_KEY_ID", "RAZORPAY_KEY_SECRET");

$order = $api->order->create([
    "receipt" => "booking_" . $booking_id,
    "amount" => $amount * 100,
    "currency" => "INR"
]);

echo json_encode([
    "order_id" => $order["id"],
    "amount" => $amount * 100
]);
?>
