
 <html>
 <head>
    <title>Quiz</title>
    </head>
    <link rel="stylesheet" href="style.css">
    <body>
        <h1>Simple Quiz</h1>
        <form method="POST" action="">
            <label for="n1">Enter first number:</label>
            <input type="number" name="n1" id="n1" required>
            <br>
            <label for="n2">Enter second number:</label>
            <input type="number" name="n2" id="n2" required>
            <br>
            <input type="submit" value="Calculate Sum">
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST") { 
            $number1 = $_POST['n1'];
            $number2 = $_POST['n2'];
            $sum = $number1 + $number2;
            echo "<h2>Sum = $sum</h2>";
        }
        ?>
    </body>
    </html>
