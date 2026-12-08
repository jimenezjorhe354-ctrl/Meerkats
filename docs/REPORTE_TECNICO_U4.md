# Reporte técnico de publicación de Meerkats

**Equipo:** Meerkats · 4B DSM  
**Institución:** Universidad Tecnológica de la Selva  
**Asignatura:** Aplicaciones web  
**Unidad:** U4. Publicación de aplicaciones web  
**Docente:** Armando Méndez Morales  
**Fecha de entrega:** 8 de diciembre de 2026

## 1. Descripción del proyecto

Meerkats es una aplicación web desarrollada con Laravel para consultar zonas de servicio y solicitar mandados locales. La evidencia de publicación incluye la portada, la consulta de zonas y una pantalla que muestra una sesión iniciada.

- **Aplicación publicada:** https://meerkats.alwaysdata.net/
- **Repositorio público:** https://github.com/jimenezjorhe354-ctrl/Meerkats

## 2. Herramientas y servicios utilizados

| Herramienta o servicio | Uso |
| --- | --- |
| Laravel y PHP | Desarrollo y ejecución de la aplicación web |
| alwaysdata | Alojamiento web y subdominio de publicación |
| MariaDB / MySQL | Administración de la base de datos |
| phpMyAdmin | Administración e importación de la base de datos |
| FileZilla | Transferencia de archivos mediante SFTP |
| Git y GitHub | Control de versiones y publicación del código |
| Navegador web | Comprobación visual de la aplicación publicada |

## 3. Configuración del alojamiento

1. Se creó una cuenta en alwaysdata y se configuró un sitio de tipo PHP.
2. Se asignó el subdominio **meerkats.alwaysdata.net** al sitio.
3. Se preparó la carpeta pública de Laravel para servir la aplicación desde el alojamiento.
4. Se transfirieron los archivos del proyecto mediante FileZilla utilizando SFTP. La evidencia del proceso registra 6,853 transferencias y la cola de transferencias vacía.
5. Se configuró la conexión de la aplicación con la base de datos del servidor mediante las variables de entorno privadas.

## 4. Configuración de la base de datos

Se creó en alwaysdata la base de datos **meerkats_app**, en el servicio MariaDB 11.8. Posteriormente, se utilizó phpMyAdmin para importar el respaldo SQL. La evidencia de la presentación registra la ejecución de 40 consultas.

El respaldo incluido en este repositorio, `database/meerkats.sql`, fue exportado de la base de desarrollo `meerkats_nueva`. Para importarlo en otro entorno, se debe seleccionar primero la base de datos de destino en phpMyAdmin. El nombre de la base de producción en alwaysdata es `meerkats_app`.

## 5. Comprobaciones de la aplicación publicada

La presentación del equipo contiene las siguientes evidencias visuales:

| Comprobación | Evidencia |
| --- | --- |
| Sitio asignado en alwaysdata | Captura del panel Web → Sites con `meerkats.alwaysdata.net` |
| Transferencia del proyecto | Captura de FileZilla con transferencias SFTP completadas |
| Base de datos creada | Captura del panel MySQL con `meerkats_app` |
| Portada publicada | Captura de la página principal en el dominio público |
| Consulta de zonas | Captura de las tres zonas de servicio y sus precios |
| Sesión iniciada | Captura de la aplicación con la opción «Cerrar sesión» visible |
| Aviso al equipo | Captura del mensaje compartido en el grupo de Aplicaciones Web |

**URL pública:** https://meerkats.alwaysdata.net/

## 6. Repositorio de GitHub

El código del proyecto se encuentra en un repositorio público, en la rama `main`:

https://github.com/jimenezjorhe354-ctrl/Meerkats

El repositorio incluye los archivos principales de Laravel, vistas Blade, rutas, un archivo de ejemplo de variables de entorno y el respaldo SQL de desarrollo. El archivo `.env` real y las credenciales del alojamiento no deben publicarse.

## 7. Consideraciones para reproducir el despliegue

- Configurar las credenciales de producción únicamente en el archivo `.env` del servidor.
- Mantener `APP_DEBUG=false` en producción.
- No subir contraseñas, claves privadas ni credenciales SFTP al repositorio.
- Seleccionar la base de datos de destino antes de importar el respaldo SQL.
- Verificar los permisos de escritura de `storage` y `bootstrap/cache` en el alojamiento.
- Después de cualquier cambio en el código, comprobar la aplicación en el dominio público.

## Referencias

- Méndez Morales, A. (2026). *Aplicaciones Web U4. Material de clase*. Universidad Tecnológica de la Selva.
- alwaysdata. (s. f.). *Adding a site*. https://help.alwaysdata.com/en/docs/web-hosting/sites/add-a-site/
- alwaysdata. (s. f.). *MariaDB / MySQL*. https://help.alwaysdata.com/en/docs/web-hosting/databases/mariadb/
- phpMyAdmin. (s. f.). *Documentación*. https://docs.phpmyadmin.net/
- Laravel. (s. f.). *Deployment*. https://laravel.com/docs/13.x/deployment
