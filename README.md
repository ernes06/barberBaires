<p align="center"><img src="public/img/logo.svg" alt="Barber Baires" width="320"></p>

# BarberBaires

**Sistema de turnos para una barbería**, hecho con Laravel siguiendo el patrón MVC.

![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14%20pasando-2E7D32)
![Licencia MIT](https://img.shields.io/badge/licencia-MIT-lightgrey)
[![Demo online](https://img.shields.io/badge/demo-online-F2540A)](https://barberbaires.alwaysdata.net)

Tiene dos partes:

- **Sitio público:** la página de la barbería (servicios con precios, equipo, dirección) y la **reserva online**. El cliente elige día, horario, servicio y barbero, sin crear una cuenta.
- **Panel de la barbería** (con login): la agenda del día por barbero, el listado de turnos con filtros y la gestión de clientes.

## 🔗 Probar la demo

**[barberbaires.alwaysdata.net](https://barberbaires.alwaysdata.net)**: no hace falta instalar nada.

- **Sitio público:** entrá y reservá un turno como si fueras un cliente.
- **Panel de la barbería:** link **Acceso barberos** (al pie de la home) con `barbero@barberbaires.test` / `password`.

> Es una demo con datos inventados: se puede crear, editar y borrar libremente. **Los datos vuelven a cero todos los días.**

![Agenda del día en el panel](docs/capturas/hoy.png)

## Capturas

| Home pública | Reserva online |
|---|---|
| ![Home pública](docs/capturas/home.png) | ![Reserva online](docs/capturas/reserva.png) |

| Turnos | Clientes |
|---|---|
| ![Listado de turnos con filtros](docs/capturas/turnos.png) | ![Listado de clientes](docs/capturas/clientes.png) |

<details>
<summary><b>Ver la home completa</b> (servicios, equipo y dirección)</summary>

![Home completa](docs/capturas/home-completa.jpg)

</details>

| Login | Reserva en el celular |
|---|---|
| ![Acceso barberos](docs/capturas/login.png) | <img src="docs/capturas/celular-reserva.png" alt="Reserva en el celular" width="260"> |

## Funcionalidades

- **Reserva online** con calendario, horarios libres calculados al momento y asignación automática del primer barbero libre.
- **Sin turnos superpuestos:** un barbero no puede tener dos turnos que se pisen, teniendo en cuenta cuánto dura cada servicio (un corte + barba de 45 min a las 10:00 bloquea también las 10:30).
- **Agenda del día** en columnas por barbero, con botones **Atendido** / **Ausente** y los huecos libres.
- **Listado de turnos** con filtros por cliente, período, barbero y estado, y el precio de cada servicio.
- **Clientes** con pestañas Todos / Frecuentes / Inactivos, buscador, historial, **importación desde CSV** y **exportación para Excel**.
- No deja borrar un cliente que tiene turnos (lo frenan el controlador y la base de datos).
- **Login** del barbero con límite de 5 intentos por minuto.
- Diseño propio y adaptado al celular. Accesible: foco visible, estados con texto y símbolo, `aria-label` en los botones de ícono.

## Tecnologías

| | |
|---|---|
| **Backend** | PHP 8.3, Laravel 13 (Eloquent, Form Requests, Route Model Binding, middleware `auth` / `guest` / `throttle`) |
| **Base de datos** | MySQL (SQLite en memoria para los tests) |
| **Frontend** | Blade, Bootstrap 5.3 por CDN y un CSS propio con variables (sin npm ni Vite). Un poco de JavaScript sin librerías en la reserva |
| **Calidad** | PHPUnit (tests de funcionalidad) y Laravel Pint (formato del código) |
| **Entorno** | Laragon en Windows, Git y GitHub. Demo publicada en [Alwaysdata](https://www.alwaysdata.com/) |

## Diagrama de la base de datos

```mermaid
erDiagram
    CLIENTES ||--o{ TURNOS : "tiene"
    BARBEROS |o--o{ TURNOS : "atiende"

    CLIENTES {
        bigint id PK
        string nombre
        string telefono
        string email "opcional, único"
        timestamp created_at
    }
    BARBEROS {
        bigint id PK
        string nombre
        string especialidad "opcional"
    }
    TURNOS {
        bigint id PK
        bigint cliente_id FK "restrictOnDelete"
        bigint barbero_id FK "nullable, nullOnDelete"
        date fecha
        time hora
        string servicio "corte, fade, barba..."
        string estado "pendiente, completado, ausente, cancelado"
        text notas "opcional"
    }
```

Un cliente tiene muchos turnos y un barbero atiende muchos turnos. Además está la tabla `users` de Laravel, para el login del panel. El detalle de cada tabla está más abajo, en [Base de datos](#base-de-datos).

## Instalación

**Requisitos:**
- **PHP 8.3 o superior** (Laravel 13 no funciona con PHP 8.2) y Composer.
- MySQL. El proyecto se desarrolló con [Laragon](https://laragon.org/).
- Conexión a internet: Bootstrap y las tipografías se cargan desde un CDN.

```bash
git clone <url-del-repo> barberBaires
cd barberBaires
composer install
cp .env.example .env          # en Windows (cmd): copy .env.example .env
php artisan key:generate
```

Creá una base de datos vacía llamada `barberia`. El `.env.example` ya apunta a ella con el usuario `root` sin contraseña, como viene Laragon; si tu MySQL es distinto, cambiá las líneas `DB_` del `.env`. Después:

```bash
php artisan migrate --seed
php artisan serve
```

Y entrá a `http://127.0.0.1:8000`. Con Laragon también anda en `http://barberbaires.test`.

`--seed` carga datos de prueba: 3 barberos, 40 clientes y una agenda de unos 500 turnos sin superposiciones, desde 60 días atrás hasta 3 semanas adelante.

### Usuario de prueba

Para entrar al panel (link **Acceso barberos**, al pie de la home):

| Email | Contraseña |
|---|---|
| `barbero@barberbaires.test` | `password` |

> La app usa la hora de Buenos Aires (`timezone` en `config/app.php`): la reserva tacha los horarios de hoy que ya pasaron según esa hora.

Si ya tenías la base cargada de antes, `php artisan migrate` agrega lo nuevo sin borrar nada, pero los turnos viejos quedan sin barbero. Para empezar de cero con la agenda de prueba completa: `php artisan migrate:fresh --seed` (**borra todos los datos**).

## Próximas mejoras

- Reservar varios servicios en un mismo turno.
- Feriados y días especiales.
- Calendario semanal en el panel.
- Recordatorios por email o WhatsApp.
- Fotos de cortes (fade, navaja) en la home.

## Licencia

[MIT](LICENSE).

---

# Documentación técnica

El resto del README explica cómo está hecho cada parte, para quien quiera leer el código.

## Base de datos

### Tabla `barberos`

| Columna | Tipo | Notas |
|---------|------|-------|
| `id` | bigint | Clave primaria |
| `nombre` | string | |
| `especialidad` | string | Opcional. Se muestra en la home ("Fades y diseños") |
| `created_at` / `updated_at` | timestamp | |

### Tabla `clientes`

| Columna | Tipo | Notas |
|---------|------|-------|
| `id` | bigint | Clave primaria |
| `nombre` | string | |
| `telefono` | string(20) | El WhatsApp. La reserva online lo usa para reconocer a un cliente que ya existe |
| `email` | string | Opcional (`nullable`); único a nivel validación |
| `created_at` / `updated_at` | timestamp | `created_at` es el "Cliente desde" |

### Tabla `turnos`

| Columna | Tipo | Notas |
|---------|------|-------|
| `id` | bigint | Clave primaria |
| `cliente_id` | bigint | Clave foránea a `clientes.id`. La base no deja borrar un cliente que tiene turnos (`restrictOnDelete`) |
| `barbero_id` | bigint | Clave foránea a `barberos.id`, opcional (`nullable`) para no romper los turnos de antes de que hubiera barberos. Si se borra un barbero, queda en `null` (`nullOnDelete`) |
| `fecha` | date | |
| `hora` | time | Formato `HH:MM:SS` |
| `servicio` | string(30) | Una clave de `Turno::SERVICIOS` (`corte`, `fade`, `fade_diseno`, `barba`, `corte_barba`, `cejas`) |
| `estado` | string(20) | `pendiente` (por defecto), `completado`, `ausente` o `cancelado` |
| `notas` | text | Opcional |
| `created_at` / `updated_at` | timestamp | |

Al principio `servicio` y `estado` eran `enum`. La migración `agrega_barbero_y_ausente_a_turnos` los pasó a `string`: la lista de valores válidos vive en el modelo (`Turno::SERVICIOS` y `Turno::ESTADOS`) y la controla la validación. Así, agregar un servicio o un estado no obliga a modificar la base.

## Modelos

### `Barbero` (`app/Models/Barbero.php`)

- **Relación:** `turnos()` (`hasMany`).
- `nombreCorto()`: el nombre de pila ("Lucas Ferreyra" → "Lucas"). `iniciales()`: "LF".
- `foto()`: la URL de `public/img/barberos/lucas.jpg` (el nombre de pila sin tildes, con `Str::slug`), o `null` si no existe ese archivo.
- `Barbero::primeroLibre($fecha, $hora, $duracion)`: el primer barbero (por id) que tiene libre ese horario, o `null` si están todos ocupados. Lo usa la reserva online cuando el cliente elige "Cualquiera".

### `Cliente` (`app/Models/Cliente.php`)

- **Campos asignables:** `nombre`, `telefono`, `email`.
- **Relaciones:**
  - `turnos()`: todos sus turnos (`hasMany`).
  - `proximoTurno()`: el turno pendiente más cercano, de hoy en adelante (`hasOne`).
  - `ultimoTurno()`: el turno no cancelado más reciente (o el próximo, si tiene uno agendado), con `hasOne()->ofMany(...)`. De ahí sale su **barbero habitual** en el listado.
- **Scopes** (filtros que se encadenan en una consulta):
  - `frecuentes()`: con al menos `VISITAS_FRECUENTE` (10) turnos atendidos.
  - `activos()` / `inactivos()`: con o sin algún turno (no cancelado) en los últimos `DIAS_INACTIVO` (90) días o más adelante. La condición está una sola vez, en `Cliente::turnosRecientes()`, y la usan los dos scopes y la columna Estado del listado.
- `iniciales()` ("Lautaro Gómez" → "LG") y `colorIniciales()`, que alterna negro, gris y naranja según el id, para que la tabla no sea monótona.

```php
Cliente::frecuentes()->count();
Cliente::inactivos()->get();
```

### `Turno` (`app/Models/Turno.php`)

- **Campos asignables:** `cliente_id`, `barbero_id`, `fecha`, `hora`, `servicio`, `estado`, `notas`.
- **Relaciones:** `cliente()` y `barbero()` (`belongsTo`).
- **Cast:** `fecha` se convierte a fecha (Carbon): `$turno->fecha->format('d/m/Y')`.
- **Constantes:**

| Constante | Qué tiene |
|-----------|-----------|
| `SERVICIOS` | Cada servicio con `nombre`, `detalle`, `duracion` (minutos) y `precio` (pesos) |
| `APERTURA` / `CIERRE` | `09:30` y `20:00` |
| `DIAS_ABIERTO` | Martes a sábado (`[2, 3, 4, 5, 6]`; para Carbon, 0 es domingo) |
| `HORARIOS` | Los horarios en que puede empezar un turno: cada media hora, de `09:30` a `19:30` |
| `ESTADOS` | Clave → nombre en pantalla. `completado` se muestra como **"Atendido"** |
| `PILLS_ESTADO` | Clase CSS y símbolo de cada estado (· pendiente, ✓ atendido, ✕ ausente, – cancelado) |

| Servicio | Duración | Precio |
|----------|----------|--------|
| Corte clásico (`corte`) | 30 min | $ 15.000 |
| Fade (`fade`) | 40 min | $ 17.000 |
| Fade + diseño (`fade_diseno`) | 50 min | $ 19.000 |
| Barba completa (`barba`) | 30 min | $ 10.000 |
| Corte + barba (`corte_barba`) | 45 min | $ 22.000 |
| Perfilado de cejas (`cejas`) | 10 min | $ 4.000 |

- **Para las vistas:** `nombreServicio()`, `duracion()`, `precio()`, `nombreEstado()`, `clasePill()`, `simboloEstado()` y `horaCorta()` (`14:30:00` → `14:30`).
- **Ayudas estáticas:** `Turno::pesos(15000)` → `"$ 15.000"`; `Turno::minutos('14:30')` → `870`; `Turno::horaDesdeMinutos(870)` → `"14:30"`; `Turno::abiertoEl($fecha)`.
- **`Turno::ocupado($fecha, $hora, $duracion, $barberoId, $ignorarId = null)`:** ¿ese barbero tiene algún turno no cancelado que se pise con ese horario? Pasa cada turno a minutos y compara intervalos: dos turnos se pisan si cada uno empieza antes de que termine el otro. Así, un corte + barba de 45 minutos a las 10:00 ocupa también las 10:30. `$ignorarId` sirve para no comparar un turno consigo mismo al editarlo.
- **Métodos de estado:** `estaPendiente()`, `cancelar()`, `completar()` y `marcarAusente()`. Los tres últimos solo actúan si el turno está pendiente.

> El método que convierte minutos en hora se llama `horaDesdeMinutos()` y no `hora()`: un método con el mismo nombre que una columna confunde a Eloquent, que lo toma como una relación.

### `App\Support\Fecha`

Fechas cortas en castellano para las pantallas: `Fecha::corta($fecha)` → "Mié 2/12", `Fecha::dia()` → "Mié", `Fecha::mes()` → "Dic", `Fecha::larga()` → "miércoles 2 de diciembre".

## Rutas

Todas están en `routes/web.php` y tienen nombre, así las vistas usan `route('...')`.

| Ruta | Nombre | Acceso | Qué hace |
|------|--------|--------|----------|
| `GET /` | `inicio` | público | Home de la barbería |
| `GET /reservar` | `reserva` | público | Formulario de reserva (`?mes=2026-12`, `?barbero=1`) |
| `POST /reservar` | `reserva.store` | público, máx. 10 por minuto por IP | Guarda la reserva |
| `GET /reservar/confirmado` | `reserva.confirmada` | público | Confirmación, justo después de reservar |
| `GET /login` · `POST /login` | `login` · `login.store` | solo sin sesión (`guest`) | Login del barbero |
| `POST /logout` | `logout` | con sesión | Cierra la sesión |
| `GET /turnos/hoy` | `turnos.hoy` | con sesión | Agenda del día (`?fecha=`, `?estado=`) |
| `PATCH /turnos/{turno}/completar` · `/ausente` · `/cancelar` | `turnos.completar` · `turnos.ausente` · `turnos.cancelar` | con sesión | Cambian el estado de un turno pendiente |
| `/turnos/...` | `turnos.*` | con sesión | CRUD de turnos (`Route::resource`) |
| `GET /clientes/exportar` | `clientes.exportar` | con sesión | Descarga el CSV para Excel |
| `GET` · `POST /clientes/importar` | `clientes.importar` · `clientes.importar.store` | con sesión | Importa clientes desde un CSV |
| `/clientes/...` | `clientes.*` | con sesión | CRUD de clientes (`Route::resource`) |

Las rutas extra (`turnos/hoy`, `clientes/exportar`, etc.) van **antes** del `Route::resource`. Si estuvieran después, Laravel tomaría `hoy` o `exportar` como el id de un turno o un cliente (`turnos/{turno}`) y daría 404.

## Sitio público

Usa su propio layout, `resources/views/layouts/sitio.blade.php`, sin el marco del panel. Los datos de la barbería (nombre, dirección, barrio, días, horario, cómo llegar y descripción) están en `config/barberia.php` y se leen con `config('barberia.direccion')`, etc. Así no quedan escritos en las vistas.

### Home (`sitio/home.blade.php`)

`SitioController@home`. De arriba hacia abajo:

1. **Encabezado:** el logo, links a las secciones (Servicios · Equipo · Dónde estamos) y el botón **Reservar turno**.
2. **Hero:** "CORTE. BARBA. NAVAJA." en tipografía gigante, la descripción y el botón **RESERVAR**. A la derecha, la foto del local (`public/img/local.jpg`), que ocupa todo el alto con `object-fit: cover`.
3. **Servicios:** sale de `Turno::SERVICIOS`, con detalle, duración y precio.
4. **El equipo:** una tarjeta por barbero, con su foto (`Barbero::foto()` busca `public/img/barberos/{nombre}.jpg`; si no hay, muestra las iniciales) y el link **Reservar con Lucas →**, que abre la reserva con ese barbero elegido.
5. **Dónde estamos:** la dirección en grande, el barrio, el horario y cómo llegar.
6. **Pie:** el link **Acceso barberos**, que lleva al login (o al panel, si ya iniciaste sesión).

### Reserva online (`sitio/reservar.blade.php`)

`SitioController@reservar` arma la página y `ReservaRequest` valida el envío.

- **Calendario del mes** (lunes primero). Solo se pueden elegir los días de hoy en adelante, hasta 60 días, que abra la barbería. Hoy deja de poder elegirse cuando pasa el último horario (19:30), y la página abre en el próximo día abierto. Los días pasados, los domingos y los lunes aparecen apagados. Hoy va subrayado en naranja y el día elegido en negro. Las flechas cambian de mes (`?mes=`).
- **Horarios:** la grilla de `Turno::HORARIOS`. Los ocupados aparecen **tachados**.
- **Servicio:** se elige uno (los combos, como Corte + barba, ya son un servicio).
- **Barbero:** "Cualquiera, el primero libre" o uno en particular.
- **Nombre y WhatsApp.**
- **Pie:** el resumen ("Turno: Jueves 3 de diciembre, 15:30 · Corte clásico · 30 min"), el **TOTAL** y **CONFIRMAR TURNO**, que se habilita cuando está todo completo.

**Cómo se calculan los horarios libres:** el controlador manda a la página, en JSON, los intervalos ocupados de cada barbero en cada día del mes (`{"2026-12-03": {"1": [[600, 645]]}}`, en minutos). Un script chico en la misma vista tacha los horarios según el día, la duración del servicio y el barbero elegidos:

- Con un barbero elegido, el horario está libre si ese barbero no tiene nada que se pise.
- Con "Cualquiera", está libre si al menos un barbero lo tiene libre.
- También tacha los horarios de hoy que ya pasaron y los que terminarían después del cierre.

El total se actualiza en una región con `aria-live`, para que los lectores de pantalla lo anuncien. Sin JavaScript el formulario funciona igual, porque el servidor valida todo de nuevo.

**Al confirmar** (`SitioController@guardarReserva`):

1. Si eligió "Cualquiera", se asigna `Barbero::primeroLibre(...)`.
2. El cliente se busca por su WhatsApp (`Cliente::firstOrCreate`): si ya existe, el turno queda a su nombre; si no, se crea.
3. Se crea el turno pendiente, con la nota "Reserva online".
4. Redirige a la confirmación, que muestra "✓ Turno confirmado · TE ESPERAMOS, MARTÍN." con el resumen. El id del turno viaja en la sesión, así que al recargar la confirmación vuelve a la reserva.

El `POST` tiene `throttle:10,1`: como máximo 10 reservas por minuto desde la misma IP, para frenar el spam.

## Panel de la barbería

Usa `resources/views/layouts/app.blade.php`. Todas sus rutas piden login.

### Marco

- **Barra superior** (`partials/navbar.blade.php`): el logo (lleva a Hoy), un buscador de clientes (envía `?buscar=` a `clientes.index`), el avatar con las iniciales y el nombre del usuario, y el botón para cerrar sesión (un `POST`, no un link).
- **Menú lateral** (`partials/menu.blade.php`): **Hoy**, **Turnos**, **Clientes** y, al fondo, **Ver sitio** (la home pública).
  - El link de la sección actual lleva `aria-current="page"`, y el CSS lo marca con el ícono en naranja. Como `turnos.hoy` también entra en `turnos.*`, Turnos la excluye, para que no queden dos links activos.
  - En pantallas grandes, la barra y el menú quedan fijos al hacer scroll. En celular, el menú se apila arriba como una fila que se desliza.

### Hoy (`turnos/hoy.blade.php`)

`TurnoController@hoy`. La agenda de un día (por defecto, hoy):

- **Título** "MIÉ **02** DIC" (el número en naranja), con flechas al día abierto anterior y al siguiente (saltan domingos y lunes) y, si no es hoy, un link para volver a hoy.
- **Resumen:** "10 turnos · 3 atendidos · 7 lugares libres" y el botón **NUEVO TURNO**, que abre el formulario con ese día elegido.
- **Filtros:** Todos / Pendientes / Atendidos / Ausentes (`?estado=`).
- **Una columna por barbero**, con su cabecera negra y el conteo. Cada turno es una tarjeta con la hora grande, el estado, el cliente (link al turno) y el servicio con su duración.
  - Si está pendiente, tiene los botones **Atendido** y **Ausente**.
  - Las que ya se resolvieron se ven más apagadas.
- **Huecos libres:** al pie de cada columna, "Libre · 13:00, 13:30 y 14:00". Son los horarios libres entre el primer turno del barbero y el final del último; si es hoy, solo los que todavía no pasaron.
- Si hay turnos viejos sin barbero, aparecen en una columna "Sin barbero".

### Turnos (`turnos/index.blade.php`)

`TurnoController@index`. Arriba, el período ("Semana del 2 al 8 de diciembre"), el título y **NUEVO TURNO**. Después, una franja de filtros que se aplican al cambiarlos:

| Filtro | Valores |
|--------|---------|
| Cliente (`buscar`) | Parte del nombre |
| Fecha (`periodo`) | Hoy · Esta semana (por defecto: hoy y los 6 días siguientes) · Próximos · Pasados · Todos |
| Barbero (`barbero_id`) | Todos o uno |
| Estado (`estado`) | Todos, Pendiente, Atendido, Ausente o Cancelado |

- **Tabla:** fecha ("Mié 2/12"), hora (link al turno), cliente (link a su ficha), servicio, barbero, precio y estado.
- **Orden:** lo que viene, del más cercano al más lejano; los pasados y "Todos", del más reciente al más viejo.
- **Pie:** "12 turnos esta semana" y los botones **Anterior** / **Siguiente** (15 por página, conservando los filtros).

Los filtros se validan en el controlador: un valor que no está en la lista vuelve con error.

**Formulario** (`turnos/_form.blade.php`, compartido por crear y editar):
- Cliente, barbero y servicio (con duración y precio: "Fade · 40 min · $ 17.000").
- Fecha (con `min` en hoy), hora y notas.
- `create` acepta datos ya elegidos por la URL (`?cliente_id=5&fecha=2026-12-04`): así funcionan "Dar turno" desde un cliente y "Nuevo turno" desde Hoy.

**Detalle** (`turnos/show.blade.php`):
- Hora y cliente en grande, más el estado.
- Una ficha con cliente, barbero, servicio, precio y notas.
- Los botones **Atendido**, **Ausente** y **Cancelar turno** (parcial `turnos/_acciones_estado.blade.php`), **Editar** (solo pendientes) y borrar (con confirmación).

### Clientes (`clientes/index.blade.php`)

`ClienteController@index`. De arriba hacia abajo:

- **Arriba:** las pestañas **Todos**, **Frecuentes** (10 visitas o más) e **Inactivos** (sin turnos en 90 días). A la derecha, "Clientes totales" y "Nuevos este mes".
- **Encabezado:** **NUEVO CLIENTE**, **Importar clientes**, **Exportar (Excel)** y un filtro por barbero (los clientes que se atendieron alguna vez con él).
- **Tabla:**

| Columna | De dónde sale |
|---------|---------------|
| Foto | Las iniciales en un cuadrado de color |
| Cliente, Celular, Email | La tabla `clientes` |
| Barbero | El del último turno (`with('ultimoTurno.barbero')`) |
| Visitas | Turnos atendidos, contados en la misma consulta con `withCount` |
| Estado | ● Activo / ○ Inactivo, con `withExists` y la misma condición que el scope |
| Operación | Historial, editar y borrar (íconos con `aria-label`; borrar pide confirmación) |
| Acción | **Dar turno**: el formulario de turnos con el cliente ya elegido |

- **Pie:** "Mostrando 15 de 40 clientes" y la paginación.
- **Búsqueda:** desde la barra superior, en nombre, teléfono y email. Las condiciones van agrupadas en un `where(function ...)`, para que los `orWhere` no se mezclen con los demás filtros. Las pestañas, el filtro y la paginación conservan la búsqueda.

**Exportar** (`ClienteController@exportar`): descarga `clientes-AAAA-MM-DD.csv` con nombre, teléfono, email, visitas y fecha de alta.
- Lleva BOM UTF-8 y usa `;` como separador, que es lo que espera Excel en castellano. Así se ven bien los acentos y cada dato cae en su columna.
- Se arma con `streamDownload`, sin guardar ningún archivo en el servidor.
- **Protegido contra la inyección de fórmulas:** si un nombre, teléfono o email empieza con `=`, `+`, `-` o `@` (lo que Excel ejecuta como fórmula), sale con un `'` adelante y Excel lo muestra como texto. Importa porque cualquiera puede cargar un nombre desde la reserva online.

**Importar** (`ClienteController@importar`, pantalla `clientes/importar.blade.php`): sube un CSV con las columnas nombre, telefono y email, en ese orden.
- La primera fila puede tener títulos.
- El separador puede ser coma o punto y coma (se detecta solo).
- Cada fila se valida con las mismas reglas y mensajes que `StoreClienteRequest`. Las válidas se guardan, y las que fallan se listan arriba de la tabla ("Fila 3 (sin nombre): El nombre es obligatorio.").

**Ficha del cliente** (`clientes/show.blade.php`):
- Iniciales y nombre en grande, y **DAR TURNO**.
- Celular, email, "cliente desde" y visitas.
- **Editar** y borrar.
- El **historial** de turnos con barbero, precio y estado.

`ClienteController@destroy` no deja borrar un cliente que tiene turnos: vuelve con el error "No se puede eliminar un cliente con turnos registrados." La base también lo impide (`restrictOnDelete`).

## Validación

Todo se valida en **Form Requests**, con mensajes en castellano. Se guarda siempre con `$request->validated()`, nunca con `$request->all()`.

### Clientes: `StoreClienteRequest` y `UpdateClienteRequest`

| Campo | Reglas |
|-------|--------|
| `nombre` | Obligatorio, hasta 255 caracteres |
| `telefono` | Obligatorio, hasta 20 caracteres |
| `email` | Opcional; si está, válido y sin repetir |

`UpdateClienteRequest` hereda del Store y solo cambia el `unique` del email, para ignorar al cliente que se está editando: `Rule::unique('clientes', 'email')->ignore($this->route('cliente'))`.

### Turnos: `StoreTurnoRequest` y `UpdateTurnoRequest`

| Campo | Reglas |
|-------|--------|
| `cliente_id` | Obligatorio, tiene que existir |
| `barbero_id` | Obligatorio, tiene que existir |
| `fecha` | Obligatoria, de hoy en adelante |
| `hora` | Obligatoria, una de `Turno::HORARIOS` |
| `servicio` | Obligatorio, una clave de `Turno::SERVICIOS` |
| `notas` | Opcional, hasta 1000 caracteres |

Además, en `after()` se revisan las reglas que necesitan varios campos juntos:
1. Que la barbería abra ese día (martes a sábado).
2. Si es hoy, que el horario no haya pasado.
3. Que el turno termine antes del cierre (19:30 + un corte + barba de 45 min terminaría 20:15: no se puede).
4. Que el barbero no tenga otro turno que se pise, con `Turno::ocupado(...)`.

`UpdateTurnoRequest` hereda del Store y le pasa el id del turno editado, para no compararlo consigo mismo.

### Reserva: `ReservaRequest`

- Las mismas reglas de día, horario, cierre y superposición que los turnos, más nombre y WhatsApp (solo números, espacios, `+`, `(`, `)` y guiones).
- Si no se eligió barbero, falla solo cuando **ningún** barbero tiene libre ese horario.
- Se puede reservar hasta 60 días para adelante (`ReservaRequest::DIAS_ADELANTE`).

## Login

No hay registro de usuarios: el panel es para la barbería, y el usuario se crea con el seeder (`barbero@barberbaires.test` / `password`).

`LoginController` (`app/Http/Controllers/LoginController.php`):

- **`store`:**
  - Valida email y contraseña y los prueba con `Auth::attempt()`. Con **Recordarme**, la sesión dura aunque se cierre el navegador.
  - Si los datos son correctos, regenera la sesión (contra la fijación de sesión) y redirige con `redirect()->intended(...)`: a la página que se quería ver antes del login o, si no había ninguna, a **Hoy**.
  - Si son incorrectos, dice "El email o la contraseña no son correctos.", sin aclarar cuál de los dos, para no dar pistas sobre qué emails existen.
- **Límite de intentos:** con `RateLimiter`, después de 5 intentos fallidos con el mismo email desde la misma IP, el login se bloquea un minuto.
- **`destroy`** (cerrar sesión): invalida la sesión, regenera el token CSRF y vuelve al login con "Cerraste la sesión.".

El middleware `guest` hace que, si ya iniciaste sesión, `/login` te mande al panel. Está configurado en `bootstrap/app.php` con `redirectUsersTo(...)`.

La vista (`auth/login.blade.php`) usa el layout del sitio público: el logo, la caja "ACCESO BARBEROS" y un link para volver al sitio.

## Diseño

El diseño es propio y las capturas de la app están en `docs/capturas/`.

- **Estilo:** editorial e industrial. Tipografía condensada gigante, fondo gris cálido, negro para la estructura y **naranja solo para la acción principal**.
- **Sin** bordes redondeados, sombras ni degradés: se separa con líneas de 1 px y cambios de fondo.

### Estilos (`public/css/app.css`)

Un CSS propio, sin Vite ni npm. Los dos layouts lo cargan con `asset('css/app.css')` **después** de Bootstrap, para poder pisar sus estilos.

- **Tokens:** los colores y las tipografías del diseño son variables CSS en `:root`: `--bg`, `--surface`, `--ink`, `--orange`, `--ok`, `--bad`, `--font-display`, `--font-text`, etc. Para cambiar un color, se cambia en un solo lugar.
- **Bootstrap con nuestros tokens:** sus variables (`--bs-body-bg`, `--bs-border-radius`, etc.) apuntan a los tokens. Así, lo que usa clases de Bootstrap también toma el fondo, las fuentes y el radio 0.
- **Componentes:**
  - Botones: `.btn-bb` con las variantes `-primario` (naranja, uno por pantalla), `-linea`, `-negro`, `-chico` y `-grande`, y `.btn-icono` para los de solo ícono.
  - Estados y navegación: `.pill-*`, `.segmentos` y `.pestana`.
  - Contenedores: `.tabla-bb`, `.ficha` y `.panel-form`.
  - Las clases de cada pantalla.
- **Logo y favicon:** en `public/img/` (`logo.svg` para fondo claro, `logo-sobre-negro.svg` para la barra del panel y `simbolo.svg` como favicon, más `favicon.ico` y `apple-touch-icon.png`).
- **Tipografías:** **Big Shoulders Display** (títulos, horas, precios y botón principal) y **Archivo** (texto), desde Google Fonts.
- **Accesibilidad:**
  - Foco de teclado visible (contorno naranja de 2 px).
  - Los estados nunca van solo por color: siempre llevan símbolo y texto.
  - Botones de solo ícono con `aria-label`, y `prefers-reduced-motion` respetado.

### Componentes y parciales

- **`<x-icono nombre="..." />`** (`components/icono.blade.php`): íconos lineales estilo Lucide, con trazo de 1.8 y puntas cuadradas. Llevan `aria-hidden="true"`, porque lo que hace el botón lo dice su texto o su `aria-label`. Hay `reloj`, `calendario`, `clientes`, `sitio`, `buscar`, `historial`, `editar`, `borrar`, `mas`, `salir`, `izquierda`, `derecha`, `flecha`, `flecha-izquierda`, `tijera`, `cerrar`, `subir` y `bajar`.
- **`turnos/_estado`:** el pill de estado de un turno (`@include('turnos._estado')`).
- **`partials/paginacion`:** el pie de los listados, con un texto a la izquierda y **Anterior** / **Siguiente** a la derecha. Recibe el paginador y el texto.
- **`partials/alertas`:** los mensajes flash. El controlador los manda con `->with('success', '...')` o `->with('error', '...')`, y duran una sola carga de página.

`lang/es/pagination.php` y `lang/es.json` traducen los textos de la paginación de Laravel, por si se usa `$paginas->links()`.

## Tests

```bash
php artisan test
```

Usan SQLite en memoria (lo configura `phpunit.xml`), así que no tocan la base `barberia`. Están en `tests/Feature`:

- `ExampleTest.php`: la home es pública, el panel sin sesión manda al login y con sesión carga.
- `ClienteTest.php`: se crea un cliente con datos válidos; sin nombre ni teléfono la validación lo frena; un cliente **con turnos no se puede borrar** (y uno sin turnos sí); el CSV exportado no deja fórmulas que Excel ejecute.
- `TurnoTest.php`: **no se superponen turnos**. Con un corte + barba (45 min) a las 10:00, no se puede reservar a las 10:00 ni a las 10:30 con el mismo barbero; sí a las 11:00, sí con otro barbero, y sí si el turno de las 10:00 se canceló.

Para ver cada test con su nombre: `php artisan test --testdox`.

## Estilo de código

El código PHP se formatea con [Laravel Pint](https://laravel.com/docs/pint) (viene con Laravel, preset `laravel`):

```bash
vendor/bin/pint --test   # muestra qué archivos cambiaría, sin tocarlos
vendor/bin/pint          # aplica el formato
```

## Demo online

Está en [Alwaysdata](https://www.alwaysdata.com/) (plan gratis, PHP 8.3 + MySQL), instalada por SSH:

```bash
git clone https://github.com/ernes06/barberBaires.git barberbaires
cd barberbaires
composer install --no-dev --optimize-autoloader
cp .env.example .env              # APP_ENV=production, APP_DEBUG=false, APP_URL y datos de la base
php artisan key:generate
php artisan migrate --seed --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

- El sitio apunta a la carpeta `public/`, así que el `.env` y el código no quedan a la vista.
- Faker está en `require` (no en `require-dev`) para poder cargar los datos de prueba con `--no-dev`.
- Una tarea programada corre `php artisan migrate:fresh --seed --force` todos los días, así la demo vuelve a cero.

## Datos de prueba (factories y seeders)

Los datos falsos salen en castellano argentino porque `.env` tiene `APP_FAKER_LOCALE=es_AR`.

```bash
php artisan migrate:fresh --seed
```

Esto **borra todas las tablas** y las vuelve a crear, así que no lo uses en una base con datos reales.

### Factories

- **`ClienteFactory`:** nombre y apellido de listas propias de nombres argentinos, teléfono `11-####-####` y email en el 70% de los casos, armado con el nombre y sin tildes (por ejemplo, `lautaro.gomez94@gmail.com`).
- **`BarberoFactory`:** nombre y una especialidad.
- **`TurnoFactory`:** crea su cliente y su barbero si no se los pasás; elige fecha, hora y servicio al azar y agrega notas en el 30% de los casos. Tiene los estados `pendiente()`, `completado()`, `ausente()` y `cancelado()`:

```php
Turno::factory()->for($cliente)->for($barbero)->completado()->create();
```

### Seeders

`DatabaseSeeder` crea el usuario de prueba y ejecuta, en este orden:

1. **`BarberoSeeder`:** Lucas Ferreyra (cortes clásicos y tijera), Tomás Acuña (fades y diseños) y Nico Pereyra (barbas y navaja).
2. **`ClienteSeeder`:** 40 clientes.
3. **`TurnoSeeder`:** arma una agenda creíble, desde 60 días atrás hasta 3 semanas adelante.
   - Solo carga los días que abre la barbería, con 2 a 4 turnos por barbero y por día, uno detrás del otro con huecos al azar y **sin superposiciones** (usa `Turno::ocupado`).
   - Los servicios más pedidos salen más seguido.
   - Los turnos que ya pasaron quedan atendidos (8 de cada 10), ausentes o cancelados; los que vienen, pendientes.
   - Separa 6 clientes **inactivos** (solo con turnos de hace más de 100 días) y 4 **nuevos** (dados de alta este mes).
   - Cada cliente queda dado de alta poco antes de su primer turno.
