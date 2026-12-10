<?php
require_once "auth-log.php";
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["entrar_invitado"])) {
        $_SESSION["usuario"] = "invitado";
        registrarLog("Acceso como invitado", "Modo invitado");
        header("Location: index.php");
        exit;
    }

    $userInput = trim($_POST["usuario"]);
    $passInput = trim($_POST["password"]);

    $sql = "SELECT id, nombre, password, rol FROM usuario WHERE nombre = '$userInput'";
    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) == 1) {
        $fila = mysqli_fetch_assoc($resultado);
        if (password_verify($passInput, $fila["password"])) {
            $_SESSION["usuario"] = $fila["nombre"];
            $_SESSION["rol"] = $fila["rol"];
            registrarLog("Login correcto", "Usuario: " . $fila["nombre"]);
            header("Location: index.php");
            exit;
        }
    }

    $_SESSION["usuario"] = "invitado";
    $_SESSION["rol"] = "invitado";
    registrarLog("Login fallido", "Intento con usuario: " . $userInput);
    $mensaje = "Usuario o contraseña incorrectos.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php require_once "menu.php"; ?>

    <h1>Iniciar sesión</h1>

    <?php
    if ($mensaje != "") {
        echo "<p>" . $mensaje . "</p>";
    }
    ?>

    <form method="post" action="">
        <label>Usuario:</label>
        <input type="text" name="usuario" required>
        <br><br>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <br><br>
        <button type="submit">Entrar</button>
    </form>

    <br>

    <form method="post" action="">
        <button type="submit" name="entrar_invitado" value="1">Continuar como invitado</button>
    </form>
</body>
</html>