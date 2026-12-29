<?php

require_once __DIR__ . "/db.php";
$id = $_GET['id'] ?? "";
$errors = []; 
$notexists = "";
if(filter_var($id , FILTER_VALIDATE_INT) && $id > 0){
    try{
    $pdo = db();
    $infos = $pdo->prepare('select * from velos where id = :id');
    $infos->execute([":id" => "$id"]);
    $row = $infos->fetch(PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        exit("couldnt establish a connection");
    }
    if($row){

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $modele = trim($_POST['modele']) ?? "";
            $reference = trim($_POST['reference']) ?? "";
            $prix_jour = trim($_POST['prix_jour']) ?? "";
            if(trim($modele) === "" || mb_strlen(trim($modele)) > 50 ){
                $errors[] = 'enter a valid modele max 50 chars';
                }
                if(trim($reference) === "" || mb_strlen(trim($reference)) > 10 ){
                    $errors[] = 'enter a valid reference max 10 chars';
                    }
                    if ( !ctype_digit($prix_jour) || $prix_jour <= 0 ) {
                        $errors[] = 'enter a valid price';
                        }
                        if(empty($errors)){
                            try {
                                $edit = $pdo->prepare("UPDATE velos SET modele = :modele, reference = :reference , prix_jour = :prix_jour WHERE id = :id;");
                                $edit->execute([
                                    ":id" => $id,
                                    ":modele" => $modele,
                                    ":reference" => $reference,
                                    ":prix_jour" => $prix_jour
                                    ]);
                                    redirect("5.php");
                                    }catch (PDOException $e) {
                                        exit ('cannot edit this bike at the moment');
                                        };
                                        }
                                        };
                                        }
                                        else {
                                            $notexists = "this bike is not available";
                                        }
}else {
    redirect("5.php");
};


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit a bicycle</title>
</head>
<body>

    <h1>Edit a  bicycle</h1>

    <form action="edit.php?id=<?=htmlspecialchars($id ?? "")?>" method="POST">

        <div>
            <label for="modele">Model</label>
            <input type="text" id="modele" name="modele"
                   maxlength="50" required value="<?= htmlspecialchars($row['modele'] ?? "" )?>">
        </div>

        <div>
            <label for="reference">Reference</label>
            <input type="text" id="reference" name="reference"
                   maxlength="10" placeholder="VEL-006" required value="<?= htmlspecialchars($row['reference'] ?? "" )?>">
        </div>

        <div>
            <label for="prix_jour">Price per day (MAD)</label>
            <input type="number" id="prix_jour" name="prix_jour"
                    required value="<?= htmlspecialchars($row['prix_jour'] ?? "" )?>">
        </div>

        <button type="submit">Edit bicycle</button>

        <a href="5.php">Back to list</a>
        <?php foreach($errors as $error): ?>
        <p><?= $error ?></p>
        <?php endforeach;?>
        <p><?=$notexists ?? ""?></p>
    </form>

</body>
</html>