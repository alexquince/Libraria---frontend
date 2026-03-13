<?php include "partials/header.php"; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Usuarios</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            Nuevo Usuario
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Clave</th>
                    <th>Tipo Usuario</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaUsuarios">
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Cargando usuarios...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formCrear" class="modal-content needs-validation" novalidate>
            <div class="modal-header">
                <h5 class="modal-title">Crear Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">nombre</label>
                    <input class="form-control" id="nombre" required>
                    <div class="invalid-feedback">El nombre es obligatorio.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">correo</label>
                    <input class="form-control" id="email" type="email" required>
                    <div class="invalid-feedback">correo inválido.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">clave</label>
                    <input class="form-control" id="password" type="password" minlength="6" required>
                    <div class="invalid-feedback">Mínimo 6 caracteres.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">tipo_usuario</label>
                    <select class="form-select" id="rol" required>
                        <option value="">Seleccione un rol</option>
                        <option value="admin">Admin</option>
                        <option value="user">Usuario</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" type="submit">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<script src="public/js/api.js"></script>
<script src="public/js/usuarios.js"></script>
<script>
    const usuario = localStorage.getItem("usuario");
    if (!usuario) {
        window.location.href = "login.php";
    }
</script>

<?php include "partials/footer.php"; ?>
