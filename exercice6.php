<?php
$largeur = 10;
$hauteur = 5;
$longueur = 8;

function volume(float $largeur, float $hauteur, float $longueur): float
{
    return $largeur * $hauteur * $longueur;
}
$resultat = volume($largeur, $hauteur, $longueur);
echo "le volume est : $resultat";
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
    <?php echo "le volume est : $resultat"; ?>
    </p>
</body>
</html>