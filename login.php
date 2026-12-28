<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div id="login-container">
        <h1>Login</h1>
    <?php if(!empty($_SESSION['error'])):?>
        <p style="color: red;">
            <?= htmlspecialchars($_SESSION['error'])  ?>
        </p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if(!empty($_SESSION['login_success'])):?>
        <p style="color: green;">
            <?= htmlspecialchars($_SESSION['login_success']) ?>
        </p>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>
    <form action="./main.php" method="post">
        <label for="email">Email</label>
        <input type="email"  id="email" name="email" required><br><br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit" name="action" value="login">Log In</button>
    </form>

    </div>
  
    
</body>
</html>