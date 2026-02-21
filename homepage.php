<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Event Hub - Home</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-links a:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: 1rem;
        }

        .user-name {
            color: white;
            font-weight: 500;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 4rem 2rem;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            background-color: white;
            color: #667eea;
            border: none;
            padding: 1rem 2.5rem;
            font-size: 1.2rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .featured-events {
            padding: 4rem 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .event-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .event-details {
            padding: 1.5rem;
        }

        .event-details h3 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .event-details p {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .event-meta {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 0.9rem;
        }

        .register-btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 1rem;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .register-btn:hover {
            opacity: 0.9;
        }

        .stats-section {
            background: white;
            padding: 4rem 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: #666;
            font-size: 1.1rem;
        }

        .newsletter-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 5%;
            text-align: center;
        }

        .newsletter-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .newsletter-section p {
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .newsletter-form {
            max-width: 500px;
            margin: 0 auto;
            display: flex;
            gap: 1rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
        }

        .newsletter-form button {
            background: white;
            color: #667eea;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .newsletter-form button:hover {
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }
    </style>
</head>
<body>
    <?php
    // Start session and include config
    session_start();
    require_once 'config.php';

    // Handle newsletter subscription
    $newsletter_message = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['newsletter_email'])) {
        $newsletter_email = sanitize($_POST['newsletter_email']);
        
        if (filter_var($newsletter_email, FILTER_VALIDATE_EMAIL)) {
            // You can create a newsletter_subscribers table to store these emails
            // For now, we'll just show a success message
            $newsletter_message = displaySuccess('Thank you for subscribing to our newsletter!');
        } else {
            $newsletter_message = displayError('Please enter a valid email address!');
        }
    }

    // Fetch dynamic statistics from database
    $stats_query = "SELECT 
        (SELECT COUNT(*) FROM events WHERE status = 'upcoming') as total_events,
        (SELECT COUNT(*) FROM users) as total_students,
        (SELECT COUNT(*) FROM events WHERE event_name LIKE '%workshop%') as total_workshops,
        (SELECT COUNT(DISTINCT college_name) FROM users) as total_colleges";
    
    $stats_result = mysqli_query($conn, $stats_query);
    $stats = mysqli_fetch_assoc($stats_result);

    // Fetch featured events from database
    $events_query = "SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date ASC LIMIT 3";
    $events_result = mysqli_query($conn, $events_query);
    ?>

    <nav class="navbar">
        <div class="logo"><?php echo SITE_NAME; ?></div>
        <div class="nav-links">
            <a href="homepage.php">Home</a>
            <a href="register.php">Register</a>
            <a href="service.php">Services</a>
            <a href="aboutus.php">About Us</a>
            <a href="contactus.php">Contact</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-info">
                    <span class="user-name">Hi, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="dashboard.php" class="logout-btn">Dashboard</a>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="logout-btn">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>Discover and register for exciting college events happening around you!</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="cta-button">Get Started</a>
        <?php else: ?>
            <a href="events.php" class="cta-button">Browse Events</a>
        <?php endif; ?>
    </section>

    <section class="featured-events">
        <h2 class="section-title">Featured Events</h2>
        <div class="event-grid">
            <?php if (mysqli_num_rows($events_result) > 0): ?>
                <?php while($event = mysqli_fetch_assoc($events_result)): ?>
                    <div class="event-card">
                        <div class="event-image">
                            <?php 
                            // Assign emoji based on event name
                            if (strpos(strtolower($event['event_name']), 'tech') !== false) echo '🎓';
                            elseif (strpos(strtolower($event['event_name']), 'cultural') !== false) echo '🎨';
                            elseif (strpos(strtolower($event['event_name']), 'sports') !== false) echo '⚽';
                            elseif (strpos(strtolower($event['event_name']), 'workshop') !== false) echo '💻';
                            else echo '📅';
                            ?>
                        </div>
                        <div class="event-details">
                            <h3><?php echo $event['event_name']; ?></h3>
                            <p><?php echo substr($event['event_description'], 0, 100) . '...'; ?></p>
                            <div class="event-meta">
                                <span>📅 <?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                                <span>📍 <?php echo $event['venue']; ?></span>
                            </div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="register-event.php?id=<?php echo $event['id']; ?>" class="register-btn">Register Now</a>
                            <?php else: ?>
                                <a href="login.php" class="register-btn">Login to Register</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="event-card">
                    <div class="event-image">📅</div>
                    <div class="event-details">
                        <h3>Tech Symposium 2024</h3>
                        <p>Annual technical symposium featuring workshops, hackathons, and expert talks from industry leaders.</p>
                        <div class="event-meta">
                            <span>📅 March 15, 2024</span>
                            <span>📍 Main Auditorium</span>
                        </div>
                        <a href="register.php" class="register-btn">Register Now</a>
                    </div>
                </div>
                <!-- Add more static events as fallback -->
            <?php endif; ?>
        </div>
    </section>

    <section class="stats-section">
        <div class="stat-item">
            <h3><?php echo $stats['total_events'] ?: '50+'; ?></h3>
            <p>Annual Events</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $stats['total_students'] ?: '5000+'; ?></h3>
            <p>Active Students</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $stats['total_workshops'] ?: '100+'; ?></h3>
            <p>Workshops</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $stats['total_colleges'] ?: '20+'; ?></h3>
            <p>Colleges</p>
        </div>
    </section>

    <section class="newsletter-section">
        <h2>Stay Updated!</h2>
        <p>Subscribe to our newsletter for the latest events and updates</p>
        
        <?php if ($newsletter_message): ?>
            <div style="max-width: 500px; margin: 0 auto 1rem;">
                <?php echo $newsletter_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="newsletter-form">
            <input type="email" name="newsletter_email" placeholder="Enter your email address" required>
            <button type="submit">Subscribe</button>
        </form>
    </section>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>