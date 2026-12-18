# Sistema de Asistencias Escolar

Aplicación web para gestionar asistencia escolar con códigos QR y registro manual, alumnos, matrículas e incidencias en instituciones de primaria y secundaria.

## Funcionalidades

- Acceso con roles de administrador y docente y control de usuarios activos.
- Gestión de alumnos, apoderados, docentes, grados, secciones, horarios y años lectivos.
- Matrículas e importación de alumnos desde Excel.
- Códigos QR para asistencia y consulta de incidencias de los padres mediante enlaces con token.
- Registro de presentes, tardanzas, faltas y justificaciones.
- Comunicados, configuración institucional y panel de indicadores.
- Reportes de asistencia e incidencias con exportación PDF y Excel.

## Requisitos

| Componente | Versión o requisito |
| --- | --- |
| PHP | 8.2 o superior compatible con composer.lock |
| Framework | Laravel 12 |
| Dependencias PHP | Composer 2 |
| Compilación frontend | Node.js 22.12+ y npm; Vite 7 también admite Node.js 20.19+ |
| Base de datos de esta guía | MySQL o MariaDB, por ejemplo la incluida en XAMPP |
| Frontend | Blade, Alpine.js, Tailwind CSS 3 y Vite 7 |
| Exportaciones | Laravel DomPDF y Laravel Excel |
| QR | Simple QrCode e Imagick para imágenes PNG |
| Publicación del código | Git y cuenta de GitHub |

Habilita las extensiones PHP requeridas por Composer, incluyendo PDO MySQL, mbstring, XML/DOM, ctype, fileinfo, OpenSSL, tokenizer, curl, GD, ZIP e Imagick. Imagick debe corresponder a la versión y arquitectura del PHP instalado. Revisa qué PHP utiliza la terminal; puede ser distinto del configurado en Apache.

```powershell
php -v
php --ini
php -m
composer --version
node -v
npm -v
git --version
```

Referencia: [requisitos de Node para Vite 7](https://v7.vite.dev/guide/migration).

## Instalación y configuración local en Windows

### 1. Obtener el código

Si ya tienes esta carpeta, entra en ella y continúa con el paso 2. Para una instalación desde GitHub, reemplaza TU_USUARIO por el propietario del repositorio:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/TU_USUARIO/asistencias-escolar.git
cd asistencias-escolar
```

### 2. Instalar dependencias

```powershell
composer install
npm ci
```

Conserva composer.lock y package-lock.json para reproducir las versiones. No uses `--ignore-platform-reqs`: instala las extensiones faltantes que indique Composer. Si PowerShell bloquea npm.ps1, utiliza `npm.cmd ci` y `npm.cmd run build`.

### 3. Preparar el entorno

Solo en una instalación nueva, copia la plantilla y genera la clave:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

No sobrescribas un .env existente. Edita estas variables en .env; la plantilla original usa SQLite y esta guía utiliza MySQL:

```dotenv
APP_NAME="Asistencias Escolar"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=es
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=es_PE

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asistencias_escolar
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

La cuenta root sin contraseña corresponde únicamente a una instalación local que tenga esa configuración. Ajusta usuario, contraseña y puerto según tu servidor. La zona horaria está definida como America/Lima en config/app.php.

### 4. Crear la base de datos

Inicia MySQL desde XAMPP. Con Apache iniciado, abre http://localhost/phpmyadmin y ejecuta en la pestaña SQL:

```sql
CREATE DATABASE asistencias_escolar
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 5. Crear tablas y datos iniciales

Sobre una base nueva y vacía:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
composer check-platform-reqs
```

Los seeders crean un administrador, configuración institucional de ejemplo, grados de primaria y secundaria y un año lectivo activo basado en el año del servidor. No crean alumnos ni secciones de demostración.

Los seeders utilizan insert: no los ejecutes repetidamente en una base inicializada. Para actualizar tablas de una instalación existente utiliza `php artisan migrate`, sin --seed. No uses migrate:fresh sobre datos que quieras conservar.

### 6. Compilar y ejecutar

```powershell
npm run build
php artisan serve
```

Abre http://localhost:8000/login. Mantén la terminal abierta; Ctrl+C detiene el servidor. Para editar CSS o JavaScript con recarga automática, ejecuta `npm run dev` en otra terminal.

Con artisan serve solo necesitas el servicio MySQL de XAMPP. Para servir mediante Apache, configura un VirtualHost con DocumentRoot en `C:/xampp/htdocs/asistencias-escolar/public`, mod_rewrite habilitado y AllowOverride All para permitir .htaccess. Ajusta APP_URL al dominio local elegido. El directorio público del servidor debe ser public/.

### 7. Acceder y configurar la institución

Credenciales creadas por database/seeders/UserSeeder.php, exclusivamente para demostración local:

| Campo | Valor |
| --- | --- |
| Correo | admin@colegio.com |
| Contraseña | admin123 |

Cambia la contraseña desde el perfil antes de exponer la aplicación a una red. Para una instalación real, reemplaza también estos valores del seeder antes de ejecutarlo; no guardes credenciales reales en el repositorio.

1. Actualiza los datos del colegio, la hora de entrada y la tolerancia en Configuración.
2. Revisa las fechas y el estado del año lectivo generado.
3. Crea docentes, usuarios, secciones y horarios.
4. Registra alumnos y apoderados, y realiza las matrículas del año activo.
5. Prueba los QR, la asistencia y una exportación PDF/Excel con datos ficticios.

Define la URL definitiva antes de generar los QR: contienen enlaces absolutos. Para otro dispositivo, localhost apunta a ese dispositivo; utiliza una URL accesible desde él. La cámara requiere permiso del navegador y un contexto seguro como HTTPS (con excepciones para localhost). El lector QR y algunos recursos visuales se cargan desde servicios externos y requieren conexión.

## Correo y almacenamiento

MAIL_MAILER=log escribe los correos en storage/logs/laravel.log; no los envía. Para recuperar contraseñas por correo, configura un proveedor SMTP mediante las variables MAIL_* de .env.example y ejecuta `php artisan config:clear`.

Las fotos y los QR se guardan en storage/app/public y se publican mediante public/storage. El servidor necesita escritura en storage/ y bootstrap/cache/. Si storage:link falla en Windows, revisa los permisos de enlaces simbólicos o el modo de desarrollador de Windows.

## Observaciones del análisis

Esta guía describe el código existente; no certifica una instalación completa ni una auditoría de seguridad. Antes de producción revisa:

- **Autocarga y Linux:** varios archivos no coinciden exactamente con su clase. Por ejemplo, Dashboardcontroller.php declara DashboardController, Alumnoobserver.php declara AlumnoObserver y `Plantillaalumnosexport .php` contiene un espacio antes de la extensión. Corrige nombres y rutas PSR-4; Windows puede ocultar estos problemas. Revisa los avisos de `composer dump-autoload -o` antes del despliegue.
- **Comando QR:** app/Console/Generarqrtodos.php declara App\Console\Commands, pero no está en app/Console/Commands/GenerarQrTodos.php. Corrige la ubicación y comprueba su registro con `php artisan list` antes de usar qr:generar-todos. La opción --regenerar invalida los tokens anteriores.
- **Incidencias:** las rutas del recurso y algunas acciones están fuera del grupo explícito auth en routes/web.php. El middleware CheckUserStatus solo rechaza usuarios autenticados inactivos; revisa la autorización de esas acciones. La consulta pública para padres por token tiene otro propósito.
- **Registro de usuarios:** routes/auth.php habilita /register; revisa si el registro público debe estar disponible para tu institución.
- **Rutas repetidas:** hay declaraciones duplicadas del perfil en routes/web.php; conviene unificarlas.
- **Pruebas:** existen pruebas de ejemplo y autenticación; no debe asumirse cobertura de todos los módulos escolares.

Publicar en GitHub guarda el código. Ejecutar el sistema en Internet requiere un servidor PHP, base de datos y HTTPS. Antes de producción corrige los puntos anteriores, configura APP_ENV=production, APP_DEBUG=false y credenciales propias, y prepara respaldos de base de datos y archivos. Mantén la misma APP_KEY al actualizar una instalación.

## Problemas frecuentes

| Problema | Revisión |
| --- | --- |
| could not find driver | Habilita pdo_mysql en el PHP de la terminal. |
| Conexión rechazada o acceso denegado | Revisa MySQL, puerto y variables DB_*; ejecuta php artisan config:clear. |
| Tabla sessions o cache inexistente | Ejecuta migraciones después de configurar la base. |
| Vite manifest not found | Ejecuta npm ci y npm run build. |
| Fallo al generar QR PNG | Revisa Imagick y permisos de storage. |
| Fotos o QR no visibles | Revisa storage:link y APP_URL. |
| Class not found | Revisa nombres PSR-4 y regenera la autocarga. |
| Error HTTP 500 | Consulta storage/logs/laravel.log; no publiques logs con datos privados. |

## Paso a paso para publicar en GitHub

### 1. Crear un repositorio vacío

En GitHub selecciona New repository:

- Nombre: asistencias-escolar.
- Descripción sugerida: **Sistema web de gestión de asistencia escolar con códigos QR, matrículas, incidencias y reportes PDF/Excel, desarrollado con Laravel 12.**
- Elige visibilidad pública o privada.
- No generes README, .gitignore ni licencia desde GitHub; crea el repositorio vacío para subir esta carpeta.

### 2. Revisar los archivos

El .gitignore excluye dependencias, .env, archivos compilados, bases SQLite y respaldos ZIP de la raíz. Conserva .env.example como plantilla sin secretos, ambos archivos lock, las migraciones y los seeders de ejemplo.

No publiques fotos, documentos, exportaciones, QR reales ni copias de bases con datos de alumnos. Revisa también los archivos colocados manualmente en public/. No necesitas subir vendor/ ni node_modules/.

### 3. Inicializar Git

La carpeta analizada no tenía repositorio Git. Desde PowerShell:

```powershell
cd C:\xampp\htdocs\asistencias-escolar
git init
git branch -M main
git status --short
git add .
git diff --cached --stat
git diff --cached --name-only
```

Revisa la lista antes del commit. .env, app.zip, storage.zip, vendor/ y node_modules/ no deben aparecer preparados. Para retirar un archivo sin borrarlo usa `git rm --cached -- RUTA_DEL_ARCHIVO` y añade su regla a .gitignore.

### 4. Crear el commit y subir

Si Git solicita identidad, configura tu nombre y correo (puedes utilizar el correo noreply proporcionado por GitHub):

```powershell
git config user.name "TU NOMBRE"
git config user.email "TU CORREO DE GITHUB"
```

Reemplaza TU_USUARIO por tu cuenta:

```powershell
git commit -m "Agrega sistema de asistencias escolar y guia de instalacion"
git remote add origin https://github.com/TU_USUARIO/asistencias-escolar.git
git remote -v
git push -u origin main
```

Autentícate cuando Git lo solicite mediante el administrador de credenciales o un token. No incluyas tokens en la URL ni en archivos del proyecto. Si origin ya existe, consulta `git remote -v` y corrige la URL con `git remote set-url origin URL_DEL_REPOSITORIO`.

Referencia: [guía oficial de GitHub para publicar código local](https://docs.github.com/en/migrations/importing-source-code/using-the-command-line-to-import-source-code/adding-locally-hosted-code-to-github?platform=windows).

### 5. Verificar y actualizar

Abre el repositorio y verifica que el README se muestre y que no haya archivos privados. Temas sugeridos: laravel, php, school-management, attendance, qr-code, mysql.

Para cambios posteriores, revisa y selecciona los archivos modificados:

```powershell
git status
git add README.md
git commit -m "Actualiza documentacion"
git push
```

Sustituye README.md por los archivos que quieras incluir. Si ya publicaste un secreto, ignorarlo después no lo elimina del historial: revócalo o cámbialo y limpia el historial antes de seguir compartiéndolo.

## Estructura

| Carpeta | Contenido |
| --- | --- |
| app/ | Modelos, controladores, servicios, importaciones y exportaciones |
| bootstrap/ | Inicialización y middleware |
| config/ | Configuración de Laravel y paquetes |
| database/ | Migraciones y datos iniciales |
| public/ | Punto de entrada web |
| resources/ | Vistas Blade, estilos y JavaScript |
| routes/ | Rutas web y autenticación |
| storage/ | Archivos generados, cachés y logs |
| tests/ | Pruebas existentes |

## Licencia

composer.json declara MIT, pero no hay un archivo LICENSE propio en la raíz. Antes de distribuirlo con esa licencia, confirma los derechos sobre el código y agrega el archivo con el titular correspondiente. Las dependencias conservan sus propias licencias.
