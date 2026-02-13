<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../includes/config.php';

$error = '';
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch event details
$query = "SELECT * FROM event WHERE Event_ID = $event_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$event = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Handle image upload
    $image_name = $event['Image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Delete old image
            if (!empty($event['Image']) && file_exists('../images/' . $event['Image'])) {
                unlink('../images/' . $event['Image']);
            }
            
            $image_name = uniqid() . '.' . $ext;
            $upload_path = '../images/' . $image_name;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
        }
    }
    
    $query = "UPDATE event SET 
              Event_Name = '$event_name',
              Date = '$date',
              Venue = '$venue',
              Description = '$description',
              Category = '$category',
              Image = '$image_name'
              WHERE Event_ID = $event_id";
    
    if (mysqli_query($conn, $query)) {
        header('Location: dashboard.php?success=updated');
        exit();
    } else {
        $error = 'Error updating event: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Edit Event</h1>
            <nav>
                <a href="dashboard.php">Back to Dashboard</a>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Event Name *</label>
                    <input type="text" name="event_name" value="<?php echo htmlspecialchars($event['Event_Name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date" value="<?php echo $event['Date']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Venue *</label>
                    <input type="text" name="venue" value="<?php echo htmlspecialchars($event['Venue']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="Concert" <?php echo $event['Category'] == 'Concert' ? 'selected' : ''; ?>>Concert</option>
                        <option value="Festival" <?php echo $event['Category'] == 'Festival' ? 'selected' : ''; ?>>Festival</option>
                        <option value="Workshop" <?php echo $event['Category'] == 'Workshop' ? 'selected' : ''; ?>>Workshop</option>
                        <option value="Sports" <?php echo $event['Category'] == 'Sports' ? 'selected' : ''; ?>>Sports</option>
                        <option value="Other" <?php echo $event['Category'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?php echo htmlspecialchars($event['Description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Event Image</label>
                    <?php if (!empty($event['Image'])): ?>
                        <img src="../images/<?php echo $event['Image']; ?>" style="max-width: 200px; display: block; margin-bottom: 10px;">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>

                <button type="submit" class="btn">Update Event</button>
            </form>
        </div>
    </div>
</body>
</html>