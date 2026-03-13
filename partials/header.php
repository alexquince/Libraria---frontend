<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libraria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/styles.css">
    
</head>

<body>
<header class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold text-white" href="index.php">Libraria</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <button onclick="logout()" class="btn btn-danger btn-sm">Cerrar sesión</button>


    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link" href="autores.php">Autores</a></li>
            <li class="nav-item"><a class="nav-link" href="libros.php">Libros</a></li>
            <li class="nav-item"><a class="nav-link" href="almacen.php">Almacén</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="login.php">Iniciar Sesion</a></li>
        </ul>
    </div>
</header>
