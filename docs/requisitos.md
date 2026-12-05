# Análisis y requerimientos: TecnoStock

## 1. Contexto y problema
TecnoStock es un emprendimiento que vende accesorios tecnológicos. Registra
sus productos en una planilla, lo que ha causado códigos duplicados, errores
en las cantidades y poca claridad sobre el stock real.

**Objetivo:** construir una aplicación web sencilla que centralice el catálogo
de productos y sus movimientos de inventario, con la información íntegra y
fácil de usar para una persona no técnica.

## 2. Alcance

**Incluye:**
- Inicio de sesión del encargado de inventario.
- Gestión de productos: registrar, consultar, buscar, modificar y desactivar.
- Registro de entradas y salidas de existencias.
- Alerta visual de stock bajo.

**No incluye:**
- Registro de nuevos usuarios desde la aplicación (el usuario se crea previamente).
- Ventas, facturación, clientes ni proveedores.
- Varios roles de usuario.
- Eliminación física de productos.

## 3. Actor

| Actor | Responsabilidad principal |
|---|---|
| Encargado de inventario | Administra productos, categorías y movimientos de existencias. |

## 4. Requerimientos funcionales

| Código | Requerimiento |
|---|---|
| RF-01 | El sistema permite iniciar sesión con un usuario previamente registrado. |
| RF-02 | El sistema permite registrar productos con código, nombre, categoría, descripción, precio, stock actual y stock mínimo. |
| RF-03 | El sistema muestra el listado de productos. |
| RF-04 | El sistema permite buscar productos por nombre, código o categoría. |
| RF-05 | El sistema permite modificar el precio, la descripción, la categoría y las cantidades de un producto. |
| RF-06 | El sistema permite desactivar productos que ya no se comercializan. |
| RF-07 | El sistema permite registrar entradas y salidas de existencias. |
| RF-08 | El sistema muestra una alerta cuando el stock actual es menor que el stock mínimo. |

## 5. Requerimientos no funcionales

| Código | Requerimiento |
|---|---|
| RNF-01 | Funciona en un servidor local (XAMPP: Apache, PHP 8 y MySQL). |
| RNF-02 | Se desarrolla sin frameworks complejos: HTML5, Bootstrap, JavaScript, PHP y PDO. |
| RNF-03 | Todas las consultas a la base de datos usan consultas preparadas. |
| RNF-04 | Los datos se validan en el navegador (JavaScript/HTML) y se vuelven a validar en el servidor (PHP). |
| RNF-05 | Las contraseñas se guardan con `password_hash()`, nunca como texto. |
| RNF-06 | Los errores técnicos no se muestran al usuario. |
| RNF-07 | La interfaz es clara y responsiva (Bootstrap) para un usuario no técnico. |

## 6. Reglas de negocio

| Código | Regla |
|---|---|
| RN-01 | El código de producto no puede repetirse. |
| RN-02 | El precio, el stock actual, el stock mínimo y la cantidad de un movimiento no pueden ser negativos. |
| RN-03 | Todo movimiento registra fecha, tipo, cantidad, producto y usuario responsable. |
| RN-04 | Una salida no puede dejar el stock bajo cero. |
| RN-05 | Un producto con movimientos registrados se desactiva; no se elimina físicamente. |
| RN-06 | El stock se actualiza automáticamente después de cada entrada o salida válida. |

## 7. Supuestos y decisiones
- Las categorías se cargan de forma inicial en la base de datos (Accesorios, Almacenamiento, Conectividad, entre otras).
- El usuario del encargado de inventario se inserta directamente en la base de datos.
- Un producto desactivado no aparece en los formularios de movimientos.
- Una alerta de stock bajo se muestra cuando `stock_actual < stock_minimo`.

## 8. Entidades previstas
Usuario, Categoría, Producto y Movimiento 
