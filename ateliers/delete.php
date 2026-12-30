<?php
    require_once __DIR__ . "/db.php";
    $pdo = db();
    $id = $_GET['id'] ?? "";
    if(filter_var($id , FILTER_VALIDATE_INT) && $id > 0){
         $query = $pdo->prepare('select * from velos where id = :id');
         $query->execute([':id' => $id]);
         $row = $query->fetch(PDO::FETCH_ASSOC);
         if($row){
            $query2 = $pdo->prepare('SELECT COUNT(*) AS num FROM locations WHERE id = :id' );
            $query2->execute([':id' => $id]);
            $row2 = $query2->fetch(PDO::FETCH_ASSOC);
            echo $row2['num'];
            if($row2['num'] === 0 ){
                $delete = $pdo->prepare('DELETE FROM velos WHERE id = :id');
                $delete->execute([':id' => $id]);
                redirect('liste.php');
                }
                elseif(!$row['num']){
                    echo 'Bike not found';
                }
                else{
                    echo 'You cannot delete this bike since it has already rentals.';
                }
         }
         else {
        exit('bike not found');
         }
    }
    else {
        exit('no valid id was given.');
    }


?>