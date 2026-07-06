<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Sarthi Car Rentals</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 20px;
            position: relative;
        }
        
        .header h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: fadeIn 1.5s ease-in-out;
        }
        
        .back-button {
            position: absolute;
            top: 30px;
            left: 30px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-button:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px;
        }
        
        .about-section {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 60px;
            align-items: center;
        }
        
        .about-text {
            flex: 1;
            min-width: 300px;
        }
        
        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .about-image:hover img {
            transform: scale(1.05);
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 2.2rem;
            position: relative;
            display: inline-block;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: #007BFF;
        }
        
        p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: #555;
        }
        
        .mission-vision {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .card {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .card i {
            font-size: 2.5rem;
            color: #007BFF;
            margin-bottom: 20px;
        }
        
        .team-section {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .team-members {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }
        
        .team-member {
            width: 250px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .team-member:hover {
            transform: translateY(-10px);
        }
        
        .member-image {
            height: 250px;
            overflow: hidden;
        }
        
        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .team-member:hover .member-image img {
            transform: scale(1.1);
        }
        
        .member-info {
            padding: 20px;
        }
        
        .member-info h3 {
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .member-info p {
            color: #007BFF;
            font-weight: 500;
            margin-bottom: 15px;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .social-links a {
            color: #555;
            transition: color 0.3s ease;
        }
        
        .social-links a:hover {
            color: #007BFF;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 80px 20px;
            }
            
            .header h1 {
                font-size: 2.2rem;
            }
            
            .back-button {
                top: 20px;
                left: 20px;
                padding: 8px 15px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <button class="back-button" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i> Back
        </button>
        <h1>About Sarthi Car Rentals</h1>
        <p>Your trusted partner in mobility solutions</p>
    </header>
    
    <div class="container">
        <section class="about-section">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Founded in 2010, Sarthi Car Rentals began with a simple mission: to provide reliable, affordable, and convenient transportation solutions to travelers and locals alike. What started as a small fleet of 5 cars has now grown to become one of the most trusted car rental services in the region.</p>
                <p>Our journey has been fueled by our commitment to customer satisfaction and our passion for making travel accessible to everyone. Over the years, we've expanded our services, upgraded our fleet, and embraced technology to serve you better.</p>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Our humble beginnings">
            </div>
        </section>
        
        <section class="mission-vision">
            <div class="card">
                <i class="fas fa-bullseye"></i>
                <h2>Our Mission</h2>
                <p>To provide exceptional car rental services through innovative solutions, quality vehicles, and unmatched customer service that exceeds expectations.</p>
            </div>
            <div class="card">
                <i class="fas fa-eye"></i>
                <h2>Our Vision</h2>
                <p>To become the most preferred mobility solutions provider by creating value for our customers through reliability, convenience, and technological innovation.</p>
            </div>
            <div class="card">
                <i class="fas fa-hand-holding-heart"></i>
                <h2>Our Values</h2>
                <p>Customer First, Integrity, Innovation, Accountability, and Excellence guide every decision we make and every service we provide.</p>
            </div>
        </section>
        
        <section class="team-section">
            <h2>Meet Our Team</h2>
            <p>The driving force behind our success</p>
            
            <div class="team-members">
                <div class="team-member">
                    <div class="member-image">
                        <img src="vishu.jpg" alt="Team Member">
                    </div>
                    <div class="member-info">
                        <h3>Vishwash Upadhyay</h3>
                        <p>Founder & CEO</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="vais.jpg" alt="Team Member">
                    </div>
                    <div class="member-info">
                        <h3>Vaishnavi Wagh</h3>
                        <p>Operations Manager</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="kalpu.jpg" alt="Team Member">
                    </div>
                    <div class="member-info">
                        <h3>Kalp Rakhashiya</h3>
                        <p>Co-Founder</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <footer>
        <p>&copy; 2023 Sarthi Car Rentals. All rights reserved.</p>
    </footer>
</body>
</html>