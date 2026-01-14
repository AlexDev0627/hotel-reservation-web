<?php include 'vista/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Iniciar Sesión</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($_GET['registro']) && $_GET['registro'] == 'exitoso'): ?>
                        <div class="alert alert-success">¡Registro exitoso! Ya puedes iniciar sesión.</div>
                    <?php endif; ?>
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger">Usuario o contraseña incorrectos.</div>
                    <?php endif; ?>
                    <form action="procesar_login_usuario.php" method="POST">
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="usuario" name="usuario" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'vista/footer.php'; ?>
