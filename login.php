<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Libraria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/styles.css">
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="col-md-4 offset-md-4">
        <div class="card p-4 shadow">
            <h3 class="text-center mb-3">Iniciar sesión</h3>

            <form id="formLogin">
    <div class="mb-3">
        <input type="correo" id="correo" class="form-control" placeholder="Correo" required>
    </div>

    <div class="mb-3">
        <input type="password" id="clave" class="form-control" placeholder="clave" required>
    </div>

   <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>

    <div class="text-center mt-3">
    <p>¿No tienes cuenta?</p>
    <a href="registro.php" class="btn btn-outline-primary w-100">Crear cuenta</a>
</div>


    <a href="index.php" class="btn btn-secondary mt-2">Volver al inicio</a>
    </form>

    <script src="public/js/api.js"></script>
    <script src="public/js/login.js"></script>

        </div>
    </div>
</div>
</html>
