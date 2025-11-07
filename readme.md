# Mini CRUD AJAX con PHP y JSON

Este proyecto implementa un sistema CRUD (Create, Read, Update, Delete) básico usando PHP como servidor, almacenamiento en archivo JSON y JavaScript con Fetch API para la comunicación asincrónica (AJAX).

## Descripción

La aplicación permite gestionar una lista de usuarios con nombre y correo electrónico. Los datos se almacenan en un archivo `data.json`, que actúa como base de datos.  
El navegador interactúa con el servidor PHP mediante peticiones `fetch()`, sin recargar la página.

## Funcionalidades

- Crear un nuevo usuario (Create)  
- Listar todos los usuarios (Read)  
- Editar un usuario existente (Update)  
- Eliminar un usuario (Delete)  
- Validar correos electrónicos duplicados (ignora mayúsculas/minúsculas)  

## Flujo de funcionamiento

1. El usuario rellena el formulario con nombre y correo.  
2. El navegador envía los datos a `api.php` usando `fetch()` con `action=create`.  
3. El servidor PHP valida y guarda los datos en `data.json`.  
4. La lista de usuarios se actualiza en la página automáticamente.  
5. Al hacer clic en "Eliminar" o "Editar", se envían peticiones `fetch()` con `action=delete` o `action=update`.

## Endpoints disponibles en api.php

- `GET ?action=list` → Devuelve todos los usuarios.  
- `POST ?action=create` → Crea un nuevo usuario.  
- `POST ?action=delete` → Elimina un usuario por índice.  
- `POST ?action=update` → Modifica un usuario existente.  

## Requisitos

- Docker y Docker Compose instalados.  
- PHP 8.x (el contenedor lo incluye). 