# 🎓 ExploraUTN - Sistema de Gestión de Talleres Extracurriculares

![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![Livewire](https://img.shields.io/badge/Livewire-v3-green.svg)
![License](https://img.shields.io/badge/License-MIT-yellow.svg)

## 📋 Descripción

**ExploraUTN** es un sistema web moderno desarrollado en Laravel 12 para la gestión integral de talleres extracurriculares universitarios. Proporciona una interfaceAiAmigable para administrar talleres, inscripciones y asistencias de estudiantes.

### ✨ Características Principales

- 🔧 **Gestión completa de talleres** (CRUD con validaciones)
- 👥 **Sistema de inscripciones** con control de cupos automático
- 📊 **Registro y seguimiento de asistencias** en tiempo real
- 🔐 **Autenticación de usuarios** con roles diferenciados
- 📱 **Interfaz responsive** con componentes Livewire
- 📄 **Generación de reportes** en PDF con DomPDF
- 🚀 **API RESTful** para integración externa

## 🛠️ Tecnologías Utilizadas

- **Framework**: Laravel 12.0
- **Frontend**: Livewire + Volt + Flux UI
- **Base de Datos**: SQLite (configurable para MySQL/PostgreSQL)
- **Autenticación**: Laravel Breeze
- **PDF**: DomPDF
- **Testing**: Pest PHP
- **Styling**: Tailwind CSS

## 📊 Esquema de Base de Datos

### Tablas Principales

- **users**: Gestión de usuarios del sistema
- **talleres**: Información de talleres disponibles
- **inscripcions**: Registros de inscripciones de estudiantes
- **asistencias**: Control de asistencias por taller

### Relaciones

```text
users (1) -----> (N) inscripcions
talleres (1) -----> (N) inscripcions
inscripcions (1) -----> (N) asistencias
```

## 🚀 Instalación y Configuración

### Prerrequisitos

- PHP >= 8.2
- Composer
- Node.js y npm
- Servidor web (Apache/Nginx) o usar el servidor integrado de Laravel

### Pasos de Instalación

1. **Clonar el repositorio**

   ```bash
   git clone https://github.com/tu-usuario/exploratn.git
   cd exploratn
   ```

2. **Instalar dependencias de PHP**

   ```bash
   composer install
   ```

3. **Instalar dependencias de Node.js**

   ```bash
   npm install
   ```

4. **Configurar archivo de entorno**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar base de datos en `.env`**

   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

6. **Ejecutar migraciones**

   ```bash
   php artisan migrate
   ```

7. **Compilar assets**

   ```bash
   npm run build
   ```

8. **Iniciar servidor de desarrollo**

   ```bash
   php artisan serve
   ```

La aplicación estará disponible en `http://localhost:8000`

## 📱 Uso del Sistema

### Para Administradores

1. **Gestión de Talleres**
   - Crear, editar y eliminar talleres
   - Configurar cupos y horarios
   - Visualizar estadísticas de inscripción

2. **Control de Inscripciones**
   - Revisar solicitudes de inscripción
   - Gestionar listas de espera
   - Generar reportes de participación

3. **Registro de Asistencias**
   - Marcar asistencias por taller
   - Visualizar histórico de asistencias
   - Exportar reportes en PDF

### Para Estudiantes

1. **Explorar Talleres**
   - Visualizar talleres disponibles
   - Ver detalles y cupos disponibles

2. **Inscripciones**
   - Inscribirse en talleres de interés
   - Ver estado de inscripciones

## 🔧 Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Ejecutar tests
php artisan test

# Generar datos de prueba
php artisan db:seed

# Crear un nuevo componente Livewire
php artisan make:livewire NombreComponente

# Linter de código
./vendor/bin/pint
```

## 📚 API Endpoints

### Talleres

- `GET /api/talleres` - Listar todos los talleres
- `GET /api/talleres/{id}` - Obtener un taller específico
- `POST /api/talleres` - Crear nuevo taller
- `PUT /api/talleres/{id}` - Actualizar taller
- `DELETE /api/talleres/{id}` - Eliminar taller

### Inscripciones

- `GET /api/inscripciones` - Listar inscripciones
- `POST /api/inscripciones` - Crear nueva inscripción
- `DELETE /api/inscripciones/{id}` - Cancelar inscripción

### Asistencias

- `GET /api/asistencias` - Listar asistencias
- `POST /api/asistencias` - Registrar asistencia

*Para documentación completa de la API, consultar el archivo `API_DOCUMENTATION.md`*

## 🧪 Testing

El proyecto incluye pruebas automatizadas con Pest PHP:

```bash
# Ejecutar todas las pruebas
php artisan test

# Ejecutar pruebas con cobertura
php artisan test --coverage

# Ejecutar pruebas específicas
php artisan test --filter NombreDeLaPrueba
```

## 📁 Estructura del Proyecto

```text
ExploraUTN/
├── app/
│   ├── Http/Controllers/     # Controladores API
│   ├── Livewire/            # Componentes Livewire
│   └── Models/              # Modelos Eloquent
├── database/
│   ├── migrations/          # Migraciones de BD
│   └── seeders/            # Datos de prueba
├── resources/
│   ├── views/              # Vistas Blade
│   └── css/                # Estilos
├── routes/
│   ├── web.php             # Rutas web
│   └── api.php             # Rutas API
└── tests/                  # Pruebas automatizadas
```

## 🤝 Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👥 Autores

- **[Tu Nombre]** - *Desarrollo inicial* - [TuGitHub](https://github.com/tu-usuario)
- **[Compañero 1]** - *Colaborador* - [GitHub](https://github.com/usuario1)
- **[Compañero 2]** - *Colaborador* - [GitHub](https://github.com/usuario2)

## 🎓 Contexto Académico

Este proyecto fue desarrollado como parte del curso de **Programación III** en la Universidad Tecnológica Nacional (UTN), demostrando la implementación de conceptos avanzados de desarrollo web con Laravel y arquitectura MVC.

## 📞 Soporte

Si tienes alguna pregunta o necesitas ayuda, puedes:

- Abrir un [issue](https://github.com/tu-usuario/exploratn/issues)
- Contactar a los desarrolladores
- Revisar la documentación del proyecto

---

⭐ **¡No olvides darle una estrella al proyecto si te resulta útil!**
