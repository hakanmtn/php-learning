<?php
        // include "./classes/converter.php";
        // more than one to copy the same class may be cause a problem.
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Conversion Results</h1>

<?php

    include_once "./classes.php";
    // require_once "./classes/converter.php";
    // require "./classes/converter.php";

    //   $browserUA = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // echo '<p>Your browser is: ' . htmlspecialchars($browserUA) . '</p>';

    //echo "<p>Your browser is: $browserUA</p>";

    if(isset($_POST['amount']) && isset($_POST['crypto'])) {

        // Superglobal Variables
         $amount = $_POST['amount'];
         $crypto = $_POST['crypto'];

         $converter = new CrytoConverter(currencyCode: $crypto);
         $result = $converter->convert(value: $amount);

        echo "<p>You want to convert $amount $crypto to USD.</p>";
        echo "<h2>The result is: $result USD.</h2>";
    } else {
        echo "<h2>Ops! It didn't work. Try again.</h2>";
    }

    ?>
</body>
</html>