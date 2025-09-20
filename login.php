<!DOCTYPE html>
<html>
<head>
    <title>My Web Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1 style="font-style: italic;">Login Page</h1>
        <form method="POST" action="">
            <label>Name:</label><br>
            <input type="text" name="username" required><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br>

            <label>Gender:</label><br>
            <input type="radio" name="gender" value="male" required> Male 
            <input type="radio" name="gender" value="female" required> Female <br><br>

            <input type="submit" value="Login">
        </form>
    </div>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") 
    { 
        $username = $_POST['username'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];

        // Prepare for database connection   
        $hostname = "localhost";
        $dbusername = "root";
        $pass = "";
        $dbname = "logininfo";
        $con = mysqli_connect($hostname, $dbusername, $pass, $dbname);

         if(!$con)
            {
                echo "Connection failed<br>";
            }
            else
            {
                echo "Connection Success";
                $sql="insert into result values('$username','$password','$gender')";
                Mysqli_query($con,$sql);
                echo "Data saved 👍<br>";
            }
        }
    ?>
</body>
</html>
