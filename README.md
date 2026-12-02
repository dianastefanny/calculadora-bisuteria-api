# Cuenta Cuentas — API

API REST en Laravel que respalda la app móvil [Cuenta Cuentas](https://github.com/dianastefanny/calculadoraBisuteria). Calcula el costo real y el precio de venta de piezas de bisutería a partir de los materiales, el empaque, la mano de obra, los costos indirectos, las prestaciones legales y el margen de ganancia, y administra el inventario y el historial de cotizaciones de cada usuario.

## Tecnologías

- PHP 8.2+ / Laravel 12
- Laravel Sanctum (autenticación por token)
- MySQL 8 (las pruebas usan SQLite en memoria)

## Módulos

- **Autenticación**: registro, inicio y cierre de sesión, perfil y recuperación de contraseña con un código de 6 dígitos que vence a los 15 minutos.
- **Materiales y categorías**: inventario con unidad de medida, costo unitario y stock.
- **Empaques**: catálogo con costo unitario y stock.
- **Diseños**: receta de cada pieza (materiales y cantidades), referencia y foto.
- **Configuración**: salario mensual, horas productivas, producción mensual, margen por defecto, moneda y tema.
- **Costos indirectos y prestaciones legales**: gastos mensuales y porcentajes sobre el salario que se reparten en el cálculo.
- **Cálculos**: desglose de costos, precio de venta sobre margen, cantidad de piezas y descuento. Cada cotización es válida 5 días y se elimina automáticamente a los 30.
- **Ventas**: al marcar una cotización como vendida se descuentan del inventario los materiales y el empaque usados.
- **Historial de actividad y estadísticas** del usuario.

Al registrarse, cada cuenta recibe categorías de materiales, tipos de costo indirecto y cinco prestaciones legales por defecto.

## Requisitos

- PHP 8.2 o superior con las extensiones `pdo_mysql`, `fileinfo` y `gd`
- Composer
- MySQL 8

## Instalación

1. Crear en MySQL una base de datos vacía llamada `calculadora_bisuteria`.
2. Instalar las dependencias y crear el archivo de entorno:

   ```bash
   composer install
   cp .env.example .env
   ```

3. En `.env`, escribir el usuario y la contraseña de MySQL en `DB_USERNAME` y `DB_PASSWORD`.
4. Generar la clave de la aplicación, crear las tablas y publicar el almacenamiento de fotos:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

   `storage:link` es necesario para que se vean las fotos de los diseños.

## Ejecución

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

`--host=0.0.0.0` permite que la app del celular se conecte usando la IP de la PC en la red local.

### Correos de recuperación de contraseña

Con la configuración por defecto (`MAIL_MAILER=log`), los correos **no se envían**: se escriben en `storage/logs/laravel.log`, donde puede consultarse el código de recuperación. Para enviarlos de verdad, configurar un servidor SMTP en las variables `MAIL_*` del archivo `.env`.

## Pruebas

```bash
php artisan test
```

Incluyen la fórmula de cálculo de costos, la gestión de fotos de los diseños, el flujo de recuperación de contraseña (incluido el vencimiento del código), la eliminación de cuenta, la página de política de privacidad y los mensajes de error en español.

## Despliegue (Koyeb + Aiven)

El repositorio incluye un `Dockerfile` que Koyeb usa para construir el servidor en la nube (no hace falta tener Docker instalado). La base de datos MySQL se crea aparte en Aiven. Al arrancar, el contenedor ejecuta las migraciones y crea el enlace de `storage` automáticamente.

En Koyeb: *Create Web Service* → GitHub → este repositorio → *Builder*: **Dockerfile** → puerto **80** (HTTP), con estas variables de entorno:

| Variable | Valor |
|---|---|
| `APP_NAME` | `Cuenta Cuentas` |
| `APP_ENV` | `production` |
| `APP_KEY` | La de tu `.env` local (`base64:...`). No la compartas. |
| `APP_DEBUG` | `false` |
| `APP_URL` | La URL que asigna Koyeb (`https://....koyeb.app`) |
| `APP_LOCALE` | `es` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Los de *Connection information* en Aiven |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |
| `PRIVACY_OWNER`, `CONTACT_EMAIL` | Responsable y correo de la política de privacidad |
| `MAIL_MAILER` | `smtp` |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Los del servicio de correo (por ejemplo Gmail con una contraseña de aplicación) |

Después, en la app móvil se reemplaza `EXPO_PUBLIC_API_URL` de `eas.json` por `https://....koyeb.app/api` y se compila de nuevo.

**Limitación:** el disco del contenedor es temporal, así que las fotos de los diseños se pierden en cada nuevo despliegue. Los datos de MySQL se conservan.

## Endpoints

Todas las rutas usan el prefijo `/api`. Salvo las públicas, requieren la cabecera `Authorization: Bearer {token}`, y cada usuario solo puede acceder a sus propios registros.

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/register`, `/login` | Registro e inicio de sesión (públicas) |
| POST | `/password/forgot`, `/password/verify-code`, `/password/reset` | Recuperación de contraseña (públicas) |
| POST | `/logout` | Cierre de sesión |
| GET, PUT | `/me` | Perfil del usuario |
| PUT | `/password` | Cambio de contraseña |
| CRUD | `/materials`, `/material-categories` | Materiales y categorías |
| CRUD | `/packagings` | Empaques |
| CRUD | `/designs` | Diseños |
| POST, DELETE | `/designs/{id}/image` | Foto del diseño |
| GET, PUT | `/configuration` | Configuración de costos y preferencias |
| CRUD | `/cost-types`, `/indirect-costs` | Costos indirectos |
| CRUD | `/benefit-types`, `/benefits` | Prestaciones legales |
| GET, POST | `/calculations` | Historial de cotizaciones y nuevo cálculo |
| GET, DELETE | `/calculations/{id}` | Detalle y eliminación de una cotización |
| POST | `/calculations/{id}/mark-sold` | Registro de la venta y descuento del inventario |
| GET | `/histories` | Historial de actividad |
| GET | `/statistics/summary` | Resumen para la pantalla de Inicio |

Las rutas públicas tienen límite de intentos por minuto. El detalle de cada ruta está en [routes/api.php](routes/api.php).
