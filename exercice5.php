<?php

$users = [
    ["film" => "jaws", "theme" => "shark", "duree" => "1h57"],
    ["film" => "jurassic park", "theme" => "sci-fi", "duree" => "2h15"],
    ["film" => "insidious", "theme" => "horror", "duree" => "1h43"],
];
?>

<?php 
   for ($i = 0; $i <= 10; $i++) {
    echo "$i";
   }
?>

<?php
function carre(float $nombre): float
{
    return $nombre * $nombre;
}
    $resultat = carre(10);
    echo "le carré de 10 est : $resultat";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<lu>    

<h1>listes des films :</h1>
    <?php foreach ($users as $user): ?>
        <p> <?=  $user["film"] ?> - <?= $user["theme"] ?> - <?= $user["duree"] ?> </p>
        <?php endforeach; ?>

</lu>
</body>
</html>