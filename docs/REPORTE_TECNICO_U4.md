# Reporte técnico de publicación de Meerkats

**Equipo:** Meerkats · 4B DSM  
**Asignatura:** Aplicaciones web · Unidad 4: Publicación de aplicaciones web  
**Docente:** Armando Méndez Morales  
**Institución:** Universidad Tecnológica de la Selva  
**Fecha:** 2 de diciembre de 2026

## 1. Descripción del proyecto

Meerkats es una aplicación web para conectar a personas con repartidores locales. El sitio presenta información del servicio, zonas y precios base; algunas opciones, como el catálogo y las solicitudes, requieren iniciar sesión. La aplicación está desarrollada con Laravel y utiliza MySQL.

**Sitio publicado:** <https://meerkats.free.nf/>  
**Repositorio público:** <https://github.com/jimenezjorhe354-ctrl/Meerkats>

## 2. Herramientas utilizadas

| Herramienta | Uso en el proyecto |
| --- | --- |
| Laravel y PHP | Aplicación web y lógica del servidor |
| MySQL | Almacenamiento de cuentas, zonas, repartidores, comentarios y solicitudes |
| phpMyAdmin | Exportación e importación del respaldo SQL |
| InfinityFree | Dominio y alojamiento actualmente utilizado |
| FileZilla | Transferencia de archivos por FTP a `htdocs` |
| Composer | Instalación y preparación de dependencias PHP |
| Git y GitHub | Control de versiones y consulta pública del código |
| Navegador web | Comprobación del dominio y sus páginas |

## 3. Configuración realizada

1. Se preparó una copia del proyecto para publicación y se creó un respaldo SQL de la base local `meerkats_nueva`.
2. En el panel de alojamiento se creó una base MySQL y se copiaron los datos de conexión asignados por el proveedor. Las credenciales se dejaron en la configuración privada del servidor; no se publican en este repositorio ni en este reporte.
3. Se importó el respaldo SQL con phpMyAdmin. El archivo incluye la estructura de las tablas y los registros de referencia necesarios, como las zonas y tipos de mandado.
4. Se generó una clave de Laravel para el entorno publicado con `php artisan key:generate --show`. La configuración de producción debe usar `APP_ENV=production`, `APP_DEBUG=false`, el dominio público en `APP_URL` y los datos MySQL del hosting. Las variables se escriben con esta estructura, reemplazando cada valor entre corchetes en el servidor:

   ```dotenv
   APP_NAME=Meerkats
   APP_ENV=production
   APP_KEY=[clave generada con Laravel]
   APP_DEBUG=false
   APP_URL=https://meerkats.free.nf
   DB_CONNECTION=mysql
   DB_HOST=[servidor MySQL del hosting]
   DB_PORT=3306
   DB_DATABASE=[base de datos del hosting]
   DB_USERNAME=[usuario MySQL del hosting]
   DB_PASSWORD=[contraseña MySQL del hosting]
   ```

   Estos campos son una plantilla; las contraseñas y la clave real no forman parte de la entrega pública.
5. En el servidor se creó `.env` a partir de `.env.example`. El archivo `.env` real y sus contraseñas no se subieron a GitHub.
6. En el directorio raíz del proyecto se configuró la redirección a `public/`. La regla recomendada por el material de apoyo es:

   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteRule ^(.*)$ /public/$1 [L]
   </IfModule>
   ```

   Se limpiaron los archivos de caché temporales antes de publicar.
7. Las carpetas `storage` y `bootstrap/cache` requieren permisos de escritura para que Laravel guarde sesiones, caché y registros.

## 4. Secuencia de publicación

1. Se creó el subdominio `meerkats.free.nf` en InfinityFree.
2. Se creó la base MySQL desde el panel y se importó `database/meerkats.sql` mediante phpMyAdmin.
3. Se conectó FileZilla con los datos FTP del panel.
4. Se transfirieron los archivos del proyecto a la carpeta `htdocs`.
5. Se configuró `.env` en el servidor con la clave de Laravel, el dominio y la conexión MySQL asignada por el hosting.
6. Se abrió el dominio desde un navegador y se revisó que cargaran la portada y la consulta de zonas.
7. El código se publicó en la rama `main` del repositorio GitHub, que quedó con visibilidad pública. El repositorio contiene `.env.example` como plantilla, no el `.env` real.

## 5. Pruebas funcionales

| Prueba | Resultado observado | Estado |
| --- | --- | --- |
| Abrir la portada del dominio | Carga la portada y la navegación principal | Correcta |
| Consultar zonas | Se muestran Centro, Zona norte y Zona sur con sus precios base | Correcta |
| Abrir el catálogo sin sesión | El sistema dirige a la pantalla de inicio de sesión | Correcta; acceso protegido |
| Abrir comentarios | Se muestra el formulario público para escribir un comentario | Correcta |
| Inicio de sesión | La evidencia del equipo muestra la sesión iniciada y la opción “Cerrar sesión” | Evidencia adjunta en la presentación |
| Crear una solicitud en el dominio público | No se confirmó una prueba enviada desde el dominio durante esta revisión | Pendiente de verificación |
| Enviar un comentario en el dominio público | No se envió para evitar agregar una publicación real sin autorización | Pendiente de verificación |

## 6. Enlaces y evidencia

- Aplicación publicada: <https://meerkats.free.nf/>
- Repositorio: <https://github.com/jimenezjorhe354-ctrl/Meerkats>
- La presentación complementaria contiene capturas del panel MySQL, transferencia FTP, portada publicada e inicio de sesión.

## 7. Revisión frente a la rúbrica

La rúbrica solicita un reporte técnico con herramientas, secuencia de configuración, secuencia de publicación, pruebas de funcionamiento y la aplicación publicada. Este reporte documenta esos apartados y distingue las pruebas observadas de las que faltan por confirmar.

**Requisito del alojamiento:** el material de apoyo indica que el hosting debe ser distinto de InfinityFree. La publicación actual usa InfinityFree porque el dominio activo es `meerkats.free.nf`; por lo tanto, este punto no se puede marcar como cumplido todavía. Para cumplirlo completamente, se necesita migrar la aplicación a otro proveedor compatible con Laravel y MySQL y actualizar después el enlace y las evidencias.

**Revisión del código en GitHub:** el repositorio es público y contiene el código Laravel y el respaldo SQL de referencia. Al cotejarlo con la aplicación visible, se observó que esta copia no incluye todas las rutas y pantallas que aparecen en el sitio (por ejemplo, catálogo de repartidores y comentarios). Por ello, el repositorio requiere sincronizarse con la versión fuente completa antes de presentarlo como reproducción integral del sitio.

## Referencias

- Laravel. (s. f.). *Deployment*. <https://laravel.com/docs/13.x/deployment>
- Universidad Tecnológica de la Selva. (2026). *Manual de la asignatura Aplicaciones web: Unidad 4, Publicación de aplicaciones web* (pp. 18–29).
- Video de apoyo indicado en el manual: <https://www.youtube.com/watch?v=5F_gRvkCoNM>
