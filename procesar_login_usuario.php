<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'controlador/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $query = "SELECT u.id, u.usuario, u.password, u.rol, c.id as cliente_id, c.nombre_completo FROM usuarios u INNER JOIN clientes c ON u.id = c.usuario_id WHERE u.usuario = :usuario AND u.rol = 'cliente'";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        error_log("Intento de login para usuario: " . $usuario);
        error_log("Contraseña ingresada: " . $password);
        error_log("Hash de la BD: " . $row['password']);
        error_log("Resultado de password_verify: " . (password_verify($password, $row['password']) ? 'true' : 'false'));
        if (password_verify($password, $row['password'])) {
            // Credenciales correctas
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario']; // Añadir esta línea
            $_SESSION['cliente_id'] = $row['cliente_id'];
            $_SESSION['nombre_completo'] = $row['nombre_completo'];
            $_SESSION['rol'] = $row['rol'];

            header("Location: index.php"); // Redirigir a la página principal
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: login_usuario.php?error=1");
            exit();
        }
    } else {
        // Usuario no encontrado o no es un cliente
        header("Location: login_usuario.php?error=1");
        exit();
    }
}
?>