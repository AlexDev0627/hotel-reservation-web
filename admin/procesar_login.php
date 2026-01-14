<?php
// Iniciar la sesión al principio de todo, sin nada antes.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../controlador/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // La consulta ahora busca específicamente un usuario con rol 'admin'
    $query = "SELECT id, usuario, password, rol FROM usuarios WHERE usuario = :usuario AND rol = 'admin'";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar la contraseña hasheada
        if (password_verify($password, $row['password'])) {
            // Credenciales correctas, establecer variables de sesión para el admin
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];

            // Redirección al panel de administración. Debe ser una ruta absoluta desde la raíz del sitio.
            header("Location: index.php");
            exit(); // Detener la ejecución del script después de redirigir
        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=credenciales");
            exit();
        }
    } else {
        // Usuario no encontrado o no es administrador
        header("Location: login.php?error=credenciales");
        exit();
    }
} else {
    // Si no es un método POST, redirigir al login
    header("Location: login.php");
    exit();
}
?>