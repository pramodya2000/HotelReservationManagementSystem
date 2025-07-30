<?php
// deleteRooms.php
// Deletes a room from the database based on room_id passed via GET

require_once '../config/database.php'; // Adjust path as needed

if (isset($_GET['room_id'])) {
    $room_id = intval($_GET['room_id']);

    // Prepare and execute delete statement
    $stmt = $conn->prepare("DELETE FROM rooms WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);

    if ($stmt->execute()) {
        header("Location: manageRooms.php?msg=Room+deleted+successfully");
        exit();
    } else {
        echo "Error deleting room: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>