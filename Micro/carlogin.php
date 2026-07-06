<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN PAGE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
        <form class="form-container" action="loginbackend.php" method="POST">
        <div>
            <h1>Sarthi Car-Rentals</h1>
            <label for="user">Username</label>
            <input type="text" name="username" id="user"><br><br>
            <label for="user">Email</label>
            <input type="email" name="email" id="user"><br><br>
            <label for="pwd">Password</label>
            <input type="password" name="pwd" id="pwd"><br><br>
            <button type="submit" name="login">Log in</button>
         <label>
                <input type="checkbox" name="remember_me"> Remember Me
            </label>
            <div id="sign">
            Don't have an account? <a href="signup.php">Sign  Up</a>
        </div>
        </form>
    </div>
</body>
</html>

