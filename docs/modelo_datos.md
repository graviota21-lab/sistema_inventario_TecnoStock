# Modelo de datos: TecnoStock

```mermaid
erDiagram
    CATEGORIAS ||--o{ PRODUCTOS : clasifica
    PRODUCTOS ||--o{ MOVIMIENTOS : registra
    USUARIOS ||--o{ MOVIMIENTOS : realiza

    USUARIOS {
        int id_usuario PK
        string nombre
        string correo UK
        string clave
        int estado
    }
    CATEGORIAS {
        int id_categoria PK
        string nombre UK
        string descripcion
        int estado
    }
    PRODUCTOS {
        int id_producto PK
        string codigo UK
        string nombre
        string descripcion
        decimal precio
        int stock_actual
        int stock_minimo
        int estado
        timestamp fecha_registro
        int id_categoria FK
    }
    MOVIMIENTOS {
        int id_movimiento PK
        datetime fecha_hora
        string tipo
        int cantidad
        string observacion
        int id_producto FK
        int id_usuario FK
    }
```

## Restricciones principales
- `productos.codigo` y `usuarios.correo` son únicos (RN-01).
- Precio, stock actual, stock mínimo y cantidad tienen `CHECK` para impedir valores negativos (RN-02).
- Cada movimiento exige producto y usuario mediante claves foráneas (RN-03).
- No se elimina físicamente: se usa el campo `estado` (RN-05).

## Normalización
El modelo está en tercera forma normal: cada tabla guarda datos de una sola
entidad y los datos repetidos (categoría, usuario) se referencian por clave foránea.
