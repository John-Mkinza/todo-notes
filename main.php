<?php
    require_once("./database.php");



    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $action = $_POST['action']??'';

         switch ($action) {
        case 'signup':
            $first_name = trim($_POST["first_name"])??"";
            $last_name =trim($_POST["last_name"])??"";
            $email = trim($_POST["email"])??"";
            $password =$_POST["password"]??"";

            require_once("./signUpController.php");
            userSignIn($pdo,$first_name,$last_name,$email,$password);
            break;
        case "login":
            $email = trim($_POST["email"])??"";
            $password =$_POST["password"]??"";
            require_once("./loginController.php");
            userLogin($pdo,$email,$password);
            break;
        
        default:
            # code...
            break;
        }
    }
   
?>