<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso de Administrador - [SYSTEM OVERRIDE]</title>
    <style>
        body {
            background-color: #000;
            color: #0f0; /* Verde brillante */
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            overflow: hidden; /* Evita barras de desplazamiento */
        }
        .terminal-container {
            background-color: #0a0a0a;
            border: 2px solid #0f0;
            box-shadow: 0 0 15px #0f0; /* Efecto de brillo */
            padding: 40px;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            text-align: left;
            animation: flicker 1.5s infinite alternate;
        }
        @keyframes flicker {
            0% { opacity: 1; }
            100% { opacity: 0.95; }
        }
        h2 {
            color: #0f0;
            text-shadow: 0 0 5px #0f0;
            margin-bottom: 30px;
            font-size: 1.8em;
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #0f0;
            text-shadow: 0 0 3px #0f0;
            text-align: left; /* Asegura que la etiqueta esté alineada a la izquierda */
        }
        .input-group input[type="text"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 12px;
            background-color: #000;
            border: 1px solid #0f0;
            color: #0f0;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 1.1em;
            box-shadow: 0 0 5px #0f0;
            outline: none;
            transition: box-shadow 0.3s ease;
            box-sizing: border-box; /* Incluye padding y borde en el ancho total */
        }
        .input-group input[type="text"]:focus,
        .input-group input[type="password"]:focus {
            box-shadow: 0 0 15px #0f0;
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #0f0;
            color: #000;
            border: none;
            border-radius: 4px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            text-shadow: none;
        }
        .btn-submit:hover {
            background-color: #0c0;
            box-shadow: 0 0 20px #0f0;
        }
        .error-message {
            color: #f00; /* Rojo para errores */
            text-shadow: 0 0 3px #f00;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .terminal-text {
            white-space: pre-wrap;
            margin-bottom: 20px;
            font-size: 0.9em;
            color: #0a0;
        }
    </style>
</head>
<body>
    <div class="terminal-container">
        <div class="terminal-text">
            <span style="color: #0f0;">Connecting to secure server...</span>
            <br>> Access Protocol: Initiated
            <br>> Authentication Required
        </div>
        <h2>[ADMIN LOGIN]</h2>
        <?php 
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_GET['error']) && $_GET['error'] == 'credenciales'): ?>
            <div class="error-message">
                ERROR: Credenciales de acceso denegadas. Intento registrado.
            </div>
        <?php endif; ?>
        <form action="procesar_login.php" method="post">
            <div class="input-group">
                <label for="usuario">USUARIO:</label>
                <input type="text" name="usuario" id="usuario" required autofocus>
            </div>
            <div class="input-group">
                <label for="password">CONTRASEÑA:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn-submit">[ ACCEDER ]</button>
        </form>
    </div>
</body>
</html>