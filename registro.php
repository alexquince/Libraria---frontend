<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Libraria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-5 offset-md-3">
        <div class="card p-4 shadow">
            <h3 class="text-center mb-3">Crear cuenta</h3>

 <form id="formRegistro">
    <div class="mb-3">
        <input type="text" id="nombre" class="form-control" placeholder="Nombre" required>
    </div>

    <div class="mb-3">
        <input type="email" id="correo" class="form-control" placeholder="Correo" required>
    </div>

    <div class="mb-3">
        <input type="password" id="clave" class="form-control" placeholder="Contraseña" required>
    </div>

    <button class="btn btn-success">Registrarse</button>

    <a href="index.php" class="btn btn-secondary mt-2">Volver al inicio</a>
</form>

<script src="public/js/api.js"></script>
<script src="public/js/registro.js"></script>


<script src="public/js/api.js"></script>

<script>
document.getElementById("formRegistro").addEventListener("submit", async (e) => {
    e.preventDefault();

    try {
        await apiRequest("/usuario", "POST", {
            nombre: nombre.value,
            correo: correo.value,
            clave: clave.value,
            tipo_usuario: "usuario"
        });

        alert("Usuario creado correctamente");
        window.location.href = "login.php";

    } catch (error) {
        alert("Error al registrar usuario");
    }
});
</script>


</body>
</html>
