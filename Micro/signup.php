<html>
    <head>
        <title>Sign Up Page</title>
</head>
    <body bgcolor=" #e6ff5b">
        <link rel="stylesheet" href="signup.css">
        <form class="form-container" action="signbackend.php" method="POST">
        <label for="user">Username</label>
        <input type="text" name="name" id="user"><br><br>
        <label for="user">Gender</label><br><br>
            Male:<input class="option" type ="radio" name="gender" value="Male" required>
            Female:<input class="option" type ="radio" name="gender" value="Female" required>
            other:<input class="option" type ="radio" name="gender" value="Other" required><br><br>
            <label for="user">Email ID</label>
            <input type="email" name="email" id="user"><br><br>
            <label for="pwd">Password</label>
            <input type="password" name="pwd" id="pwd"><br><br>
            <label for="conpwd">Confirm Password</label>
            <input type="password" name="conpwd" id="conpwd"><br><br>
            <button type="submit" name="Sign">Sign Up</button>
         </form>
    </body>
</html>