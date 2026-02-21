<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - College Event Hub</title>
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

        .contact-container {
            max-width: 1200px;
            margin: -4rem auto 3rem;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
        }

        .contact-info h2 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .contact-info p {
            margin-bottom: 2rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .info-icon {
            font-size: 1.5rem;
            background: rgba(255,255,255,0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-content h3 {
            margin-bottom: 0.3rem;
            font-size: 1.2rem;
        }

        .info-content p {
            margin-bottom: 0;
            opacity: 0.9;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-size: 1.2rem;
            transition: background-color 0.3s;
        }

        .social-link:hover {
            background: rgba(255,255,255,0.3);
        }

        .contact-form {
            padding: 3rem;
            background: white;
        }

        .contact-form h2 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: #666;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            transition: transform 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .map-section {
            padding: 4rem 5%;
            background: white;
            margin-top: 2rem;
        }

        .map-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto;
            height: 400px;
            background: #f0f0f0;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }

        .map-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
            color: #666;
            font-size: 1.2rem;
            flex-direction: column;
            gap: 1rem;
        }

        .map-placeholder p {
            font-size: 1rem;
            color: #888;
        }

        .quick-contact {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .quick-contact-item {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .quick-contact-item:hover {
            transform: translateY(-5px);
        }

        .quick-contact-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .quick-contact-item h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .quick-contact-item p {
            color: #666;
            margin-bottom: 0.5rem;
        }

        .quick-contact-item .small {
            font-size: 0.9rem;
            color: #999;
        }

        .faq-section {
            padding: 4rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }

        .faq-item {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .faq-item h3 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .faq-item p {
            color: #666;
            line-height: 1.6;
        }

        .office-hours {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
            border-radius: 15px;
            max-width: 1200px;
            margin: 3rem auto;
            text-align: center;
        }

        .office-hours h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .office-hours p {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .emergency-contact {
            background: #ff6b6b;
            color: white;
            padding: 1rem;
            text-align: center;
            border-radius: 50px;
            max-width: 400px;
            margin: 2rem auto;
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
        <h1>Contact Us</h1>
        <p>Get in touch with us for any questions or support needs</p>
    </section>

    <div class="contact-container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Let's Connect</h2>
                <p>We're here to help and answer any questions you might have. We look forward to hearing from you!</p>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Visit Us</h3>
                        <p>123 College Avenue<br>University Campus<br>City, State 12345</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h3>Call Us</h3>
                        <p>+1 (555) 123-4567<br>+1 (555) 765-4321</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-content">
                        <h3>Email Us</h3>
                        <p>info@collegeeventhub.com<br>support@collegeeventhub.com</p>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link">📘</a>
                    <a href="#" class="social-link">🐦</a>
                    <a href="#" class="social-link">📷</a>
                    <a href="#" class="social-link">💼</a>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send Message</h2>
                <p class="form-subtitle">We'll get back to you within 24 hours</p>
                
                <form>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <input type="text" id="firstName" required placeholder="Enter your first name">
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <input type="text" id="lastName" required placeholder="Enter your last name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" required placeholder="Enter your email address">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" placeholder="Enter your phone number">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" required>
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="event">Event Registration Help</option>
                            <option value="technical">Technical Support</option>
                            <option value="partnership">Partnership Opportunity</option>
                            <option value="feedback">Feedback/Suggestions</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" rows="5" required placeholder="Type your message here..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> I agree to the privacy policy and terms of service *
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <div class="quick-contact">
        <div class="quick-contact-item">
            <div class="quick-contact-icon">📧</div>
            <h3>Email Support</h3>
            <p>support@collegeeventhub.com</p>
            <p class="small">Response within 24 hours</p>
        </div>
        <div class="quick-contact-item">
            <div class="quick-contact-icon">💬</div>
            <h3>Live Chat</h3>
            <p>Available 9 AM - 6 PM</p>
            <p class="small">Monday to Friday</p>
        </div>
        <div class="quick-contact-item">
            <div class="quick-contact-icon">📱</div>
            <h3>WhatsApp</h3>
            <p>+1 (555) 123-4567</p>
            <p class="small">Quick responses</p>
        </div>
        <div class="quick-contact-item">
            <div class="quick-contact-icon">🐦</div>
            <h3>Twitter</h3>
            <p>@CollegeEventHub</p>
            <p class="small">Follow us for updates</p>
        </div>
    </div>

    <div class="office-hours">
        <h3>Office Hours</h3>
        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
        <p>Saturday: 10:00 AM - 4:00 PM</p>
        <p>Sunday: Closed</p>
    </div>

    <div class="emergency-contact">
        <strong>🚨 For urgent event-related issues:</strong> Call our 24/7 helpline: +1 (555) 999-8888
    </div>

    <section class="map-section">
        <h2>Find Us Here</h2>
        <div class="map-container">
            <div class="map-placeholder">
                <div>🗺️ Interactive Map</div>
                <p>123 College Avenue, University Campus, City, State 12345</p>
                <p>(Google Maps integration would be here)</p>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-grid">
            <div class="faq-item">
                <h3>How quickly do you respond to messages?</h3>
                <p>We aim to respond to all inquiries within 24 hours during business days. For urgent matters, please use our emergency contact number.</p>
            </div>
            <div class="faq-item">
                <h3>Can I visit your office in person?</h3>
                <p>Absolutely! We welcome walk-ins during office hours. It's best to schedule an appointment for specific inquiries to ensure the right person is available.</p>
            </div>
            <div class="faq-item">
                <h3>Do you provide support for event organizers?</h3>
                <p>Yes, we have a dedicated support team for event organizers. Please select "Event Registration Help" in the subject dropdown for faster assistance.</p>
            </div>
            <div class="faq-item">
                <h3>How can I partner with CollegeEventHub?</h3>
                <p>We're always open to partnerships! Please select "Partnership Opportunity" in the subject line, and our partnerships team will reach out to you.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 CollegeEventHub. All rights reserved.</p>
    </footer>
</body>
</html>