# Meerkats

Aplicación web desarrollada con Laravel para consultar zonas de servicio y solicitar mandados locales.

**Aplicación publicada:** https://meerkats.alwaysdata.net/  
**Repositorio público:** https://github.com/jimenezjorhe354-ctrl/Meerkats  
**Reporte de publicación U4:** [docs/REPORTE_TECNICO_U4.md](docs/REPORTE_TECNICO_U4.md)

## Datos del proyecto

- **Equipo:** Meerkats · Grupo 4B DSM
- **Institución:** Universidad Tecnológica de la Selva
- **Asignatura:** Aplicaciones web
- **Unidad:** U4. Publicación de aplicaciones web
- **Docente:** Armando Méndez Morales
- **Integrantes:** Jorge Alberto Gómez Jiménez, Alan Geovany Gómez Méndez, Eduardo Mauricio Hernández Sánchez, Maylin Alicia Molina Sánchez y Erasmo Avisai Nájera Morales.

## Tecnologías y servicios

- Laravel y PHP
- MariaDB / MySQL
- phpMyAdmin
- alwaysdata (hosting y subdominio)
- FileZilla para transferencia SFTP
- Git y GitHub para control de versiones

## Publicación

El sitio se encuentra publicado en:

**https://meerkats.alwaysdata.net/**

La aplicación fue transferida al alojamiento de alwaysdata mediante SFTP. La base de datos de producción se creó en MariaDB con el nombre `meerkats_app`. El respaldo SQL incluido en este repositorio corresponde a la base de desarrollo `meerkats_nueva`; para importarlo en otro entorno, primero crea una base de datos vacía y selecciona esa base en phpMyAdmin antes de importar el archivo.

## Preparar una copia local

1. Clona el repositorio:
   ```bash
   git clone https://github.com/jimenezjorhe354-ctrl/Meerkats.git
   cd Meerkats
   ```
2. Instala las dependencias de PHP:
   ```bash
   composer install
   ```
3. Copia `.env.example` a `.env` y configura los datos de tu servidor MySQL/MariaDB local. El ejemplo usa la base `meerkats_nueva`, que es el nombre de la base incluida en el respaldo SQL.
4. Importa `database/meerkats.sql` en la base local seleccionada mediante phpMyAdmin o una herramienta equivalente.
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
6. Inicia el servidor de desarrollo:
   ```bash
   php artisan serve
   ```
7. Abre la dirección local que indique Laravel, normalmente `http://127.0.0.1:8000`.

## Seguridad

No publiques el archivo `.env` real, contraseñas de bases de datos, credenciales SFTP ni claves de aplicación. El repositorio contiene `.env.example` como plantilla; los secretos deben configurarse únicamente en el entorno correspondiente.

## Estructura principal

- `app/`: lógica de la aplicación.
- `bootstrap/`: arranque de Laravel.
- `config/`: configuración.
- `database/`: migraciones y respaldo SQL.
- `docs/`: documentación del despliegue.
- `public/`: punto de entrada y recursos públicos.
- `resources/views/`: vistas Blade.
- `routes/`: rutas web.

