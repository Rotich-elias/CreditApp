<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorcycle Spare Parts Shop</title>
    <!-- To use the social media icons, I've added the Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6600;
            --dark-color: #1a1a1a;
            --light-color: #f4f4f4;
            --text-color: #333;
            --secondary-text-color: #555;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
            margin: 0;
            color: var(--text-color);
            line-height: 1.6;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            overflow: hidden;
            padding: 0 2rem;
        }
        /* Navigation */
        .navbar {
            background: var(--dark-color);
            color: #fff;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .navbar ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .navbar ul li a {
            color: #fff;
            padding: 0.75rem;
            margin: 0 0.25rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        .navbar ul li a:hover {
            color: var(--primary-color);
        }
        /* Hero Section */
        .hero {
            background: var(--dark-color) url('https://images.unsplash.com/photo-1620815684337-6BC427596956?q=80&w=2070') no-repeat center center/cover;
            height: 80vh;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 1rem;
        }
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .hero .btn {
            display: inline-block;
            background: var(--primary-color);
            color: #fff;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .hero .btn:hover {
            background: #e65c00;
        }
        /* Features Section */
        .features {
            padding: 4rem 0;
            background: var(--light-color);
        }
        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }
        .features .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        .feature-card {
            background: #fff;
            padding: 2rem;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-card i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .feature-card p {
            color: var(--secondary-text-color);
        }
        /* Footer */
        .footer {
            background: var(--dark-color);
            color: #fff;
            text-align: center;
            padding: 2rem 0;
        }
        .footer p {
            margin: 0 0 1rem 0;
        }
        .social-icons a {
            color: #fff;
            margin: 0 0.5rem;
            font-size: 1.5rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: var(--primary-color);
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            .navbar .container {
                flex-direction: column;
            }
            .navbar ul {
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">MotoParts</div>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#features">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="{{ route('login') }}">Login</a></li>
            </ul>
        </div>
    </nav>

    <header class="hero">
        <h1>Affordable Motorcycle Spare Parts, Cash or Credit</h1>
        <a href="{{ route('register.form') }}" class="btn">Get Started</a>
    </header>

    <section id="features" class="features">
        <div class="container">
            <h2>What Our System Offers</h2>
            <div class="grid">
                <div class="feature-card">
                    <i class="fas fa-user-plus"></i>
                    <h3>Register Customers</h3>
                    <p>Easily register new customers with all their necessary details.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-cogs"></i>
                    <h3>Record Spares Taken</h3>
                    <p>Log every part taken by a customer, whether by cash or on credit.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-credit-card"></i>
                    <h3>Track Credit</h3>
                    <p>Manage credit balances and record payments made by customers.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>View History & Reports</h3>
                    <p>Access complete customer history and generate insightful reports.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="footer">
        <div class="container">
            <p>Contact us at (123) 456-7890 or email@motoparts.com</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p>&copy; 2024 MotoParts. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
