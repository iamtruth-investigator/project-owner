<?php
include 'db.php';

$booking_id = $_GET['bookingID'];

$stmt = $conn->prepare("SELECT total FROM bookings WHERE id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){
    echo json_encode(["total" => $row['total']]);
} else {
    echo json_encode(["error" => "Booking not found"]);
}

$stmt->close();
?>
