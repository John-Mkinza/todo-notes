<?php 
    session_start();

    function userLogin($conn,$email,$password){
        $email_regex = "/^[a-zA-Z0-9_]+@[a-zA-Z0-9]+\.[a-z]{2,}$/";

        $email = trim($email);

        if(!preg_match($email_regex,$email)){
           $_SESSION['error'] = "Invalid email.";
           header("Location: login.php");
           exit; 
        }

        try{
            $sql = "SELECT user_id,email,password FROM users where email = :email";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(":email",$email);
            $stmt->execute();

            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$record || !password_verify($password,$record['password'])){
                $_SESSION['error'] = "Invalid email or password.";
                header("Location: login.php");
                exit;
            }else{
                $_SESSION['login_success'] = "Successfully logged in";
                $_SESSION['user_id'] = $record['user_id'];
                header("Location: dashboard.php");
                exit;
            }

        }catch(PDOException $e){
            http_response_code(500);
            $_SESSION['error'] = "something went wrong";
            header("Location: login.php");
            exit;
        }
        


    }

?>