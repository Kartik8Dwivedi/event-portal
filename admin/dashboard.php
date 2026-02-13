<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../includes/config.php';

// Check connection
if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}

// Fetch all events
$query = "SELECT * FROM event ORDER BY Date DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Admin Dashboard</h1>
            <nav>
                <a href="../index.php" target="_blank">View Site</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h2>Manage Events</h2>
            <a href="add-event.php" class="btn">+ Add New Event</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="success">
                <?php
                if ($_GET['success'] == 'added') echo 'Event added successfully!';
                if ($_GET['success'] == 'updated') echo 'Event updated successfully!';
                if ($_GET['success'] == 'deleted') echo 'Event deleted successfully!';
                ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($event = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($event['Event_Name']); ?></td>
                            <td><?php echo date('F j, Y', strtotime($event['Date'])); ?></td>
                            <td><?php echo htmlspecialchars($event['Venue']); ?></td>
                            <td><?php echo htmlspecialchars($event['Category']); ?></td>
                            <td>
                                <a href="edit-event.php?id=<?php echo $event['Event_ID']; ?>" class="action-btn edit-btn">Edit</a>
                                <a href="delete-event.php?id=<?php echo $event['Event_ID']; ?>" 
                                   class="action-btn delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>No events found. <a href='add-event.php' style='color: #667eea;'>Add your first event!</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>