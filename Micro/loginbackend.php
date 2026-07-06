<?php

if (isset($_POST['login'])) {
    // Check if all required details in login page are filled or not
    if (!empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['pwd'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['pwd'];

        // Establish database connection
        $connection = mysqli_connect("localhost", "root", "", "car_rent");

        // Check connection is properly established or not 
        if (!$connection) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Sanitize user inputs which means it will enhance the security of our data 
        $username = mysqli_real_escape_string($connection, $username);
        $email = mysqli_real_escape_string($connection, $email);

        // Query to check whether the user exist in our database or not
        $query = "SELECT * FROM customer WHERE Username='$username' AND Email_ID='$email'";
        $result = mysqli_query($connection, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            //mysqli_fetch_assoc($result) it will return a single row key value pair


            // Verify password
            if ($row['Password'] === $password) { // Replace with password_verify() if passwords are hashed
                header("Location: Carlist.php");
                exit();
            } else {
                echo "Incorrect password. <a href='carlogin.php'>Go Back</a>";
            }
        }
         else {
            echo "This user doesn't exist. <a href='carlogin.php'>Go Back</a>";
        }

        // Close connection
        mysqli_close($connection);
    } 
    else {
        echo "Fill all details. <a href='carlogin.php'>Go Back</a>";
    }
} 
else {
    echo "Form not submitted.";
}

?>
