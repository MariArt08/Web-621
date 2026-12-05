# pina-api · API REST para gestión agrícola de piña

**Proyecto Final· ITI-621 · Universidad Técnica Nacional**

API REST desarrollada en Laravel para gestionar la estructura productiva de fincas piñeras: fincas, lotes, secciones, distribución de áreas, etapas del cultivo, unidades productivas y reportes consolidados.

Este README es el documento principal de entrega e incluye: código fuente, mecanismo de creación de la base de datos, diagrama entidad-relación, documentación de endpoints, colección de Bruno y documento técnico con las decisiones de diseño y reglas de negocio.

---

## Tabla de contenido

1. [Equipo y responsabilidades](#1-equipo-y-responsabilidades)
2. [Tecnologías](#2-tecnologías)
3. [Instalación y puesta en marcha](#3-instalación-y-puesta-en-marcha)
4. [Creación de la base de datos](#4-creación-de-la-base-de-datos)
5. [Diagrama entidad-relación](#5-diagrama-entidad-relación)
6. [Documentación de endpoints](#6-documentación-de-endpoints)
7. [Colección de Bruno](#7-colección-de-bruno)
8. [Documento técnico: decisiones de diseño y reglas de negocio](#8-documento-técnico-decisiones-de-diseño-y-reglas-de-negocio)
9. [Estructura del repositorio](#9-estructura-del-repositorio)
10. [Flujo de trabajo Git](#10-flujo-de-trabajo-git)

---

## 1. Equipo y responsabilidades

| # | Integrante | Módulo | Requisitos | Entregable transversal |
|---|---|---|---|---|
| 1 | _Mariangel Artavia_| Base del proyecto: autenticación, usuarios, roles y permisos, throttling | Base | Documento técnico |
| 2 | _Irvin Arce_ | Fincas y Lotes | RF-01, RF-02 | Diagrama Entidad-Relación |
| 3 | _Naraly Trigueros_ | Secciones y Áreas | RF-03, RF-04 | Script SQL de la base de datos |
| 4 | _Fabricio Venegas_ | Etapas y Unidades Productivas | RF-05 | Documentación de endpoints |
| 5 | Bárbara Garay | Reportes | RF-06 | Colección Bruno |

> Completar los nombres de los integrantes 2, 3 y 4 antes de entregar.

---

## 2. Tecnologías

| Componente | Tecnología |
|---|---|
| Lenguaje | PHP 8.3 |
| Framework | Laravel |
| Base de datos | PostgreSQL 16 |
| Autenticación | Laravel Sanctum (tokens Bearer) |
| Roles y permisos | spatie/laravel-permission |
| Pruebas de API | Bruno |
| Control de versiones | Git + GitHub (ramas `feature/N-modulo` y Pull Requests) |

---

## 3. Instalación y puesta en marcha

### Requisitos previos

- PHP 8.3 con las extensiones `pdo_pgsql` y `pgsql` habilitadas
- Composer 2.x
- PostgreSQL 16
- Git
- Bruno (para probar la API)

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/MariArt08/Web-621.git pina-api
cd pina-api

# 2. Instalar dependencias
composer install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate
```

Editar `.env` con las credenciales locales de PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pina_api
DB_USERNAME=postgres
DB_PASSWORD=tu_password
```

```bash
# 4. Crear la base de datos (una sola vez)
sudo -u postgres createdb -O postgres pina_api     # Linux
# En Windows: pgAdmin -> Create -> Database -> pina_api

# 5. Migraciones y datos iniciales
php artisan migrate
php artisan db:seed

# 6. Levantar el servidor
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

### Usuario administrador por defecto

| Campo | Valor |
|---|---|
| Email | `admin@pinaapi.com` |
| Contraseña | `admin1234` |
| Rol | `admin` (todos los permisos) |

> Solo para entorno de desarrollo. Cambiar la contraseña en cualquier entorno real.

---

## 4. Creación de la base de datos

Hay dos mecanismos equivalentes para crear la base de datos.

### Opción A: migraciones de Laravel (mecanismo principal)

```bash
php artisan migrate        # crea todas las tablas
php artisan db:seed        # roles, permisos, usuario admin y catálogo de etapas
php artisan migrate:fresh --seed   # reinicia todo desde cero
```

### Opción B: scripts SQL (carpeta `database/sql/`)

| Archivo | Contenido |
|---|---|
| `schema.sql` | `CREATE TABLE` de todas las tablas del sistema |
| `seed_minimo.sql` | Roles, permisos, usuario admin, 1 finca de ejemplo, 2 lotes y 3 secciones |

```bash
psql -U postgres -d pina_api -f database/sql/schema.sql
psql -U postgres -d pina_api -f database/sql/seed_minimo.sql
```

El esquema se regenera con:

```bash
pg_dump -U postgres -d pina_api --schema-only -f database/sql/schema.sql
```

### Tablas del dominio

| Tabla | Descripción | Borrado lógico |
|---|---|---|
| `fincas` | Fincas registradas | Sí |
| `lotes` | Lotes que pertenecen a una finca | Sí |
| `secciones` | Secciones que pertenecen a un lote | Sí |
| `seccion_areas` | Distribución de áreas de una sección (1 a 1) | No |
| `etapas_productivas` | Catálogo de etapas del cultivo | No |
| `unidades_productivas` | Cultivos sembrados dentro de una sección | Sí |
| `historial_etapas` | Historial de etapas de cada unidad productiva | No |

Además existen las tablas de autenticación y permisos (`users`, `roles`, `permissions`, `model_has_roles`, `role_has_permissions`, `personal_access_tokens`, entre otras).

### Roles y permisos

| Permiso | Protege |
|---|---|
| `fincas.gestionar` | Endpoints de fincas |
| `lotes.gestionar` | Endpoints de lotes |
| `secciones.gestionar` | Endpoints de secciones |
| `areas.gestionar` | Endpoints de distribución de áreas |
| `etapas.gestionar` | Catálogo de etapas |
| `unidades.gestionar` | Unidades productivas |
| `reportes.ver` | Todos los reportes |
| `usuarios.gestionar` | Gestión de usuarios |

El rol `admin` tiene todos los permisos.

---

## 5. Diagrama entidad-relación

Archivos del entregable: `docs/ERD/` (imagen PNG y fuente editable).

Versión en Mermaid (se renderiza directamente en GitHub):

```mermaid
Table users {
  id bigint [pk, increment]
  name varchar
  email varchar [unique]
  email_verified_at timestamp
  password varchar
  remember_token varchar
  created_at timestamp
  updated_at timestamp
}

Table personal_access_tokens {
  id bigint [pk, increment]
  tokenable_type varchar
  tokenable_id bigint
  name text
  token varchar(64) [unique]
  abilities text
  last_used_at timestamp
  expires_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table roles {
  id bigint [pk, increment]
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table permissions {
  id bigint [pk, increment]
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table model_has_roles {
  role_id bigint [ref: > roles.id]
  model_type varchar
  model_id bigint
}

Table model_has_permissions {
  permission_id bigint [ref: > permissions.id]
  model_type varchar
  model_id bigint
}

Table role_has_permissions {
  permission_id bigint [ref: > permissions.id]
  role_id bigint [ref: > roles.id]
}

Table fincas {
  id bigint [pk, increment]
  nombre varchar(150)
  codigo varchar(50) [unique]
  ubicacion varchar(255)
  area_total decimal(10,2)
  estado boolean [default: true]
  fecha_registro date
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table lotes {
  id bigint [pk, increment]
  finca_id bigint [ref: > fincas.id]
  codigo varchar(50)
  nombre varchar(150)
  area_total decimal(10,2)
  estado boolean [default: true]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (finca_id, codigo) [unique]
  }
}

Table secciones {
  id bigint [pk, increment]
  lote_id bigint [ref: > lotes.id]
  codigo varchar(50)
  nombre varchar(150)
  area_total decimal(10,2)
  estado_utilizacion varchar(50)
  fecha_registro date
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table seccion_areas {
  id bigint [pk, increment]
  seccion_id bigint [unique, ref: - secciones.id]
  area_sin_preparar decimal(10,2) [default: 0]
  area_preparada decimal(10,2) [default: 0]
  area_sembrada decimal(10,2) [default: 0]
  area_disponible decimal(10,2) [default: 0]
  created_at timestamp
  updated_at timestamp
}

Table etapas_productivas {
  id bigint [pk, increment]
  nombre varchar(100)
  descripcion text
  orden integer
  estado boolean [default: true]
  created_at timestamp
  updated_at timestamp
}

Table unidades_productivas {
  id bigint [pk, increment]
  seccion_id bigint [ref: > secciones.id]
  codigo varchar(50)
  area_sembrada decimal(10,2)
  fecha_siembra date
  estado varchar(50) [default: 'activa']
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table historial_etapas {
  id bigint [pk, increment]
  unidad_productiva_id bigint [ref: > unidades_productivas.id]
  etapa_id bigint [ref: > etapas_productivas.id]
  fecha_inicio date
  fecha_fin date
  observaciones text
  estado varchar(50)
  created_at timestamp
  updated_at timestamp
}
```

Restricciones relevantes:

- `fincas.codigo` es único.
- `lotes` tiene unicidad compuesta `(finca_id, codigo)`.
- `seccion_areas.seccion_id` es único (relación 1 a 1 con `secciones`).
- Todas las columnas de área son `decimal(10,2)` y representan hectáreas.

---

## 6. Documentación de endpoints

La documentación detallada (cuerpo esperado, ejemplos de respuesta JSON, códigos de error y permiso requerido) está en **[`docs/endpoints.md`](docs/endpoints.md)**. A continuación, el resumen completo.

**URL base:** `http://127.0.0.1:8000/api`

**Autenticación:** `Authorization: Bearer {token}` en todas las rutas protegidas. Todas pasan por `auth:sanctum` y `throttle:api`.

### Autenticación (`/auth`)

| Método | Endpoint | Descripción | Requiere token |
|---|---|---|---|
| POST | `/auth/login` | Iniciar sesión, devuelve el token y los permisos | No |
| POST | `/auth/register` | Registrar usuario | No |
| GET | `/auth/me` | Datos del usuario autenticado | Sí |
| POST | `/auth/logout` | Cerrar sesión | Sí |
| POST | `/auth/refresh` | Renovar token | Sí |
| POST | `/auth/cambiar-password` | Cambiar contraseña | Sí |

> Verificar los nombres exactos de las rutas con `php artisan route:list --path=auth`.

### Usuarios (`usuarios.gestionar`)

CRUD de usuarios. Ver `docs/endpoints.md` o `php artisan route:list --path=usuarios`.

### Fincas (`fincas.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/fincas` | Registrar finca |
| GET | `/fincas` | Listar (paginado, con filtros) |
| GET | `/fincas/{id}` | Ver detalle |
| PUT | `/fincas/{id}` | Actualizar |
| DELETE | `/fincas/{id}` | Borrado lógico |
| GET | `/fincas/{id}/lotes` | Lotes de la finca |
| POST | `/fincas/{id}/lotes` | Crear lote en la finca |

### Lotes (`lotes.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/lotes` | Listar lotes |
| GET | `/lotes/{id}` | Ver detalle |
| PUT | `/lotes/{id}` | Actualizar |
| DELETE | `/lotes/{id}` | Borrado lógico |
| GET | `/lotes/{id}/secciones` | Secciones del lote |

### Secciones (`secciones.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/secciones` | Registrar sección |
| GET | `/secciones` | Listar |
| GET | `/secciones?condicion=X` | Filtrar por condición (`sembrada`, `preparada`, `sin_preparar`, `disponible`) |
| GET | `/secciones/{id}` | Ver detalle |
| PUT | `/secciones/{id}` | Actualizar |
| DELETE | `/secciones/{id}` | Borrado lógico |

### Áreas (`areas.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/secciones/{id}/areas` | Consultar distribución de áreas |
| PATCH | `/secciones/{id}/areas` | Actualizar distribución de áreas |

### Etapas productivas (`etapas.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/etapas-productivas` | Crear etapa |
| GET | `/etapas-productivas` | Listar catálogo |
| PUT | `/etapas-productivas/{id}` | Actualizar etapa |
| GET | `/etapas-productivas/{id}/secciones` | Secciones que están en esa etapa |

### Unidades productivas (`unidades.gestionar`)

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/unidades-productivas` | Crear unidad |
| GET | `/unidades-productivas/{id}` | Ver detalle |
| PATCH | `/unidades-productivas/{id}/etapa` | Cambiar etapa (con historial) |
| GET | `/unidades-productivas/{id}/historial` | Ver historial de etapas |
| GET | `/unidades-productivas/{id}/etapa-actual` | Etapa activa |

### Reportes (`reportes.ver` · `throttle:reportes`)

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/reportes/fincas/{id}/resumen` | Resumen productivo de una finca |
| GET | `/reportes/areas-por-finca` | Áreas por condición agrupadas por finca |
| GET | `/reportes/areas-por-lote/{id}` | Áreas de un lote, detalle por sección |
| GET | `/reportes/areas-por-seccion/{id}` | Áreas de una sección |
| GET | `/reportes/totales/preparadas` | Total de área preparada |
| GET | `/reportes/totales/sembradas` | Total de área sembrada |
| GET | `/reportes/totales/sin-preparar` | Total de área sin preparar |
| GET | `/reportes/totales/disponibles` | Total de área disponible |
| GET | `/reportes/secciones-por-etapa` | Cantidad de secciones y unidades por etapa |
| GET | `/reportes/produccion-por-etapa` | Área sembrada por etapa |

Ejemplo de respuesta de `GET /reportes/totales/sembradas`:

```json
{
  "data": {
    "condicion": "sembradas",
    "total_ha": 2.0
  }
}
```

### Códigos de respuesta comunes

| Código | Significado |
|---|---|
| 200 / 201 | Operación exitosa / recurso creado |
| 401 | Token ausente, inválido o vencido |
| 403 | El usuario no tiene el permiso requerido |
| 404 | Recurso inexistente o eliminado lógicamente |
| 422 | Error de validación (mensajes en español) |
| 429 | Límite de solicitudes excedido (throttling) |

---

## 7. Colección de Bruno

Ubicación: `bruno/pina_api/`

```
bruno/pina_api/
├── 01-Auth/
├── 02-Usuarios/
├── 03-Fincas/
├── 04-Lotes/
├── 05-Secciones/
├── 06-Areas/
├── 07-Etapas/
├── 08-Unidades/
├── 09-Reportes/
├── environments/
└── opencollection.yml
```

### Cómo usarla

1. Abrir Bruno → **Open Collection** → seleccionar `bruno/pina_api`.
2. Elegir el entorno **local** (arriba a la derecha).
3. Verificar las variables del entorno:

| Variable | Valor |
|---|---|
| `baseUrl` | `http://127.0.0.1:8000/api` (ya incluye `/api`) |
| `token` | Se llena al ejecutar el Login |

4. Ejecutar primero `01-Auth → Login` (credenciales del admin). El script post-response guarda el token en `{{token}}`.
5. Para correr todo en secuencia: clic derecho en la colección → **Run**.

Todos los requests usan `Authorization: Bearer {{token}}` y URLs con `{{baseUrl}}`.

> Antes de hacer commit, dejar vacío el valor de `token` en el entorno para no subir credenciales al repositorio.

---

## 8. Documento técnico: decisiones de diseño y reglas de negocio

### 8.1 Arquitectura

- **API REST sin estado** con respuestas JSON. Cada módulo tiene su controlador en `app/Http/Controllers/Api/`.
- **Validación en Form Requests** (`app/Http/Requests/...`), con mensajes en español. Los controladores quedan delgados y las reglas de entrada viven en un solo lugar.
- **Modelos Eloquent** con relaciones explícitas (`Finca → Lote → Seccion → SeccionArea / UnidadProductiva → HistorialEtapa`).
- **Rutas agrupadas por módulo** en `routes/api.php`, dentro de un grupo `auth:sanctum` + `throttle:api`, y con el middleware `permission:*` de Spatie en cada subgrupo.

### 8.2 Decisiones de diseño

| Decisión | Justificación |
|---|---|
| **Laravel Sanctum** para autenticación | Tokens Bearer simples, adecuados para una API consumida por clientes como Bruno o aplicaciones móviles. |
| **Spatie Permission** con permisos granulares por módulo (`modulo.gestionar`, `reportes.ver`) | Permite crear roles con acceso parcial (por ejemplo, un rol solo de consulta de reportes) sin tocar el código. |
| **Borrado lógico** (`softDeletes`) en fincas, lotes, secciones y unidades | Preserva la trazabilidad histórica y evita romper relaciones; los reportes ignoran los registros eliminados. |
| **PostgreSQL** | Soporta restricciones `CHECK`, integridad referencial robusta y buen rendimiento en agregaciones. |
| **`decimal(10,2)` para áreas** | Evita errores de redondeo de los tipos flotantes; todas las áreas se manejan en hectáreas con 2 decimales. |
| **Tabla `seccion_areas` separada (1 a 1)** | Aísla la distribución de áreas de los datos descriptivos de la sección y simplifica la regla de la suma. |
| **`historial_etapas` en lugar de una columna "etapa actual"** | Conserva el historial completo; la etapa actual se deriva de la fila con `fecha_fin IS NULL`. |
| **Catálogo `etapas_productivas` con campo `orden`** | Las 9 etapas del ciclo del cultivo son datos, no código; se pueden ajustar y ordenar en reportes. |
| **Throttling con dos límites** (`throttle:api` general y `throttle:reportes` más estricto) | Protege la API de abuso y cuida las consultas de agregación, que son las más costosas. |
| **Reportes con `DB::table()` y agregaciones SQL** | Se calcula en la base de datos (`SUM`, `COUNT`, `GROUP BY`) en vez de cargar modelos en memoria. |
| **Caché de 60 s en reportes** (`Cache::remember`) | Reduce carga en consultas repetidas aceptando datos con hasta 1 minuto de antigüedad. |

### 8.3 Reglas de negocio implementadas

**Fincas (RF-01)**
- El `codigo` de la finca es único.
- `area_total` debe ser mayor que 0.
- El borrado es lógico.

**Lotes (RF-02)**
- El `codigo` es único dentro de una misma finca (`finca_id`, `codigo`).
- `area_total` debe ser mayor que 0.
- **La suma de las áreas de los lotes de una finca, incluido el nuevo lote, no puede superar el `area_total` de la finca.**

**Secciones y áreas (RF-03, RF-04)**
- Cada sección tiene exactamente un registro en `seccion_areas`.
- **La suma de `area_sin_preparar + area_preparada + area_sembrada + area_disponible` no puede superar el `area_total` de la sección.** Se valida en `UpdateAreasRequest` con mensaje claro en español y, de ser posible, con un `CHECK` en la base de datos.
- Las secciones se pueden filtrar por condición productiva: `sembrada`, `preparada`, `sin_preparar`, `disponible`.

**Etapas y unidades productivas (RF-05)**
- Solo se puede asociar una etapa a una unidad productiva si su `area_sembrada > 0`.
- **Al cambiar de etapa:** se cierra la etapa anterior con `fecha_fin = hoy` y se abre la nueva con `fecha_inicio = hoy`. Todo ocurre dentro de `DB::transaction` para que nunca quede un estado a medias.
- La suma de `area_sembrada` de las unidades de una sección debe ser igual a `seccion_areas.area_sembrada`.
- Etapas del catálogo: 1 Preparación del terreno, 2 Siembra, 3 Desarrollo vegetativo, 4 Inducción floral, 5 Floración, 6 Desarrollo del fruto, 7 Maduración, 8 Cosecha, 9 Renovación.

**Reportes (RF-06)**
- Todos los valores se devuelven en **hectáreas con 2 decimales**.
- Las consultas excluyen registros eliminados lógicamente (`deleted_at IS NULL`). Como `DB::table()` no aplica `softDeletes` automáticamente, el filtro se escribe explícitamente.
- Los filtros de `deleted_at` en tablas unidas con `leftJoin` se colocan **dentro de la condición del join**, no en el `WHERE`, para no convertir el `LEFT JOIN` en `INNER JOIN` y no perder las filas con valor 0.
- La etapa actual de una unidad es la fila de `historial_etapas` con `fecha_fin IS NULL`.
- Los reportes más pesados se cachean 60 segundos. Se cachean **arrays simples y no objetos `Collection`**, porque al deserializar el caché una `Collection` puede devolver `__PHP_Incomplete_Class`.
- Requieren el permiso `reportes.ver` y pasan por `throttle:reportes`.

**Seguridad transversal**
- Todas las rutas (excepto login y registro) requieren token válido (`401` si falta).
- El permiso del módulo se verifica en cada grupo de rutas (`403` si no lo tiene).
- Los recursos inexistentes o eliminados devuelven `404`.

### 8.4 Limitaciones conocidas

- Los reportes pueden mostrar datos con hasta 60 segundos de antigüedad por el caché.
- La validación de código único de fincas cuenta también las filas con borrado lógico; para reutilizar un código eliminado, habría que usar `Rule::unique('fincas','codigo')->whereNull('deleted_at')`.

---

## 9. Estructura del repositorio

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/   # Finca, Lote, Seccion, Area, EtapaProductiva, UnidadProductiva, Reporte...
│   │   └── Requests/          # Form Requests por módulo
│   ├── Models/                # Finca, Lote, Seccion, SeccionArea, EtapaProductiva, UnidadProductiva, HistorialEtapa, User
│   └── Policies/
├── bruno/pina_api/            # Colección de Bruno (01-Auth ... 09-Reportes)
├── database/
│   ├── migrations/            # Migraciones de todas las tablas
│   ├── seeders/               # Roles, permisos, admin, catálogo de etapas
│   └── sql/                   # schema.sql y seed_minimo.sql
├── docs/
│   ├── ERD/                   # Diagrama entidad-relación (PNG + fuente editable)
│   └── endpoints.md           # Documentación detallada de endpoints
├── routes/api.php             # Definición de rutas y middlewares
└── README.md
```

---
