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
- **GitHub Desktop** para commits. Repo privado por ahora (se hace público al cerrar la Fase 4).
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

**turnos**: `id`, `cliente_id` (FK a clientes con **`restrictOnDelete`**), `fecha` (date), `hora` (time), `servicio` (enum), `estado` (enum: `pendiente` por defecto, `completado`, `cancelado`), `notas` (opcional), timestamps.

- Servicios: `corte`, `barba`, `corte_barba` y `color` (verificar que coincidan migración, factory, validación y vistas).
- Relación: `Cliente` **hasMany** `Turno`; `Turno` **belongsTo** `Cliente`.
- `Turno` tiene cast `fecha => date` y los métodos `estaPendiente()` (devuelve bool), `cancelar()` y `completar()` (solo actúan si está pendiente).

## Decisiones y convenciones

- Controladores de recursos con `Route::resource` y rutas con nombre (`route('clientes.index')`, etc.).
- Validación en **Form Requests** con mensajes en español: `StoreClienteRequest` y `UpdateClienteRequest` (este **hereda** del Store y cambia la regla `unique` del email para ignorar al cliente editado con `Rule::unique(...)->ignore($this->route('cliente'))`).
- Guardar siempre con `$request->validated()`, nunca `$request->all()`.
- Mensajes flash con las claves **`success`** y **`error`** (los lee `partials/alertas.blade.php`).
- Borrar un cliente con turnos: el controlador lo frena con `$cliente->turnos()->exists()` y `back()->with('error', ...)`, y la base lo frena también con `restrictOnDelete`.
- Formularios compartidos en un partial `_form.blade.php` (con `old('campo', $valorActual)`).
- Evitar N+1 con `with()` (por ejemplo, `Turno::with('cliente')`).
- Turnos superpuestos: `Rule::unique('turnos', 'hora')` con `whereDate('fecha', ...)` y estado distinto de `cancelado` (`whereDate` y no `where`, para que funcione también en SQLite, la base de los tests).
- Acciones que no son CRUD (cancelar, completar, hoy) van como rutas extra **antes** del `Route::resource`.
- Todo pide login (grupo `auth` en `routes/web.php`); `/login` y su POST van en el grupo `guest`. Login propio en `LoginController`, sin Breeze ni npm, con límite de 5 intentos por minuto (`RateLimiter`).
- Traducciones propias en `lang/es` (paginación) y `lang/es.json`.
- Diseño: `DESIGN.md` es la fuente de verdad. Tokens (colores, fuentes) como variables CSS en `public/css/app.css`, cargado después de Bootstrap (sin Vite). Íconos con el componente `<x-icono nombre="..." />`. Radio 0, sin sombras, naranja solo para la acción principal.
- Vistas: layout en `resources/views/layouts`, parciales en `resources/views/partials` (navbar con link activo y `aria-current`, alertas).
- Estilo: comillas simples, espacio después de coma, indentación consistente (se formateará con Pint en la Fase 8).
- Factories: `ClienteFactory` con listas propias de nombres y apellidos argentinos, email armado desde el nombre (sin tildes, 70% de los clientes) y teléfono `11-####-####`. El seeder crea 15 clientes con 1 a 3 turnos cada uno.

## Roadmap

**Fase 0: Preparación** ✅
- [x] Laravel instalado, base `barberia` creada, `.env` configurado
- [x] Repo en GitHub (privado) y primer commit
- [x] Proyecto funcionando en la segunda PC
- [ ] `.env.example` con la configuración de MySQL e idioma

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

**Fase 4: CRUD de Turnos** ✅ (falta pasar el repo a público)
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
- [ ] Pasar el repo a público

**Fase 5: Mejoras** ✅
- [x] Vista "Turnos de hoy"
- [x] Filtros por fecha y estado (mostrar primero los próximos)
- [x] Buscador de clientes
- [x] Paginación
- [x] Badges de color por estado

**Fase 6: Login** (opcional) ✅
- [x] Login del barbero, rutas protegidas y usuario de prueba (`barbero@barberbaires.test` / `password`)

**Fase 7: Diseño** ← estás acá
- [ ] Aplicar la identidad visual en todas las pantallas (según `DESIGN.md`): ✔ tokens en `public/css/app.css`, ✔ marco del panel, ✔ Clientes · falta Hoy, Turnos, formularios y detalles
- [ ] Inicio con más presencia (portada, resumen del día)
- [ ] Revisar consistencia de listados, formularios y tarjetas
- [ ] Probar en celular

**Fase 8: Calidad**
- [ ] Formatear con Pint
- [ ] Tests básicos (crear cliente, no superponer turnos, no borrar cliente con turnos)

**Fase 9: Presentación en GitHub**
- [ ] README completo: descripción, capturas, tecnologías, diagrama de la base, instalación, usuario de prueba, requisito PHP 8.3+
- [ ] Descripción y etiquetas del repo
- [ ] Demo online (opcional)

**Versión 2:** barberos, servicios con precio y duración, calendario semanal, recordatorios por email.
