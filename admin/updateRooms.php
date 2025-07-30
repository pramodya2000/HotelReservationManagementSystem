<?php
// updateRooms.php

include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id'];
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $sql = "UPDATE rooms SET room_number=?, room_type=?, price=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsi", $room_number, $room_type, $price, $status, $room_id);

    if ($stmt->execute()) {
        header("Location: manageRooms.php?msg=Room updated successfully");
        exit();
    } else {
        echo "Error updating room: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: manageRooms.php");
    exit();
}
?>