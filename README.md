# Meerkats

Aplicación web para conectar a clientes con repartidores locales y solicitar servicios de mandados.

## Funciones principales

- Consultar las zonas de servicio y sus precios base.
- Revisar el catálogo de repartidores.
- Enviar solicitudes de servicio.
- Publicar comentarios y consultar información de contacto.
- Iniciar sesión para acceder a las opciones disponibles según el tipo de usuario.

## Equipo

**Meerkats · 4B DSM**

- Jorge Alberto Gómez Jiménez
- Alan Geovany Gómez Méndez
- Eduardo Mauricio Hernández Sánchez
- Maylin Alicia Molina Sánchez
- Erasmo Avisai Nájera Morales

## Tecnologías

Laravel, PHP, MySQL, HTML, CSS y JavaScript.

## Sitios del proyecto

- Sitio publicado: http://meerkats.free.nf/
- Repositorio: https://github.com/jimenezjorhe354-ctrl/Meerkats

## Requisitos para ejecutarlo en una computadora

- PHP y Composer
- Node.js y npm
- MySQL o MariaDB

## Instalación

1. Descarga o clona este repositorio y abre una terminal dentro de la carpeta del proyecto.
2. Instala las dependencias de PHP:

   ```bash
   composer install
   ```

3. Crea el archivo de configuración local copiando `.env.example` como `.env`. Después, configura ahí los datos de tu base MySQL. **No publiques ni compartas el archivo `.env`**, porque puede contener contraseñas.
4. Genera la clave de Laravel:

   ```bash
   php artisan key:generate
   ```

5. Crea una base de datos vacía en MySQL e importa el archivo `database/meerkats.sql`.
6. Instala y compila los archivos del sitio:

   ```bash
   npm install
   npm run build
   ```

7. Inicia el servidor local:

   ```bash
   php artisan serve
   ```

8. Abre en el navegador la dirección que muestre Laravel, normalmente `http://127.0.0.1:8000`.

## Archivos que se generan localmente

La carpeta `vendor`, `node_modules`, los archivos compilados de `public/build` y el archivo real `.env` se generan o configuran en cada computadora y no se incluyen en el repositorio.