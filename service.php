<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - College Event Hub</title>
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

        .services-section {
            padding: 4rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 2rem;
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .service-content h2 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .service-content p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .service-features {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .service-features li {
            color: #555;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .service-features li::before {
            content: "✓";
            color: #667eea;
            font-weight: bold;
        }

        .pricing-section {
            background: white;
            padding: 4rem 5%;
            text-align: center;
        }

        .pricing-section h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }

        .pricing-card.featured {
            transform: scale(1.05);
            border: 2px solid #667eea;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }

        .pricing-card.featured::before {
            content: "Most Popular";
            position: absolute;
            top: 20px;
            right: -35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 3rem;
            transform: rotate(45deg);
            font-size: 0.9rem;
        }

        .pricing-card h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .price {
            font-size: 3rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        .price span {
            font-size: 1rem;
            color: #999;
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            padding: 0.5rem 0;
            color: #666;
            border-bottom: 1px solid #ddd;
        }

        .pricing-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s;
            width: 100%;
            font-weight: bold;
        }

        .pricing-btn:hover {
            transform: translateY(-2px);
        }

        .testimonials {
            padding: 4rem 5%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .testimonials h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
        }

        .testimonial-card p {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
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
        <h1>Our Services</h1>
        <p>Comprehensive event management solutions for your college experience</p>
    </section>

    <section class="services-section">
        <div class="service-card">
            <div class="service-icon">📅</div>
            <div class="service-content">
                <h2>Event Registration Management</h2>
                <p>Streamlined registration process for all college events. Our platform makes it easy for students to discover and register for events they're interested in.</p>
                <ul class="service-features">
                    <li>Easy online registration</li>
                    <li>Real-time availability</li>
                    <li>Automated confirmation emails</li>
                    <li>Payment integration</li>
                    <li>QR code tickets</li>
                </ul>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">🎯</div>
            <div class="service-content">
                <h2>Event Discovery & Recommendations</h2>
                <p>Personalized event recommendations based on your interests, department, and participation history.</p>
                <ul class="service-features">
                    <li>Personalized recommendations</li>
                    <li>Category-based browsing</li>
                    <li>Calendar integration</li>
                    <li>Event reminders</li>
                    <li>Social sharing</li>
                </ul>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">📊</div>
            <div class="service-content">
                <h2>Analytics & Reporting</h2>
                <p>Comprehensive analytics for event organizers to track participation, engagement, and feedback.</p>
                <ul class="service-features">
                    <li>Attendance tracking</li>
                    <li>Participant demographics</li>
                    <li>Feedback collection</li>
                    <li>Performance reports</li>
                    <li>Trend analysis</li>
                </ul>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">📱</div>
            <div class="service-content">
                <h2>Mobile App Integration</h2>
                <p>Access all event information on the go with our mobile-responsive platform and dedicated app features.</p>
                <ul class="service-features">
                    <li>Mobile-friendly design</li>
                    <li>Push notifications</li>
                    <li>Digital event passes</li>
                    <li>Live updates</li>
                    <li>In-app networking</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="pricing-section">
        <h2>Choose Your Plan</h2>
        <div class="pricing-grid">
            <div class="pricing-card">
                <h3>Student</h3>
                <div class="price">Free <span>/ lifetime</span></div>
                <ul class="pricing-features">
                    <li>Register for events</li>
                    <li>Basic event discovery</li>
                    <li>Email notifications</li>
                    <li>Digital event pass</li>
                    <li>Community access</li>
                </ul>
                <button class="pricing-btn">Get Started</button>
            </div>

            <div class="pricing-card featured">
                <h3>Organizer</h3>
                <div class="price">$99 <span>/ year</span></div>
                <ul class="pricing-features">
                    <li>Create unlimited events</li>
                    <li>Advanced analytics</li>
                    <li>Attendee management</li>
                    <li>Custom registration forms</li>
                    <li>Priority support</li>
                </ul>
                <button class="pricing-btn">Choose Plan</button>
            </div>

            <div class="pricing-card">
                <h3>College</h3>
                <div class="price">$499 <span>/ year</span></div>
                <ul class="pricing-features">
                    <li>All Organizer features</li>
                    <li>Multiple organizers</li>
                    <li>Branding customization</li>
                    <li>API access</li>
                    <li>Dedicated account manager</li>
                </ul>
                <button class="pricing-btn">Contact Sales</button>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <h2>What Our Users Say</h2>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p>"CollegeEventHub has transformed how we organize and manage events. The registration process is seamless!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div>
                        <strong>Sarah Johnson</strong>
                        <p>Event Coordinator, Tech University</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"As a student, I love how easy it is to find and register for events that match my interests."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div>
                        <strong>Mike Chen</strong>
                        <p>Computer Science Student</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"The analytics features have helped us understand our audience better and improve our events."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">👤</div>
                    <div>
                        <strong>Dr. Emily Brown</strong>
                        <p>Dean of Student Affairs</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 CollegeEventHub. All rights reserved.</p>
    </footer>
</body>
</html>