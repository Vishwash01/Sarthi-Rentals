<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sarthi - Book Your Car</title>
  <link rel="stylesheet" href="carbok.css">
  
</head>
<body>
  
<?php
if (isset($_POST['Rent'])) {
  $data = explode('|', $_POST['Rent']);
  $image = $data[0];
  $carName = $data[1];
  $price = $data[2];
}

?>

  <header>
    <div class="header-container">
      <a href="#" class="logo">
        <i class="fas fa-car"></i>
        DriveEasy
      </a>
      <nav>
        <a href="Carlist.php" class="btn btn-primary">Back to Fleet</a>
      </nav>
    </div>
  </header>

  <main class="booking-container">
    <div class="booking-header">
      <h1>Book Your <?php echo htmlspecialchars($carName); ?></h1>
      <p>Complete the form below to reserve your vehicle. Our team will confirm your booking within 24 hours.</p>
    </div>

    <div class="booking-card">
      <div class="car-display">

    
      <!-- htmlspecialchars() is used for security, in case a value contains any special characters like <, >, or ". -->

        <img src="<?php echo htmlspecialchars($image); ?>" alt="Tesla Model 3" class="car-image">
        <div class="car-info">
          <h3><?php echo htmlspecialchars($carName); ?></h3>
            </div>
          </div>
        </div>
      </div>

      <div class="booking-form">
        <form action="Billing.php" method="post">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required>
          </div>

          <div class="date-group">
            <div class="form-group">
              <label for="pickup">Pickup Date</label>
              <input type="date" id="pickup" name="pickup" required>
            </div>
            <div class="form-group">
              <label for="return">Return Date</label>
              <input type="date" id="return" name="return" required>
            </div>
          </div>

          <div class="form-group">
            <label for="location">Pickup Location</label>
            <select id="location" name="location" required>
              <option value="">Select location</option>
              <option value="station">Vapi Railway Station</option>
              <option value="airport">Kachigam Char Rasta</option>
              <option value="downtown">Daman Bus Stand</option>
              <option value="station">Silvasa China Town</option>
            </select>
          </div>


             <!-- Hidden fields to pass car info and calculated values -->
              <input type="hidden" name="carName" value="<?php echo htmlspecialchars($carName); ?>">
              <input type="hidden" name="carImage" value="<?php echo htmlspecialchars($image); ?>">
              <input type="hidden" name="price" value="<?php echo htmlspecialchars($price);?>">


          <button type="submit" class="submit-btn">
            <i class="fas fa-check-circle"></i>
            Confirm Booking
          </button>
        </form>
      </div>
    </div>
  </main>

  <footer>
    <div class="footer-container">
      <p>&copy; 2023 DriveEasy Car Rentals. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>