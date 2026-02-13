<?php
require_once 'includes/config.php';

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = "SELECT * FROM event WHERE Event_ID = $event_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit();
}

$event = mysqli_fetch_assoc($result);
$image = !empty($event['Image']) ? 'images/' . $event['Image'] : 'images/default.jpg';
$date = date('F j, Y', strtotime($event['Date']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['Event_Name']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>🎉 Raipur Event Portal</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </div>
    </header>

    <div class="container" style="margin-top: 40px; margin-bottom: 60px;">
        <div style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <img src="<?php echo htmlspecialchars($image); ?>" 
                 alt="<?php echo htmlspecialchars($event['Event_Name']); ?>" 
                 style="width: 100%; height: 400px; object-fit: cover;">
            
            <div style="padding: 40px;">
                <h1 style="color: #667eea; margin-bottom: 20px; font-size: 2.5rem;">
                    <?php echo htmlspecialchars($event['Event_Name']); ?>
                </h1>
                
                <div style="display: flex; gap: 30px; margin-bottom: 30px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 200px;">
                        <p style="font-size: 1.1rem; margin-bottom: 10px;">
                            <strong>📅 Date:</strong> <?php echo $date; ?>
                        </p>
                        <p style="font-size: 1.1rem; margin-bottom: 10px;">
                            <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['Venue']); ?>
                        </p>
                        <p style="font-size: 1.1rem;">
                            <strong>🎭 Category:</strong> 
                            <span class="category"><?php echo htmlspecialchars($event['Category']); ?></span>
                        </p>
                    </div>
                </div>
                
                <?php if (!empty($event['Description'])): ?>
                    <div style="margin-top: 30px; line-height: 1.8;">
                        <h3 style="margin-bottom: 15px;">About This Event</h3>
                        <p style="color: #666;"><?php echo nl2br(htmlspecialchars($event['Description'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 40px;">
                    <a href="index.php" class="btn">← Back to Events</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 Raipur Event Portal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>