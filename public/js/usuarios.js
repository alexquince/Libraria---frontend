async function cargarUsuario() {
    const usuarios = await apiRequest("/usuarios");
    const tbody = document.getElementById("tablaUsuarios");
    tbody.innerHTML = "";

    usuarios.forEach(u => {
        tbody.innerHTML += `
            <tr>
                <td>${u.id_usuario}</td>
                <td>${u.nombre}</td>
                <td>${u.correo}</td>
                <td>${u.clave}</td>
                <td>${u.tipo_usuario}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editar(${u.id})">
                        Actualizar
                    </button>

                    <button class="btn btn-danger btn-sm" onclick="eliminar(${u.id})">
                        Eliminar
                    </button>
                </td>
            </tr>
        `;
    });
}

document.getElementById("formCrear").addEventListener("submit", async e => {
    e.preventDefault();

    try {
        await apiRequest("/usuarios", "POST", {
            id_usuario: id_usuario,
            nombre: nombre.value,
            correo: correo.value,
            clave: clave.value,
            tipo_usuario: tipo_usuario.value,
        });

        e.target.reset();
        cargarUsuario();
        bootstrap.Modal.getInstance(document.getElementById("modalCrear")).hide();
    } catch (err) {
        alert(err.message || "No se pudo crear el usuario.");
    }
});

async function eliminar(id) {
    if (confirm("¿Eliminar usuario?")) {
        await apiRequest(`/usuario/${id}`, "DELETE");
        cargarUsuario();
    }
}

cargarUsuario();
