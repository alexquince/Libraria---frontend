async function cargarLibros() {
    const libros = await apiRequest("/libros");

    const tbody = document.getElementById("tablaLibros");
    tbody.innerHTML = "";

    libros.forEach(libro => {
        tbody.innerHTML += `
            <tr>
                <td>${libro.id_libro}</td>
                <td>${libro.titulo}</td>
                <td>${libro.editorial}</td>
                <td>${libro.fecha_ingreso}</td>
                <td>${libro.genero}</td>
                <td>${libro.autor}</td>
                <td>${libro.formato}</td>
                
                
                <td>
                
                    <button class="btn btn-warning btn-sm" onclick="abrirEditar(${libro.id_libro})">Editar</button>
                    <button class="btn btn-danger btn-sm" onclick="eliminarLibro(${libro.id_libro})">Eliminar</button>
                </td>
            </tr>
        `;
    });
}

async function cargarAutores() {
    const autores = await apiRequest("/autores");

    const selects = [document.getElementById("id_autor"), document.getElementById("edit_id_autor")];

    selects.forEach(select => {
        select.innerHTML = `<option value="">Seleccione un autor...</option>`;
        autores.forEach(a => {
            select.innerHTML += `<option value="${a.id_autor}">${a.nombre_autor}</option>`;
        });
    });
}

document.getElementById("formCrear").addEventListener("submit", async e => {
    e.preventDefault();

    const data = {
        id_autor: id_autor.value,
        titulo: titulo.value,
        editorial: editorial.value,
        genero: Genero.value,
        formato: Formato.value,
        autor: Autor.value,
        acciones: Acciones.value,
        
    };

    try {
        await apiRequest("/libros", "POST", data);
        e.target.reset();
        cargarLibros();
        bootstrap.Modal.getInstance(document.getElementById("modalCrear")).hide();
    } catch (err) {
        alert(err.message || "No se pudo crear el libro.");
    }
});

async function abrirEditar(id) {
    const libro = await apiRequest(`/libros/${id}`);

    edit_id.value = libro.id_libro;
    edit_titulo.value = libro.Titulo;
    edit_editorial.value = libro.editorial;
    edit_genero.value = libro.genero;
    edit_formato.value = libro.formato;
    edit_id_autor.value = libro.id_autor;

    const modal = new bootstrap.Modal(document.getElementById("modalEditar"));
    modal.show();
}

document.getElementById("formEditar").addEventListener("submit", async e => {
    e.preventDefault();

    const id = edit_id.value;

    const data = {
        titulo: edit_titulo.value,
        editorial: edit_editorial.value,
        genero: edit_genero.value,
        formato: edit_formato.value,
        id_autor: edit_id_autor.value
    };

    try {
        await apiRequest(`/libros/${id}`, "PUT", data);
        cargarLibros();
        bootstrap.Modal.getInstance(document.getElementById("modalEditar")).hide();
    } catch (err) {
        alert(err.message || "No se pudo actualizar el libro.");
    }
});

async function eliminarLibro(id) {
    if (confirm("¿Estás seguro de eliminar este libro?")) {
        await apiRequest(`/libros/${id}`, "DELETE");
        cargarLibros();
    }
}

cargarAutores();
cargarLibros();
