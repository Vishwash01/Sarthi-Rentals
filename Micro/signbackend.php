<?php

if (isset($_POST['Sign'])) {
    // This will check whether all detail in form are filled 
    if (!empty($_POST['name']) && !empty($_POST['gender']) && !empty($_POST['email']) && !empty($_POST['pwd'])&& !empty($_POST['conpwd'])) {
        // This block of code takes data from user using form and store in variables
        $usname = $_POST['name'];
        $mail = $_POST['email'];
        $gender = $_POST['gender'];
        $password = $_POST['pwd'];
        $conpassword = $_POST['conpwd'];

        //this will check whether both password are equal or not
        if($password===$conpassword)
        {

        // This statement will establish connection to database signup
        $connection = mysqli_connect("localhost", "root", "", "car_rent");

        // This statement will check whether connection is established or not
        if (!$connection) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // In this section we are defining query to execute
        $query = "INSERT INTO customer (Username, Email_ID, Gender, Password) VALUES ('$usname', '$mail', '$gender', '$password')";

        // This statement will execute the query
        $result = mysqli_query($connection, $query);

        if ($result) {
            echo "Signed up successfully!";
            echo "Go back to login page. <a href='carlogin.php'>Go Back</a>";
        } else {
            // Handle query error
            echo "Error executing query: " . mysqli_error($connection);
        }

        // Close connection
        mysqli_close($connection);
        exit();
    }
    else{
        echo "Password are not same";
    } 
        
}
    else {
        // If all fields are not filled then go back to previous page
        echo "Please fill all details. <a href='signup.php'>Go Back</a>";
    }
} else {
    echo "Form not submitted";
}

?>
