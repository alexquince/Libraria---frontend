<?php include "partials/header.php"; ?>

<div class="container mt-4">
    <h3>Almacén</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Fecha Guardado</th>
                <th>Estado</th>
                <th>Usuario</th>
                <th>Autor</th>
                <th>Libro</th>
                              
                
                
            </tr>
        </thead>
        <tbody id="tablaAlmacen"></tbody>
    </table>
</div>

<script src="public/js/api.js"></script>
<script src="public/js/almacen.js"></script>
<?php include "partials/footer.php"; ?>
