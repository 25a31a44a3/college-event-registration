<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - College Event Hub</title>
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

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 4rem 2rem;
        }

        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .about-section {
            padding: 4rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .mission-card, .vision-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .mission-card:hover, .vision-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .mission-card h2, .vision-card h2 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .mission-card p, .vision-card p {
            color: #666;
            line-height: 1.6;
        }

        .story-section {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 4rem;
        }

        .story-section h2 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .story-section p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .team-section {
            margin-bottom: 4rem;
        }

        .team-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .team-member {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            text-align: center;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .member-image {
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5rem;
        }

        .member-info {
            padding: 1.5rem;
        }

        .member-info h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .member-info .position {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .member-info p {
            color: #666;
            line-height: 1.6;
        }

        .values-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 5%;
            border-radius: 15px;
        }

        .values-section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .value-card {
            text-align: center;
            padding: 2rem;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .value-card .value-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .value-card p {
            opacity: 0.9;
            line-height: 1.6;
        }

        .achievements {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
            text-align: center;
        }

        .achievement-item {
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .achievement-number {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .achievement-label {
            color: #666;
            font-size: 1.1rem;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">CollegeEventHub</div>
        <div class="nav-links">
            <a href="homepage.html">Home</a>
            <a href="register.html">Register</a>
            <a href="service.html">Services</a>
            <a href="aboutus.html">About Us</a>
            <a href="contactus.html">Contact</a>
        </div>
    </nav>

    <section class="page-header">
        <h1>About Us</h1>
        <p>Empowering college communities through seamless event management</p>
    </section>

    <section class="about-section">
        <div class="mission-vision">
            <div class="mission-card">
                <div class="card-icon">🎯</div>
                <h2>Our Mission</h2>
                <p>To simplify event management and registration for college communities, fostering engagement and creating memorable experiences for students, faculty, and organizers.</p>
            </div>
            <div class="vision-card">
                <div class="card-icon">👁️</div>
                <h2>Our Vision</h2>
                <p>To become the leading platform for college event management, connecting millions of students with opportunities for growth, learning, and community building.</p>
            </div>
        </div>

        <div class="story-section">
            <h2>Our Story</h2>
            <p>Founded in 2020 by a group of college students who experienced firsthand the challenges of managing and promoting campus events, CollegeEventHub was born from a simple idea: make event registration as easy as possible.</p>
            <p>What started as a small project for our college tech fest has grown into a comprehensive platform serving over 50 colleges and universities. We've helped organize more than 500 events, from technical symposiums to cultural festivals, connecting over 50,000 students with experiences that enrich their college life.</p>
            <p>Today, we continue to innovate and expand our services, always keeping our users' needs at the heart of everything we do.</p>
        </div>

        <div class="achievements">
            <div class="achievement-item">
                <div class="achievement-number">50+</div>
                <div class="achievement-label">Colleges Served</div>
            </div>
            <div class="achievement-item">
                <div class="achievement-number">500+</div>
                <div class="achievement-label">Events Organized</div>
            </div>
            <div class="achievement-item">
                <div class="achievement-number">50K+</div>
                <div class="achievement-label">Students Reached</div>
            </div>
            <div class="achievement-item">
                <div class="achievement-number">95%</div>
                <div class="achievement-label">Satisfaction Rate</div>
            </div>
        </div>

        <div class="team-section">
            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">👨‍💼</div>
                    <div class="member-info">
                        <h3>Dr. Robert Chen</h3>
                        <div class="position">Founder & CEO</div>
                        <p>Former CS professor with a passion for edtech and community building.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">👩‍💻</div>
                    <div class="member-info">
                        <h3>Sarah Martinez</h3>
                        <div class="position">Head of Operations</div>
                        <p>Event management expert with 8+ years of experience in college events.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">👨‍🎨</div>
                    <div class="member-info">
                        <h3>David Kim</h3>
                        <div class="position">Technical Director</div>
                        <p>Full-stack developer who loves creating seamless user experiences.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">👩‍🎓</div>
                    <div class="member-info">
                        <h3>Priya Patel</h3>
                        <div class="position">Community Manager</div>
                        <p>Recent graduate who understands student needs and preferences.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="values-section">
            <h2>Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Community First</h3>
                    <p>We prioritize the needs of our college communities in everything we do.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>Constantly evolving to provide the best event management solutions.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">✨</div>
                    <h3>Simplicity</h3>
                    <p>Making complex processes simple and accessible for everyone.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🌱</div>
                    <h3>Growth</h3>
                    <p>Fostering personal and professional growth through events.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 CollegeEventHub. All rights reserved.</p>
    </footer>
</body>
</html>