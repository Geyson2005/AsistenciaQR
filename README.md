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

