<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Summary - Sarthi</title>
  <link rel="stylesheet" href="billing.css">
</head>
<body>
  <div class="container">
    <h1>Booking Summary</h1>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $pickup = $_POST['pickup'] ?? '';
        $return = $_POST['return'] ?? '';
        $location = $_POST['location'] ?? '';
        
        $carName = $_POST['carName'] ?? '';
        $carImage = $_POST['carImage'] ?? '';
        $price = $_POST['price'] ?? '';  // Might be "$10"

        // Remove the dollar sign if present
        $price = floatval(str_replace('$', '', $price)); 

        // Calculate number of days
        $pickupDate = new DateTime($pickup);
        $returnDate = new DateTime($return);
        $interval = $pickupDate->diff($returnDate);
        $days = $interval->days;
        if ($days < 1) $days = 1;

        $insurancePerDay = 25;
        $total = ($price * $days) + ($insurancePerDay * $days);

        // Save data to session
        $_SESSION['booking'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'pickup' => $pickup,
            'return' => $return,
            'location' => $location,
            'carName' => $carName,
            'carImage' => $carImage,
            'price' => $price,
            'days' => $days,
            'insurance' => $insurancePerDay,
            'total' => $total
        ];

        // Output booking summary
        echo "<div class='booking-details'>";
        echo "<div class='detail-card'><strong>Full Name</strong>$name</div>";
        echo "<div class='detail-card'><strong>Email Address</strong>$email</div>";
        echo "<div class='detail-card'><strong>Phone Number</strong>$phone</div>";
        echo "<div class='detail-card'><strong>Pickup Date</strong>$pickup</div>";
        echo "<div class='detail-card'><strong>Return Date</strong>$return</div>";
        echo "<div class='detail-card'><strong>Pickup Location</strong>$location</div>";
        echo "<div class='detail-card'><strong>Car Name</strong>$carName</div>";
        echo "<div class='car-image-container'><img src='$carImage' alt='$carName'></div>";
        echo "</div>";

        echo "<div class='price-box'>
                <p><span>Estimated Days:</span> <span>$days</span></p>
                <p><span>Price per Day:</span> <span>\$$price</span></p>
                <p><span>Insurance per Day:</span> <span>\$$insurancePerDay</span></p>
                <p><span>Total Amount:</span> <span>\$$total</span></p>
              </div>";

        echo "<div class='payment-options'>
                <label onclick=\"document.querySelector('.qr-section').classList.add('active')\">
                  <input type='radio' name='payment' checked> UPI / QR Code
                </label>
                <div class='qr-section active'>
                  <img src='qr.jpg' alt='Scan QR to Pay' class='qr-image'>
                  <p>Scan this QR to pay via UPI</p>
                </div>
                <label onclick=\"document.querySelector('.qr-section').classList.remove('active')\">
                  <input type='radio' name='payment'> Cash on Delivery
                </label>
              </div>";

        // Button to go to next page
        echo "<form action='final.php' method='post'>
                <button type='submit'>Proceed to Confirmation</button>
              </form>";
    } else {
        echo "<p>No booking data received.</p>";
    }
    ?>
  </div>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Sarthi Car Rentals. All rights reserved.</p>
  </footer>
</body>
</html>
