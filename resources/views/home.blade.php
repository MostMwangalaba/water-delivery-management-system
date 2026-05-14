<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Water Delivery System - Clean Water Delivered Fast</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 15px 0;
            transition: all 0.3s;
        }
        
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #fff !important;
        }
        
        .navbar-brand i {
            margin-right: 10px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .nav-link:hover {
            color: #fff !important;
            transform: translateY(-2px);
        }
        
        .nav-link.active {
            color: #ffc107 !important;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 0;
            position: relative;
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            margin: 0 10px;
            transition: all 0.3s;
        }
        
        .btn-custom-primary {
            background: #ffc107;
            color: #333;
        }
        
        .btn-custom-primary:hover {
            background: #ffca2c;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-custom-outline {
            border: 2px solid white;
            color: white;
            background: transparent;
        }
        
        .btn-custom-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        
        /* Sections */
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 36px;
            font-weight: bold;
            color: #333;
        }
        
        .feature-card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            margin-bottom: 30px;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        
        .step-card {
            text-align: center;
            padding: 30px;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            font-weight: bold;
            color: white;
        }
        
        .price-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            margin-bottom: 30px;
        }
        
        .price-card:hover {
            transform: translateY(-10px);
        }
        
        .price-card.featured {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.05);
        }
        
        .price {
            font-size: 48px;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .contact-info {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .contact-icon {
            font-size: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }
        
        footer {
            background: #1e3c72;
            color: white;
            padding: 40px 0;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: #ffc107;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
            .section-title {
                font-size: 28px;
            }
            .price-card.featured {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-tint"></i> Water Delivery
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero" style="margin-top: 70px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1>Clean Water Delivered to Your Doorstep</h1>
                    <p>Fast, reliable, and affordable drinking water delivery service. Order online and get fresh water delivered within hours.</p>
                    <a href="{{ route('login') }}" class="btn btn-custom btn-custom-primary">Login to Order</a>
                    <a href="{{ route('register') }}" class="btn btn-custom btn-custom-outline">Create Account</a>
                </div>
                <div class="col-lg-5 text-center">
                    <i class="fas fa-tint fa-8x" style="opacity: 0.3; color: white;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">About Us</h2>
            <div class="row">
                <div class="col-lg-6">
                    <h3>Your Trusted Water Delivery Partner</h3>
                    <p>We are a leading provider of clean, safe drinking water delivery services. Our mission is to ensure that every household and business has access to high-quality drinking water delivered conveniently to their doorstep.</p>
                    <p>With our state-of-the-art water treatment and purification systems, we guarantee that every drop of water we deliver meets the highest quality standards.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-primary"></i> WHO certified water quality</li>
                        <li><i class="fas fa-check-circle text-primary"></i> 100% customer satisfaction</li>
                        <li><i class="fas fa-check-circle text-primary"></i> Fast and reliable delivery</li>
                        <li><i class="fas fa-check-circle text-primary"></i> Competitive prices</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-tint fa-4x text-primary mb-3"></i>
                            <h4>Why Choose Us?</h4>
                            <p>We understand the importance of clean water for your health and daily needs. That's why we go the extra mile to ensure quality and reliability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-truck-fast feature-icon"></i>
                        <h4>Fast Delivery</h4>
                        <p>Delivery within 1-3 hours after order confirmation. Track your order in real-time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-hand-holding-heart feature-icon"></i>
                        <h4>Safe & Clean</h4>
                        <p>Water meets WHO standards for safe drinking water. Purified and tested regularly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-clock feature-icon"></i>
                        <h4>24/7 Service</h4>
                        <p>Order anytime, anywhere. We deliver water whenever you need it.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-dollar-sign feature-icon"></i>
                        <h4>Best Prices</h4>
                        <p>Affordable rates with special discounts for bulk orders and subscriptions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-map-marked-alt feature-icon"></i>
                        <h4>Wide Coverage</h4>
                        <p>We deliver to all major areas across Dar es Salaam and surrounding regions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-headset feature-icon"></i>
                        <h4>Customer Support</h4>
                        <p>Dedicated support team available to assist you with any questions or concerns.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Register Account</h4>
                        <p>Create your free account with your delivery address and contact information.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Place Order</h4>
                        <p>Choose the quantity of water you need and schedule your delivery time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Get Delivery</h4>
                        <p>Sit back and relax as our drivers deliver fresh water to your doorstep.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Pricing Plans</h2>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="price-card">
                        <h3>Standard</h3>
                        <div class="price">TZS 1,500</div>
                        <p>per liter</p>
                        <ul class="list-unstyled">
                            <li>✓ Free delivery on orders above 100L</li>
                            <li>✓ 1-3 hour delivery</li>
                            <li>✓ Quality guaranteed</li>
                            <li>✓ Track your order</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="price-card featured">
                        <h3>Bulk Order</h3>
                        <div class="price">TZS 1,200</div>
                        <p>per liter (500L+)</p>
                        <ul class="list-unstyled">
                            <li>✓ Free delivery</li>
                            <li>✓ Priority delivery</li>
                            <li>✓ Special discounts</li>
                            <li>✓ Dedicated support</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="price-card">
                        <h3>Subscription</h3>
                        <div class="price">TZS 1,300</div>
                        <p>per liter (Monthly)</p>
                        <ul class="list-unstyled">
                            <li>✓ Scheduled deliveries</li>
                            <li>✓ 10% discount</li>
                            <li>✓ Priority support</li>
                            <li>✓ Flexible schedule</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="contact-info">
                        <i class="fas fa-phone-alt contact-icon"></i>
                        <h4>Phone</h4>
                        <p>+255 712 345 678</p>
                        <p>+255 743 210 987</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info">
                        <i class="fas fa-envelope contact-icon"></i>
                        <h4>Email</h4>
                        <p>info@waterdelivery.com</p>
                        <p>support@waterdelivery.com</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info">
                        <i class="fas fa-clock contact-icon"></i>
                        <h4>Working Hours</h4>
                        <p>Monday - Friday: 8AM - 8PM</p>
                        <p>Saturday - Sunday: 9AM - 6PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-tint"></i> Water Delivery</h5>
                    <p>Your trusted partner for clean, safe drinking water delivered fast to your doorstep.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Connect With Us</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-4" style="background: rgba(255,255,255,0.2);">
            <div class="text-center">
                <p>&copy; 2024 Water Delivery System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
        
        // Active nav link highlighting on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;
                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
