<?php 

function db() : PDO {
    static $pdo = null;
    if($pdo === null){

        $host = "localhost";
        $dbname = "velo_nador";
        $user = "root";
        $password = "mysql123";
        $dsn = "mysql:host=$host;dbname=$dbname;";
        try {
            $pdo = new PDO($dsn, $user, $password);
            }
            catch(PDOException $e){
                exit("unable to establish a connection");
                }
    }
    return $pdo;
}

function redirect(string $url): void {
    header("location:$url");
    exit;
}