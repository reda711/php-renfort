<?php 

require_once __DIR__ . "/db.php";
$pdo = db();
$query = $pdo->query('select * from velos');
$rows = $query->fetchAll(PDO::FETCH_ASSOC);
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
            <th>modele</th>
            <th>refs</th>
            <th>prix</th>
        </thead>
        <tbody>
            <?php foreach ($rows as $row):?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $row['id']?>">
                </form>
                <tr>
                    <td><?= $row['modele'] ?></td>
                    <td><?= $row['reference'] ?></td>
                    <td><?= $row['prix_jour'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
</body>
</html>