<?php
require_once __DIR__ . "/db.php";
    $pdo = db();
    $errors = [];
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $modele = trim($_POST['modele']);
        $reference = trim($_POST['reference']);
        $prix_jour = trim($_POST['prix_jour']);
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
            $add = $pdo->prepare("insert into velos (modele, reference, prix_jour)
            values (:modele, :reference, :prix_jour);
            ");
            $add->execute([
                ":modele" => $modele,
                ":reference" => $reference,
                ":prix_jour" => $prix_jour
                ]);
                }catch (PDOException $e) {
                    exit ('cannot add a bike at the moment');
                };
                redirect("5.php");
                }
    };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a bicycle</title>
</head>
<body>

    <h1>Add a new bicycle</h1>

    <form action="6.php" method="POST">

        <div>
            <label for="modele">Model</label>
            <input type="text" id="modele" name="modele"
                   maxlength="50" required>
        </div>

        <div>
            <label for="reference">Reference</label>
            <input type="text" id="reference" name="reference"
                   maxlength="10" placeholder="VEL-006" required>
        </div>

        <div>
            <label for="prix_jour">Price per day (MAD)</label>
            <input type="number" id="prix_jour" name="prix_jour"
                    required>
        </div>

        <button type="submit">Add bicycle</button>

        <a href="5.php">Back to list</a>
        <?php foreach ($errors as $error): ?>
<p>
        <?= $error?></p><?php endforeach;?>
    </form>

</body>
</html>