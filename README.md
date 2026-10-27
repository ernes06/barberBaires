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
- **Métodos para cambiar el estado** (guardan el cambio en la base de datos):
  - `estaPendiente()`: pone el estado en `pendiente`.
  - `cancelar()`: pone el estado en `cancelado`.
  - `completar()`: pone el estado en `completado`.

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
