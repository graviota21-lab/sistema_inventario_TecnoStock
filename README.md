# TecnoStock - Sistema de inventario

Aplicación web para gestionar el catálogo de productos y los movimientos de
inventario de TecnoStock, un emprendimiento que vende accesorios tecnológicos.
Reemplaza la planilla que provocaba códigos duplicados y errores de stock.

**Estudiante:** Gabriel Rojas Gajardo

**Tecnologías:** HTML5, Bootstrap 5, JavaScript, PHP 8 (PDO), MySQL, XAMPP, Git/GitHub.

## Cómo ejecutarlo

**Requisitos:** XAMPP con PHP 8.x e internet (Bootstrap se carga desde un CDN;
sin internet la aplicación funciona, pero sin estilos).

1. Abra el Panel de XAMPP e inicie **Apache** y **MySQL**.
2. Copie este proyecto en `C:\xampp\htdocs\tecnostock`.
3. Copie `config/conexion.example.php` como `config/conexion.php`. Los valores
   ya son los de XAMPP por defecto (usuario `root`, sin contraseña).
4. Abra `http://localhost/phpmyadmin`, entre a la pestaña **SQL**, pegue el
   contenido de `sql/base_datos.sql` y pulse **Continuar**. Esto crea la base
   `tecnostock` con sus tablas y datos de prueba.
5. Abra `http://localhost/tecnostock/public/`.

**Usuario de prueba:** `encargado@tecnostock.com` / `Admin123`

Si la carpeta se llama distinto, cambie `tecnostock` en la dirección. Si el
puerto 80 está ocupado, cambie el puerto de Apache en XAMPP.

## Funcionalidades

- Inicio y cierre de sesión (contraseñas con `password_hash`).
- Registro, consulta, búsqueda (nombre, código, categoría), edición y
  desactivación de productos.
- Registro de entradas y salidas con actualización automática del stock.
- Alerta de stock bajo en el panel, en el listado y al registrar movimientos.
- Historial de los últimos movimientos, con usuario y fecha.

## Reglas de negocio y dónde se cumplen

| Regla | Cómo se cumple |
|---|---|
| RN-01 Código único | `UNIQUE` en la base y mensaje claro ante duplicados |
| RN-02 Sin valores negativos | `CHECK` en la base, validación en PHP y en JavaScript |
| RN-03 Movimiento con fecha, tipo, cantidad, producto y usuario | Tabla `movimientos` con claves foráneas; el usuario sale de la sesión |
| RN-04 Una salida no deja el stock bajo cero | Transacción con `SELECT ... FOR UPDATE` y aviso inmediato en JavaScript |
| RN-05 Sin borrado físico | Campo `estado` y claves foráneas; el sistema no usa `DELETE` |
| RN-06 Stock automático | `UPDATE` del stock dentro de la misma transacción del movimiento |

## Modelo de datos

Cuatro tablas: `usuarios`, `categorias`, `productos` y `movimientos`.
Diagrama y restricciones en [docs/modelo_datos.md](docs/modelo_datos.md).
El script reproducible es `sql/base_datos.sql`; `sql/respaldo_tecnostock.sql`
es una copia de la base con los datos de prueba.

## Seguridad aplicada

- Consultas preparadas con PDO en todo el sistema.
- Validación en el navegador y nueva validación en PHP.
- Salida escapada con `htmlspecialchars`.
- Errores técnicos solo en el registro del servidor; el usuario ve mensajes genéricos.
- Contraseñas con `password_hash()` y `password_verify()`.
- Credenciales reales fuera del repositorio (`config/conexion.php` está en `.gitignore`).
- Acciones que modifican datos solo por POST; páginas protegidas por sesión.

## Estructura del proyecto

```
config/     conexión a la base de datos (plantilla)
includes/   sesión, funciones comunes, cabecera y pie
public/     páginas de la aplicación y js/validaciones.js
sql/        script de la base y respaldo
docs/       requisitos, modelo de datos, plan de pruebas y evidencias
```

## Documentación

- [Análisis, requerimientos y trazabilidad](docs/requisitos.md)
- [Modelo de datos](docs/modelo_datos.md)
- [Plan de pruebas](docs/plan_de_pruebas.md) con capturas en `docs/evidencias/`

## Historial de desarrollo

- [x] Paso 0: estructura inicial del proyecto
- [x] Paso 1: análisis y requerimientos
- [x] Paso 2: modelo de datos y script SQL
- [x] Paso 3: conexión PDO y archivos comunes
- [x] Paso 4: inicio de sesión
- [x] Paso 5: registro de productos
- [x] Paso 6: listado y búsqueda
- [x] Paso 7: edición y desactivación
- [x] Paso 8: entradas y salidas con transacción
- [x] Paso 9: alertas de stock bajo
- [x] Paso 10: validaciones JavaScript, manejo de errores y pruebas
- [x] Paso 11: documentación final