document.getElementById("formLogin").addEventListener("submit", async e => {
    e.preventDefault();

    try {
        const data = await apiRequest("/login", "POST", {
            correo: correo.value,
            clave: clave.value
        });

        // Guardar sesión en el navegador
        localStorage.setItem("usuario", JSON.stringify(data));

        alert("Login correcto");
        window.location.href = "index.php";

    } catch (err) {
        alert(err.message || "Credenciales incorrectas");
    }
});
