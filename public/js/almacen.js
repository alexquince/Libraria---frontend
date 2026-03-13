async function cargarAlmacen() {
    const data = await apiRequest("/almacen");
    const tbody = document.getElementById("tablaAlmacen");
    tbody.innerHTML = "";

    data.forEach(a => {
        tbody.innerHTML += `
            <tr>
                <td>${a.fecha_guardado}</td>
                <td>${a.estado}</td>
                <td>${a.usuario}</td>
                <td>${a.autor}</td>
                <td>${a.libro}</td>
                
                
            </tr>
        `;
    });
}

cargarAlmacen();
