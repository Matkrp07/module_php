<?php

$users = [
    ["film1" => "jaws", "theme" => "shark", "email" => "john.idk@example.com"],
    ["film2" => "jurassic park", "theme" => "sci-fi", "email" => "jane.doe@example.com"],
    ["film3" => "insidious", "theme" => "horror", "duree" => "jsp@",]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
       <h1> votre prenom est : <?php echo$users[0]["firstname"]; ?> </h1>
    </h1>
    <p> votre email est : <?php echo $users[0]["email"]; ?></p>

    <?php foreach ($users as $user): ?>
        <p> <?=  $user["firstname"] ?> </p>
        <?php endforeach; ?>
</body>
</html>