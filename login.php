<?php
require 'header/header.php';
require 'database/database.php';

$error = '';

if ($_POST['login'] ?? false) {

    // CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        http_response_code(403);
        die('Petición inválida.');
    }

    $NombreUsuario = trim($_POST['username'] ?? '');
    $Password      = $_POST['password'] ?? '';

    // Validación de formato (mismos límites que la BD: varchar 20 / 255)
    if (
        strlen($NombreUsuario) === 0 || strlen($NombreUsuario) > 20 ||
        !preg_match('/^[a-zA-Z0-9]+$/', $NombreUsuario)             ||
        strlen($Password) === 0 || strlen($Password) > 255
    ) {
        $error = "Usuario o contraseña incorrectos";
    } elseif ($link) {
        $stmt = mysqli_prepare($link, "SELECT * FROM usuarios WHERE NombreUsuario = ? AND Pass = ?");
        mysqli_stmt_bind_param($stmt, "ss", $NombreUsuario, $Password);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$resultado) {
            $error = "Usuario o contraseña incorrectos";
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario']     = $resultado['NombreUsuario'];
            $_SESSION['privilegios'] = $resultado['Privilegios'];
            unset($_SESSION['csrf_token']);
            header("Location: logueado.php");
            exit();
        }
    }
}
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
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</body>
</html>
