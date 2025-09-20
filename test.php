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
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $gender = $_POST['gender'];

        // Connect to MySQL
        $hostname = "localhost";
        $dbusername = "root";
        $pass = "";
        $dbname = "logininfo";

        $con = mysqli_connect($hostname, $dbusername, $pass, $dbname);

        if (!$con) {
            echo "<p style='color:red;'>Connection failed: " . mysqli_connect_error() . "</p>";
        } else {
            echo "<p style='color:green;'>Connection successful!</p>";

            // Insert data
            $sql = "INSERT INTO result (Number1, Number2, add) VALUES ('$username', '$password', '$gender')";
            if (mysqli_query($con, $sql)) {
                echo "<p>Data saved 👍</p>";
            } else {
                echo "<p style='color:red;'>Error: " . mysqli_error($con) . "</p>";
            }

            mysqli_close($con);
        }
    }
    ?>
</body>
</html>
