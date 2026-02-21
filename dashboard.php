<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();

// Get user's registered events
$registered_events_query = "
    SELECT e.*, er.registration_date, er.status 
    FROM event_registrations er 
    JOIN events e ON er.event_id = e.id 
    WHERE er.user_id = " . $user['id'] . " 
    ORDER BY er.registration_date DESC
";
$registered_events = mysqli_query($conn, $registered_events_query);

// Get upcoming events
$upcoming_events_query = "
    SELECT * FROM events 
    WHERE event_date >= CURDATE() 
    AND status = 'upcoming'
    ORDER BY event_date ASC 
    LIMIT 5
";
$upcoming_events = mysqli_query($conn, $upcoming_events_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .welcome-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .welcome-section h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            color: #666;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }

        .section-title {
            font-size: 1.5rem;
            color: #333;
            margin: 2rem 0 1rem;
        }

        .events-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .events-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .events-table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            color: #666;
            font-weight: 600;
        }

        .events-table td {
            padding: 1rem;
            border-top: 1px solid #eee;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.85rem;
        }

        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .event-card {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><?php echo SITE_NAME; ?></div>
        <div class="nav-links">
            <a href="homepage.php">Home</a>
            <a href="events.php">Events</a>
            <div class="user-menu">
                <span>Welcome, <?php echo $user['first_name']; ?>!</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-section">
            <h1>Welcome back, <?php echo $user['first_name'] . ' ' . $user['last_name']; ?>!</h1>
            <p>Manage your event registrations and discover new events.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Registered Events</h3>
                <div class="stat-number"><?php echo mysqli_num_rows($registered_events); ?></div>
            </div>
            <div class="stat-card">
                <h3>Upcoming Events</h3>
                <div class="stat-number"><?php echo mysqli_num_rows($upcoming_events); ?></div>
            </div>
            <div class="stat-card">
                <h3>Member Since</h3>
                <div class="stat-number"><?php echo date('M Y', strtotime($user['created_at'])); ?></div>
            </div>
        </div>

        <h2 class="section-title">Your Registered Events</h2>
        <div class="events-table">
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Venue</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($registered_events) > 0): ?>
                        <?php while($event = mysqli_fetch_assoc($registered_events)): ?>
                            <tr>
                                <td><?php echo $event['event_name']; ?></td>
                                <td><?php echo date('d M Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo $event['venue']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $event['status']; ?>">
                                        <?php echo ucfirst($event['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem;">
                                You haven't registered for any events yet.
                                <br>
                                <a href="events.php" style="color: #667eea;">Browse Events</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2 class="section-title">Upcoming Events</h2>
        <div class="events-table">
            <?php if (mysqli_num_rows($upcoming_events) > 0): ?>
                <?php while($event = mysqli_fetch_assoc($upcoming_events)): ?>
                    <div class="event-card">
                        <h3><?php echo $event['event_name']; ?></h3>
                        <p><?php echo $event['event_description']; ?></p>
                        <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
                        <p><strong>Venue:</strong> <?php echo $event['venue']; ?></p>
                        <a href="register-event.php?id=<?php echo $event['id']; ?>" style="color: #667eea;">Register Now →</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; padding: 2rem;">No upcoming events at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>
