<?php 

require_once __DIR__ . "/db.php";

$pdo = db();
$sql = $pdo->query('select * from velos;');

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Model</th>
                <th>Price</th>
            </tr>
        </thead>
        
        <tbody>
        <?php while($row = $sql->fetch(PDO::FETCH_ASSOC)):?>
        <tr>
            <td><?= htmlspecialchars($row['modele']) ?></td>
            <td><?= htmlspecialchars(number_format($row['prix_jour'], 2 , ".")) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>