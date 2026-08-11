# 📋 ToDo List API

API REST para gestión de tareas, categorías y etiquetas, construida con **Laravel** y **Eloquent ORM**, sobre base de datos **MySQL**.

---

## 🚀 Stack Tecnológico

| Tecnología        | Uso                         |
| ----------------- | --------------------------- |
| **Laravel 11**    | Framework backend           |
| **Eloquent ORM**  | Mapeo objeto-relacional     |
| **MySQL (XAMPP)** | Base de datos               |
| **Form Requests** | Validación de datos         |
| **API Resources** | Formateo de respuestas JSON |

---

## 🗂️ Modelo de Datos

```
categories                tasks                      tags
─────────────             ─────────────              ─────────────
id                         id                          id
name                       title                       name
created_at        1    N   description                created_at
updated_at    ◄─────────── status                      updated_at
                            category_id
                            created_at
                            updated_at
                                │
                                │ N
                                │
                            task_tag
                            ─────────────
                            id
                            task_id
                            tag_id           N    ◄──────┐
                            created_at                    │
                            updated_at                    │
                                                      tags (N)
```

- Una **categoría** tiene muchas **tareas** (1:N)
- Una **tarea** pertenece a una **categoría** (N:1)
- Una **tarea** puede tener muchas **etiquetas**, y una etiqueta puede estar en muchas tareas (N:M, vía tabla pivote `task_tag`)

---

## ⚙️ Instalación

### 1. Clonar y preparar el entorno

```bash
composer create-project laravel/laravel todolist-api
cd todolist-api
```

### 2. Crear la base de datos

Crea una base de datos llamada `todolist_db` desde phpMyAdmin (XAMPP).

### 3. Configurar variables de entorno

En el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todolist_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Ejecutar migraciones

```bash
php artisan migrate
```

Esto crea las tablas `categories`, `tags`, `tasks` y `task_tag`.

### 5. Levantar el servidor

```bash
php artisan serve
```

La API queda disponible en `http://localhost:8000/api`.

> Si prefieres usar Apache de XAMPP directamente, la base URL sería tu virtual host, por ejemplo `http://localhost/todolist-api/public/api`.

---

## 📡 Endpoints

### Categories

| Método   | Endpoint               | Descripción                  |
| -------- | ---------------------- | ---------------------------- |
| `GET`    | `/api/categories`      | Listar categorías (paginado) |
| `POST`   | `/api/categories`      | Crear categoría              |
| `GET`    | `/api/categories/{id}` | Ver una categoría            |
| `PUT`    | `/api/categories/{id}` | Actualizar categoría         |
| `DELETE` | `/api/categories/{id}` | Eliminar categoría           |

### Tags

| Método   | Endpoint         | Descripción                 |
| -------- | ---------------- | --------------------------- |
| `GET`    | `/api/tags`      | Listar etiquetas (paginado) |
| `POST`   | `/api/tags`      | Crear etiqueta              |
| `GET`    | `/api/tags/{id}` | Ver una etiqueta            |
| `PUT`    | `/api/tags/{id}` | Actualizar etiqueta         |
| `DELETE` | `/api/tags/{id}` | Eliminar etiqueta           |

### Tasks

| Método   | Endpoint          | Descripción                                             |
| -------- | ----------------- | ------------------------------------------------------- |
| `GET`    | `/api/tasks`      | Listar tareas (paginado, incluye categoría y etiquetas) |
| `POST`   | `/api/tasks`      | Crear tarea                                             |
| `GET`    | `/api/tasks/{id}` | Ver una tarea                                           |
| `PUT`    | `/api/tasks/{id}` | Actualizar tarea                                        |
| `DELETE` | `/api/tasks/{id}` | Eliminar tarea                                          |

---

## 📦 Ejemplos de peticiones

**Crear categoría** — `POST /api/categories`

```json
{
    "name": "Trabajo"
}
```

**Crear etiqueta** — `POST /api/tags`

```json
{
    "name": "Urgente"
}
```

**Crear tarea** — `POST /api/tasks`

```json
{
    "title": "Comprar insumos",
    "description": "Lista de materiales para el taller",
    "status": false,
    "category_id": 1,
    "tags": [1, 2]
}
```

**Actualizar tarea** — `PUT /api/tasks/{id}` (todos los campos opcionales)

```json
{
    "status": true,
    "tags": [2, 3]
}
```

**Respuesta de ejemplo** — `GET /api/tasks/1`

```json
{
    "data": {
        "id": 1,
        "title": "Comprar insumos",
        "description": "Lista de materiales para el taller",
        "status": false,
        "category": {
            "id": 1,
            "name": "Trabajo"
        },
        "tags": [{ "id": 1, "name": "Urgente" }],
        "created_at": "2026-08-10T12:00:00.000000Z",
        "updated_at": "2026-08-10T12:00:00.000000Z"
    }
}
```

---

## ✅ Validaciones

Todas las peticiones de creación/actualización pasan por **Form Requests** dedicados:

- `title` requerido, texto, máximo 255 caracteres
- `category_id` requerido, debe existir en la tabla `categories`
- `tags` opcional, arreglo de IDs que deben existir en la tabla `tags`
- `name` (categorías y etiquetas) requerido y único

Los errores de validación devuelven `422 Unprocessable Entity` con el detalle por campo.

---

## 🗃️ Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── CategoryController.php
│   │   ├── TagController.php
│   │   └── TaskController.php
│   ├── Requests/
│   │   ├── StoreCategoryRequest.php
│   │   ├── UpdateCategoryRequest.php
│   │   ├── StoreTagRequest.php
│   │   ├── UpdateTagRequest.php
│   │   ├── StoreTaskRequest.php
│   │   └── UpdateTaskRequest.php
│   └── Resources/
│       ├── CategoryResource.php
│       ├── TagResource.php
│       └── TaskResource.php
├── Models/
│   ├── Category.php
│   ├── Tag.php
│   └── Task.php
database/
└── migrations/
    ├── xxxx_create_categories_table.php
    ├── xxxx_create_tags_table.php
    ├── xxxx_create_tasks_table.php
    └── xxxx_create_task_tag_table.php
routes/
└── api.php
```

---
