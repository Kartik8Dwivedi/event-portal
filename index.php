<?php
require_once 'includes/config.php';

// Fetch upcoming events
$query = "SELECT * FROM event WHERE Date >= CURDATE() ORDER BY Date ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raipur Event Portal</title>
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

    <section class="hero">
        <div class="container">
            <h2>Life is Short.<br>It's Party Time</h2>
            <p>Discover upcoming events happening in Raipur</p>
        </div>
    </section>

    <section class="events">
        <div class="container">
            <h2>Our Successful Recent Events</h2>
            <div class="event-grid">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($event = mysqli_fetch_assoc($result)) {
                        $image = !empty($event['Image']) ? 'images/' . $event['Image'] : 'images/default.jpg';
                        $date = date('F j, Y', strtotime($event['Date']));
                        ?>
                        <div class="event-card">
                            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($event['Event_Name']); ?>">
                            <div class="event-info">
                                <h3><?php echo htmlspecialchars($event['Event_Name']); ?></h3>
                                <p class="date">📅 <?php echo $date; ?></p>
                                <p class="venue">📍 <?php echo htmlspecialchars($event['Venue']); ?></p>
                                <p class="category"><?php echo htmlspecialchars($event['Category']); ?></p>
                                <a href="event-details.php?id=<?php echo $event['Event_ID']; ?>" class="btn">View Details</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='no-events'>No upcoming events at the moment. Check back soon!</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2026 Raipur Event Portal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>