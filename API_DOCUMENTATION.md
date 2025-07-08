# 📡 API REST - ExploraUTN

## 🎯 Descripción
API REST sencilla para la gestión de talleres extracurriculares de ExploraUTN. Permite obtener información de talleres, realizar inscripciones y consultar estadísticas.

## 🔗 Base URL
```
http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api
```

## 📋 Endpoints Disponibles

### 1. 📚 Documentación de la API
```http
GET /docs
```
**Descripción:** Obtiene la documentación completa de la API

**Respuesta:**
```json
{
  "nombre": "API ExploraUTN",
  "version": "v1",
  "descripcion": "API REST para la gestión de talleres extracurriculares",
  "endpoints": {...},
  "categorias_disponibles": [...],
  "formato_respuesta": {...}
}
```

### 2. 🎓 Obtener Todos los Talleres
```http
GET /v1/talleres
```
**Descripción:** Obtiene todos los talleres activos con información de inscripciones

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nombre": "Programación Web",
      "descripcion": "Aprende desarrollo web con HTML, CSS y JavaScript",
      "categoria": "Tecnología",
      "fecha_inicio": "2025-08-01",
      "fecha_fin": "2025-08-31",
      "horario": "Lunes y Miércoles 18:00-20:00",
      "ubicacion": "Aula 205",
      "cupo_maximo": 30,
      "inscripciones_count": 15,
      "cupos_disponibles": 15,
      "activo": true
    }
  ],
  "message": "Talleres obtenidos exitosamente"
}
```

### 3. 🎯 Obtener Taller Específico
```http
GET /v1/talleres/{id}
```
**Descripción:** Obtiene un taller específico con detalle de inscripciones

**Parámetros:**
- `id`: ID del taller (número)

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "nombre": "Programación Web",
    "descripcion": "Aprende desarrollo web...",
    "categoria": "Tecnología",
    "fecha_inicio": "2025-08-01",
    "fecha_fin": "2025-08-31",
    "horario": "Lunes y Miércoles 18:00-20:00",
    "ubicacion": "Aula 205",
    "cupo_maximo": 30,
    "activo": true,
    "inscripciones": [
      {
        "id": 1,
        "usuario": "Juan Pérez",
        "email": "juan@example.com",
        "fecha_inscripcion": "2025-07-15 10:30:00",
        "estado": "inscrito"
      }
    ],
    "total_inscripciones": 15,
    "cupos_disponibles": 15
  },
  "message": "Taller obtenido exitosamente"
}
```

### 4. 🏷️ Obtener Talleres por Categoría
```http
GET /v1/talleres/categoria/{categoria}
```
**Descripción:** Obtiene todos los talleres activos de una categoría específica

**Parámetros:**
- `categoria`: Nombre de la categoría

**Categorías disponibles:**
- Tecnología
- Arte y Diseño
- Música
- Deportes
- Idiomas
- Ciencias

**Ejemplo:**
```http
GET /v1/talleres/categoria/Tecnología
```

### 5. ✍️ Crear Inscripción
```http
POST /v1/inscripciones
```
**Descripción:** Crea una nueva inscripción a un taller

**Datos requeridos:**
```json
{
  "user_id": 1,
  "taller_id": 1
}
```

**Respuesta exitosa:**
```json
{
  "success": true,
  "data": {
    "inscripcion_id": 1,
    "usuario": "Juan Pérez",
    "taller": "Programación Web",
    "fecha_inscripcion": "2025-07-07 14:30:00",
    "estado": "inscrito"
  },
  "message": "Inscripción realizada exitosamente"
}
```

**Respuesta de error:**
```json
{
  "success": false,
  "message": "No hay cupos disponibles para este taller"
}
```

### 6. 📊 Obtener Estadísticas
```http
GET /v1/estadisticas
```
**Descripción:** Obtiene estadísticas generales del sistema

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "talleres": {
      "total": 25,
      "activos": 20,
      "inactivos": 5
    },
    "inscripciones": {
      "total": 150
    },
    "usuarios": {
      "estudiantes": 75
    },
    "talleres_por_categoria": [
      {
        "categoria": "Tecnología",
        "cantidad": 8
      },
      {
        "categoria": "Arte y Diseño",
        "cantidad": 5
      }
    ]
  },
  "message": "Estadísticas obtenidas exitosamente"
}
```

## 🛠️ Formato de Respuesta Estándar

Todas las respuestas de la API siguen el mismo formato:

```json
{
  "success": true|false,
  "data": "array|object|null",
  "message": "string"
}
```

## 📝 Códigos de Estado HTTP

- `200 OK`: Operación exitosa
- `201 Created`: Recurso creado exitosamente
- `400 Bad Request`: Datos inválidos o error de validación
- `404 Not Found`: Recurso no encontrado
- `500 Internal Server Error`: Error del servidor

## 🧪 Ejemplos de Uso

### Usando cURL:

```bash
# Obtener todos los talleres
curl -X GET http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api/v1/talleres

# Obtener taller específico
curl -X GET http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api/v1/talleres/1

# Crear inscripción
curl -X POST http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api/v1/inscripciones \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1, "taller_id": 1}'
```

### Usando JavaScript (Fetch):

```javascript
// Obtener talleres
fetch('http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api/v1/talleres')
  .then(response => response.json())
  .then(data => console.log(data));

// Crear inscripción
fetch('http://localhost/ExploraUTN_VFINAL/ExploraUTN/public/api/v1/inscripciones', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    user_id: 1,
    taller_id: 1
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

## 📚 Implementación Técnica

### Tecnologías Utilizadas:
- **Laravel 11** - Framework backend
- **Eloquent ORM** - Manejo de base de datos
- **JSON API** - Formato de respuesta estándar
- **Validaciones** - Validación de datos de entrada

### Arquitectura:
- **Controlador**: `App\Http\Controllers\Api\TallerApiController`
- **Modelos**: `Taller`, `Inscripcion`, `User`
- **Rutas**: Definidas en `routes/api.php`
- **Middleware**: CORS headers para peticiones externas

### Relaciones de Base de Datos:
- **Talleres ↔ Inscripciones**: Uno a muchos
- **Usuarios ↔ Inscripciones**: Uno a muchos
- **Talleres ↔ Usuarios**: Muchos a muchos (a través de inscripciones)

---

**💡 Nota:** Esta API está diseñada para ser simple y cumplir con los requerimientos del proyecto académico, manteniendo la funcionalidad esencial sin agregar complejidad innecesaria.
