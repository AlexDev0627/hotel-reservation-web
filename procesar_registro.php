<?php
require_once 'controlador/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $db->beginTransaction();

    try {
        // Datos del formulario
        $nombre_completo = $_POST['nombre_completo'];
        $documento_identidad = $_POST['documento_identidad'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo_electronico'];
        $password = $_POST['password'];

        // 1. Crear el usuario en la tabla 'usuarios'
        $query_usuario = "INSERT INTO usuarios (usuario, password, rol) VALUES (:usuario, :password, 'cliente')";
        $stmt_usuario = $db->prepare($query_usuario);

        $usuario = $correo; // Usamos el correo como nombre de usuario
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt_usuario->bindParam(':usuario', $usuario);
        $stmt_usuario->bindParam(':password', $password_hashed);
        $stmt_usuario->execute();

        $usuario_id = $db->lastInsertId();

        // 2. Crear el cliente en la tabla 'clientes'
        $query_cliente = "INSERT INTO clientes (usuario_id, nombre_completo, documento_identidad, telefono, correo_electronico) VALUES (:usuario_id, :nombre, :documento, :telefono, :correo)";
        $stmt_cliente = $db->prepare($query_cliente);

        $stmt_cliente->bindParam(':usuario_id', $usuario_id);
        $stmt_cliente->bindParam(':nombre', $nombre_completo);
        $stmt_cliente->bindParam(':documento', $documento_identidad);
        $stmt_cliente->bindParam(':telefono', $telefono);
        $stmt_cliente->bindParam(':correo', $correo);
        $stmt_cliente->execute();

        // Si todo fue bien, confirmamos la transacción
        $db->commit();

        // Redirigir al login con un mensaje de éxito
        header("Location: login_usuario.php?registro=exitoso");
        exit();

    } catch (PDOException $e) {
        // Si algo falla, revertimos la transacción
        $db->rollBack();
        // Puedes manejar el error de forma más elegante, por ejemplo, mostrando un mensaje específico
        if ($e->errorInfo[1] == 1062) { // Error de entrada duplicada
            header("Location: registro.php?error=duplicado");
        } else {
            header("Location: registro.php?error=desconocido");
        }
        exit();
    }
}
?>