# CRUD de Productos con Fetch, PHP y MySQL

## Autores

* Irvin González 
* Elisa Oses

## Descripción del proyecto

Este proyecto consiste en una aplicación web dinámica tipo CRUD para gestionar productos. Fue desarrollado utilizando HTML, JavaScript con Fetch API, PHP orientado a objetos y MySQL.

El sistema permite registrar productos, listar los productos guardados, buscar un producto para editarlo y modificar sus datos. La comunicación entre el frontend y el backend se realiza de forma asíncrona mediante `fetch()` y `FormData`, recibiendo respuestas en formato JSON.

## Funcionalidades principales

* Registrar productos.
* Listar productos guardados en la base de datos.
* Buscar productos para cargarlos en el formulario.
* Editar productos existentes.
* Validar campos obligatorios.
* Mostrar alertas de éxito y error con SweetAlert2.
* Usar respuestas JSON desde PHP.
* Conexión segura a MySQL mediante PDO.
* Organización del código usando Programación Orientada a Objetos.

## Tecnologías utilizadas

* HTML5
* Bootstrap 5
* JavaScript
* Fetch API
* FormData
* SweetAlert2
* PHP
* Programación Orientada a Objetos
* MySQL
* PDO
* WAMP Server
* phpMyAdmin

## Estructura del proyecto

```text
crud_fetch_productos/
│
├── index.html
├── registrar.php
├── script.js
│
└── Modelo/
    ├── conexion.php
    └── Productos.php
```

## Descripción de archivos

### index.html

Contiene la interfaz principal del sistema. Incluye el formulario para registrar o actualizar productos y una tabla para mostrar el listado de productos.

Campos del formulario:

* Código
* Producto
* Precio
* Cantidad

También se incluyen los botones de Registrar, Actualizar, Limpiar y Editar.

### script.js

Contiene la lógica del lado del cliente. Se encarga de capturar el formulario, evitar el envío tradicional del navegador y enviar los datos mediante `fetch()` hacia el archivo `registrar.php`.

También contiene la función para listar productos, buscar productos, limpiar el formulario y manejar las respuestas JSON recibidas desde PHP.

### registrar.php

Funciona como controlador principal del backend. Recibe las peticiones enviadas desde JavaScript mediante `POST`, identifica la acción solicitada y ejecuta el proceso correspondiente.

Acciones manejadas:

* Guardar
* Modificar
* Buscar
* Listar

Este archivo devuelve respuestas en formato JSON con la siguiente estructura:

```json
{
  "success": true,
  "message": "Producto guardado correctamente.",
  "accion": "Guardar",
  "errors": []
}
```

### Modelo/conexion.php

Contiene la clase `DB`, encargada de realizar la conexión con la base de datos MySQL usando PDO.

### Modelo/Productos.php

Contiene la clase `Producto`, donde se centralizan los métodos principales del CRUD:

* `validar()`
* `guardar()`
* `editar()`
* `buscar()`
* `listar()`

## Base de datos

Nombre de la base de datos:

```sql
productosdb
```

Tabla utilizada:

```sql
productos
```

Script SQL utilizado:

```sql
CREATE DATABASE productosdb;

USE productosdb;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL
);
```

## Instalación y ejecución

1. Iniciar WAMP Server.
2. Verificar que el ícono de WAMP esté en color verde.
3. Entrar a phpMyAdmin desde el navegador:

```text
http://localhost/phpmyadmin
```

4. Crear la base de datos `productosdb`.
5. Ejecutar el script SQL para crear la tabla `productos`.
6. Copiar la carpeta del proyecto dentro de:

```text
C:\wamp64\www\
```

7. Abrir el proyecto en el navegador:

```text
http://localhost/crud_fetch_productos/
```

## Pruebas realizadas

Se realizaron las siguientes pruebas para verificar el funcionamiento del sistema:

### Registro de producto

Se registraron productos desde el formulario principal y se verificó que aparecieran en la tabla HTML y en phpMyAdmin.

Ejemplo:

```text
Código: P001
Producto: Mouse
Precio: 10.50
Cantidad: 5
```

### Listado de productos

Al cargar la página, el sistema ejecuta la acción `Listar` mediante Fetch y muestra los productos guardados en la tabla.

### Edición de producto

Se presionó el botón Editar de un producto existente. El sistema buscó el producto por ID, cargó sus datos en el formulario y permitió modificar su información.

### Validaciones

Se probaron validaciones para evitar datos incorrectos, como:

* Código vacío.
* Producto vacío.
* Precio menor o igual a cero.
* Cantidad negativa.

### Respuestas JSON

Se verificó desde las herramientas del navegador que el archivo `registrar.php` respondiera correctamente en formato JSON.

Ejemplo de respuesta al listar:

```json
{
  "success": true,
  "message": "Listado de productos.",
  "accion": "Listar",
  "errors": [],
  "data": []
}
```

## Validaciones implementadas

El sistema valida los datos antes de guardar o modificar un producto.

Reglas principales:

* El código es obligatorio.
* El nombre del producto es obligatorio.
* El precio debe ser mayor que 0.
* La cantidad no puede ser negativa.

Estas validaciones ayudan a mantener la integridad de los datos almacenados en la base de datos.

## Uso de Fetch API

El proyecto utiliza `fetch()` para enviar datos al servidor sin recargar la página. Los datos del formulario se envían mediante `FormData` y el servidor responde con JSON.

Ejemplo del flujo:

1. El usuario llena el formulario.
2. JavaScript captura el evento del formulario.
3. Se crea un objeto `FormData`.
4. Se agrega la acción correspondiente: Guardar, Modificar, Buscar o Listar.
5. Se envía la petición a `registrar.php`.
6. PHP procesa la acción y responde en JSON.
7. JavaScript muestra el resultado con SweetAlert2.

## Uso de SweetAlert2

SweetAlert2 se utiliza para mostrar mensajes amigables al usuario, por ejemplo:

* Producto guardado correctamente.
* Producto actualizado correctamente.
* Producto encontrado.
* Errores de validación.
* Errores de conexión con el servidor.

## Conclusión

Este laboratorio permitió implementar un CRUD funcional utilizando una arquitectura cliente-servidor. Se aplicó Fetch API para realizar peticiones asíncronas, PHP orientado a objetos para organizar la lógica del backend y MySQL para almacenar la información de los productos.

Además, se reforzó el uso de PDO para una conexión segura con la base de datos, el manejo de respuestas JSON y la validación de datos tanto en el formulario como en el servidor.
