<?php
require 'header/header.php';
require 'database/database.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Login_Bumper99</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <?php
    
        $login = $_POST["login"];
        
        if ($login) {
            $NombreUsuario = $_POST['username'];
            $Password = $_POST['password'];
           
            
            if ($link) {
                $stmt = mysqli_prepare($link, "SELECT * FROM usuarios WHERE NombreUsuario = ? AND Pass = ?");
                mysqli_stmt_bind_param($stmt, "ss", $NombreUsuario, $Password);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);

                if (!$resultado) {
                    echo "Usuario o contraseña incorrectos";
                } else {
                    header("Location: logueado.php");
                    exit();
                }
            }
        }

                
            
       
    
    ?>
    
</body>
</html>