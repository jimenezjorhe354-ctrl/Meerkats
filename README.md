# Meerkats

Aplicación web de mandados locales desarrollada por el equipo Meerkats · 4B DSM.

**Sitio publicado:** <https://meerkats.alwaysdata.net/> 
**Repositorio público:** <https://github.com/jimenezjorhe354-ctrl/Meerkats>  
**Reporte técnico U4:** [docs/REPORTE_TECNICO_U4.md](docs/REPORTE_TECNICO_U4.md)

## Equipo

- Jorge Alberto Gómez Jiménez
- Alan Geovany Gómez Méndez
- Eduardo Mauricio Hernández Sánchez
- Maylin Alicia Molina Sánchez
- Erasmo Avisai Nájera Morales

## Tecnologías

Laravel, PHP, MySQL, HTML, CSS, Composer, phpMyAdmin, FileZilla y GitHub.

## Instalación local de esta copia

Requisitos: PHP compatible con la versión indicada en `composer.json`, Composer y MySQL/MariaDB.

1. Clona el repositorio y entra a la carpeta del proyecto.
2. Instala las dependencias:

   ```bash
   composer install
   ```

3. Copia `.env.example` a `.env`, configura el acceso a una base MySQL local e importa `database/meerkats.sql`.
4. Genera una clave para el entorno local:

   ```bash
   php artisan key:generate
   ```

5. Inicia Laravel:

   ```bash
   php artisan serve
   ```

6. Abre la dirección local que indique Laravel, normalmente `http://127.0.0.1:8000`.

## Seguridad

El archivo `.env` real, contraseñas de MySQL, credenciales FTP y claves privadas no se deben subir. Usa `.env.example` como plantilla y guarda los secretos únicamente en el servidor.

## Alcance de esta copia

Esta publicación contiene el código Laravel y el respaldo SQL que se prepararon para compartir. Al compararla con el sitio, se observó que todavía faltan algunas rutas y pantallas visibles en la aplicación publicada, como el catálogo de repartidores y comentarios. El repositorio debe sincronizarse con la carpeta fuente completa antes de usarse como copia integral del sitio.

El dominio actual está alojado en InfinityFree. El manual de la Unidad 4 pide usar un alojamiento distinto de InfinityFree, por lo que será necesario migrar el sitio a otro proveedor compatible para cumplir ese punto.
