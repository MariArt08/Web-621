# Documentación de endpoints — pina-api

API REST para la gestión agrícola de piña, hecha en **Laravel 11 (PHP 8.3)** con **PostgreSQL**, **Sanctum** y **Spatie Permission**.
Curso ITI-621 — Universidad Técnica Nacional.

- **Base URL local:** `http://127.0.0.1:8000/api`
- **Autenticación:** token Bearer de Sanctum en el header `Authorization: Bearer {token}`.
- **Headers en peticiones con body:** `Accept: application/json` y `Content-Type: application/json`.
- Todas las rutas, excepto `register` y `login`, usan `auth:sanctum` y `throttle:api`.
- **Usuario de pruebas:** `admin@pinaapi.com` / `admin1234`.

## Convenciones de respuesta

- Los endpoints de **Auth y Usuarios** usan la clave `mensaje`; los de **Fincas, Lotes, Áreas, Etapas y Unidades** usan `message`. Se documenta tal como responde cada uno.
- Los listados paginados devuelven el formato estándar de paginación de Laravel: `current_page`, `data`, `first_page_url`, `from`, `last_page`, `last_page_url`, `links`, `next_page_url`, `path`, `per_page`, `prev_page_url`, `to`, `total`. En los ejemplos se abrevia como `"...": "metadatos de paginación"`.
- Los ejemplos JSON son ilustrativos y coherentes entre sí (misma finca, lotes, sección y unidad en todo el documento).
- Las áreas se manejan en hectáreas.

## Errores comunes (endpoints protegidos)

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 | Falta el token o es inválido | `Unauthenticated.` |
| 403 | El usuario no tiene el permiso o rol requerido | — |
| 404 | El recurso no existe | `No query results for model [App\Models\Finca] 99` |
| 422 | Falla la validación | `{"message": "...", "errors": {"campo": ["..."]}}` |
| 429 | Se excedió el límite de peticiones (throttle) | `Too Many Attempts.` |

> En los errores 422, los campos sin mensaje personalizado en el Form Request usan el mensaje por defecto de Laravel (según el idioma configurado). En las tablas de errores solo se citan los mensajes personalizados reales del código.

## Índice

1. [Auth](#1-auth)
2. [Usuarios](#2-usuarios)
3. [Fincas](#3-fincas)
4. [Lotes](#4-lotes)
5. [Secciones](#5-secciones)
6. [Áreas](#6-áreas)
7. [Etapas productivas](#7-etapas-productivas)
8. [Unidades productivas](#8-unidades-productivas)
9. [Reportes](#9-reportes)
10. [Tabla general de endpoints](#10-tabla-general-de-endpoints)

---

## 1. Auth

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| POST | /auth/register | Registrar usuario (rol `consulta` por defecto) | Público |
| POST | /auth/login | Iniciar sesión (`throttle:auth-login`) | Público |
| GET | /auth/me | Datos del usuario autenticado | Autenticado |
| POST | /auth/logout | Cerrar sesión (revoca el token actual) | Autenticado |
| POST | /auth/refresh | Renovar token | Autenticado |
| POST | /auth/cambiar-password | Cambiar contraseña | Autenticado |

### POST /api/auth/register

**Descripción:** registra un usuario nuevo, le asigna el rol `consulta` y devuelve un token.
**Permiso requerido:** Público

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| name | string | Sí | máx. 255 |
| email | string | Sí | correo válido, máx. 255, único en `users` |
| password | string | Sí | mín. 8 caracteres; requiere `password_confirmation` |
| password_confirmation | string | Sí | igual a `password` |

```json
{
  "name": "María Pérez",
  "email": "maria@pinaapi.com",
  "password": "clave1234",
  "password_confirmation": "clave1234"
}
```

**Respuesta exitosa (201):**

```json
{
  "mensaje": "Usuario registrado correctamente",
  "usuario": { "id": 2, "name": "María Pérez", "email": "maria@pinaapi.com", "roles": ["consulta"] },
  "token": "1|abc123..."
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta el nombre | "El nombre es obligatorio." |
| 422 | Falta el correo | "El correo es obligatorio." |
| 422 | Correo inválido | "El correo no es válido." |
| 422 | Correo ya registrado | "Ese correo ya está registrado." |
| 422 | Falta la contraseña | "La contraseña es obligatoria." |
| 422 | Confirmación distinta | "Las contraseñas no coinciden." |
| 422 | Contraseña de menos de 8 caracteres | "La contraseña debe tener al menos 8 caracteres." |

### POST /api/auth/login

**Descripción:** autentica con correo y contraseña y devuelve el token con roles y permisos.
**Permiso requerido:** Público (limitado por `throttle:auth-login`)

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| email | string | Sí | correo válido |
| password | string | Sí | texto |

```json
{ "email": "admin@pinaapi.com", "password": "admin1234" }
```

**Respuesta exitosa (200):**

```json
{
  "mensaje": "Login correcto",
  "usuario": {
    "id": 1,
    "name": "Admin",
    "email": "admin@pinaapi.com",
    "roles": ["admin"],
    "permisos": ["fincas.gestionar", "lotes.gestionar", "secciones.gestionar", "areas.gestionar", "etapas.gestionar", "unidades.gestionar", "reportes.ver"]
  },
  "token": "1|abc123..."
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 | Credenciales incorrectas | "Credenciales incorrectas" |
| 422 | Falta el correo | "El correo es obligatorio." |
| 422 | Correo inválido | "El correo no es válido." |
| 422 | Falta la contraseña | "La contraseña es obligatoria." |
| 429 | Demasiados intentos de login | "Too Many Attempts." |

### GET /api/auth/me

**Descripción:** devuelve los datos, roles y permisos del usuario autenticado.
**Permiso requerido:** Autenticado

**Respuesta exitosa (200):**

```json
{
  "id": 1,
  "name": "Admin",
  "email": "admin@pinaapi.com",
  "roles": ["admin"],
  "permisos": ["fincas.gestionar", "lotes.gestionar"]
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 | Sin token o inválido | "Unauthenticated." |

### POST /api/auth/logout

**Descripción:** elimina el token actual.
**Permiso requerido:** Autenticado

**Respuesta exitosa (200):**

```json
{ "mensaje": "Sesión cerrada correctamente" }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 | Sin token o inválido | "Unauthenticated." |

### POST /api/auth/refresh

**Descripción:** elimina el token actual y emite uno nuevo.
**Permiso requerido:** Autenticado

**Respuesta exitosa (200):**

```json
{ "mensaje": "Token renovado correctamente", "token": "2|def456..." }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 | Sin token o inválido | "Unauthenticated." |

### POST /api/auth/cambiar-password

**Descripción:** cambia la contraseña del usuario autenticado.
**Permiso requerido:** Autenticado

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| password_actual | string | Sí | debe coincidir con la contraseña actual |
| password_nuevo | string | Sí | mín. 8; requiere `password_nuevo_confirmation` |
| password_nuevo_confirmation | string | Sí | igual a `password_nuevo` |

```json
{
  "password_actual": "admin1234",
  "password_nuevo": "nuevaClave123",
  "password_nuevo_confirmation": "nuevaClave123"
}
```

**Respuesta exitosa (200):**

```json
{ "mensaje": "Contraseña actualizada correctamente" }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta la contraseña actual | "La contraseña actual es obligatoria." |
| 422 | Falta la nueva contraseña | "La nueva contraseña es obligatoria." |
| 422 | Nueva contraseña corta | "La nueva contraseña debe tener al menos 8 caracteres." |
| 422 | Confirmación distinta | "La confirmación no coincide." |
| 422 | Contraseña actual incorrecta | "La contraseña actual es incorrecta" (clave `mensaje`) |

---

## 2. Usuarios

Todas las rutas requieren el rol `admin`.

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /usuarios | Listar usuarios (paginado, 15 por página) | Rol `admin` |
| GET | /usuarios/{usuario} | Ver usuario con roles y permisos | Rol `admin` |
| POST | /usuarios | Crear usuario | Rol `admin` |
| PUT | /usuarios/{usuario} | Actualizar nombre y correo | Rol `admin` |
| PATCH | /usuarios/{usuario}/rol | Cambiar rol | Rol `admin` |
| DELETE | /usuarios/{usuario} | Eliminar usuario | Rol `admin` |

Roles válidos: `admin`, `supervisor`, `tecnico`, `consulta`.

### GET /api/usuarios

**Descripción:** lista usuarios con sus roles, paginados de 15 en 15.
**Permiso requerido:** Rol `admin`

**Parámetros de query (opcionales):**

| Parámetro | Descripción |
|---|---|
| rol | Filtra por rol (ej. `?rol=tecnico`) |
| buscar | Busca por nombre o correo (insensible a mayúsculas) |

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "Admin",
      "email": "admin@pinaapi.com",
      "roles": [{ "id": 1, "name": "admin" }]
    }
  ],
  "...": "metadatos de paginación"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 / 403 | Sin token / sin rol admin | — |

### GET /api/usuarios/{usuario}

**Descripción:** devuelve un usuario con sus roles y permisos directos.
**Permiso requerido:** Rol `admin`

**Parámetros de URL:** `usuario` — id del usuario (ej. `1`).

**Respuesta exitosa (200):**

```json
{
  "id": 1,
  "name": "Admin",
  "email": "admin@pinaapi.com",
  "roles": [{ "id": 1, "name": "admin" }],
  "permissions": []
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | El usuario no existe | "No query results for model [App\Models\User] 99" |

### POST /api/usuarios

**Descripción:** crea un usuario y le asigna un rol.
**Permiso requerido:** Rol `admin`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| name | string | Sí | máx. 255 |
| email | string | Sí | correo válido, máx. 255, único en `users` |
| password | string | Sí | mín. 8 caracteres; requiere `password_confirmation` |
| password_confirmation | string | Sí | igual a `password` |
| rol | string | Sí | `admin`, `supervisor`, `tecnico` o `consulta` |

```json
{
  "name": "Luis Mora",
  "email": "luis@pinaapi.com",
  "password": "clave1234",
  "password_confirmation": "clave1234",
  "rol": "tecnico"
}
```

**Respuesta exitosa (201):**

```json
{
  "mensaje": "Usuario creado correctamente",
  "usuario": {
    "id": 3,
    "name": "Luis Mora",
    "email": "luis@pinaapi.com",
    "roles": [{ "id": 3, "name": "tecnico" }]
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 403 | El usuario autenticado no es admin | (`authorize` del request) |
| 422 | Validación fallida (nombre, correo, contraseña o rol) | mensajes por defecto de Laravel; este request no define mensajes personalizados |

### PUT /api/usuarios/{usuario}

**Descripción:** actualiza nombre y/o correo de un usuario (solo se usan `name` y `email`).
**Permiso requerido:** Rol `admin`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| name | string | No | si se envía, no vacío; máx. 255 |
| email | string | No | si se envía, correo válido, máx. 255, único (ignora al propio usuario) |

```json
{ "name": "Luis A. Mora", "email": "luis@pinaapi.com" }
```

**Respuesta exitosa (200):**

```json
{
  "mensaje": "Usuario actualizado correctamente",
  "usuario": { "id": 3, "name": "Luis A. Mora", "email": "luis@pinaapi.com", "roles": [{ "id": 3, "name": "tecnico" }] }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | El usuario no existe | "No query results for model [App\Models\User] 99" |
| 403 | El usuario autenticado no es admin | (`authorize` del request) |
| 422 | Validación fallida (nombre o correo, correo repetido) | mensajes por defecto de Laravel; este request no define mensajes personalizados |

### PATCH /api/usuarios/{usuario}/rol

**Descripción:** reemplaza el rol del usuario por el indicado.
**Permiso requerido:** Rol `admin`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| rol | string | Sí | `admin`, `supervisor`, `tecnico` o `consulta` |

```json
{ "rol": "supervisor" }
```

**Respuesta exitosa (200):**

```json
{
  "mensaje": "Rol actualizado correctamente",
  "usuario": { "id": 3, "name": "Luis A. Mora", "email": "luis@pinaapi.com", "roles": [{ "id": 2, "name": "supervisor" }] }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 403 | El usuario autenticado no es admin | "No autorizado" |
| 404 | El usuario no existe | "No query results for model [App\Models\User] 99" |
| 422 | Rol vacío o fuera de la lista | mensaje por defecto de Laravel para `rol` |

### DELETE /api/usuarios/{usuario}

**Descripción:** elimina un usuario. No permite eliminarse a sí mismo.
**Permiso requerido:** Rol `admin`

**Respuesta exitosa (200):**

```json
{ "mensaje": "Usuario eliminado correctamente" }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 403 | El usuario autenticado no es admin | "No autorizado" |
| 404 | El usuario no existe | "No query results for model [App\Models\User] 99" |
| 422 | Intenta eliminarse a sí mismo | "No puede eliminarse a sí mismo" |

---

## 3. Fincas

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /fincas | Listar fincas (paginado, con filtros) | `fincas.gestionar` |
| POST | /fincas | Registrar finca | `fincas.gestionar` |
| GET | /fincas/{id} | Ver detalle (incluye `lotes_count`) | `fincas.gestionar` |
| PUT | /fincas/{id} | Actualizar finca | `fincas.gestionar` |
| DELETE | /fincas/{id} | Borrado lógico | `fincas.gestionar` |

### GET /api/fincas

**Descripción:** lista fincas ordenadas por nombre, con paginación.
**Permiso requerido:** `fincas.gestionar`

**Parámetros de query (opcionales):**

| Parámetro | Descripción |
|---|---|
| estado | `true` / `false` — filtra por estado |
| search | Busca por nombre o código (insensible a mayúsculas) |
| per_page | Elementos por página (por defecto 15, mínimo 1, máximo 100) |

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "nombre": "Finca La Esperanza",
      "codigo": "F-001",
      "ubicacion": "Quesada, San Carlos",
      "area_total": "50.00",
      "estado": true,
      "fecha_registro": "2026-12-01"
    }
  ],
  "...": "metadatos de paginación"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 / 403 | Sin token / sin permiso | — |

### POST /api/fincas

**Descripción:** registra una finca.
**Permiso requerido:** `fincas.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| nombre | string | Sí | máx. 150 |
| codigo | string | Sí | máx. 50, único |
| ubicacion | string | No | máx. 255 |
| area_total | numérico | Sí | mayor que 0 |
| estado | boolean | No | |
| fecha_registro | date | Sí | fecha válida |

```json
{
  "nombre": "Finca La Esperanza",
  "codigo": "F-001",
  "ubicacion": "Quesada, San Carlos",
  "area_total": 50,
  "fecha_registro": "2026-12-01"
}
```

**Respuesta exitosa (201):**

```json
{
  "message": "Finca registrada correctamente.",
  "data": {
    "id": 1,
    "nombre": "Finca La Esperanza",
    "codigo": "F-001",
    "ubicacion": "Quesada, San Carlos",
    "area_total": 50,
    "fecha_registro": "2026-12-01"
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Código repetido | "Ya existe una finca con ese código." |
| 422 | Área ≤ 0 | "El área total debe ser mayor que 0." |
| 422 | Área no numérica | "El área total debe ser un número." |

### GET /api/fincas/{id}

**Descripción:** devuelve una finca con el conteo de sus lotes.
**Permiso requerido:** `fincas.gestionar`

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": 1,
    "nombre": "Finca La Esperanza",
    "codigo": "F-001",
    "ubicacion": "Quesada, San Carlos",
    "area_total": "50.00",
    "estado": true,
    "fecha_registro": "2026-12-01",
    "lotes_count": 2
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La finca no existe | "No query results for model [App\Models\Finca] 99" |

### PUT /api/fincas/{id}

**Descripción:** actualiza una finca. Todos los campos son opcionales (`sometimes`), pero si se envían deben ser válidos.
**Permiso requerido:** `fincas.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| nombre | string | No | máx. 150 |
| codigo | string | No | máx. 50, único (ignora la propia finca) |
| ubicacion | string | No | máx. 255, puede ser null |
| area_total | numérico | No | mayor que 0; no menor que la suma de sus lotes |
| estado | boolean | No | |
| fecha_registro | date | No | fecha válida |

```json
{ "ubicacion": "Quesada, Alajuela", "area_total": 55 }
```

**Respuesta exitosa (200):**

```json
{
  "message": "Finca actualizada correctamente.",
  "data": {
    "id": 1,
    "nombre": "Finca La Esperanza",
    "codigo": "F-001",
    "ubicacion": "Quesada, Alajuela",
    "area_total": "55.00",
    "estado": true,
    "fecha_registro": "2026-12-01"
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Código repetido | "Ya existe una finca con ese código." |
| 422 | Área ≤ 0 | "El área total debe ser mayor que 0." |
| 422 | Área menor que la suma de sus lotes | "El área total no puede ser menor que la suma de sus lotes (25 ha)." |
| 404 | La finca no existe | "No query results for model [App\Models\Finca] 99" |

### DELETE /api/fincas/{id}

**Descripción:** borrado lógico de la finca.
**Permiso requerido:** `fincas.gestionar`

**Respuesta exitosa (200):**

```json
{ "message": "Finca eliminada correctamente." }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La finca no existe | "No query results for model [App\Models\Finca] 99" |

---

## 4. Lotes

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /fincas/{id}/lotes | Lotes de una finca (paginado) | `lotes.gestionar` |
| POST | /fincas/{id}/lotes | Crear lote en una finca | `lotes.gestionar` |
| GET | /lotes | Listar lotes (paginado, con filtros) | `lotes.gestionar` |
| GET | /lotes/{id} | Ver detalle | `lotes.gestionar` |
| PUT | /lotes/{id} | Actualizar lote | `lotes.gestionar` |
| DELETE | /lotes/{id} | Borrado lógico | `lotes.gestionar` |
| GET | /lotes/{id}/secciones | Secciones del lote | `lotes.gestionar` |

### GET /api/fincas/{id}/lotes

**Descripción:** lista los lotes de una finca ordenados por código, con paginación.
**Permiso requerido:** `lotes.gestionar`

**Parámetros:** `id` — id de la finca (ej. `1`); query opcional `per_page` (15 por defecto, máx. 100).

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    { "id": 1, "finca_id": 1, "codigo": "L-001", "nombre": "Lote Norte", "area_total": "10.00", "estado": true },
    { "id": 2, "finca_id": 1, "codigo": "L-002", "nombre": "Lote Sur", "area_total": "15.00", "estado": true }
  ],
  "...": "metadatos de paginación"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La finca no existe | "No query results for model [App\Models\Finca] 99" |

### POST /api/fincas/{id}/lotes

**Descripción:** crea un lote dentro de la finca indicada.
**Permiso requerido:** `lotes.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| codigo | string | Sí | máx. 50, único dentro de la finca |
| nombre | string | Sí | máx. 150 |
| area_total | numérico | Sí | mayor que 0; la suma de lotes no puede superar el área de la finca |
| estado | boolean | No | |

```json
{ "codigo": "L-002", "nombre": "Lote Sur", "area_total": 15 }
```

**Respuesta exitosa (201):**

```json
{
  "message": "Lote creado correctamente.",
  "data": { "codigo": "L-002", "nombre": "Lote Sur", "area_total": 15, "finca_id": 1, "id": 2 }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Código repetido en la finca | "Ya existe un lote con ese código en esta finca." |
| 422 | Área ≤ 0 | "El área total debe ser mayor que 0." |
| 422 | Suma de lotes supera la finca | "La suma de áreas de los lotes supera el área total de la finca. Disponible: 40 ha." |
| 404 | La finca no existe | "No query results for model [App\Models\Finca] 99" |

### GET /api/lotes

**Descripción:** lista lotes ordenados por código, con la finca asociada (`id`, `nombre`, `codigo`).
**Permiso requerido:** `lotes.gestionar`

**Parámetros de query (opcionales):** `finca_id`, `estado` (`true`/`false`), `per_page` (15 por defecto, máx. 100).

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "finca_id": 1,
      "codigo": "L-001",
      "nombre": "Lote Norte",
      "area_total": "10.00",
      "estado": true,
      "finca": { "id": 1, "nombre": "Finca La Esperanza", "codigo": "F-001" }
    }
  ],
  "...": "metadatos de paginación"
}
```

### GET /api/lotes/{id}

**Descripción:** devuelve un lote con su finca.
**Permiso requerido:** `lotes.gestionar`

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": 2,
    "finca_id": 1,
    "codigo": "L-002",
    "nombre": "Lote Sur",
    "area_total": "15.00",
    "estado": true,
    "finca": { "id": 1, "nombre": "Finca La Esperanza", "codigo": "F-001" }
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | El lote no existe | "No query results for model [App\Models\Lote] 99" |

### PUT /api/lotes/{id}

**Descripción:** actualiza un lote. Campos opcionales; si se envían deben ser válidos.
**Permiso requerido:** `lotes.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| codigo | string | No | máx. 50, único en la finca (ignora el propio lote) |
| nombre | string | No | máx. 150 |
| area_total | numérico | No | mayor que 0; suma de lotes ≤ área de la finca |
| estado | boolean | No | |

```json
{ "nombre": "Lote Sur Ampliado", "area_total": 18 }
```

**Respuesta exitosa (200):**

```json
{
  "message": "Lote actualizado correctamente.",
  "data": { "id": 2, "finca_id": 1, "codigo": "L-002", "nombre": "Lote Sur Ampliado", "area_total": "18.00", "estado": true }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Código repetido en la finca | "Ya existe un lote con ese código en esta finca." |
| 422 | Área ≤ 0 | "El área total debe ser mayor que 0." |
| 422 | Suma de lotes supera la finca | "La suma de áreas de los lotes supera el área total de la finca. Máximo para este lote: 40 ha." |
| 404 | El lote no existe | "No query results for model [App\Models\Lote] 99" |

### DELETE /api/lotes/{id}

**Descripción:** borrado lógico del lote.
**Permiso requerido:** `lotes.gestionar`

**Respuesta exitosa (200):**

```json
{ "message": "Lote eliminado correctamente." }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | El lote no existe | "No query results for model [App\Models\Lote] 99" |

### GET /api/lotes/{id}/secciones

**Descripción:** devuelve las secciones (no eliminadas) del lote, ordenadas por código. Si la tabla `secciones` no existe, devuelve lista vacía.
**Permiso requerido:** `lotes.gestionar`

**Respuesta exitosa (200):**

```json
{
  "data": [
    {
      "id": 1,
      "lote_id": 2,
      "codigo": "S-001",
      "nombre": "Sección 1",
      "area_total": "5.00",
      "estado_utilizacion": null,
      "fecha_registro": "2026-12-01"
    }
  ]
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | El lote no existe | "No query results for model [App\Models\Lote] 99" |

---

## 5. Secciones

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /secciones | Listar secciones (paginado, filtro por condición) | `secciones.gestionar` |
| POST | /secciones | Registrar sección | `secciones.gestionar` |
| GET | /secciones/{seccion} | Ver detalle | `secciones.gestionar` |
| PUT/PATCH | /secciones/{seccion} | Actualizar sección | `secciones.gestionar` |
| DELETE | /secciones/{seccion} | Borrado lógico | `secciones.gestionar` |

### GET /api/secciones

**Descripción:** lista secciones de 15 en 15 con su lote (y finca) y su distribución de áreas. Con `condicion` devuelve solo las secciones cuya área de esa condición sea mayor que 0.
**Permiso requerido:** `secciones.gestionar`

**Parámetros de query (opcionales):**

| Parámetro | Descripción |
|---|---|
| condicion | `sembrada`, `preparada`, `sin_preparar` o `disponible` |
| page | Número de página |

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "lote_id": 2,
      "codigo": "S-001",
      "nombre": "Sección 1",
      "area_total": "5.00",
      "estado_utilizacion": null,
      "fecha_registro": "2026-12-01",
      "lote": {
        "id": 2,
        "codigo": "L-002",
        "nombre": "Lote Sur",
        "finca": { "id": 1, "nombre": "Finca La Esperanza", "codigo": "F-001" }
      },
      "areas": {
        "id": 1,
        "seccion_id": 1,
        "area_sin_preparar": "0.00",
        "area_preparada": "1.00",
        "area_sembrada": "3.00",
        "area_disponible": "1.00"
      }
    }
  ],
  "...": "metadatos de paginación"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | `condicion` inválida | "Condición inválida. Valores permitidos: sembrada, preparada, sin_preparar, disponible" |

### POST /api/secciones

**Descripción:** registra una sección y crea automáticamente su distribución de áreas con todo en 0 (en una transacción).
**Permiso requerido:** `secciones.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| lote_id | integer | Sí | debe existir en `lotes` |
| codigo | string | Sí | máx. 50, único en `secciones` |
| nombre | string | Sí | máx. 150 |
| area_total | numérico | Sí | mayor que 0 |
| estado_utilizacion | string | No | máx. 50 |
| fecha_registro | date | Sí | fecha válida |

```json
{
  "lote_id": 2,
  "codigo": "S-001",
  "nombre": "Sección 1",
  "area_total": 5,
  "fecha_registro": "2026-12-01"
}
```

**Respuesta exitosa (201):** devuelve la sección directamente (sin `data`), con `areas`.

```json
{
  "lote_id": 2,
  "codigo": "S-001",
  "nombre": "Sección 1",
  "area_total": 5,
  "fecha_registro": "2026-12-01",
  "id": 1,
  "areas": {
    "seccion_id": 1,
    "area_sin_preparar": 0,
    "area_preparada": 0,
    "area_sembrada": 0,
    "area_disponible": 0,
    "id": 1
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta lote | "El lote es obligatorio." |
| 422 | Lote inexistente | "El lote seleccionado no existe." |
| 422 | Falta código | "El código es obligatorio." |
| 422 | Código repetido | "El código ya está en uso." |
| 422 | Falta nombre | "El nombre es obligatorio." |
| 422 | Falta área | "El área total es obligatoria." |
| 422 | Área ≤ 0 | "El área total debe ser mayor a 0." |
| 422 | Falta fecha | "La fecha de registro es obligatoria." |

### GET /api/secciones/{seccion}

**Descripción:** devuelve una sección con su lote, finca y distribución de áreas.
**Permiso requerido:** `secciones.gestionar`

**Respuesta exitosa (200):** objeto de la sección (sin `data`), con la misma estructura de un elemento del listado (`lote.finca` y `areas`).

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La sección no existe | "No query results for model [App\Models\Seccion] 99" |

### PUT /api/secciones/{seccion}  (también PATCH)

**Descripción:** actualiza una sección. Campos opcionales; si se envían deben ser válidos.
**Permiso requerido:** `secciones.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| lote_id | integer | No | debe existir en `lotes` |
| codigo | string | No | máx. 50, único (ignora la propia sección) |
| nombre | string | No | máx. 150 |
| area_total | numérico | No | mayor que 0 |
| estado_utilizacion | string | No | máx. 50, puede ser null |
| fecha_registro | date | No | fecha válida |

```json
{ "nombre": "Sección Uno", "estado_utilizacion": "en_uso" }
```

**Respuesta exitosa (200):** devuelve la sección actualizada (sin `data`) con `areas`.

```json
{
  "id": 1,
  "lote_id": 2,
  "codigo": "S-001",
  "nombre": "Sección Uno",
  "area_total": "5.00",
  "estado_utilizacion": "en_uso",
  "fecha_registro": "2026-12-01",
  "areas": { "id": 1, "seccion_id": 1, "area_sin_preparar": "0.00", "area_preparada": "1.00", "area_sembrada": "3.00", "area_disponible": "1.00" }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Lote inexistente | "El lote seleccionado no existe." |
| 422 | Código repetido | "El código ya está en uso." |
| 422 | Área ≤ 0 | "El área total debe ser mayor a 0." |
| 404 | La sección no existe | "No query results for model [App\Models\Seccion] 99" |

### DELETE /api/secciones/{seccion}

**Descripción:** borrado lógico de la sección.
**Permiso requerido:** `secciones.gestionar`

**Respuesta exitosa (200):**

```json
{ "message": "Sección eliminada correctamente." }
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La sección no existe | "No query results for model [App\Models\Seccion] 99" |

---

## 6. Áreas

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /secciones/{seccion}/areas | Consultar distribución de áreas | `areas.gestionar` |
| PATCH | /secciones/{seccion}/areas | Actualizar distribución de áreas | `areas.gestionar` |

### GET /api/secciones/{seccion}/areas

**Descripción:** devuelve la distribución de áreas de la sección.
**Permiso requerido:** `areas.gestionar`

**Respuesta exitosa (200):** objeto directo (sin `data`).

```json
{
  "id": 1,
  "seccion_id": 1,
  "area_sin_preparar": "0.00",
  "area_preparada": "1.00",
  "area_sembrada": "3.00",
  "area_disponible": "1.00"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La sección no existe | "No query results for model [App\Models\Seccion] 99" |
| 404 | La sección no tiene distribución | "Esta sección no tiene distribución de áreas." |

### PATCH /api/secciones/{seccion}/areas

**Descripción:** actualiza la distribución de áreas. Deben enviarse las cuatro y su suma no puede superar el `area_total` de la sección.
**Permiso requerido:** `areas.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| area_sin_preparar | numérico | Sí | mín. 0 |
| area_preparada | numérico | Sí | mín. 0 |
| area_sembrada | numérico | Sí | mín. 0 |
| area_disponible | numérico | Sí | mín. 0 |

```json
{
  "area_sin_preparar": 0,
  "area_preparada": 1,
  "area_sembrada": 3,
  "area_disponible": 1
}
```

**Respuesta exitosa (200):**

```json
{
  "message": "Distribución de áreas actualizada correctamente.",
  "data": {
    "id": 1,
    "seccion_id": 1,
    "area_sin_preparar": 0,
    "area_preparada": 1,
    "area_sembrada": 3,
    "area_disponible": 1
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta un área | "El área sin preparar es obligatoria." (análogo para las otras tres) |
| 422 | Valor no numérico | "El valor debe ser un número." |
| 422 | Valor negativo | "Las áreas no pueden ser negativas." |
| 422 | Suma mayor al área de la sección (error en la clave `areas`) | "La suma de las áreas (6) no puede superar el área total de la sección (5.00)." |
| 404 | La sección no existe | "No query results for model [App\Models\Seccion] 99" |
| 404 | La sección no tiene distribución | "Esta sección no tiene distribución de áreas." |

---

## 7. Etapas productivas

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /etapas-productivas | Listar catálogo de etapas (paginado) | `etapas.gestionar` |
| POST | /etapas-productivas | Crear etapa | `etapas.gestionar` |
| PUT | /etapas-productivas/{id} | Actualizar etapa | `etapas.gestionar` |
| GET | /etapas-productivas/{id}/secciones | Secciones con unidades en esa etapa | `etapas.gestionar` |

Tabla `etapas_productivas`: `id`, `nombre` (string 100), `descripcion` (text, nullable), `orden` (integer), `estado` (boolean, default true).

El catálogo se llena con un seeder con 9 etapas: 1 Preparación del terreno, 2 Siembra, 3 Desarrollo vegetativo, 4 Inducción floral, 5 Floración, 6 Desarrollo del fruto, 7 Maduración, 8 Cosecha, 9 Renovación.

### GET /api/etapas-productivas

**Descripción:** lista el catálogo de etapas ordenado por `orden`, con paginación.
**Permiso requerido:** `etapas.gestionar`

**Parámetros de query (opcionales):** `estado` (`true`/`false`), `per_page` (15 por defecto, máx. 100).

**Respuesta exitosa (200):**

```json
{
  "current_page": 1,
  "data": [
    { "id": 1, "nombre": "Preparación del terreno", "descripcion": null, "orden": 1, "estado": true },
    { "id": 2, "nombre": "Siembra", "descripcion": null, "orden": 2, "estado": true }
  ],
  "...": "metadatos de paginación"
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 401 / 403 | Sin token / sin permiso | — |

### POST /api/etapas-productivas

**Descripción:** crea una etapa en el catálogo.
**Permiso requerido:** `etapas.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| nombre | string | Sí | máx. 100 |
| descripcion | string | No | texto, puede ser null |
| orden | integer | Sí | entero, mín. 1, único en `etapas_productivas` |
| estado | boolean | No | verdadero/falso (por defecto `true`) |

```json
{ "nombre": "Poscosecha", "descripcion": "Manejo posterior a la cosecha", "orden": 10 }
```

**Respuesta exitosa (201):**

```json
{
  "message": "Etapa productiva creada correctamente.",
  "data": { "id": 10, "nombre": "Poscosecha", "descripcion": "Manejo posterior a la cosecha", "orden": 10 }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta el nombre | "El nombre de la etapa es obligatorio." |
| 422 | Nombre de más de 100 caracteres | "El nombre no puede superar los 100 caracteres." |
| 422 | Falta el orden | "El orden de la etapa es obligatorio." |
| 422 | Orden no entero | "El orden debe ser un número entero." |
| 422 | Orden menor que 1 | "El orden debe ser mayor o igual a 1." |
| 422 | Orden repetido | "Ya existe una etapa con ese orden." |
| 422 | Estado no booleano | "El estado debe ser verdadero o falso." |

### PUT /api/etapas-productivas/{id}

**Descripción:** actualiza una etapa del catálogo.
**Permiso requerido:** `etapas.gestionar`

**Body (JSON):** mismos campos que el POST, todos opcionales (`sometimes`); si se envían deben ser válidos. `orden` debe ser único ignorando la propia etapa.

```json
{ "descripcion": "Plantación de hijuelos de piña", "orden": 2 }
```

**Respuesta exitosa (200):**

```json
{
  "message": "Etapa productiva actualizada correctamente.",
  "data": { "id": 2, "nombre": "Siembra", "descripcion": "Plantación de hijuelos de piña", "orden": 2, "estado": true }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Nombre vacío | "El nombre de la etapa es obligatorio." |
| 422 | Nombre de más de 100 caracteres | "El nombre no puede superar los 100 caracteres." |
| 422 | Orden vacío / no entero / menor que 1 | "El orden de la etapa es obligatorio." / "El orden debe ser un número entero." / "El orden debe ser mayor o igual a 1." |
| 422 | Orden usado por otra etapa | "Ya existe una etapa con ese orden." |
| 422 | Estado no booleano | "El estado debe ser verdadero o falso." |
| 404 | La etapa no existe | "No query results for model [App\Models\EtapaProductiva] 99" |

### GET /api/etapas-productivas/{id}/secciones

**Descripción:** devuelve las secciones que tienen al menos una unidad con esa etapa abierta (`fecha_fin` nula). Excluye unidades y secciones eliminadas.
**Permiso requerido:** `etapas.gestionar`

**Parámetros de URL:** `id` — id de la etapa (ej. `2`).

**Respuesta exitosa (200):**

```json
{
  "etapa": { "id": 2, "nombre": "Siembra" },
  "data": [
    { "id": 1, "lote_id": 2, "codigo": "S-001", "nombre": "Sección 1", "unidades": 1, "area_sembrada": "3.00" }
  ]
}
```

Si ninguna sección está en esa etapa, responde `200` con `"data": []`.

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La etapa no existe | "Etapa no encontrada." |

---

## 8. Unidades productivas

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| POST | /unidades-productivas | Crear unidad productiva | `unidades.gestionar` |
| GET | /unidades-productivas/{id} | Ver detalle de una unidad | `unidades.gestionar` |
| PATCH | /unidades-productivas/{id}/etapa | Cambiar la etapa de la unidad | `unidades.gestionar` |
| GET | /unidades-productivas/{id}/historial | Historial de etapas | `unidades.gestionar` |
| GET | /unidades-productivas/{id}/etapa-actual | Etapa activa | `unidades.gestionar` |

Tabla `unidades_productivas`: `seccion_id`, `codigo` (string 50), `area_sembrada` (decimal 10,2), `fecha_siembra` (date), `estado` (string 50, default `activa`), softDeletes.
Tabla `historial_etapas`: `unidad_productiva_id`, `etapa_id`, `fecha_inicio`, `fecha_fin` (nullable), `observaciones` (nullable), `estado` (`en_curso` / `completada`).

### POST /api/unidades-productivas

**Descripción:** crea una unidad productiva dentro de una sección.
**Permiso requerido:** `unidades.gestionar`

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| seccion_id | integer | Sí | debe existir en `secciones` (no eliminada) y tener distribución de áreas |
| codigo | string | Sí | máx. 50; único dentro de la sección |
| area_sembrada | numérico | Sí | mayor que 0; la suma de las unidades de la sección no puede superar el `area_sembrada` de la distribución de áreas de la sección |
| fecha_siembra | date | Sí | fecha válida |
| estado | string | No | máx. 50 (por defecto `activa`) |

```json
{ "seccion_id": 1, "codigo": "U-001", "area_sembrada": 3.00, "fecha_siembra": "2026-12-03" }
```

**Respuesta exitosa (201):**

```json
{
  "message": "Unidad productiva creada correctamente.",
  "data": {
    "seccion_id": 1,
    "codigo": "U-001",
    "area_sembrada": 3,
    "fecha_siembra": "2026-12-03",
    "id": 1
  }
}
```

> El tope no es el `area_total` de la sección, sino el `area_sembrada` registrado en su distribución de áreas (`GET /secciones/{seccion}/areas`). Por eso, antes de crear unidades hay que registrar el área sembrada de la sección con `PATCH /secciones/{seccion}/areas`.

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta la sección | "La sección es obligatoria." |
| 422 | Sección inexistente | "La sección indicada no existe." |
| 422 | La sección no tiene distribución de áreas (clave `seccion_id`) | "La sección no tiene distribución de áreas registrada." |
| 422 | Falta el código | "El código de la unidad es obligatorio." |
| 422 | Código repetido en la sección | "Ya existe una unidad con ese código en la sección." |
| 422 | Falta el área sembrada | "El área sembrada es obligatoria." |
| 422 | Área no numérica | "El área sembrada debe ser un número." |
| 422 | Área ≤ 0 | "El área sembrada debe ser mayor a 0." |
| 422 | Suma de unidades supera el área sembrada de la sección (clave `area_sembrada`) | "La suma de las unidades productivas (4) no puede superar el área sembrada de la sección (3)." |
| 422 | Falta la fecha | "La fecha de siembra es obligatoria." |
| 422 | Fecha inválida | "La fecha de siembra no es válida." |

### GET /api/unidades-productivas/{id}

**Descripción:** devuelve la unidad con su `seccion` y su `etapaActual.etapa`.
**Permiso requerido:** `unidades.gestionar`

**Parámetros de URL:** `id` — id de la unidad (ej. `1`).

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": 1,
    "seccion_id": 1,
    "codigo": "U-001",
    "area_sembrada": "3.00",
    "fecha_siembra": "2026-12-03",
    "estado": "activa",
    "seccion": { "id": 1, "lote_id": 2, "codigo": "S-001", "nombre": "Sección 1", "area_total": "5.00" },
    "etapa_actual": {
      "id": 1,
      "unidad_productiva_id": 1,
      "etapa_id": 2,
      "fecha_inicio": "2026-12-03",
      "fecha_fin": null,
      "observaciones": "Inicio de siembra",
      "estado": "en_curso",
      "etapa": { "id": 2, "nombre": "Siembra" }
    }
  }
}
```

Si la unidad aún no tiene etapa abierta, `etapa_actual` es `null`. (Laravel serializa la relación `etapaActual` como `etapa_actual`.)

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La unidad no existe | "No query results for model [App\Models\UnidadProductiva] 99" |

### PATCH /api/unidades-productivas/{id}/etapa

**Descripción:** cambia la etapa de una unidad. Cierra la etapa anterior (`fecha_fin` = hoy, `estado` = `completada`) y abre la nueva (`fecha_inicio` = hoy, `estado` = `en_curso`). Todo en `DB::transaction` con `lockForUpdate`.
**Permiso requerido:** `unidades.gestionar`

**Reglas de negocio:** la unidad debe tener `area_sembrada > 0`; se rechaza cambiar a la misma etapa activa; la etapa debe existir y estar activa.

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| etapa_id | integer | Sí | entero; debe existir y estar activa |
| observaciones | string | No | texto libre |

```json
{ "etapa_id": 2, "observaciones": "Inicio de siembra" }
```

**Respuesta exitosa (200):**

```json
{
  "message": "Etapa actualizada correctamente.",
  "data": {
    "unidad_productiva_id": 1,
    "etapa_id": 2,
    "fecha_inicio": "2026-12-03",
    "observaciones": "Inicio de siembra",
    "estado": "en_curso",
    "id": 1,
    "etapa": { "id": 2, "nombre": "Siembra" }
  }
}
```

`data` es la nueva fila de `historial_etapas` con su `etapa`.

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 422 | Falta la etapa | "La etapa es obligatoria." |
| 422 | Etapa no entera | "La etapa debe ser un número entero." |
| 422 | Etapa inexistente o inactiva | "La etapa indicada no existe o está inactiva." |
| 422 | La unidad ya está en esa etapa (error en la clave `etapa_id`) | "La unidad ya se encuentra en esa etapa." |
| 422 | La unidad no tiene área sembrada (solo devuelve `message`, sin `errors`) | "No se puede asignar una etapa a una unidad sin área sembrada." |
| 404 | La unidad no existe | "No query results for model [App\Models\UnidadProductiva] 99" |

### GET /api/unidades-productivas/{id}/historial

**Descripción:** devuelve el historial de etapas de la unidad (filas de `historial_etapas` con su etapa), ordenadas por `fecha_inicio` e `id`.
**Permiso requerido:** `unidades.gestionar`

**Respuesta exitosa (200):**

```json
{
  "data": [
    {
      "id": 1,
      "unidad_productiva_id": 1,
      "etapa_id": 2,
      "fecha_inicio": "2026-12-03",
      "fecha_fin": null,
      "observaciones": "Inicio de siembra",
      "estado": "en_curso",
      "etapa": { "id": 2, "nombre": "Siembra" }
    }
  ]
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La unidad no existe | "No query results for model [App\Models\UnidadProductiva] 99" |

### GET /api/unidades-productivas/{id}/etapa-actual

**Descripción:** devuelve la fila de historial cuyo `fecha_fin` es nulo (etapa activa).
**Permiso requerido:** `unidades.gestionar`

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": 1,
    "unidad_productiva_id": 1,
    "etapa_id": 2,
    "fecha_inicio": "2026-12-03",
    "fecha_fin": null,
    "observaciones": "Inicio de siembra",
    "estado": "en_curso",
    "etapa": { "id": 2, "nombre": "Siembra" }
  }
}
```

**Errores posibles:**

| Código | Cuándo | Ejemplo de mensaje |
|---|---|---|
| 404 | La unidad no tiene etapa activa | "La unidad no tiene una etapa activa." |
| 404 | La unidad no existe | "No query results for model [App\Models\UnidadProductiva] 99" |

---

## 9. Reportes

Todos con permiso `reportes.ver` y `throttle:reportes`. Los valores se devuelven en hectáreas con 2 decimales.

| Método | URL | Descripción | Permiso |
|---|---|---|---|
| GET | /reportes/fincas/{id}/resumen | Resumen productivo de una finca | `reportes.ver` |
| GET | /reportes/areas-por-finca | Áreas por finca | `reportes.ver` |
| GET | /reportes/areas-por-lote/{id} | Áreas de un lote | `reportes.ver` |
| GET | /reportes/areas-por-seccion/{id} | Áreas de una sección | `reportes.ver` |
| GET | /reportes/totales/preparadas | Total de área preparada | `reportes.ver` |
| GET | /reportes/totales/sembradas | Total de área sembrada | `reportes.ver` |
| GET | /reportes/totales/sin-preparar | Total de área sin preparar | `reportes.ver` |
| GET | /reportes/totales/disponibles | Total de área disponible | `reportes.ver` |
| GET | /reportes/secciones-por-etapa | Secciones agrupadas por etapa | `reportes.ver` |
| GET | /reportes/produccion-por-etapa | Área sembrada por etapa | `reportes.ver` |

> **PENDIENTE: depende del Integrante 5.** Estas rutas y el `ReporteController` todavía no aparecen en `routes/api.php`; las rutas y el permiso salen de la guía del proyecto. Falta documentar respuestas y errores de cada reporte.

---

## 10. Tabla general de endpoints

| Módulo | Método | URL | Descripción | Permiso |
|---|---|---|---|---|
| Auth | POST | /auth/register | Registrar usuario | Público |
| Auth | POST | /auth/login | Iniciar sesión | Público |
| Auth | GET | /auth/me | Usuario autenticado | Autenticado |
| Auth | POST | /auth/logout | Cerrar sesión | Autenticado |
| Auth | POST | /auth/refresh | Renovar token | Autenticado |
| Auth | POST | /auth/cambiar-password | Cambiar contraseña | Autenticado |
| Usuarios | GET | /usuarios | Listar usuarios | Rol admin |
| Usuarios | GET | /usuarios/{usuario} | Ver usuario | Rol admin |
| Usuarios | POST | /usuarios | Crear usuario | Rol admin |
| Usuarios | PUT | /usuarios/{usuario} | Actualizar usuario | Rol admin |
| Usuarios | PATCH | /usuarios/{usuario}/rol | Cambiar rol | Rol admin |
| Usuarios | DELETE | /usuarios/{usuario} | Eliminar usuario | Rol admin |
| Fincas | GET | /fincas | Listar fincas | `fincas.gestionar` |
| Fincas | POST | /fincas | Registrar finca | `fincas.gestionar` |
| Fincas | GET | /fincas/{id} | Ver finca | `fincas.gestionar` |
| Fincas | PUT | /fincas/{id} | Actualizar finca | `fincas.gestionar` |
| Fincas | DELETE | /fincas/{id} | Borrado lógico | `fincas.gestionar` |
| Lotes | GET | /fincas/{id}/lotes | Lotes de una finca | `lotes.gestionar` |
| Lotes | POST | /fincas/{id}/lotes | Crear lote | `lotes.gestionar` |
| Lotes | GET | /lotes | Listar lotes | `lotes.gestionar` |
| Lotes | GET | /lotes/{id} | Ver lote | `lotes.gestionar` |
| Lotes | PUT | /lotes/{id} | Actualizar lote | `lotes.gestionar` |
| Lotes | DELETE | /lotes/{id} | Borrado lógico | `lotes.gestionar` |
| Lotes | GET | /lotes/{id}/secciones | Secciones del lote | `lotes.gestionar` |
| Secciones | GET | /secciones | Listar / filtrar por condición | `secciones.gestionar` |
| Secciones | POST | /secciones | Registrar sección | `secciones.gestionar` |
| Secciones | GET | /secciones/{seccion} | Ver sección | `secciones.gestionar` |
| Secciones | PUT/PATCH | /secciones/{seccion} | Actualizar sección | `secciones.gestionar` |
| Secciones | DELETE | /secciones/{seccion} | Borrado lógico | `secciones.gestionar` |
| Áreas | GET | /secciones/{seccion}/areas | Consultar distribución | `areas.gestionar` |
| Áreas | PATCH | /secciones/{seccion}/areas | Actualizar distribución | `areas.gestionar` |
| Etapas | GET | /etapas-productivas | Listar catálogo | `etapas.gestionar` |
| Etapas | POST | /etapas-productivas | Crear etapa | `etapas.gestionar` |
| Etapas | PUT | /etapas-productivas/{id} | Actualizar etapa | `etapas.gestionar` |
| Etapas | GET | /etapas-productivas/{id}/secciones | Secciones en la etapa | `etapas.gestionar` |
| Unidades | POST | /unidades-productivas | Crear unidad | `unidades.gestionar` |
| Unidades | GET | /unidades-productivas/{id} | Ver unidad | `unidades.gestionar` |
| Unidades | PATCH | /unidades-productivas/{id}/etapa | Cambiar etapa | `unidades.gestionar` |
| Unidades | GET | /unidades-productivas/{id}/historial | Historial de etapas | `unidades.gestionar` |
| Unidades | GET | /unidades-productivas/{id}/etapa-actual | Etapa activa | `unidades.gestionar` |
| Reportes | GET | /reportes/fincas/{id}/resumen | Resumen de finca | `reportes.ver` |
| Reportes | GET | /reportes/areas-por-finca | Áreas por finca | `reportes.ver` |
| Reportes | GET | /reportes/areas-por-lote/{id} | Áreas de un lote | `reportes.ver` |
| Reportes | GET | /reportes/areas-por-seccion/{id} | Áreas de una sección | `reportes.ver` |
| Reportes | GET | /reportes/totales/preparadas | Total preparadas | `reportes.ver` |
| Reportes | GET | /reportes/totales/sembradas | Total sembradas | `reportes.ver` |
| Reportes | GET | /reportes/totales/sin-preparar | Total sin preparar | `reportes.ver` |
| Reportes | GET | /reportes/totales/disponibles | Total disponibles | `reportes.ver` |
| Reportes | GET | /reportes/secciones-por-etapa | Secciones por etapa | `reportes.ver` |
| Reportes | GET | /reportes/produccion-por-etapa | Área sembrada por etapa | `reportes.ver` |
