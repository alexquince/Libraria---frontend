// CARGAR AUTORES

async function cargarAutores() {
    try {
        const autores = await apiRequest("/autores");
        const tbody = document.getElementById("tablaAutores");
        tbody.innerHTML = "";

        autores.forEach(a => {
            tbody.innerHTML += `
                <tr>
                    <td>${a.id_autor}</td>
                    <td>${a.nombre_autor}</td>
                    <td>${a.biografia ?? ""}</td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm me-1"
                            onclick="editarAutor(${a.id_autor})">
                            Actualizar
                        </button>
                        <button class="btn btn-danger btn-sm"
                            onclick="eliminarAutor(${a.id_autor})">
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        console.error("Error al cargar autores:", error);
        alert("No se pudieron cargar los autores");
    }
}


// CREAR AUTOR

document.getElementById("formAutor").addEventListener("submit", async e => {
    e.preventDefault();

    try {
        await apiRequest("/autores", "POST", {
            nombre_autor: nombre_autor.value,
            biografia: biografia.value
        });

        e.target.reset();
        cargarAutores();

        bootstrap.Modal
            .getInstance(document.getElementById("modalCrearAutor"))
            .hide();

    } catch (err) {
        alert(err.message || "No se pudo crear el autor.");
    }
});


// ELIMINAR AUTOR

async function eliminarAutor(id) {
    if (!confirm("¿Eliminar autor?")) return;

    try {
        await apiRequest(`/autores/${id}`, "DELETE");
        cargarAutores();
    } catch (err) {
        alert(err.message || "No se pudo eliminar el autor.");
    }
}


// EDITAR AUTOR (ABRE MODAL)

async function editarAutor(id) {
    try {
        const autor = await apiRequest(`/autores/${id}`);

        idAutorEdit.value = autor.id_autor;
        nombreAutorEdit.value = autor.nombre_autor;
        biografiaEdit.value = autor.biografia ?? "";

        new bootstrap.Modal(
            document.getElementById("modalEditarAutor")
        ).show();

    } catch (err) {
        alert("No se pudo cargar el autor");
    }
}


// ACTUALIZAR AUTOR

async function actualizarAutor() {
    const id = idAutorEdit.value;

    if (!confirm("¿Actualizar autor?")) return;

    try {
        await apiRequest(`/autores/${id}`, "PUT", {
            nombre_autor: nombreAutorEdit.value,
            biografia: biografiaEdit.value
        });

        cargarAutores();

        bootstrap.Modal
            .getInstance(document.getElementById("modalEditarAutor"))
            .hide();

    } catch (err) {
        alert(err.message || "No se pudo actualizar el autor.");
    }
}


// CARGAR AL INICIO

document.addEventListener("DOMContentLoaded", cargarAutores);
