<?php
session_start();

// Check if session has booking data
if (isset($_SESSION['booking'])) {
    // Retrieve session data
    $booking = $_SESSION['booking'];

    // Connect to MySQL database
    $conn = mysqli_connect('localhost', 'root', '', 'car_rent');  // Update credentials if necessary

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Escape values to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $booking['name']);
    $email = mysqli_real_escape_string($conn, $booking['email']);
    $phone = mysqli_real_escape_string($conn, $booking['phone']);
    $pickup = mysqli_real_escape_string($conn, $booking['pickup']);
    $return = mysqli_real_escape_string($conn, $booking['return']);
    $location = mysqli_real_escape_string($conn, $booking['location']);
    $carName = mysqli_real_escape_string($conn, $booking['carName']);
    $totalCost = $booking['total'];  // Total cost from session data

    // Build the SQL query to insert data into the customer table
    $sql = "INSERT INTO Client(CustomerName, Email, PhoneNo, PickupDate, ReturnDate, PickupLocation, CarName, TotalCost)
            VALUES ('$name', '$email', '$phone', '$pickup', '$return', '$location', '$carName', $totalCost)";

    // Run the query and check if it was successful
    if (mysqli_query($conn, $sql)) {
        // If the insertion is successful, show the animation and success message
        $animationClass = 'success-animation';
        $message = "Booking confirmed! Your details have been saved to the database.";
    } else {
        // If insertion fails, show an error message
        $animationClass = 'error-animation';
        $message = "Error: " . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
    

    // Optionally, you can destroy the session or clear session data if no longer needed
    // session_destroy();
} else {
    $animationClass = 'error-animation';
    $message = "No booking data found. Please make a booking first.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation | Sarthi Car Rentals</title>
    <link rel="stylesheet" href="final.css">
    
</head>
<body>
    <div class="container">
        <div class="logo">Sarthi Car Rentals</div>
        <h1>Booking Confirmation</h1>

        <!-- Show the message with animation -->
        <div class="confirmation-message <?php echo $animationClass; ?>">
            <p><?php echo $message; ?></p>
            
            <?php if(isset($booking)): ?>
            <div class="booking-details">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
                <p><strong>Car:</strong> <?php echo htmlspecialchars($booking['carName']); ?></p>
                <p><strong>Pickup:</strong> <?php echo htmlspecialchars($booking['pickup']); ?> at <?php echo htmlspecialchars($booking['location']); ?></p>
                <p><strong>Return:</strong> <?php echo htmlspecialchars($booking['return']); ?></p>
                <p><strong>Total Cost:</strong> $<?php echo number_format($booking['total'], 2); ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- "Back to Home" Button -->
        <a href="index.php" class="back-home-button">Back to Home</a>
    </div>
</body>
</html>