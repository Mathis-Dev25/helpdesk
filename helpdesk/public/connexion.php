<?php
require_once '../auth/login.php';
 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Connexion</title>
</head>

<body>
    <div class="container_connexion_body">

        <div class="container_connexion">

            <H1>Connectez vous</H1>

            <form method="post">
                <div class="container_connexion_login">
                    <label for="username">Username</label>
                    <input type="text" name="username" required>

                    <label for="password">Password</label>
                    <input type="password" name="password" required>
                    
                    <button type="submit" name="login">Connexion</button>
                </div>
                
            </form>

        </div>

    </div>
</body>

</html>