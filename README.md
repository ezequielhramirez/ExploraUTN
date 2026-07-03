# ExploraUTN — Sistema de Gestión de Talleres Extracurriculares

![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![Livewire](https://img.shields.io/badge/Livewire-v3-green.svg)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-v4-38bdf8.svg)

Plataforma web para la gestión integral de talleres extracurriculares gratuitos de la **UTN Facultad Regional Formosa**. Permite a estudiantes inscribirse a talleres, a profesores gestionar sus clases y registrar asistencia, y a administradores controlar todo el sistema.

## Tecnologías

- **Backend**: Laravel 12 + PHP 8.2
- **Frontend**: Livewire 3 + Volt + Flux UI + Tailwind CSS v4
- **Base de datos**: MySQL
- **PDF**: DomPDF (comprobantes de inscripción)
- **API**: RESTful con Laravel Sanctum
- **Testing**: Pest PHP

## Roles del sistema

| Rol | Permisos |
| --- | -------- |
| **Admin** | Gestión completa de talleres, inscripciones, asistencias y usuarios |
| **Profesor** | Gestiona sus propios talleres y registra asistencia |
| **Estudiante** | Explora talleres, se inscribe y descarga comprobantes PDF |

## Instalación local

### Requisitos previos

- PHP >= 8.2 con extensiones: `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `gd`, `bcmath`
- Composer
- Node.js >= 20 y npm
- MySQL 8.0+

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/ezequielhramirez/ExploraUTN.git
cd ExploraUTN

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate
```

```env
# 4. Configurar base de datos en .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=exploraUTN
DB_USERNAME=root
DB_PASSWORD=tu_password
```

```bash
# 5. Migrar y poblar la base de datos
php artisan migrate --seed

# 6. Enlace de almacenamiento
php artisan storage:link

# 7. Compilar assets
npm run build

# 8. Iniciar servidor
php artisan serve
```

La aplicación estará en `http://localhost:8000`

### Usuarios de prueba

| Rol | Email | Contraseña |
| --- | ----- | ---------- |
| Admin | admin@utn.edu.ar | admin123 |
| Profesor | marcos.benitez@frfo.utn.edu.ar | profesor123 |
| Estudiante | betiana.ramirez@estudiante.utn.edu.ar | estudiante123 |

## Estructura del proyecto

```text
ExploraUTN/
├── app/
│   ├── Http/Controllers/     # Controladores API REST
│   ├── Livewire/             # Componentes reactivos (TallerCrud, InscripcionCrud, AsistenciaCrud)
│   ├── Models/               # User, Taller, Inscripcion, Asistencia
│   ├── Policies/             # Autorización por rol
│   └── Services/             # Lógica de negocio
├── database/
│   ├── migrations/           # Esquema de base de datos
│   └── seeders/              # Datos de prueba
├── resources/
│   ├── css/app.css           # Design system (tokens, componentes)
│   └── views/                # Vistas Blade + componentes reutilizables
├── routes/
│   ├── web.php               # Rutas web
│   └── api.php               # Endpoints REST
└── nixpacks.toml             # Configuración de deploy en Railway
```

## Base de datos

```text
users (1) ──→ (N) inscripciones
talleres (1) ──→ (N) inscripciones
users (1) ──→ (N) asistencias
talleres (1) ──→ (N) asistencias
talleres (N) ──→ (1) users [profesor_id]
```

## API REST

```text
GET    /api/talleres              Listar talleres
GET    /api/talleres/{id}         Detalle de un taller
POST   /api/talleres              Crear taller (admin)
PUT    /api/talleres/{id}         Actualizar taller (admin/profesor)
DELETE /api/talleres/{id}         Eliminar taller (admin)

GET    /api/inscripciones         Listar inscripciones
POST   /api/inscripciones         Crear inscripción
DELETE /api/inscripciones/{id}    Cancelar inscripción
```

Autenticación via token Bearer (Laravel Sanctum). Ver `API_DOCUMENTATION.md` para ejemplos completos.

## Testing

```bash
php artisan test
php artisan test --coverage
```

## Deploy en Railway

El proyecto incluye `nixpacks.toml` preconfigurado. Conectar el repositorio a Railway, agregar un servicio MySQL y configurar las variables de entorno del `.env.example`.

## Autores

**Betiana Ramírez Hermosa** — Desarrolladora Full Stack · Técnica Universitaria en Programación (UTN)
[LinkedIn](https://www.linkedin.com/in/betiana-ramirez/) · [GitHub](https://github.com/BetianaRamirez)

**Ezequiel Ramírez Hermosa** — Desarrollador Full Stack · Analista en TIC · Técnico Universitario en Programación (UTN)
[LinkedIn](https://www.linkedin.com/in/ezequielhramirez/) · [GitHub](https://github.com/ezequielhramirez)

---

UTN Facultad Regional Formosa — Talleres extracurriculares gratuitos
