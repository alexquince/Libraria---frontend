<?php include "partials/header.php"; ?>

<div class="container mt-4">
    <h2>Bienvenido a Libraria</h2>
    <p class="lead">Sabiduria y Conocimiento.</p>

    <div class="row mt-4 g-3">
        <div class="col-md-3">
            <a href="usuarios.php" class="btn btn-outline-dark w-100">Usuarios</a>
        </div>
        <div class="col-md-3">
            <a href="autores.php" class="btn btn-outline-dark w-100">Autores</a>
        </div>
        <div class="col-md-3">
            <a href="libros.php" class="btn btn-outline-dark w-100">Libros</a>
        </div>
        <div class="col-md-3">
            <a href="almacen.php" class="btn btn-outline-dark w-100">Almacén</a>
        </div>
    </div>
</div>
<script>
    const usuario = localStorage.getItem("usuario");
    if (!usuario) {
        window.location.href = "login.php";
    }
</script>

<?php include "partials/footer.php"; ?>
