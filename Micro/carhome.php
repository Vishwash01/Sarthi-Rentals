<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Car Rental</title>
    <link rel="stylesheet" href="carhome.css">
   
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-car"></i>
            <span>Sarthi Car Rental</span>
        </div>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="carlogin.php">Cars</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>
    
    <section class="hero">
        <h1>Drive Your Dream Car Today</h1>
        <p>Experience luxury and performance with our premium car rental service. Choose from our exclusive collection of high-end vehicles.</p>
        <a href="carlogin.php" class="btn">Browse Cars</a>
    </section>
    
    <div class="search-box">
        <h2>Find Your Perfect Car</h2>
        <form class="search-form" action="carlist.php" method="POST">
            <div class="form-group">
                <label for="pickup-location">Pickup Location</label>
                <select id="pickup-location" required>
                    <option>Vapi Railway Station</option>
                    <option>Kachigam Char Rasta</option>
                    <option>Daman Bus Stand</option>
                    <option>Silvasa China Town</option>
                </select>
            </div>
            <div class="form-group">
                <label for="pickup-date">Pickup Date</label>
                <input type="date" id="pickup-date" required>
            </div>
            <div class="form-group">
                <label for="return-date">Return Date</label>
                <input type="date" id="return-date" required>
            </div>
            <div class="form-group">
                <label for="car-type">Car Type</label>
                <select id="car-type" required>
                    <option>Luxury</option>
                    <option>SUV</option>
                    <option>Sports</option>
                    <option>Convertible</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn" style="width: 100%;" >Search Cars</button>
            </div>
        </form>
    </div>
    
    <section class="cars-section">
        <div class="section-title">
            <h2>Our Premium Collection</h2>
            <p>Choose from our exclusive selection of luxury and performance vehicles</p>
        </div>
        
        <div class="cars-grid">
            <div class="car-card">
                <div class="car-img">
                    <img src="rolls.jpg" alt="Mercedes-Benz S-Class">
                </div>
                <div class="car-info">
                    <h3>Rolls Royce</h3>
                    <div class="car-specs">
                        <span><i class="fas fa-gas-pump"></i> Petrol</span>
                        <span><i class="fas fa-cogs"></i> Automatic</span>
                        <span><i class="fas fa-users"></i> 4 Seats</span>
                    </div>
                    <div class="car-price">
                        <div class="price">$350 <span>/day</span></div>
                        <a href="carlogin.php" class="btn">Rent Now</a>
                    </div>
                </div>
            </div>
            
            <div class="car-card">
                <div class="car-img">
                    <img src="lambo.jpg" alt="Ford Mustang">
                </div>
                <div class="car-info">
                    <h3>Lamborgini Urus</h3>
                    <div class="car-specs">
                        <span><i class="fas fa-gas-pump"></i> Petrol</span>
                        <span><i class="fas fa-cogs"></i> Manual</span>
                        <span><i class="fas fa-users"></i> 4 Seats</span>
                    </div>
                    <div class="car-price">
                        <div class="price">$400 <span>/day</span></div>
                        <a href="carlogin.php" class="btn">Rent Now</a>
                    </div>
                </div>
            </div>
            
            <div class="car-card">
                <div class="car-img">
                    <img src="range.jpg" alt="Range Rover">
                </div>
                <div class="car-info">
                    <h3>Range Rover Sport</h3>
                    <div class="car-specs">
                        <span><i class="fas fa-gas-pump"></i> Diesel</span>
                        <span><i class="fas fa-cogs"></i> Automatic</span>
                        <span><i class="fas fa-users"></i> 5 Seats</span>
                    </div>
                    <div class="car-price">
                        <div class="price">$120 <span>/day</span></div>
                        <a href="carlogin.php" class="btn">Rent Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features">
        <div class="section-title">
            <h2>Why Choose Us</h2>
            <p>We provide the best service to make your journey comfortable and memorable</p>
        </div>
        
        <div class="features-container">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Premium Insurance</h3>
                <p>All our vehicles come with comprehensive insurance coverage for your peace of mind.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our customer service team is available round the clock to assist you with any queries.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-car-side"></i>
                </div>
                <h3>Wide Selection</h3>
                <p>Choose from our extensive collection of luxury and performance vehicles.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Multiple Locations</h3>
                <p>Pick up and drop off your rental car at any of our convenient locations nationwide.</p>
            </div>
        </div>
    </section>
    
    <section class="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Hear from our satisfied customers about their experiences with us</p>
            </div>
            
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The Mercedes S-Class I rented was in perfect condition and made my business trip incredibly comfortable. The pickup process was seamless!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="vishu.jpg" alt="John D.">
                        </div>
                        <div class="author-info">
                            <h4>Vishwash Upadhyay</h4>
                            <p>Diploma Student</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "I've rented from many companies before, but Premium Car Rental stands out with their exceptional service and well-maintained vehicles."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="kalpu.jpg" alt="Sarah M.">
                        </div>
                        <div class="author-info">
                            <h4>Kalp Rakhashiya.</h4>
                            <p>Premium car collector.</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The Mustang GT was a dream to drive on our road trip. The rental process was quick and the staff was very helpful with all our questions."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Michael T.">
                        </div>
                        <div class="author-info">
                            <h4>Michael T.</h4>
                            <p>Adventure Seeker</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>Premium Car Rental</h3>
                <p>Driving your dreams since 2010. We provide the finest luxury and performance vehicles for your travel needs.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Cars</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Premium Ave, New York</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> info@premiumcarrental.com</li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter for the latest offers and updates.</p>
                <form>
                    <input type="email" placeholder="Your Email" style="width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: none; border-radius: 5px;">
                    <button type="submit" class="btn" style="width: 100%;">Subscribe</button>
                </form>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 Premium Car Rental. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>