<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../includes/config.php';

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get event details first to delete image
$query = "SELECT Image FROM event WHERE Event_ID = $event_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $event = mysqli_fetch_assoc($result);
    
    // Delete image file if exists
    if (!empty($event['Image']) && file_exists('../images/' . $event['Image'])) {
        unlink('../images/' . $event['Image']);
    }
    
    // Delete event from database
    $delete_query = "DELETE FROM event WHERE Event_ID = $event_id";
    mysqli_query($conn, $delete_query);
}

header('Location: dashboard.php?success=deleted');
exit();
?>