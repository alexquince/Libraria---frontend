<?php include "partials/header.php"; ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Autores</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearAutor">
            Nuevo Autor
        </button>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre del Autor</th>
                <th>Biografía</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody id="tablaAutores">
            
        </tbody>
    </table>
</div>

<!-- MODAL CREAR AUTOR -->
<div class="modal fade" id="modalCrearAutor" tabindex="-1">
    <div class="modal-dialog">
        <form id="formAutor" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo Autor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre del autor</label>
                    <input type="text" id="nombre_autor" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biografía</label>
                    <textarea id="biografia" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR AUTOR -->
<div class="modal fade" id="modalEditarAutor" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Editar Autor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="idAutorEdit">

                <div class="mb-3">
                    <label class="form-label">Nombre del autor</label>
                    <input type="text" id="nombreAutorEdit" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biografía</label>
                    <textarea id="biografiaEdit" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-warning" onclick="actualizarAutor()">Actualizar</button>
            </div>

        </div>
    </div>
</div>

<script src="public/js/api.js"></script>
<script src="public/js/autores.js"></script>
<?php include "partials/footer.php"; ?>
