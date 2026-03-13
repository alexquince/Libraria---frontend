const API_URL = "http://libraria-api.test/api/";

async function apiRequest(endpoint, method = "GET", data = null) {
    const options = {
        method,
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        }
    };

    if (data) {
        options.body = JSON.stringify(data);
    }

    let response;

    try {
        response = await fetch(API_URL + endpoint.replace(/^\/+/, ""), options);
    } catch (error) {
        console.error("Error de red:", error);
        throw new Error("No se pudo conectar con la API");
    }

    if (!response.ok) {
        let errorMsg = "Error desconocido";

        try {
            const err = await response.json();
            errorMsg = err.message || errorMsg;
        } catch {
            errorMsg = await response.text();
        }

        throw new Error(errorMsg);
    }

    if (response.status === 204) return null;

    return await response.json();
}
