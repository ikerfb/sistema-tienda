# Sistema de Gestión de Tienda

Aplicación web para administrar una tienda: inventario, compras, ventas y descuentos sobre una base de datos relacional en MySQL. Proyecto de la materia de Bases de Datos (febrero – junio 2026).

**Stack:** PHP · MySQL · PDO · Bootstrap

## Funcionalidades

- **Inventario:** consulta de productos por departamento y categoría, con existencias.
- **Compras:** registro de compras a proveedores que actualiza el stock.
- **Ventas:** registro de ventas por cliente y caja, con descuento de existencias.
- **Descuentos:** alta, edición y baja de descuentos por producto.
- **Transacciones con PDO** (`beginTransaction` / `commit` / `rollBack`) en compras, ventas y descuentos, para que una operación se guarde completa o no se guarde.

## Base de datos

Modelo relacional con llaves foráneas de 11 tablas: departamentos, categorías, productos, clientes, cajas, ventas, detalle de ventas, descuentos, proveedores, compras y detalle de compras.

- `SQL/tienda.v3.sql`: crea las tablas (versión final).
- `SQL/datos.v3.sql`: datos de ejemplo.
- Las versiones `v1` y `v2` muestran la evolución del modelo.

## Estructura

```
index.php        Menú principal
database.php     Conexión PDO (singleton)
inventario/      Consulta y baja de productos
compras/         Registro de compras
ventas/          Registro de ventas
descuentos/      CRUD de descuentos
SQL/             Esquema y datos
```

## Cómo ejecutarlo (XAMPP)

1. Copia la carpeta dentro de `htdocs/`.
2. Crea la base de datos `TC2005B_602_4_tienda` y ejecuta `SQL/tienda.v3.sql` y luego `SQL/datos.v3.sql`.
3. Ajusta usuario y contraseña en `database.php` si hace falta.
4. Abre `http://localhost/sistema-tienda/`.
