# Barber Baires — DESIGN.md

Guía de diseño para implementar la app de turnos de **Barber Baires** (barbería en Palermo, CABA).
Este archivo es la fuente de verdad visual. En `pantallas/` están las 5 pantallas diseñadas como referencia.

> **Sobre los archivos `.dc.html`:** son HTML con un formato de plantilla propio del editor de diseño (`<x-dc>`, `{{variable}}`, `<sc-for>`, `<sc-if>`, `class Component extends DCLogic`). **No hay que copiar ese runtime.** Usalos como referencia exacta de estructura, estilos inline, textos y comportamiento. Después traducilos al stack del proyecto (React, Vue, plain HTML, lo que sea), respetando los tokens de abajo.

---

## 1. Personalidad

- Editorial, industrial, de cartel. Tipografía condensada **gigante** como protagonista.
- Fondo gris cálido, negro para bloques y estructura, **naranja solo para la acción principal** y algún acento.
- **Sin bordes redondeados** (radio 0 en todo, salvo avatares circulares en el header del panel).
- Sin sombras, sin degradés, sin vidrio. Se separa con **líneas de 1 px** y cambios de fondo.
- Iconos lineales (estilo Lucide), trazo 1.8 px, puntas cuadradas. Nunca emojis.

## 2. Colores

| Token | Hex | Uso |
|---|---|---|
| `--bg` | `#E3E2DE` | Fondo de página (gris cálido). |
| `--surface` | `#F5F4F1` | Tarjetas, tablas, modal, franja de filtros. |
| `--surface-hover` | `#EDECE8` | Hover de filas; pie del modal de reserva. |
| `--surface-muted` | `#D9D8D3` | Fondo de elementos desactivados, pill "cancelado/inactivo". |
| `--field` | `#FFFFFF` | Fondo de inputs y selects. |
| `--ink` | `#141414` | Texto principal, bloques negros, header y menú del panel, bordes fuertes. |
| `--ink-2` | `#2C2B29` | Párrafos sobre `--bg`. |
| `--ink-3` | `#3A3936` | Texto secundario. |
| `--ink-muted` | `#5A5955` | Metadatos, labels chicos (5.4:1 sobre `--bg`). |
| `--ink-on-dark` | `#E3E2DE` | Texto sobre negro. |
| `--ink-on-dark-muted` | `#B8B6B0` | Texto secundario sobre negro. |
| `--line` | `#C9C7C1` | Separadores internos del modal. |
| `--line-soft` | `#D9D8D3` | Separador entre filas de tabla. |
| `--line-field` | `#8A8883` | Borde de inputs. |
| `--dark-2` | `#2A2927` | Hover del menú oscuro, tarjetas oscuras del Home. |
| `--dark-3` | `#3A3936` | Placeholders de fotos, iniciales de fondo. |
| `--orange` | `#F2540A` | **Acción principal** (botones NUEVO TURNO / RESERVAR / CONFIRMAR), texto naranja sobre negro, foco. |
| `--orange-text` | `#D9480A` | Naranja como **texto grande** sobre `--bg` (3.3:1, solo ≥ 24 px). |
| `--ok-bg` / `--ok` | `#DCE8DD` / `#1E6B3A` | Estado atendido / activo / confirmado. |
| `--bad-bg` / `--bad` | `#F5DEDA` / `#A3261A` | Estado ausente. |

**Reglas**
- Texto sobre naranja: siempre `#141414` (5.3:1). Nunca blanco.
- El naranja **no** se usa para errores ni para "ausente" (para eso existe `--bad`), así no se confunden.
- Los estados nunca van solo por color: siempre llevan **ícono o símbolo + texto** (✓ Atendido, ✕ Ausente, · Pendiente).
- Foco de teclado: `outline: 2px solid #F2540A; outline-offset: 2–3px`.

## 3. Tipografía

```html
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
```

| Rol | Familia | Peso | Tamaño | Notas |
|---|---|---|---|---|
| Display hero (Home) | Big Shoulders Display | 900 | `clamp(96px, 13.5vw, 196px)` | `line-height: .84`, MAYÚSCULAS |
| Título de pantalla (panel) | Big Shoulders Display | 900 | 56 px (Hoy: 72 px) | `line-height: .95` |
| Título de sección (Home) | Big Shoulders Display | 900 | 72 px | `line-height: .9` |
| Título de modal | Big Shoulders Display | 900 | 32 px | |
| Horas / precios / números | Big Shoulders Display | 800 | 18–40 px | `font-variant-numeric: tabular-nums` |
| Botón principal | Big Shoulders Display | 800 | 20–26 px | MAYÚSCULAS |
| Texto | Archivo | 400 | 15–17 px | `line-height: 1.55`, máx ~46–56 ch |
| Labels / botones secundarios | Archivo | 600 | 13–15 px | |
| Eyebrow | Archivo | 600 | 13 px | `letter-spacing: 2px`, MAYÚSCULAS |

Nunca texto de lectura por debajo de 12 px.

## 4. Espaciado y forma

- Base 4 px. Pasos habituales: 4, 8, 12, 16, 20, 24, 32, 40, 56, 96.
- Contenedor del Home: `max-width: 1320px`, padding lateral `clamp(20px, 3.5vw, 56px)`.
- Panel: padding del contenido `32px clamp(20px, 3vw, 40px)`.
- Separación entre secciones del Home: 96 px.
- **Radio: 0** en todo. Avatares del header: círculo.
- Alto mínimo de todo lo tocable: **44 px**.

## 5. Componentes

**Botón principal**: fondo `--orange`, texto `--ink`, Big Shoulders 800, MAYÚSCULAS, alto 44–72 px según contexto, ícono + opcional. Uno por pantalla.

**Botón de línea**: fondo transparente, borde `1.5px solid --ink`, Archivo 600 14 px, alto 44 px.

**Botón negro**: fondo `--ink`, texto `--ink-on-dark` (ej. "Atendido", "Dar turno", pestaña activa).

**Pill de estado**: `padding: 3px 10px; font: 600 13px Archivo;` + símbolo.
- Pendiente: transparente, borde `#8A8883`, texto `#3A3936`, "·"
- Atendido / Activo: `--ok-bg` + `--ok`, "✓" / "●"
- Ausente: `--bad-bg` + `--bad`, "✕"
- Cancelado / Inactivo: `#D9D8D3` + `#3A3936`, "–" / "○"

**Input / select**: alto 44 px, fondo blanco, borde `1px solid #8A8883`, radio 0, Archivo 15 px. Label arriba, Archivo 600 13–14 px.

**Tabla**: contenedor `--surface` con `overflow-x: auto`. Encabezado Archivo 500 13 px `--ink-muted` con línea inferior `1px --ink`. Filas con separador `1px --line-soft` y hover `--surface-hover`.

**Chips de filtro**: borde `1.5px --ink`; activo = fondo negro, texto claro (`aria-pressed`).

## 6. Pantallas

### Home (`Main.dc.html`): presentación de la barbería (público)
1. Header: logo "BARBER / BAIRES" (Big Shoulders 900, dos líneas), links Servicios · Equipo · Dónde estamos, botón negro "Reservar turno". Línea inferior 1 px negra.
2. Hero: "CORTE. BARBA. NAVAJA." gigante, "Navaja." en naranja sobre franja negra. Párrafo corto + botón naranja "RESERVAR". A la derecha, foto grande 4:5 en blanco y negro y dos fotos cuadradas (por ahora placeholders oscuros).
3. Servicios: título a la izquierda, lista a la derecha (nombre grande, detalle, duración, precio en naranja).
4. El equipo: 3 tarjetas oscuras 3:4 con retrato (placeholder), iniciales enormes de fondo, nombre, especialidad y "Reservar con X →".
5. Dónde estamos: bloque negro con "GORRITI 4850" en naranja gigante, barrio, horario y botón naranja "RESERVÁ TU TURNO".
6. Footer: © + link chico "Acceso barberos" → panel.

### Marco del panel (Hoy, Turnos, Clientes)
- **Barra superior** negra (64 px): logo, buscador oscuro, campana con punto naranja, avatar naranja con iniciales + nombre y rol.
- **Menú lateral** negro (~200 px): Hoy, Turnos, Clientes y, al fondo, "Ver sitio". Activo: fondo `#2A2927`, ícono naranja, texto claro.
- Contenido sobre `--bg`.
- En celular el menú se apila arriba del contenido.

### Hoy (`Hoy.dc.html`)
- Título "MIÉ **02** DIC" (el número en naranja) con flechas ← → para cambiar de día. Resumen + botón "NUEVO TURNO".
- Chips: Todos / Pendientes / Atendidos / Ausentes.
- Una columna por barbero: cabecera negra con el nombre y el conteo, tarjetas `--surface` con la hora grande, el pill de estado, el cliente y el servicio. Si está pendiente: botones "Atendido" (negro) y "Ausente" (línea). Las tarjetas ya resueltas bajan a `opacity: .7`. Huecos libres: caja con borde punteado "Libre · 15:30".

### Turnos (`Turnos.dc.html`)
- Eyebrow con la semana + título "TURNOS" + "NUEVO TURNO".
- Franja de filtros: Cliente (búsqueda), Fecha, Barbero, Estado.
- Tabla: Fecha, Hora (grande), Cliente, Servicio, Barbero, Precio (derecha), Estado. Paginación abajo.

### Clientes (`Clientes.dc.html`)
- Pestañas Todos / Frecuentes (≥ 10 visitas) / Inactivos; a la derecha el total y los nuevos del mes.
- Título "CLIENTES" + "NUEVO CLIENTE" (naranja) + "Importar clientes" + "Exportar (Excel)" + filtro por barbero.
- Tabla: Foto (iniciales en cuadrado), Cliente, Celular, Email, Barbero, Visitas, Estado, Operación (historial / editar / borrar, íconos con `aria-label`), Acción ("Dar turno", botón negro chico).

### Reserva (`Reserva.dc.html`): modal del cliente
- Tarjeta `--surface` con borde 1 px negro, máx. 860 px.
- Header: cuadrado negro con tijera naranja, "RESERVÁ TU TURNO", dirección y horario, botón X.
- Columna izquierda: calendario del mes (lunes primero). Desactivados: días pasados, domingos, lunes y feriados. Hoy va subrayado en naranja y el día elegido en negro con número naranja. Debajo, la grilla de horarios (4 columnas), con los ocupados tachados.
- Columna derecha:
  - **Servicios con checkbox, se puede elegir más de uno.** Cada uno muestra duración y precio.
  - Select de barbero ("Cualquiera, el primero libre" por defecto).
  - Nombre y WhatsApp.
- Pie: resumen "Turno: Jueves 3 de diciembre, 15:30 · 60 min", **TOTAL** grande que suma los servicios marcados (con `aria-live`), "Cancelar" y "CONFIRMAR TURNO" (se desactiva si no hay servicio o el horario está ocupado).
- Estado confirmado: pill verde "✓ Turno confirmado", "TE ESPERAMOS, **MARTÍN.**", resumen y "Reservar otro turno".
- En pantallas angostas las dos columnas se apilan.

## 7. Datos de ejemplo (reemplazar por los reales)

- Barberos: Lucas Ferreyra (clásicos y tijera), Tomás Acuña (fades y diseños), Nico Pereyra (barbas y navaja).
- Servicios: Corte clásico 30 min $ 15.000 · Fade 40 min $ 17.000 · Barba completa 30 min $ 10.000 · Perfilado de cejas 10 min $ 4.000. (El Home también muestra el combo Corte + barba, 45 min, $ 22.000.)
- Dirección: Gorriti 4850, Palermo, CABA. Horario: martes a sábado, 9:30 a 20:00.
- Moneda: `n.toLocaleString('es-AR')` → `$ 15.000`.

## 8. Accesibilidad (obligatorio)

- Elementos reales: `<button>`, `<a href>`, `<input>` con `<label>`, `<table>` con `<th scope>`.
- Botones de solo ícono con `aria-label`. SVG decorativos con `aria-hidden="true"`.
- Selecciones con `aria-pressed` / `aria-selected` / `role="radio"`, según el caso.
- Contraste de texto ≥ 4.5:1 (los pares de la tabla de colores ya cumplen). El naranja como texto, solo en tamaños grandes.
- Todo usable con teclado y con foco visible.
- Respetar `prefers-reduced-motion` si se agregan animaciones.
