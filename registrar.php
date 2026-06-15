<?php

header("Content-Type: application/json");

require_once "Modelo/Productos.php";

$producto = new Producto();

$accion = $_POST["Accion"] ?? "";

$response = [
    "success" => false,
    "message" => "",
    "accion" => $accion,
    "errors" => []
];

try {
    switch ($accion) {
        case "Guardar":
            $errors = $producto->validar($_POST);

            if (!empty($errors)) {
                $response["message"] = "Hay errores en el formulario.";
                $response["errors"] = $errors;
                break;
            }

            $producto->guardar($_POST);

            $response["success"] = true;
            $response["message"] = "Producto guardado correctamente.";
            break;

        case "Modificar":
            if (empty($_POST["id"])) {
                $response["message"] = "No se encontró el ID del producto.";
                $response["errors"][] = "El ID es obligatorio para modificar.";
                break;
            }

            $errors = $producto->validar($_POST);

            if (!empty($errors)) {
                $response["message"] = "Hay errores en el formulario.";
                $response["errors"] = $errors;
                break;
            }

            $producto->editar($_POST);

            $response["success"] = true;
            $response["message"] = "Producto actualizado correctamente.";
            break;

        case "Buscar":
            $id = $_POST["id"] ?? "";

            if (empty($id)) {
                $response["message"] = "Debe indicar el ID del producto.";
                $response["errors"][] = "ID no recibido.";
                break;
            }

            $datos = $producto->buscar($id);

            if ($datos) {
                $response["success"] = true;
                $response["message"] = "Producto encontrado.";
                $response["data"] = $datos;
            } else {
                $response["message"] = "Producto no encontrado.";
            }

            break;

        case "Listar":
            $response["success"] = true;
            $response["message"] = "Listado de productos.";
            $response["data"] = $producto->listar();
            break;

        default:
            $response["message"] = "Acción no válida.";
            $response["errors"][] = "Debe enviar Guardar, Modificar, Buscar o Listar.";
            break;
    }
} catch (Exception $e) {
    $response["success"] = false;
    $response["message"] = "Error en el servidor.";
    $response["errors"][] = $e->getMessage();
}

echo json_encode($response);