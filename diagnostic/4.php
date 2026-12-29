<?php 
$error = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $price = $_POST["price"] ?? "";
    if(!ctype_digit($price) || $price < 1000 || $price >50000){
        $error = "Please enter a valid price between 1000 and 50000";
        };
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label> Price: 
            <input type="text" name="price" value="<?= htmlspecialchars($price ?? "") ?>">
        </label>
        <button type="submit" >Submit</button>
        <p><?= $error ?? ""?></p>
    </form>
</body>
</html>