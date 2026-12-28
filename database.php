<?php 
    $host = "localhost";
    $dbname = "todo_notes";
    $user = "pma_admin";
    $password = "mementomori1685";

    $DSN = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    try {

        $pdo = new PDO($DSN,$user,$password);


    }catch(PDOException $e){
        http_response_code(500);
        echo (json_encode(["error" => "Server-side error"]). $e->getMessage());
    }

?>