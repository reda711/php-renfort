<?php 
require_once __DIR__ . "/db.php";
$pdo = db();
$id = $_GET['id'] ?? "";
$errors = [];
if(filter_var($id , FILTER_VALIDATE_INT) && $id > 0){
    $query = $pdo->prepare('select * from velos where id = :id');
    $query->execute([":id" => $id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    if($row){
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $modele = $_POST['modele'];
            $ref = $_POST['ref'];
            $prix_jour = $_POST['prix_jour'];
            if(mb_strlen(trim($modele)) === "" || mb_strlen(trim($modele)) > 50 || mb_strlen(trim($modele)) < 2){
                $errors[] = "enter a valid modele between 2 and 50 chars";
            }
            if(mb_strlen(trim($ref)) === "" || mb_strlen(trim($ref)) > 50 || mb_strlen(trim($ref)) < 2){
                $errors[] = "enter a valid reference between 2 and 50 chars";
            }
            if(!filter_var($prix_jour , FILTER_VALIDATE_INT) ||$prix_jour <= 0){
                $errors[] = "enter a valid price";
            }
        if (empty($errors)) {
        $update = $pdo->prepare('UPDATE velos SET modele = :modele, reference = :reference, prix_jour = :prix_jour WHERE id = :id');
        $update->execute([
            ':id' => $id,
            ':modele' => $modele,
            ':reference' => $ref,
            'prix_jour' => $prix_jour
        ]);
        redirect('liste.php');
        }
        }
    }
}
else {
    echo 'Bike not found';
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit bike</title>
</head>
<h1>Edit a Bike</h1>
<form method="POST">
    <label>Modele :<input type="text" name="modele" value=<?=htmlspecialchars($row['modele'] ?? "") ?>></label><br><br>
    <label>REF : <input type="text" name="ref" value=<?=htmlspecialchars($row['reference'] ?? "") ?>></label><br><br>
    <label>Price :<input type="text" name="prix_jour" value=<?=htmlspecialchars($row['prix_jour'] ?? "") ?>></label><br><br>
    <button type="submit">Submit</button>
    <?php foreach($errors as $error):?>
    <p>
        <?= $error;?>
    </p>
    <?php endforeach;?>
</form>
<body>
</body>
</html>