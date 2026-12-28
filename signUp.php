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
    <div id="signup-container">
        <h1>Sign Up</h1>
        <?php if(!empty($_SESSION['error'])):?>
        <p style="color: red;">
            <?= htmlspecialchars($_SESSION['error'])  ?>
        </p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if(!empty($_SESSION['success'])):?>
        <p style="color: green;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form action="./main.php" method="post"> 
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required><br><br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="action" value="signup">Sign Up</button>
    </form>
    </div>
    
    
</body>
</html>