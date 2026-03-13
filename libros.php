<?php include "partials/header.php"; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Gestión de Libros</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            Nuevo Libro
        </button>
    </div>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Editorial</th>
                <th>Fecha Ingreso</th>
                <th>Género</th>
                <th>Autor</th>
                <th>Formato</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tablaLibros"></tbody>
    </table>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Registrar Libro</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="formCrear">
                    <input class="form-control mb-2" placeholder="título" id="Titulo" required>
                    <input class="form-control mb-2" placeholder="editorial" id="Editorial" required>
                    <input class="form-control mb-2" placeholder="género" id="Genero" required>
                    <input class="form-control mb-2" placeholder="formato" id="Formato" required>
                    <select class="form-control mb-2" id="id_autor" required>
                    <option value="">Seleccione un autor...</option>
                    </select>

                    <button class="btn btn-success w-100 mt-2">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Editar Libro</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="formEditar">
                    <input type="hidden" id="edit_id">

                    <input class="form-control mb-2" placeholder="Título" id="edit_titulo" required>
                    <input class="form-control mb-2" placeholder="Editorial" id="edit_editorial" required>
                    <input class="form-control mb-2" placeholder="Género" id="edit_genero" required>
                    <input class="form-control mb-2" placeholder="Formato" id="edit_formato" required>

                    <select class="form-control mb-2" id="edit_id_autor" required>
                        <option value="">Seleccione un autor...</option>
                    </select>

                    <button class="btn btn-warning w-100 mt-2">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="public/js/api.js"></script>
<script src="public/js/libros.js"></script>
<script>
    const usuario = localStorage.getItem("usuario");
    if (!usuario) {
        window.location.href = "login.php";
    }
</script>

<?php include "partials/footer.php"; ?>
