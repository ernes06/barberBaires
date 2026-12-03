# barberBaires

Sistema de turnos para una barbería, hecho con Laravel siguiendo el patrón MVC.
Es el **primer proyecto de portfolio** del autor: importan el código prolijo, los commits claros y un README completo.

## Cómo trabajar conmigo (leer antes de responder)

- **Yo escribo el código. Vos me guiás y revisás.** No escribas ni edites archivos del proyecto salvo que te lo pida explícitamente. Explicá qué hay que hacer, dame pistas (qué buscar en la documentación, qué método usar) y revisá lo que te paso.
- Si me trabo varias veces con lo mismo, podés mostrarme el código, pero explicando cada línea.
- Al revisar: primero lo que está bien, después lo que hay que corregir y por qué, y al final detalles menores de estilo.
- Respondé en **español rioplatense**, claro y directo. Estoy aprendiendo: si uso un concepto mal, explicámelo con un ejemplo simple.
- Cuando termino un paso, sugerime un **mensaje de commit** (summary corto en español, en presente: "Agrega...", "Corrige...").
- **Después de cada respuesta, mostrá el roadmap** (sección de abajo) con lo terminado tachado y una marca "← estás acá" en el paso actual. Si terminamos algo, actualizá también este archivo.

## Stack y entorno

- **Laravel 13.38** con **PHP 8.3+** (8.3.33 en la PC principal, 8.3.36 en la segunda). Laravel 13 **no** funciona con PHP 8.2.
- **MySQL** (Laragon). Base de datos: **`barberia`**, usuario `root`, sin contraseña.
- **Blade + Bootstrap 5.3.8 por CDN** (con `integrity`). No se usa Vite ni npm: el layout no tiene `@vite`.
- **Laragon** en las dos PCs. URL local: `http://barberbaires.test`. Proyecto en `C:\laragon\www\barberBaires`.
- En la segunda PC conviven **XAMPP (PHP 8.2)** y Laragon: nunca prendidos a la vez (mismos puertos 80 y 3306). En el Path del sistema, el PHP de Laragon está **por encima** de `C:\xampp\php`.
- **GitHub Desktop** para commits. Repo público: github.com/ernes06/barberBaires.
- Si Composer falla con *"certificate verify failed"* / *curl error 60*: suele ser **Avast** (escudo web / análisis HTTPS). El `php.ini` apunta `curl.cainfo` y `openssl.cafile` a `C:\laragon\etc\ssl\cacert.pem`, que tiene agregadas las raíces nuevas de Let's Encrypt (Root YE/YR).

### Idioma (`.env`)
```
APP_LOCALE=es
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=es_AR
```

### Instalar en otra PC
```
composer install
copy .env.example .env
php artisan key:generate
(ajustar las líneas DB_ del .env y crear la base `barberia`)
php artisan migrate --seed
```
Usar la terminal de Laragon o verificar antes con `php -v` que sea 8.3+.

## Modelo de datos

**clientes**: `id`, `nombre` (obligatorio), `telefono` (obligatorio, máx. 20), `email` (opcional, único a nivel validación), timestamps.

**barberos**: `id`, `nombre`, `especialidad` (opcional), timestamps.

**turnos**: `id`, `cliente_id` (FK a clientes con **`restrictOnDelete`**), `barbero_id` (FK a barberos, nullable, `nullOnDelete`), `fecha` (date), `hora` (time), `servicio` (string), `estado` (string: `pendiente` por defecto, `completado`, `ausente`, `cancelado`), `notas` (opcional), timestamps.

- `servicio` y `estado` empezaron como enum y se pasaron a string: los valores válidos viven en el modelo (`Turno::SERVICIOS`, `Turno::ESTADOS`) y los controla la validación.
- Servicios (con nombre, detalle, duración y precio en `Turno::SERVICIOS`): `corte`, `fade`, `fade_diseno`, `barba`, `corte_barba`, `cejas`.
- `completado` se muestra como **"Atendido"**.
- Horario: martes a sábado, 9:30 a 20:00 (`Turno::APERTURA`, `CIERRE`, `DIAS_ABIERTO`, `HORARIOS`).
- Relaciones: `Cliente` hasMany `Turno` (más `proximoTurno()` y `ultimoTurno()`); `Barbero` hasMany `Turno`; `Turno` belongsTo `Cliente` y `Barbero`.
- `Turno` tiene cast `fecha => date`, los métodos `estaPendiente()`, `cancelar()`, `completar()` y `marcarAusente()` (solo actúan si está pendiente) y `Turno::ocupado(...)`, que detecta superposiciones según la duración de cada servicio.
- `Cliente` tiene los scopes `frecuentes()` (10+ visitas), `activos()` e `inactivos()` (sin turnos en 90 días).

## Decisiones y convenciones

- Controladores de recursos con `Route::resource` y rutas con nombre (`route('clientes.index')`, etc.).
- Validación en **Form Requests** con mensajes en español: `StoreClienteRequest` y `UpdateClienteRequest` (este **hereda** del Store y cambia la regla `unique` del email para ignorar al cliente editado con `Rule::unique(...)->ignore($this->route('cliente'))`).
- Guardar siempre con `$request->validated()`, nunca `$request->all()`.
- Mensajes flash con las claves **`success`** y **`error`** (los lee `partials/alertas.blade.php`).
- Borrar un cliente con turnos: el controlador lo frena con `$cliente->turnos()->exists()` y `back()->with('error', ...)`, y la base lo frena también con `restrictOnDelete`.
- Formularios compartidos en un partial `_form.blade.php` (con `old('campo', $valorActual)`).
- Evitar N+1 con `with()` (por ejemplo, `Turno::with('cliente')`).
- Turnos superpuestos: `Turno::ocupado($fecha, $hora, $duracion, $barberoId, $ignorarId)`, llamado desde el `after()` de los Form Requests (`StoreTurnoRequest`, `UpdateTurnoRequest`, `ReservaRequest`). Compara intervalos en minutos por barbero, así un servicio de 45 min bloquea el horario siguiente. Usar `whereDate` y no `where` con fechas (en SQLite, la base de los tests, la fecha se guarda con hora).
- Acciones que no son CRUD (cancelar, completar, ausente, hoy, exportar, importar) van como rutas extra **antes** del `Route::resource`.
- Sitio público (`SitioController`: home `/`, `/reservar`, confirmación) sin login, con su layout `layouts/sitio`. Datos de la barbería en `config/barberia.php`.
- El panel pide login (grupo `auth` en `routes/web.php`); `/login` y su POST van en el grupo `guest`. Login propio en `LoginController`, sin Breeze ni npm, con límite de 5 intentos por minuto (`RateLimiter`). Ya logueado, `/login` lleva a `turnos.hoy` (`redirectUsersTo` en `bootstrap/app.php`).
- Zona horaria `America/Argentina/Buenos_Aires` en `config/app.php` (antes era UTC y la reserva creía que eran 3 horas más tarde).
- Nunca llamar a un método del modelo igual que una columna (por eso `Turno::horaDesdeMinutos()` y no `hora()`): Eloquent lo confunde con una relación.
- Traducciones propias en `lang/es` (paginación) y `lang/es.json`.
- Diseño: `DESIGN.md` es la fuente de verdad. Tokens (colores, fuentes) como variables CSS en `public/css/app.css`, cargado después de Bootstrap (sin Vite). Íconos con el componente `<x-icono nombre="..." />`. Radio 0, sin sombras, naranja solo para la acción principal. Capturas de referencia del diseño en `capturas/`; capturas reales de la app (para el README) en `docs/capturas/`. Fechas cortas en castellano con `App\Support\Fecha`.
- Vistas: layout en `resources/views/layouts`, parciales en `resources/views/partials` (navbar con link activo y `aria-current`, alertas).
- Estilo: comillas simples, espacio después de coma, indentación consistente. Formateado con Pint (preset `laravel`): correr `vendor/bin/pint` antes de commitear.
- Factories: `ClienteFactory` con listas propias de nombres y apellidos argentinos, email armado desde el nombre (sin tildes, 70% de los clientes) y teléfono `11-####-####`. Los seeders crean 3 barberos, 40 clientes y una agenda realista de unos 500 turnos sin superposiciones (60 días atrás a 3 semanas adelante), con 6 clientes inactivos y 4 nuevos del mes.

## Roadmap

**Fase 0: Preparación** ✅
- [x] Laravel instalado, base `barberia` creada, `.env` configurado
- [x] Repo en GitHub (privado) y primer commit
- [x] Proyecto funcionando en la segunda PC
- [x] `.env.example` con la configuración de MySQL e idioma

**Fase 1: Modelado de datos** ✅
- [x] Migraciones (con `restrictOnDelete`), modelos y relaciones
- [x] Métodos de estado en `Turno`
- [x] Idioma configurado
- [x] Factories y seeders

**Fase 2: Layout base** ✅
- [x] Plantilla Blade con Bootstrap, navbar, alertas y página de inicio
- [x] Identidad visual definida (se aplica en la Fase 7)

**Fase 3: CRUD de Clientes** ✅
- [x] index, create/store, show (con sus turnos), edit/update con `_form`, destroy con control de turnos
- [x] Form Requests con mensajes en español

**Fase 4: CRUD de Turnos** ✅
- [x] Controlador de recursos, rutas y link de la navbar
- [x] Listado con `with('cliente')`, ordenado por fecha y hora
- [x] Constantes `SERVICIOS` (clave → nombre legible) y `HORARIOS` en el modelo `Turno`
- [x] Crear: `create` pasa los clientes ordenados por nombre; `_form` con select de cliente, fecha (`min` hoy), select de hora y de servicio (`@selected`), notas
- [x] `StoreTurnoRequest`: `cliente_id` con `exists`, fecha `after_or_equal:today`, hora y servicio con `Rule::in`, notas opcional
- [x] Sin turnos superpuestos: hora única por fecha entre turnos no cancelados (`Rule::unique` con `where()`)
- [x] Editar con `UpdateTurnoRequest` (que ignore el propio turno)
- [x] Botones para cancelar y completar (rutas extra que usan los métodos del modelo)
- [x] Botón "Nuevo turno" desde el detalle del cliente
- [x] README básico
- [x] Pasar el repo a público

**Fase 5: Mejoras** ✅
- [x] Vista "Turnos de hoy"
- [x] Filtros por fecha y estado (mostrar primero los próximos)
- [x] Buscador de clientes
- [x] Paginación
- [x] Badges de color por estado

**Fase 6: Login** (opcional) ✅
- [x] Login del barbero, rutas protegidas y usuario de prueba (`barbero@barberbaires.test` / `password`)

**Fase 7: Diseño** ✅
- [x] Aplicar la identidad visual en todas las pantallas (según `DESIGN.md` y `capturas/`): tokens, marco del panel, Hoy, Turnos, Clientes, formularios, detalles y login
- [x] Inicio con más presencia: home pública (servicios, equipo, dónde estamos) y reserva online
- [x] Revisar consistencia de listados, formularios y tarjetas
- [x] Probar en celular (en un celular real por la red local; se corrigió la zona horaria)

**Extras que pidió el diseño** ✅
- [x] Barberos (tabla, relación con turnos, agenda por barbero)
- [x] Servicios con precio y duración; superposición según la duración
- [x] Estado "ausente"; clientes activos/inactivos
- [x] Importar clientes desde CSV y exportar para Excel
- [x] Reserva online pública con asignación del primer barbero libre

**Fase 8: Calidad** ✅
- [x] Formatear con Pint
- [x] Tests básicos (crear cliente, no superponer turnos, no borrar cliente con turnos): `tests/Feature/ClienteTest.php` y `TurnoTest.php`

**Fase 9: Presentación en GitHub** ✅
- [x] README completo: descripción, capturas reales (`docs/capturas/`), tecnologías, diagrama de la base (Mermaid), instalación, usuario de prueba, requisito PHP 8.3+
- [x] Descripción y etiquetas del repo
- [x] Logo, foto del local y fotos del equipo en la home (`public/img/`), con las capturas del README actualizadas
- [x] Demo online en Alwaysdata: https://barberbaires.alwaysdata.net (se resetea todos los días con una tarea programada: `migrate:fresh --seed --force`)

**Versión 2:** varios servicios en una misma reserva, feriados, calendario semanal, recordatorios por email/WhatsApp, fotos de cortes (fade, navaja) en el hero.
