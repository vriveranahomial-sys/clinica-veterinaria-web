# Clínica Vet – Sistema web de gestión veterinaria

## Instalación en XAMPP

1. Copia clinica_veterinaria_web en C:/xampp/htdocs y enciende Apache y MySQL.
2. Para una instalación nueva, abre phpMyAdmin e importa bd/clinica_veterinaria_demo.sql. El script crea la base clinica_veterinaria y sus datos de demostración.
3. Abre http://localhost/clinica_veterinaria_web/ en tu navegador.

## Cuentas de demostración

Contraseña común para la demo local: VetDemo123*

| Rol | Correo |
| --- | --- |
| Administrador | 1@demo.test |
| Veterinario | 2@demo.test |
| Recepcionista | 3@demo.test |
| Vendedor | 4@demo.test |
| Cliente | 5@demo.test |

## Qué puede hacer cada rol
- **Administrador**: usuarios y horarios de veterinarios.
- **Recepcionista**: clientes, mascotas de un cliente, agenda de citas (registrar, confirmar, cancelar).
- **Veterinario**: su agenda, atender citas, historial médico y vacunas de cualquier mascota.
- **Vendedor**: productos (registrar, buscar, editar, actualizar stock, alerta de stock mínimo) y ventas (varios productos, cliente opcional, stock validado y descontado en transacción).
- **Cliente**: registro público de cuenta, sus mascotas, reservar/cancelar citas, ver veterinarios, e historial médico y carnet de vacunación de SUS mascotas (solo lectura).

## Estructura (igual que RA3)
- `index.php`: enrutador. Cada `case` valida el rol con `Seguridad::exigirRol([...])`.
- `core/`: `database.php` (PDO), `seguridad.php` (sesión, CSRF, roles), `menu.php` (menú por rol).
- `models/`: consultas a la base de datos.
- `controllers/`: lógica y validaciones.
- `views/`: pantallas. Usan `header.php` y `footer.php` comunes.
- `css/`, `js/`: estilos y AJAX (login, registro, logout, filtro de tablas).

## Cómo agregar un módulo nuevo
1. Crear `models/XModel.php` y `controllers/XController.php`.
2. Crear las vistas en `views/` (empiezan con `include 'header.php'` y terminan con `include 'footer.php'`).
3. Agregar el `case` en `index.php` con los roles permitidos.
4. Descomentar o agregar su línea en `core/menu.php`.

## Documentación de Endpoints / API

### Información General
- **URL Base:** `http://localhost/clinica_veterinaria_web/index.php`
- **Arquitectura:** Patrón MVC con enrutamiento por query strings (`?controller={recurso}&action={accion}`).
- **Formato de datos:** `application/x-www-form-urlencoded` (peticiones AJAX) y respuestas en **JSON** (`Content-Type: application/json`).
- **Seguridad:**
  - Sesiones PHP con expiración automática tras **15 minutos** de inactividad.
  - **Protección CSRF:** Todas las peticiones `POST` requieren el token `csrf_token` (`Seguridad::campoToken()`).
  - **Control de Acceso (RBAC):** Validación estricta por rol en el enrutador.

### Códigos de Estado HTTP

| Código | Significado | Descripción |
| :--- | :--- | :--- |
| `200` | OK | Operación exitosa (`{"ok": true, ...}`). |
| `401` | Unauthorized | Credenciales inválidas o sesión no iniciada. |
| `403` | Forbidden | Usuario sin permisos para el rol requerido o cuenta desactivada. |
| `405` | Method Not Allowed | Método HTTP incorrecto. |
| `409` | Conflict | Recurso duplicado (ej. correo o DNI ya registrados). |
| `419` | Authentication Timeout | Token CSRF inválido o expirado. |
| `422` | Unprocessable Entity | Error de validación en los datos enviados. |
| `429` | Too Many Requests | Bloqueo temporal de 1 minuto tras 5 intentos fallidos de login. |
| `500` | Internal Server Error | Error interno al procesar la consulta en MySQL. |

---

### 1. Autenticación (`controller=auth`)

#### Iniciar Sesión
- **Endpoint:** `POST /index.php?controller=auth&action=authenticate`
- **Acceso:** Público
- **Parámetros (`POST`):**
  - `csrf_token` *(string, requerido)*: Token de seguridad.
  - `email` *(string, requerido)*: Correo electrónico del usuario.
  - `password` *(string, requerido)*: Contraseña.
- **Respuesta Exitosa (`200`):**
```json
{
  "ok": true,
  "redirect": "index.php?controller=inicio&action=panel"
}
```

#### Registrar Cliente Nuevo
- **Endpoint:** `POST /index.php?controller=auth&action=register`
- **Acceso:** Público (Asigna automáticamente el rol `Cliente`, `rol_id = 5`).
- **Parámetros (`POST`):**
  - `csrf_token` *(string, requerido)*: Token de seguridad.
  - `dni` *(string, requerido)*: Documento de identidad (8 dígitos).
  - `nombre` *(string, requerido)*: Nombre completo (se separa en `nombre` y `apellido`).
  - `email` *(string, requerido)*: Correo único.
  - `telefono` *(string, opcional)*: Celular de 9 dígitos.
  - `direccion` *(string, opcional)*: Dirección del cliente.
  - `password` *(string, requerido)*: Mínimo 6 caracteres.
- **Respuesta Exitosa (`200`):**
```json
{
  "ok": true,
  "redirect": "index.php?controller=inicio&action=panel"
}
```

#### Cerrar Sesión
- **Endpoint:** `POST /index.php?controller=auth&action=logout`
- **Acceso:** Usuarios autenticados
- **Parámetros (`POST`):** `csrf_token`
- **Respuesta Exitosa (`200`):**
```json
{
  "ok": true,
  "redirect": "index.php?controller=auth&action=login"
}
```

---

### 2. Catálogo de Endpoints por Módulo

#### Panel Principal (`controller=inicio`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `panel` | Todos | Carga el panel principal según el rol activo. |

#### Usuarios (`controller=usuario`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `list` | `Administrador` | Lista el personal de la clínica (excluye clientes). |
| `POST` | `create` | `Administrador` | Registra un nuevo empleado o veterinario. |
| `POST` | `edit` | `Administrador` | Actualiza datos, rol o estado (`activo`) de un usuario. |

#### Clientes (`controller=cliente`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `list` | `Recepcionista` | Lista todos los clientes registrados. |
| `POST` | `create` | `Recepcionista` | Registra un nuevo cliente desde recepción. |
| `POST` | `edit` | `Recepcionista` | Edita la información de contacto de un cliente. |

#### Mascotas (`controller=mascota`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `list` | `Cliente` | Obtiene las mascotas asociadas al cliente logueado. |
| `POST` | `create` | `Cliente`, `Recepcionista` | Registra una nueva mascota (especie, raza, peso, fecha nac.). |
| `GET` | `cliente` | `Recepcionista` | Consulta las mascotas pertenecientes a un cliente específico. |
| `GET` | `buscar` | `Veterinario` | Busca mascotas por nombre o dueño para atención médica. |

#### Horarios Médicos (`controller=horario`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `admin` | `Administrador` | Vista de administración de turnos de veterinarios. |
| `POST` | `guardar` | `Administrador` | Asigna día de semana, hora de inicio y fin a un veterinario. |
| `POST` | `eliminar` | `Administrador` | Elimina un bloque horario asignado. |
| `GET` | `veterinarios` | `Cliente`, `Recepcionista` | Lista los veterinarios disponibles y sus especialidades. |

#### Citas Médicas (`controller=cita`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `mias` | `Cliente` | Lista las citas programadas del cliente actual. |
| `GET` | `list` | `Recepcionista` | Lista general de todas las citas de la clínica. |
| `POST` | `create` | `Cliente`, `Recepcionista` | Agenda una nueva cita (`mascota_id`, `veterinario_id`, `fecha`, `hora`, `motivo`). |
| `GET` | `horas` | `Cliente`, `Recepcionista` | Devuelve los horarios libres de un veterinario en una fecha dada. |
| `POST` | `cancelar` | `Cliente`, `Recepcionista` | Cambia el estado de una cita a `Cancelada`. |
| `POST` | `confirmar` | `Recepcionista` | Confirma la asistencia de una cita pendiente. |

#### Atención Clínica y Vacunas (`controller=atencion`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `agenda` | `Veterinario` | Muestra las citas del día asignadas al veterinario. |
| `POST` | `atender` | `Veterinario` | Registra síntomas, diagnóstico y tratamiento de una cita. |
| `GET` | `historial` | `Veterinario` | Consulta el historial clínico completo de una mascota. |
| `POST` | `vacunar` | `Veterinario` | Registra una dosis aplicada (`vacuna_id`, `lote`, `proxima_dosis`). |

#### Productos y Ventas (`controller=producto` y `controller=venta`)

| Controlador | Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `producto` | `GET` | `list` | `Vendedor` | Lista el catálogo de productos y su stock actual. |
| `producto` | `POST` | `create` | `Vendedor` | Crea un nuevo producto (`codigo`, `precio`, `stock_minimo`). |
| `producto` | `POST` | `edit` | `Vendedor` | Edita datos o precio de un producto existente. |
| `producto` | `POST` | `stock` | `Vendedor` | Actualiza las unidades disponibles en inventario. |
| `venta` | `POST` | `create` | `Vendedor` | Registra una venta y sus detalles, descontando stock. |
| `venta` | `GET` | `list` | `Vendedor` | Lista el historial de ventas realizadas. |
| `venta` | `GET` | `ver` | `Vendedor` | Muestra el comprobante y detalle de una venta específica. |

#### Historial del Cliente (`controller=historial`)

| Método | Acción (`action`) | Roles Permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `cliente` | `Cliente` | Lista las mascotas del cliente para consultar su historial. |
| `GET` | `ver` | `Cliente` | Muestra atenciones médicas y carnet de vacunación de la mascota. |