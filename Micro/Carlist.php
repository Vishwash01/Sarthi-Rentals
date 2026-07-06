<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Car Listings</title>
  <link rel="stylesheet" href="Carlist.css">
  <style>
    /* Additional styles for the back button */
    .back-button-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .back-button {
      background-color: #2c3e50;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 20px;
      text-decoration: none;
    }
    
    .back-button:hover {
      background-color: #1a252f;
      transform: translateX(-3px);
    }
  </style>
</head>
<body>

  <div class="back-button-container">
    <a href="carhome.php" class="back-button">
      <i class="fas fa-arrow-left"></i> Back
    </a>
  </div>

  <h1>Available Cars</h1>
  
  <form action="carbook.php" method="POST">
    <div class="car-list">

      <!-- Tata Tiago -->
      <div class="car">
        <span class="car-badge">Popular</span>
        <img src="tiago.jpg" alt="Tata Tiago">
        <div class="car-details">
          <h2 class="car-title">Tata Tiago EV</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (5+)
          </span>
          <p class="car-desc">A reliable sedan with great energy efficiency and a smooth ride.</p>
          <p class="car-price">$10/day</p>
          <button type="submit" name="Rent" value="tiago.jpg|Tata Tiago EV|$10" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Tata Harrier -->
      <div class="car">
        <img src="harrier.jpg" alt="Tata Harrier">
        <div class="car-details">
          <h2 class="car-title">Tata Harrier</h2>
          <span class="availability low-availability">
            <i class="fas fa-exclamation-circle"></i> Only 2 left
          </span>
          <p class="car-desc">A reliable XUV with great fuel efficiency and a smooth ride.</p>
          <p class="car-price">$15/day</p>
          <button name="Rent" value="harrier.jpg|Tata Harrier|$15" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Range Rover -->
      <div class="car">
        <span class="car-badge">Luxury</span>
        <img src="range.jpg" alt="Range Rover">
        <div class="car-details">
          <h2 class="car-title">Range Rover</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (3+)
          </span>
          <p class="car-desc">A reliable and stylish car which gives a smooth and safe ride.</p>
          <p class="car-price">$120/day</p>
          <button name="Rent" value="range.jpg|Range Rover|$120" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Mahindra Scorpio -->
      <div class="car">
        <img src="scorpio.jpg" alt="Mahindra Scorpio">
        <div class="car-details">
          <h2 class="car-title">Mahindra Scorpio</h2>
          <span class="availability unavailable">
            <i class="fas fa-times-circle"></i> Booked Out
          </span>
          <p class="car-desc">Stylish car gives you a trustworthy ride.</p>
          <p class="car-price">$30/day</p>
          <button name="Rent" value="scorpio.jpg|Mahindra Scorpio|$30" class="rent-button" disabled>
            <i class="fas fa-car"></i> Unavailable
          </button>
        </div>
      </div>

      <!-- Mahindra Thar -->
      <div class="car">
        <span class="car-badge">4x4</span>
        <img src="thar.jpg" alt="Mahindra Thar">
        <div class="car-details">
          <h2 class="car-title">Mahindra Thar</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (4+)
          </span>
          <p class="car-desc">High-performance car with rugged design and off-road capabilities.</p>
          <p class="car-price">$45/day</p>
          <input type="hidden" name="carname" value="Mahindra Thar">
          <button name="Rent" value="thar.jpg|Mahindra Thar|$45" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Rolls Royce Ghost -->
      <div class="car">
        <span class="car-badge">Premium</span>
        <img src="rolls.jpg" alt="Rolls Royce Ghost">
        <div class="car-details">
          <h2 class="car-title">Rolls Royce Ghost</h2>
          <span class="availability low-availability">
            <i class="fas fa-exclamation-circle"></i> Only 1 left
          </span>
          <p class="car-desc">A luxurious car that gives you a smooth and comfortable driving experience.</p>
          <p class="car-price">$350/day</p>
          <button name="Rent" value="rolls.jpg|Rolls Royce|350" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Lamborghini Urus -->
      <div class="car">
        <span class="car-badge">Sport</span>
        <img src="lambo.jpg" alt="Lamborghini Urus">
        <div class="car-details">
          <h2 class="car-title">Lamborghini Urus</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (2+)
          </span>
          <p class="car-desc">Sporty and powerful with advanced safety features and tech.</p>
          <p class="car-price">$400/day</p>
          <button name="Rent" value="lambo.jpg|Lamborgini Urus|$400" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Jaguar -->
      <div class="car">
        <img src="jaguar.jpg" alt="Jaguar">
        <div class="car-details">
          <h2 class="car-title">Jaguar</h2>
          <span class="availability unavailable">
            <i class="fas fa-times-circle"></i> Booked Out
          </span>
          <p class="car-desc">A luxurious car that gives you a smooth and comfortable driving experience.</p>
          <p class="car-price">$180/day</p>
          <button name="Rent" value="jaguar.jpg|Jaguar|$180" class="rent-button" disabled>
            <i class="fas fa-car"></i> Unavailable
          </button>
        </div>
      </div>

      <!-- Omni -->
      <div class="car">
        <img src="omni.jpg" alt="Omni">
        <div class="car-details">
          <h2 class="car-title">Omni</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (6+)
          </span>
          <p class="car-desc">Classic multi-purpose van — simple, reliable, and iconic.</p>
          <p class="car-price">$20/day</p>
          <button name="Rent" value="omni.jpg|Omni|$20" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- XUV 700 -->
      <div class="car">
        <img src="xuv.jpg" alt="XUV 700">
        <div class="car-details">
          <h2 class="car-title">XUV 700</h2>
          <span class="availability available">
            <i class="fas fa-check-circle"></i> Available (3+)
          </span>
          <p class="car-desc">High-performance fuel car with smart features and long range.</p>
          <p class="car-price">$80/day</p>
          <button name="Rent" value="xuv.jpg|XUV 700|$80" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

      <!-- Mercedes Benz -->
      <div class="car">
        <span class="car-badge">Premium</span>
        <img src="mercedes.jpg" alt="Mercedes Benz">
        <div class="car-details">
          <h2 class="car-title">Mercedes Benz</h2>
          <span class="availability low-availability">
            <i class="fas fa-exclamation-circle"></i> Only 1 left
          </span>
          <p class="car-desc">A luxurious car that gives you a smooth and comfortable driving experience.</p>
          <p class="car-price">$220/day</p>
          <button name="Rent" value="mercedes.jpg|Mercedes Benz|$220" class="rent-button">
            <i class="fas fa-car"></i> Rent Now
          </button>
        </div>
      </div>

    </div>
  </form>

</body>
</html>