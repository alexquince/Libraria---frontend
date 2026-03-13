document.getElementById("formRegistro").addEventListener("submit", async e => {
    e.preventDefault();

    try {
        await apiRequest("/usuarios", "POST", {
            nombre: nombre.value,
            correo: correo.value,
            clave: clave.value,
            tipo_usuario: "usuario"
        });

        alert("Usuario registrado correctamente");
        window.location.href = "login.php";

    } catch (err) {
        alert(err.message || "Error al registrar");
    }
});
