<?php
$error = "";
if($_SERVER["REQUEST_METHOD"]=== "POST"){
    $name = trim($_POST["name"]) ?? "";
    if(empty($name)){
        $error = "name cannot be empty";
    }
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
    <form action="3.php" method="POST">

        <label for="name">Enter your name : 
            <input id="name" type="text" name="name" value="<?=htmlspecialchars($name ?? "") ?> ">
        <p><?= $error ?? "" ?></p></label>
            <button type="submit" >Submit</button>
        </form>
</body>
</html>