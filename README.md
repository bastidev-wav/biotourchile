# BioTour

Plataforma de turismo de la Provincia del Biobio (piloto en Santa Barbara). Proyecto de
INACAP, cliente real BioTour (fundadora Catalina Carrasco). Dominio: https://biotourchile.cl/

Este es el repositorio de **entrega**. Trae el codigo limpio y la base con lo minimo para
levantar el sitio. Los datos de ejemplo (negocios, ofertas, precios) no vienen cargados;
se pueden generar con un comando (mas abajo) o crear desde el panel de administracion.

## Que incluye

Nuestro modulo es la parte web:

- **Portal publico**: catalogo de experiencias, busqueda con filtros, fichas con mapa,
  planificador de viaje, favoritos, carrito, registro y login del viajero, multi-idioma
  (español, ingles, portugues) y seleccion de moneda (CLP, USD, EUR, BRL).
- **Panel del emprendedor (pyme)**: publicar y editar ofertas, pausar, estadisticas de sus
  ventas, reseñas recibidas, mensajeria con el viajero y su perfil.
- **Panel de administracion** (instalable como app / PWA): pymes, ofertas, solicitudes,
  reservas, pagos, mensajes, reseñas, cupones, banners, planes, usuarios, catalogos,
  parametros, contenido (blog/rutas) y estadisticas con exportacion a Excel y PDF.
- **API REST** (`/api/v1`, con JWT) que consume la app movil del viajero.

La **operacion** de reservas y la **validacion** de pagos las desarrolla el otro grupo; en el
admin esas pantallas son de solo consulta.

## Stack

- PHP 8.2+ y CodeIgniter 4.7
- MySQL / MariaDB (XAMPP en desarrollo)
- Bootstrap 5.3 compilado con Sass, Lucide y Font Awesome (iconos), Chart.js (graficos),
  Leaflet + OpenStreetMap (mapas), Motion (animaciones). Todo local, sin CDN.

## Como levantarlo

### Requisitos
PHP 8.2+ con las extensiones `intl`, `mbstring`, `curl`, `gd`, `mysqli`. Composer 2.x,
Node.js 18+ y npm.

### 1. Dependencias
```bash
composer install
npm install
```

### 2. Entorno
```bash
cp .env.example .env
```
El `.env.example` viene listo para produccion (dominio biotourchile.cl). Para probar en
local, cambie en el `.env` estas tres lineas:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.forceGlobalSecureRequests = false
```

### 3. Base de datos
Cree la base e importe el dump que trae el repo:
```sql
CREATE DATABASE biotour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```bash
mysql -u root biotour < db/script.sql
```
El dump trae lo principal: comunas, categorias, estados, roles, planes, parametros,
las traducciones de la interfaz y el usuario administrador. Sin ofertas ni reservas.

Si quiere ver el sitio con contenido de ejemplo, puede generarlo:
```bash
php spark db:seed BiotourSeeder
```

### 4. Front-end
```bash
npm run build
```

### 5. Levantar
```bash
php spark serve
```
Portal: http://localhost:8080/  ·  Panel: http://localhost:8080/admin/login

## Cuenta de administrador

| Correo | Contraseña |
|---|---|
| `admin@biotourchile.cl` | `Biotour.2026` |

## Produccion

- La raiz del servidor web apunta a la carpeta `public/`.
- `composer install --no-dev` y `npm run build`.
- `.env` con `CI_ENVIRONMENT = production`, el dominio real y la base MySQL.
- HTTPS obligatorio (lo exige la PWA del panel; el sitio activa HSTS en produccion).
- El pago real de planes se activa poniendo `biotour.pagoPlanGateway = mercadopago` y las
  credenciales de Mercado Pago en el `.env`.

## Estructura

```
app/
  Config/            rutas, filtros, servicios y config propia (Biotour)
  Controllers/       Portal/ (publico) · Admin/ (panel) · Api/V1/ (movil)
  Models/            un modelo por tabla
  Filters/           autenticacion, rol, cabeceras de seguridad
  Libraries/         pasarelas de pago, imagenes, traduccion, push, auditor
  Database/          migraciones y seeders
  Views/             layouts/ components/ portal/ admin/ cuenta/ emprendedor/
public/              punto de entrada + assets (css, js, img, vendor)
resources/scss/      estilos fuente (Sass)
db/                  script.sql (dump de la base)
```

## Idiomas

El portal esta en español, ingles y portugues. El selector esta en la cabecera. El contenido
que viene de la base se traduce automaticamente y se guarda en cache; el proveedor de
traduccion se configura en el `.env` (`traduccion.proveedor`).
