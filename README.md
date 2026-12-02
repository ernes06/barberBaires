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
php artisan migrate --seed
```

`--seed` carga datos de prueba y el usuario para entrar (ver [Login](#login)).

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
| `cliente_id` | bigint        | Clave foránea a `clientes.id`. La base no deja borrar un cliente que tiene turnos (`restrictOnDelete`) |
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
  - `proximoTurno()`: el turno pendiente más cercano, de hoy en adelante (`hasOne`, ordenado por fecha y hora). Si no tiene ninguno, es `null`.
- **Clientes frecuentes:** la constante `VISITAS_FRECUENTE` (10) y el scope `frecuentes()`, que filtra los clientes con al menos 10 turnos completados: `Cliente::frecuentes()->get()`.
- **`iniciales()`:** las iniciales del nombre, para el cuadrado de la tabla ("Lautaro Gómez" → "LG").

```php
$cliente->turnos; // todos los turnos del cliente
```

### `Turno` (`app/Models/Turno.php`)

- **Campos asignables (`$fillable`):** `cliente_id`, `fecha`, `hora`, `servicio`, `estado`, `notas`
- **Relaciones:**
  - `cliente()`: cada turno pertenece a un cliente (`belongsTo`).
- **Casts:** `fecha` se convierte a fecha (Carbon), así que se puede usar `$turno->fecha->format('d/m/Y')`.
- **Constantes:**
  - `SERVICIOS`: clave del servicio → nombre legible. Las claves son los valores del enum de la migración.
  - `HORARIOS`: los horarios de atención, cada media hora de `09:00` a `19:30`. Los usan el select del formulario, la validación y el factory.
  - `ESTADOS`: clave del estado → nombre legible.
  - `COLORES_ESTADO`: clave del estado → clase de Bootstrap del badge.
- **Para mostrar en las vistas:**
  - `nombreServicio()`: el servicio con un nombre legible (`corte_barba` → "Corte y barba"). Los nombres están en la constante `Turno::SERVICIOS`.
  - `nombreEstado()`: el estado con un nombre legible (`pendiente` → "Pendiente").
  - `colorEstado()`: la clase de Bootstrap del badge del estado (`pendiente` amarillo, `completado` verde, `cancelado` gris). Están en `Turno::COLORES_ESTADO`.
  - `horaCorta()`: la hora sin segundos (`14:30:00` → `14:30`), o `null` si el turno todavía no tiene hora.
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

La ruta `/` (con nombre `inicio`, en `routes/web.php`) muestra `resources/views/inicio.blade.php`, que usa el layout principal. Tiene el título de la barbería y dos botones: **Ver turnos** (`turnos.index`) y **Ver clientes** (`clientes.index`).

La vista `welcome.blade.php` que trae Laravel sigue en el proyecto, pero ya no la usa ninguna ruta.

## Diseño

La guía visual está en `DESIGN.md` (colores, tipografías, componentes y pantallas). Se aplica pantalla por pantalla: por ahora están rediseñados el **marco del panel** y la pantalla de **Clientes**. Las demás pantallas ya usan los colores, las fuentes y los bordes rectos, pero todavía conservan su estructura de Bootstrap.

### Estilos (`public/css/app.css`)

Un CSS propio, sin Vite ni npm, que el layout carga con `asset('css/app.css')` **después** de Bootstrap, para poder pisar sus estilos.

- **Tokens:** los colores del `DESIGN.md` son variables CSS en `:root` (`--bg`, `--surface`, `--ink`, `--orange`, `--ok`, `--bad`, etc.), igual que las dos tipografías (`--font-display` y `--font-text`). Para cambiar un color, se cambia en un solo lugar.
- **Bootstrap con nuestros tokens:** sus variables (`--bs-body-bg`, `--bs-border-radius`, etc.) apuntan a los tokens. Así, lo que todavía usa clases de Bootstrap también toma el fondo gris cálido, las fuentes nuevas y radio 0.
- **Componentes:** `.btn-bb` con sus variantes `-primario` (naranja, uno por pantalla), `-linea`, `-negro` y `-chico`; `.btn-icono` para botones de solo ícono; `.pill-*` para los estados; `.tabla-bb`; `.pestana`; y las clases del marco del panel.
- **Foco de teclado:** contorno naranja de 2 px en todo lo que se puede enfocar.

Las tipografías **Big Shoulders Display** (títulos, números y botón principal) y **Archivo** (texto) se cargan desde Google Fonts en el layout.

### Íconos (`<x-icono>`)

`resources/views/components/icono.blade.php` es un componente Blade con íconos lineales estilo Lucide (trazo 1.8, puntas cuadradas):

```blade
<x-icono nombre="clientes" />
```

Nombres disponibles: `reloj`, `calendario`, `clientes`, `sitio`, `buscar`, `historial`, `editar`, `borrar`, `mas` y `salir`. Los íconos llevan `aria-hidden="true"`: lo que hace el botón lo dice su texto o su `aria-label`.

### Layout principal

`resources/views/layouts/app.blade.php` es la plantilla base. Carga Bootstrap 5.3.8 desde el CDN de jsDelivr, las tipografías de Google Fonts y `css/app.css`.

- **Con la sesión iniciada** (`@auth`) arma el marco del panel: la barra superior, el menú lateral y el contenido.
- **Sin sesión** (el login) muestra solo el contenido, centrado.

Deja dos secciones para completar:

- `title`: el título de la pestaña. Si no se define, queda `BarberBaires`.
- `content`: el contenido de la página.

```blade
@extends('layouts.app')

@section('title', 'Turnos')

@section('content')
    <h1>Turnos</h1>
@endsection
```

Como Bootstrap y las fuentes vienen de un CDN, no hace falta correr `npm run dev`, pero sí tener conexión a internet.

### Marco del panel

- **Barra superior** (`partials/navbar.blade.php`), negra, de 64 px:
  - El logo "BARBER / BAIRES", que lleva al inicio.
  - Un buscador oscuro que busca clientes (envía `?buscar=` a `clientes.index`).
  - El avatar naranja con las iniciales, el nombre y el rol del usuario.
  - El botón para cerrar sesión: un `POST` a `logout`, con ícono y `aria-label`.
- **Menú lateral** (`partials/menu.blade.php`), negro, de 200 px: **Hoy**, **Turnos**, **Clientes** y, al fondo, **Ver sitio** (el inicio).
  - El link de la sección actual lleva `aria-current="page"`, y el CSS lo marca con fondo `--dark-2` y el ícono en naranja. Como `turnos.hoy` también entra en `turnos.*`, Turnos la excluye, para que no queden dos links activos.
  - En pantallas grandes, la barra y el menú quedan fijos al hacer scroll.
  - En celular, el menú se apila arriba del contenido, como una fila que se desliza.

Las rutas de clientes y turnos se registran en `routes/web.php` con `Route::resource(...)`, que crea las 7 rutas (index, create, store, show, edit, update, destroy) de cada uno.

### Listado de clientes

La ruta `/clientes` (`clientes.index`) la atiende `ClienteController@index`, que trae los clientes ordenados del más nuevo al más viejo, de a 15 por página, y muestra `resources/views/clientes/index.blade.php`.

- **Arriba:**
  - Las pestañas **Todos** y **Frecuentes** (`?pestana=frecuentes`: clientes con 10 visitas o más), cada una con su cantidad.
  - A la derecha, el total de clientes y los nuevos del mes.
- **Encabezado:** el título **CLIENTES** y el botón naranja **NUEVO CLIENTE**.
- **Tabla** (dentro de `.tabla-bb`, que en el celular se desliza de costado):

| Columna | Qué muestra |
|---------|-------------|
| (iniciales) | Cuadrado oscuro con las iniciales del cliente |
| Cliente | Nombre (link al detalle) y "Desde dic. 2026" |
| Celular | El teléfono |
| Email | El email, o un guion si no tiene |
| Visitas | Cuántos turnos completados tiene. Sale de `withCount(['turnos as visitas' => ...])`, que los cuenta en la misma consulta |
| Próximo turno | Día y hora del turno pendiente más cercano, o un guion. Se trae con `with('proximoTurno')`, para no hacer una consulta por fila |
| Operación | Íconos de historial (detalle del cliente), editar y borrar (con confirmación), cada uno con `aria-label` |
| Acción | Botón negro **Dar turno**, que abre el formulario de turnos con el cliente ya elegido |

- **Buscador:** está en la barra superior y busca en el nombre, el teléfono y el email (`?buscar=lautaro`). Las tres condiciones van agrupadas en un `where(function ...)`, para que los `orWhere` no se mezclen con otras condiciones de la consulta. Cuando hay búsqueda, arriba de la tabla aparece "Resultados para …" con un link para limpiarla. Las pestañas la conservan.
- **Paginación:** abajo de la tabla, con `$clientes->links()`. `withQueryString()` hace que los links de página conserven la pestaña y la búsqueda.
- **Tabla vacía:** dice que no hay coincidencias, que todavía no hay frecuentes o que todavía no hay clientes, según el caso.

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
- **Abajo:** el botón **Nuevo turno**, que abre el formulario de turnos con este cliente ya elegido (`turnos.create?cliente_id=…`), y una tabla con los turnos del cliente, del más nuevo al más viejo: fecha (`d/m/Y`), hora sin segundos (`14:30`), servicio, estado y un botón **Ver** que lleva al detalle del turno.
  - El servicio, el color del estado y la hora salen de los métodos `nombreServicio()`, `colorEstado()` y `horaCorta()` del modelo `Turno`.
  - Si no tiene turnos, la tabla dice "Este cliente todavía no tiene turnos".

#### Botón Borrar

En el pie de la card del detalle, a la derecha, está el botón **Borrar**. Está solo en el detalle y no en el listado, para que el barbero vea de quién se trata antes de borrarlo.

Un link común haría GET, así que el botón es un formulario chico que envía a `clientes.destroy` con `@csrf` y `@method('DELETE')`. Antes de enviarse, `onsubmit="return confirm(...)"` pregunta "¿Seguro que querés borrar a …?" Si el usuario cancela, `confirm()` devuelve `false` y el formulario no se envía. El mensaje va en el atributo `data-confirm` (con `{{ }}`, que escapa el nombre) y el JavaScript lo lee con `this.dataset.confirm`. Así un nombre con comillas no rompe el código y el editor no marca errores en el `onsubmit`.

`ClienteController@destroy` no deja borrar un cliente que tiene turnos: vuelve al detalle con el error "No se puede eliminar un cliente con turnos registrados." Si no tiene turnos, lo borra y redirige al listado con "Cliente eliminado correctamente."

### Turnos

`TurnoController` maneja el CRUD de turnos, más dos acciones propias para cambiar el estado.

| Ruta | Nombre | Qué hace |
|------|--------|----------|
| `GET /turnos` | `turnos.index` | Listado de turnos, con filtros y paginación |
| `GET /turnos/hoy` | `turnos.hoy` | Los turnos de hoy |
| `GET /turnos/create` | `turnos.create` | Formulario de alta. Con `?cliente_id=5` el cliente 5 queda elegido |
| `POST /turnos` | `turnos.store` | Guarda el turno y va a su detalle |
| `GET /turnos/{turno}` | `turnos.show` | Detalle del turno |
| `GET /turnos/{turno}/edit` | `turnos.edit` | Formulario de edición (solo turnos pendientes) |
| `PUT /turnos/{turno}` | `turnos.update` | Guarda los cambios (solo turnos pendientes) |
| `DELETE /turnos/{turno}` | `turnos.destroy` | Borra el turno |
| `PATCH /turnos/{turno}/cancelar` | `turnos.cancelar` | Pasa el turno a cancelado |
| `PATCH /turnos/{turno}/completar` | `turnos.completar` | Pasa el turno a completado |

`turnos/hoy` está definida **antes** del `Route::resource`. Si estuviera después, Laravel la tomaría como `turnos/{turno}` con `hoy` como id, y daría 404.

Las rutas `cancelar` y `completar` usan los métodos `cancelar()` y `completar()` del modelo. Si el turno no está pendiente, vuelven a la página anterior con un mensaje de error.

#### Listado

`resources/views/turnos/index.blade.php`: el título **Turnos**, el botón **Nuevo turno** y una tabla con fecha (`d/m/Y`), hora (sin segundos), cliente (con link a su detalle), servicio, estado (badge de color) y acciones. En las acciones está **Ver** y, si el turno está pendiente, **Completar** y **Cancelar**. Los clientes se traen con `with('cliente')`, para no hacer una consulta por fila.

Arriba de la tabla hay filtros, que se envían por GET (quedan en la URL):

| Filtro | Valores | Qué hace |
|--------|---------|----------|
| `cuando` | `proximos` (por defecto), `pasados`, `todos` | Próximos: de hoy en adelante, del más cercano al más lejano. Pasados: antes de hoy, del más reciente al más viejo. Todos: del más nuevo al más viejo |
| `fecha` | una fecha | Solo los turnos de ese día, por hora. Tiene prioridad sobre `cuando` |
| `estado` | `pendiente`, `completado`, `cancelado` | Solo los turnos en ese estado |

Los filtros se validan en el controlador: un valor que no está en la lista vuelve con error. El botón **Limpiar** saca todos los filtros. Si ningún turno coincide, la tabla muestra "No hay turnos con estos filtros".

La tabla muestra 15 turnos por página, y los links de página conservan los filtros (`withQueryString()`).

#### Turnos de hoy

`resources/views/turnos/hoy.blade.php` (`turnos.hoy`, link **Hoy** del navbar) es la pantalla de trabajo del día: la fecha de hoy en castellano ("Sábado 28 de noviembre"), un resumen con cuántos turnos hay pendientes, completados y cancelados, y la tabla de los turnos de hoy ordenados por hora, con el teléfono del cliente, las notas y los botones Completar y Cancelar.

#### Formulario (crear y editar)

Los campos están en `resources/views/turnos/_form.blade.php`, compartido por `create.blade.php` y `edit.blade.php` (igual que en clientes). Las dos vistas reciben `$turno` (en create, un turno vacío) y `$clientes`, ordenados por nombre.

- **Cliente:** un select con nombre y teléfono.
- **Fecha:** un `input type="date"` con `min` en hoy, para que el navegador no deje elegir días pasados.
- **Hora:** un select con `Turno::HORARIOS`.
- **Servicio:** un select con `Turno::SERVICIOS`.
- **Notas:** opcional, hasta 1000 caracteres.

La opción elegida se marca con `@selected(old('campo', $turno->campo) == $valor)`. Así, si falla la validación queda lo que eligió el usuario, y en edit queda el dato actual.

#### Validación

`StoreTurnoRequest` (al crear) y `UpdateTurnoRequest` (al editar, hereda del primero), con mensajes en castellano:

| Campo | Reglas |
|-------|--------|
| `cliente_id` | Obligatorio y tiene que existir en `clientes` (`exists`) |
| `fecha` | Obligatoria, fecha válida, de hoy en adelante (`after_or_equal:today`) |
| `hora` | Obligatoria, uno de `Turno::HORARIOS` (`Rule::in`) y libre (ver abajo). Si el turno es para hoy, la hora no puede haber pasado |
| `servicio` | Obligatorio, una clave de `Turno::SERVICIOS` (`Rule::in`) |
| `notas` | Opcional, hasta 1000 caracteres |

**Sin turnos superpuestos:** la hora tiene que ser única entre los turnos de ese día que no estén cancelados:

```php
Rule::unique('turnos', 'hora')->where(function ($query) {
    $query->whereDate('fecha', $this->input('fecha'))->where('estado', '!=', 'cancelado');
});
```

Un turno cancelado deja la hora libre. `UpdateTurnoRequest` le agrega `->ignore($this->route('turno'))`, para que al editar un turno sin cambiarle la hora no choque consigo mismo. Se usa `whereDate` y no `where` porque Eloquent guarda la fecha como `2026-11-30 00:00:00`: MySQL la recorta (la columna es `date`), pero SQLite, la base de los tests, no.

#### Detalle

`resources/views/turnos/show.blade.php`: fecha, hora, badge del estado, cliente (con link y teléfono), servicio y notas. Abajo, los botones **Completar** y **Cancelar** (si está pendiente), **Editar** (si está pendiente), **Volver** y **Borrar** (con confirmación).

Los botones Completar y Cancelar están en el parcial `turnos/_acciones_estado.blade.php`, que se usa en el listado y en el detalle. Cada uno es un formulario chico con `@method('PATCH')`, y Cancelar pide confirmación.

### Paginación en castellano

`AppServiceProvider` llama a `Paginator::useBootstrapFive()`, para que los links de página usen las clases de Bootstrap 5. Los textos de la paginación vienen en inglés con Laravel. Las traducciones están en:

- `lang/es/pagination.php`: "Anterior" y "Siguiente".
- `lang/es.json`: "Mostrando 1 a 15 de 40 resultados".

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

## Login

Todo el sistema pide haber iniciado sesión: las rutas están dentro de un grupo con el middleware `auth`. Si alguien entra sin sesión a cualquier página, Laravel lo manda a `/login` (la ruta con nombre `login`). No hay registro de usuarios: el sistema es para el barbero, y el usuario se crea con el seeder.

**Usuario de prueba:** `barbero@barberbaires.test` / `password`.

| Ruta | Nombre | Middleware | Qué hace |
|------|--------|------------|----------|
| `GET /login` | `login` | `guest` | Formulario de login |
| `POST /login` | `login.store` | `guest` | Inicia la sesión |
| `POST /logout` | `logout` | `auth` | Cierra la sesión |

El middleware `guest` hace que, si ya iniciaste sesión, `/login` te mande al inicio.

`LoginController` (`app/Http/Controllers/LoginController.php`):

- **`store`** valida el email y la contraseña (con mensajes en castellano) y los prueba con `Auth::attempt()`. Si el usuario tildó **Recordarme**, la sesión dura aunque cierre el navegador. Si los datos son correctos:
  - Regenera la sesión (`session()->regenerate()`), para evitar la fijación de sesión.
  - Redirige con `redirect()->intended(...)`: vuelve a la página que se quería ver antes del login o, si no había ninguna, va a **Turnos de hoy**.
- Si los datos no son correctos, muestra "El email o la contraseña no son correctos." No dice cuál de los dos falló, para no dar pistas sobre qué emails existen.
- **Límite de intentos:** con `RateLimiter`, después de 5 intentos fallidos con el mismo email desde la misma IP, el login se bloquea un minuto ("Demasiados intentos. Probá de nuevo en N segundos."). Un login correcto reinicia la cuenta.
- **`destroy`** (Salir) cierra la sesión, la invalida, regenera el token CSRF y vuelve al login con el mensaje "Cerraste la sesión.". Es un `POST` con `@csrf`, no un link: así otra página no puede cerrarte la sesión con un simple link.

La vista es `resources/views/auth/login.blade.php`, una card centrada con el layout principal. El navbar muestra los links y, a la derecha, el nombre del usuario y el botón **Salir** solo con la sesión iniciada (`@auth`). En el login se ve solo la marca.

## Tests

```bash
php artisan test
```

Usan SQLite en memoria (lo configura `phpunit.xml`), así que no tocan la base `barberia`. Por ahora, `tests/Feature/ExampleTest.php` comprueba que sin sesión el inicio manda al login y que con sesión carga.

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

Además crea el usuario de prueba para entrar al sistema: **`barbero@barberbaires.test`**, contraseña **`password`**.
