# BarberBaires

Sistema de gestión de turnos para una barbería, hecho con Laravel.

## Requisitos

- PHP y Composer
- Una base de datos configurada en `.env` (el proyecto corre en Laragon)

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Base de datos

Las migraciones se ejecutan en este orden: primero `clientes`, después `turnos`, porque `turnos` tiene una clave foránea hacia `clientes`.

### Tabla `clientes`

Migración: `database/migrations/2026_10_26_232405_cliente.php`

| Columna      | Tipo          | Notas                        |
|--------------|---------------|------------------------------|
| `id`         | bigint        | Clave primaria               |
| `nombre`     | string        |                              |
| `telefono`   | string(20)    |                              |
| `email`      | string        | Opcional (`nullable`)        |
| `created_at` / `updated_at` | timestamp | Los completa Laravel |

### Tabla `turnos`

Migración: `database/migrations/2026_10_26_232413_turno.php`

| Columna      | Tipo          | Notas                                                        |
|--------------|---------------|--------------------------------------------------------------|
| `id`         | bigint        | Clave primaria                                               |
| `cliente_id` | bigint        | Clave foránea a `clientes.id`. Si se borra el cliente, se borran sus turnos (`cascadeOnDelete`) |
| `fecha`      | date          |                                                              |
| `hora`       | time          | Formato `HH:MM:SS`                                           |
| `servicio`   | enum          | `corte`, `barba`, `corte_barba`, `color`                     |
| `estado`     | enum          | `pendiente`, `completado`, `cancelado`. Por defecto `pendiente` |
| `notas`      | text          | Opcional (`nullable`)                                        |
| `created_at` / `updated_at` | timestamp | Los completa Laravel                          |

Las dos migraciones verifican en `down()` que la tabla exista antes de borrarla, así que `php artisan migrate:rollback` no falla si la tabla ya no está.

## Modelos

### `Cliente` (`app/Models/Cliente.php`)

- **Campos asignables (`$fillable`):** `nombre`, `telefono`, `email`
- **Relaciones:**
  - `turnos()`: un cliente tiene muchos turnos (`hasMany`).

```php
$cliente->turnos; // todos los turnos del cliente
```

### `Turno` (`app/Models/Turno.php`)

- **Campos asignables (`$fillable`):** `cliente_id`, `fecha`, `hora`, `servicio`, `estado`, `notas`
- **Relaciones:**
  - `cliente()`: cada turno pertenece a un cliente (`belongsTo`).
- **Casts:** `fecha` se convierte a fecha (Carbon), así que se puede usar `$turno->fecha->format('d/m/Y')`.
- **Métodos de estado:**
  - `estaPendiente()`: devuelve `true` si el estado es `pendiente`.
  - `cancelar()`: pasa el turno a `cancelado`, solo si está pendiente.
  - `completar()`: pasa el turno a `completado`, solo si está pendiente.

Un turno que ya está completado o cancelado no cambia de estado.

```php
$turno = Turno::create([
    'cliente_id' => $cliente->id,
    'fecha'      => '2026-11-02',
    'hora'       => '14:30',
    'servicio'   => 'corte_barba',
]);

$turno->cliente->nombre; // nombre del cliente del turno
$turno->cancelar();      // estado = cancelado
```

## Vistas

### Página de inicio

La ruta `/` (con nombre `inicio`, en `routes/web.php`) muestra `resources/views/inicio.blade.php`, que usa el layout principal. Tiene el título de la barbería y dos botones: **Ver turnos** (`/turnos`) y **Ver clientes** (`/clientes`).

La vista `welcome.blade.php` que trae Laravel sigue en el proyecto, pero ya no la usa ninguna ruta.

### Layout principal

`resources/views/layouts/app.blade.php` es la plantilla base. Carga Bootstrap 5.3.8 desde el CDN de jsDelivr (CSS y JS), incluye el navbar, pone el contenido dentro de un `<main class="container">` y deja dos secciones para completar:

- `title`: el título de la pestaña. Si no se define, queda `BarberBaires`.
- `content`: el contenido de la página.

Una vista que lo usa:

```blade
@extends('layouts.app')

@section('title', 'Turnos')

@section('content')
    <h1>Turnos</h1>
@endsection
```

Como Bootstrap viene del CDN, no hace falta correr `npm run dev`, pero sí tener conexión a internet.

### Navbar

`resources/views/partials/navbar.blade.php` es la barra de navegación (navbar oscura de Bootstrap). El layout la incluye con `@include('partials.navbar')`.

- Muestra la marca **BarberBaires** y los links **Inicio** (`/`), **Turnos** (`/turnos`) y **Clientes** (`/clientes`).
- Marca como activo el link de la sección en la que estás, también en sus subpáginas (por ejemplo `/turnos/5`).
- En pantallas chicas los links se esconden en un menú hamburguesa (usa el JS de Bootstrap que carga el layout).

Las rutas `/turnos` y `/clientes` todavía no existen, así que esos links dan 404 por ahora.

### Listado de clientes

La ruta `/clientes` (`clientes.index`) la atiende `ClienteController@index`, que trae todos los clientes ordenados del más nuevo al más viejo y muestra `resources/views/clientes/index.blade.php`.

- Arriba, el título **Clientes** y el botón **Nuevo cliente** (`clientes.create`), que por ahora abre una página en blanco.
- Una tabla con las columnas Nombre, Teléfono, Email y Acciones, dentro de un `table-responsive` para poder deslizarla en el celular.
- Si el cliente no tiene email, se muestra un guion (—).
- Acciones: **Ver** (`clientes.show`) y **Editar** (`clientes.edit`). El botón Borrar todavía no está.
- Si no hay clientes, la tabla muestra "Todavía no hay clientes cargados".

### Formulario de nuevo cliente

`resources/views/clientes/create.blade.php` es el formulario para cargar un cliente, con los campos Nombre, Teléfono (máximo 20 caracteres) y Email (opcional).

- Se envía por `POST` a `clientes.store` e incluye `@csrf`; sin ese token Laravel rechaza el envío con un error 419.
- Si la validación falla, cada campo conserva lo que se escribió (`old()`) y muestra su error debajo, en rojo (`@error`).
- El botón **Guardar** envía el formulario y **Cancelar** vuelve al listado (`clientes.index`).

### Formulario compartido y edición de cliente

Los campos del formulario (Nombre, Teléfono y Email, con sus errores) están en `resources/views/clientes/_form.blade.php`, y `create.blade.php` y `edit.blade.php` los incluyen con `@include('clientes._form')`. Cada vista pone su propio `<form>`, `@csrf` y botones.

Cada campo toma su valor así:

```blade
value="{{ old('nombre', $cliente->nombre ?? '') }}"
```

1. Si la validación falló, `old()` devuelve lo que había escrito el usuario.
2. Si no, usa el segundo parámetro: el dato actual del cliente (en edit).
3. En create no existe `$cliente`, y `?? ''` evita el error y deja el campo vacío.

`edit.blade.php` (recibe `$cliente`) envía a `clientes.update`. Como los formularios HTML solo mandan GET o POST, usa `@method('PUT')` para que Laravel lo trate como PUT. El botón **Guardar cambios** envía el formulario y **Cancelar** vuelve al detalle del cliente.

### Validación al crear un cliente

`ClienteController@store` recibe un `StoreClienteRequest` (`app/Http/Requests/StoreClienteRequest.php`), que valida los datos antes de que entren al método. Si algo falla, Laravel vuelve al formulario con los errores y lo que se había escrito. Si todo está bien, el controlador guarda solo los campos validados (`$request->validated()`) y redirige al listado con el mensaje "¡Cliente creado correctamente!".

| Campo      | Reglas                                                        |
|------------|---------------------------------------------------------------|
| `nombre`   | Obligatorio, texto, hasta 255 caracteres                      |
| `telefono` | Obligatorio, texto, hasta 20 caracteres (el límite de la columna) |
| `email`    | Opcional; si se completa, tiene que ser un email válido y no estar usado por otro cliente |

Los mensajes de error están en castellano, definidos en el método `messages()` del request.

### Validación al editar un cliente

`ClienteController@edit` muestra `clientes.edit` con el cliente. `ClienteController@update` recibe un `UpdateClienteRequest` (`app/Http/Requests/UpdateClienteRequest.php`), guarda los campos validados y redirige al detalle del cliente con el mensaje "¡Cliente actualizado correctamente!".

`UpdateClienteRequest` hereda de `StoreClienteRequest`, así que usa las mismas reglas y mensajes. La única diferencia está en el email: la regla `unique` ignora al cliente que se está editando (`Rule::unique('clientes', 'email')->ignore(...)`). Sin eso, guardar un cliente sin cambiarle el email daría "Ya hay un cliente con ese email", porque lo encontraría a él mismo.

### Detalle de un cliente

`resources/views/clientes/show.blade.php` muestra un cliente (recibe la variable `$cliente`). La ruta es `/clientes/{cliente}` (`clientes.show`): `ClienteController@show` recibe el cliente ya buscado por Laravel a partir del id de la URL (route model binding) y se lo pasa a la vista. Si el id no existe, Laravel devuelve un 404.

- **Arriba:** una card con el nombre, el teléfono, el email (un guion si no tiene) y "Cliente desde" (`created_at` en formato `d/m/Y`). Abajo de la card, los botones **Editar** (`clientes.edit`) y **Volver** (`clientes.index`).
- **Abajo:** una tabla con los turnos del cliente, del más nuevo al más viejo: fecha (`d/m/Y`), hora sin segundos (`14:30`), servicio y estado.
  - El servicio se muestra con un nombre legible: `corte_barba` → "Corte y barba".
  - El estado va en un badge de color: pendiente (amarillo), completado (verde), cancelado (gris).
  - Si no tiene turnos, la tabla dice "Este cliente todavía no tiene turnos".

#### Botón Borrar

En el pie de la card del detalle, a la derecha, está el botón **Borrar**. Está solo en el detalle y no en el listado, para que el barbero vea de quién se trata antes de borrarlo.

Un link común haría GET, así que el botón es un formulario chico que envía a `clientes.destroy` con `@csrf` y `@method('DELETE')`. Antes de enviarse, `onsubmit="return confirm(...)"` pregunta "¿Seguro que querés borrar a …? También se borran todos sus turnos." Si el usuario cancela, `confirm()` devuelve `false` y el formulario no se envía. El nombre se pasa al JavaScript con `@js(...)`, para que un nombre con comillas no rompa el código.

`ClienteController@destroy` todavía está vacío.

### Alertas (mensajes flash)

`resources/views/partials/alertas.blade.php` muestra los mensajes que deja un controlador después de una acción, como "Cliente creado correctamente". El layout lo incluye arriba del contenido de cada página.

Un mensaje flash se guarda en la sesión y dura una sola carga de página: se muestra después del redirect y desaparece al recargar.

Hay dos tipos, leídos con la directiva `@session`:

| Clave en la sesión | Alerta de Bootstrap | Uso                 |
|--------------------|---------------------|---------------------|
| `success`          | `alert-success` (verde) | Acción exitosa  |
| `error`            | `alert-danger` (rojo)   | Algo salió mal  |

Las dos tienen la X para cerrarlas (`alert-dismissible`). Si no hay mensaje, no se muestra nada.

Desde un controlador se mandan así:

```php
return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente');
return back()->with('error', 'No se pudo cancelar el turno');
```

## Datos de prueba (factories y seeders)

Los datos falsos salen en castellano argentino porque `.env` tiene `APP_FAKER_LOCALE=es_AR`.

Para cargar la base desde cero con datos de prueba:

```bash
php artisan migrate:fresh --seed
```

Esto borra todas las tablas y las vuelve a crear, así que no lo uses en una base con datos reales.

### Factories

- **`ClienteFactory`** (`database/factories/ClienteFactory.php`): nombre y apellido argentinos sacados de una lista provisoria de 30 nombres y 30 apellidos definida en el mismo factory, teléfono de Buenos Aires con formato `11-####-####` y email en el 70% de los casos (el resto queda vacío). El email se arma con el nombre, sin tildes, a veces con dos cifras y con un dominio común, por ejemplo `lautaro.gomez94@gmail.com`.
- **`TurnoFactory`** (`database/factories/TurnoFactory.php`): fecha entre un mes atrás y un mes adelante, hora entre las 9:00 y las 19:30 cada media hora, servicio al azar y notas en el 30% de los casos. Si no le pasás un cliente, crea uno nuevo. Por defecto el estado es `pendiente`, y tiene los estados `pendiente()`, `completado()` y `cancelado()`:

```php
Turno::factory()->for($cliente)->completado()->create();
```

### Seeders

`DatabaseSeeder` ejecuta, en este orden:

1. **`ClienteSeeder`:** crea 20 clientes.
2. **`TurnoSeeder`:** a cada cliente le crea entre 1 y 4 turnos. Los turnos de días pasados quedan `completado` o `cancelado` (dos de cada tres completados), y los de hoy en adelante quedan `pendiente`.

Además crea el usuario `test@example.com` que viene con Laravel.
