# Plan de pruebas: TecnoStock

**Datos de prueba:** usuario `encargado@tecnostock.com` / `Admin123`.
Productos iniciales: TEC-001 a TEC-004 (el script SQL deja `TEC-002` con stock bajo).
Cada prueba tiene una captura en `docs/evidencias/P-XX.png`.

## Acceso
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-01 | Login válido | Credenciales correctas | Entra al panel y muestra el nombre | OK |
| P-02 | Clave incorrecta | Correo válido, clave errónea | "Correo o contraseña incorrectos." | OK |
| P-03 | Acceso sin sesión | Abrir `productos.php` sin iniciar sesión | Redirige al login | OK |
| P-04 | Cerrar sesión | Pulsar Salir y volver a abrir `index.php` | Vuelve al login | OK |

## Productos (RF-02, RN-01, RN-02)
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-05 | Registro válido | TEC-006, Camara Web, 12990, stock 10, mínimo 3 | Se guarda y aparece en el listado | OK |
| P-06 | Código duplicado | Código TEC-001 | "El código ya existe" | OK |
| P-07 | Precio negativo | Precio -100 | Rechazado en navegador y en servidor | OK |
| P-08 | Nombre vacío o corto | Nombre vacío / "ab" | Rechazado | OK |
| P-09 | Categoría inválida | Alterar el valor del select con F12 | La categoria no se ve afectadapor el cambio de nombre | OK |
| P-10 | Texto especial | Nombre `<script>alert(1)</script>` | Se muestra como texto, no se ejecuta | OK |

## Búsqueda (RF-03, RF-04)
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-11 | Por nombre | `mouse` | Solo TEC-001 | OK |
| P-12 | Por código | `tec-00` | Varios productos | OK |
| P-13 | Por categoría | Filtro Almacenamiento | Solo productos de esa categoría |OK|
| P-14 | Sin resultados | `xyz` | "No se encontraron productos." | OK |
| P-15 | Inyección SQL | `' OR '1'='1` | Sin resultados ni errores | OK |

## Edición y desactivación (RF-05, RF-06, RN-05)
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-16 | Editar precio y categoría | TEC-001 a 990 y otra categoría | Se actualizan en el listado | OK |
| P-17 | Producto inexistente | `producto_editar.php?id=9999` | "El producto no existe" | OK |
| P-18 | Desactivar | TEC-004 > Desactivar | Sale del listado de activos | OK |
| P-19 | Ver y reactivar | "Ver inactivos" y Reactivar | Aparece como Inactivo y luego vuelve | OK |
| P-20 | Borrado físico | `DELETE` de un producto con movimientos en phpMyAdmin | Error de clave foránea | OK |

## Movimientos (RF-07, RN-02, RN-03, RN-04, RN-06)
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-21 | Entrada | TEC-001, +10 | El stock sube 10 y queda en el historial | OK |
| P-22 | Salida válida | TEC-001, -5 | El stock baja 5 | OK |
| P-23 | Salida excesiva | Cantidad mayor al stock | "Stock insuficiente"; el stock no cambia | OK |
| P-24 | Salida exacta | Cantidad igual al stock | Se permite; el stock queda en 0 | OK |
| P-25 | Cantidad 0 o negativa | Enviar 0 o -3 | Rechazado | OK |
| P-26 | Usuario y fecha | Revisar historial y tabla `movimientos` | Cada fila tiene usuario y fecha | OK |

## Alertas (RF-08)
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-27 Alerta en el panel | Producto con stock < mínimo | Aparece en el banner rojo | OK |
| P-28| Igual al mínimo | Stock igual al mínimo | No genera alerta | OK |
| P-29 Aviso al registrar | Salida que deja stock < mínimo | Aviso amarillo en Movimientos | OK |
| P-30| Filtro | "Solo stock bajo" | Solo lista productos bajo el mínimo | OK |

## Validaciones y errores
| ID | Prueba | Pasos y datos | Resultado esperado | Estado |
|---|---|---|---|---|
| P-31| Validación en navegador | Enviar formularios vacíos o inválidos | Mensajes en español en cada campo | OK |
| P-32| Validación en servidor | Consola: `document.querySelector('form[data-validar]').submit()` con datos inválidos | El servidor rechaza los datos | OK |
| P-33| Falla de MySQL | Detener MySQL en XAMPP y abrir la página | Mensaje genérico, sin detalles técnicos | OK |
| P-34| Método incorrecto | Abrir `producto_estado.php` por la barra de direcciones | "Método no permitido." | OK |
| P-35| Diseño responsivo | Probar diseño web en formatos moviles, a travez de F12 | Diseño adecuado | OK |