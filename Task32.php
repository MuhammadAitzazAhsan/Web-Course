<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Pattern</title>
</head>
<body>

<h2>Star Pattern using While Loop</h2>

<?php
$i = 1;

while($i <= 8) {
    $j = 1;

    while($j <= $i) {
        echo "*";
        $j++;
    }

    echo "<br>";
    $i++;
}
?>

</body>
</html>