<?php 
    session_start();
    
    if(!isset($_SESSION['user_id'])){
        header("Location: ./login.php");
        exit();
    }


    
?>

<!DOCTYPE html>
<html lang="en">
<head>           
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        h1{
            color: #333;
        }
        p{
            font-size: 16px;
        }
        a{
            color: #007BFF;
            text-decoration: none;
        }
        a:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Welcome to the Dashboard</h1>                   

    <p>You are logged in as user ID: <?= htmlspecialchars($_SESSION['user_id']) ?></p>
    <a href="./login.php">Logout</a>
</body>
</html>