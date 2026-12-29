<?php 
    require_once __DIR__ . "/db.php";
    $pdo = db();
    $sql = $pdo->query('select l.client , v.modele , l.prix_total from locations l join velos v on l.velo_id = v.id;');
    $row = $sql->fetch(PDO::FETCH_ASSOC);
    // echo $sql['modele'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p><?= $row['client']?></p>
    <p><?= $row['modele']?></p>
    <p><?= $row['prix_total']?></p>
</body>
</html>