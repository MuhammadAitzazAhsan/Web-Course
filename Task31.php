<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial Program</title>
</head>
<body>

<h2>Factorial of a Number</h2>

<?php
$number = 5; 
$factorial = 1;

for($i = 1; $i <= $number; $i++) {
    $factorial = $factorial * $i;
}

echo "Factorial of " . $number . " is: " . $factorial;
?>

</body>
</html>