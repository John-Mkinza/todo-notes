<?php
    session_start();

    $email_regex = "/^[a-zA-Z0-9_]+@[a-zA-Z0-9]+\.[a-z]{2,}$/";

    function userSignIn($conn,$first_name,$last_name,$email,$password){

       

        global $email_regex;

        if(empty($first_name) || empty($last_name) || empty($email) || empty($password)){
            echo "ALl fields required";
            exit;
        }

        if(!preg_match($email_regex,$email)){
            $_SESSION['error'] = "Invalid email";
            header("Location: signUp.php");
            exit;
            
        }

        $hashed_password = password_hash($password,PASSWORD_DEFAULT);

        try{
            $sql = "SELECT * FROM users where email = :email";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(":email",$email);
            $stmt->execute();

            $email_check = $stmt->fetch(PDO::FETCH_ASSOC);

            if($email_check){
                $_SESSION['error'] = "Email already exists.";
                header("Location: signUp.php");
                exit;

            } else{
                $sql = "INSERT INTO users(first_name, last_name,email,password) VALUES(:first_name,:last_name,:email,:password)";
                
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":first_name",$first_name);
                $stmt->bindParam(":last_name",$last_name);
                $stmt->bindParam(":email",$email);
                $stmt->bindParam(":password",$hashed_password);
                
                $stmt->execute();
                echo "User created Successfully";
                $_SESSION['success'] = "User created Successfully";

                
                header("Location: dashboard.php");
                exit;

            }
        }catch(PDOException $e){
            http_response_code(500);
            echo $e->getMessage();
        }
        





        


        
        

    }


?>