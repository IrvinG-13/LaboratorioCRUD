console.log("script.js cargado correctamente");

document.addEventListener("DOMContentLoaded", function () {
    ejecutarAccion("Listar");
});

function manejarSubmit(event) {
    event.preventDefault();

    const id = document.getElementById("id").value.trim();
    const accion = id === "" ? "Guardar" : "Modificar";

    ejecutarAccion(accion);

    return false;
}

function ejecutarAccion(accion, id = null) {
    switch (accion) {
        case "Guardar":
        case "Modificar":
            enviarFormulario(accion);
            break;

        case "Buscar":
            buscarProducto(id);
            break;

        case "Listar":
            listarProductos();
            break;

        default:
            Swal.fire("Error", "Acción no válida.", "error");
            break;
    }
}

function enviarFormulario(accion) {
    const form = document.getElementById("formProducto");
    const datos = new FormData(form);

    datos.append("Accion", accion);

    fetch("./registrar.php", {
        method: "POST",
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        console.log("Respuesta de registrar.php:", data);

        if (data.success) {
            Swal.fire("Correcto", data.message, "success");
            limpiarFormulario();
            ejecutarAccion("Listar");
        } else {
            Swal.fire("Error", data.errors.join("<br>") || data.message, "error");
        }
    })
    .catch(error => {
        console.error("Error en fetch:", error);
        Swal.fire("Error", "No se pudo conectar con registrar.php", "error");
    });
}

function listarProductos() {
    const datos = new FormData();
    datos.append("Accion", "Listar");

    fetch("./registrar.php", {
        method: "POST",
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        console.log("Listado:", data);

        const tabla = document.getElementById("tablaProductos");
        tabla.innerHTML = "";

        if (data.success && Array.isArray(data.data)) {
            data.data.forEach(p => {
                tabla.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.codigo}</td>
                        <td>${p.producto}</td>
                        <td>${p.precio}</td>
                        <td>${p.cantidad}</td>
                        <td>
                            <button type="button" class="btn btn-warning btn-sm" onclick="ejecutarAccion('Buscar', ${p.id})">
                                Editar
                            </button>
                        </td>
                    </tr>
                `;
            });
        }
    })
    .catch(error => {
        console.error("Error al listar:", error);
        Swal.fire("Error", "No se pudo listar los productos.", "error");
    });
}

function buscarProducto(id) {
    const datos = new FormData();
    datos.append("Accion", "Buscar");
    datos.append("id", id);

    fetch("./registrar.php", {
        method: "POST",
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        console.log("Producto encontrado:", data);

        if (data.success) {
            const p = data.data;

            document.getElementById("id").value = p.id;
            document.getElementById("codigo").value = p.codigo;
            document.getElementById("producto").value = p.producto;
            document.getElementById("precio").value = p.precio;
            document.getElementById("cantidad").value = p.cantidad;

            document.getElementById("btnGuardar").textContent = "Actualizar";

            Swal.fire("Producto encontrado", "Ahora puedes modificarlo.", "info");
        } else {
            Swal.fire("Error", data.message, "error");
        }
    })
    .catch(error => {
        console.error("Error al buscar:", error);
        Swal.fire("Error", "No se pudo buscar el producto.", "error");
    });
}

function limpiarFormulario() {
    document.getElementById("formProducto").reset();
    document.getElementById("id").value = "";
    document.getElementById("btnGuardar").textContent = "Registrar";
}