# The Chosen Car

Catálogo web de vehículos seminuevos. Laravel consulta MySQL y genera páginas HTML con Blade. Los visitantes pueden buscar vehículos, aplicar filtros y abrir la ficha de una publicación.

## Puesta en marcha local

Necesitas PHP 8.5 con `pdo_mysql`, Composer y un servidor MySQL. Las pruebas usan la extensión `pdo_sqlite`.

En una copia nueva del proyecto, instala las dependencias y prepara el archivo de configuración desde PowerShell.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Crea la base de datos desde un cliente MySQL con un usuario autorizado.

```sql
CREATE DATABASE IF NOT EXISTS the_chosen_car CHARACTER SET utf8mb4;
```

Configura la conexión en `.env`. Sustituye el usuario y la contraseña por los de tu instalación.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=the_chosen_car
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Aplica las migraciones, carga los vehículos de demostración e inicia el servidor.

```powershell
php artisan migrate
php artisan db:seed --class=CatalogoDemostracionSeeder
php artisan storage:link
php artisan serve
```

Abre el [catálogo local](http://localhost:8000/catalogo). Selecciona **Híbrido** en combustible para ver el Toyota Prius de demostración y abre su ficha para comprobar el precio, el kilometraje y las especificaciones guardadas.

## Estructura de la base de datos

Las [migraciones](database/migrations) definen las tablas, las claves primarias y las claves foráneas. Estas son las relaciones que usa el catálogo.

```mermaid
erDiagram
    roles ||--o{ usuarios : asigna
    usuarios ||--o{ vehiculos : vende
    usuarios ||--o| mecanicos : "tiene perfil"
    marcas ||--o{ modelos : agrupa
    modelos ||--o{ vehiculos : identifica
    vehiculos ||--o{ publicaciones : "se anuncia en"
    vehiculos ||--o{ imagenes : tiene
    vehiculos ||--o{ inspecciones : recibe
    mecanicos ||--o{ inspecciones : realiza
    inspecciones ||--o| certificados : genera
```

`vehiculos` guarda el año, el VIN, el kilometraje, la transmisión y el combustible. `publicaciones` enlaza cada anuncio con su vehículo y guarda el título, el precio publicado, su estado y la fecha de publicación. El catálogo lista publicaciones con estado `activa`. Las migraciones también crean las tablas de sesiones, favoritos, reparaciones, compras y pagos.

El [seeder de demostración](database/seeders/CatalogoDemostracionSeeder.php) agrega tres vehículos y sus publicaciones. Puedes volver a ejecutarlo sin duplicar esos registros.

## Cómo funciona

1. [Las rutas web](routes/web.php) envían `GET /catalogo` y `GET /vehiculos/{publicacion}` al controlador del catálogo.
2. [CatalogoController](app/Http/Controllers/CatalogoController.php) valida los filtros y consulta MySQL. El listado se pagina de 12 en 12 y carga las relaciones de vehículo, modelo y marca. La ficha consulta además las fotos, el vendedor y la última inspección aprobada.
3. Las [vistas Blade](resources/views/catalogo) reciben los resultados del servidor y generan el listado y la ficha. Una búsqueda sin coincidencias muestra un estado vacío. Una publicación inexistente o un borrador solicitado desde el catálogo público devuelve HTTP 404.

Los formularios de publicación, inspección, compra y pago tienen métodos reservados para sus operaciones de escritura.

## CRUD de vehículos

El flujo empieza en `/mis-vehiculos`. Inicia sesión como vendedor, abre **Registrar vehículo**, elige un modelo y sube una foto. El servidor abre la ficha del vehículo registrado. Desde ahí puedes editar sus datos o solicitar la eliminación.

| Clase | Responsabilidad |
| --- | --- |
| [Usuario](app/Models/Usuario.php) | `vehiculos()` relaciona al vendedor con sus registros mediante `VendedorID`. |
| [Vehiculo](app/Models/Vehiculo.php) | Representa la ficha técnica y sus relaciones con modelo, imágenes y publicaciones. `esEditable()` permite editar los estados `registrado` y `rechazado`. |
| [Imagen](app/Models/Imagen.php) | Guarda la ruta y el tipo de cada fotografía asociada al vehículo. El archivo queda en el disco `public`. |
| [VehiculoController](app/Http/Controllers/VehiculoController.php) | Recibe las solicitudes, valida los datos, limita las consultas al vendedor autenticado y coordina las escrituras de Eloquent. |

[routes/web.php](routes/web.php) es el punto de entrada del servidor. El grupo exige una sesión con rol de vendedor.

| Solicitud | Método del controlador | Resultado |
| --- | --- | --- |
| `GET /mis-vehiculos` | `index()` | Lista los vehículos propios, 12 por página. |
| `GET /mis-vehiculos/crear` | `create()` | Abre el formulario con los modelos disponibles. |
| `POST /mis-vehiculos` | `store()` | Valida y guarda el vehículo y sus fotografías. |
| `GET /mis-vehiculos/{vehiculo}` | `show()` | Abre la ficha. Un identificador ajeno devuelve HTTP 404. |
| `GET /mis-vehiculos/{vehiculo}/editar` | `edit()` | Abre el formulario con los valores guardados. |
| `PUT /mis-vehiculos/{vehiculo}` | `update()` | Actualiza los datos y agrega las fotos nuevas. |
| `DELETE /mis-vehiculos/{vehiculo}` | `destroy()` | Elimina el registro si su estado lo permite y carece de inspecciones y publicaciones. |

El alta asigna el propietario a partir de la sesión y guarda el vehículo como `registrado`. La validación verifica el modelo, el formato y la unicidad del VIN cuando se proporciona, el precio y las fotografías. El guardado y la eliminación de filas usan transacciones. Al eliminar un vehículo, se retiran sus filas de imágenes y favoritos y, después de confirmar la transacción, sus archivos administrados por el CRUD.

```powershell
php artisan test --filter=VehiculoCrudTest
```

Esta prueba de integración cubre el ciclo completo, los datos inválidos, el acceso entre vendedores y la conservación del historial.

## Manejo de errores y pruebas

El [manejador de excepciones](bootstrap/app.php) devuelve HTTP **503** cuando falla la conexión y HTTP **500** cuando falla una consulta. La página de error y las respuestas JSON muestran un mensaje en español. Laravel registra los detalles técnicos en el canal de logs configurado. Con la configuración de ejemplo, el archivo es `storage/logs/laravel.log`.

```powershell
php artisan migrate:status
php artisan test
```

Las pruebas comprueban el listado, los filtros, el detalle, la carga repetible de datos de demostración y las respuestas ante fallos de conexión y consulta. La suite usa SQLite en memoria.
