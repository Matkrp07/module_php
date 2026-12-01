<?php

$userName = "Cat";
$score = 105;

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
    <?php
    if ($score >= 100) {
        echo "Vous pouvez passer au niveau suivant";
    } else {
        echo "Vous ne pouvez pas passer au niveau suivant $userName ! vous avez $score points";
    }
    ?>
    </p>
</body>
</html>


