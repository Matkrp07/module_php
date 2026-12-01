<?php

$prenom = "John";
$age =17;

echo $prenom;

?>

<h1> le prénom est : <?php echo $prenom; ?> </h1>

<?php

   if ($age >= 18) {
       echo "Vous pouvez jouer à GTA 6";
   } else {
       echo "Vous ne pouvez pas jouer à gta 6";
   }

?>