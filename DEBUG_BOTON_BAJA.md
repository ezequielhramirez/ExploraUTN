# 🔍 DEBUG: Botón "Darme de baja" no visible

## 🎯 **DIAGNÓSTICO DEL PROBLEMA**

El botón "Darme de baja" no se visualiza. Voy a agregar información de debug para identificar la causa.

## 🔧 **DEBUG AGREGADO**

He modificado la vista para mostrar información de diagnóstico:

### **Si eres admin:**
- Mostrará: "Rol: admin"

### **Si eres estudiante pero la inscripción no está confirmada:**
- Mostrará: "Estado: [estado_actual]"

### **Si eres estudiante con inscripción confirmada:**
- Mostrará el botón "Darme de baja"

## 📋 **PASOS PARA DIAGNOSTICAR**

### 1. **Verificar tu usuario actual:**
```
- Inicia sesión como estudiante
- Emails disponibles:
  - betiana.ramirez@estudiante.utn.edu.ar / estudiante123
  - ezequiel.ramirez@estudiante.utn.edu.ar / estudiante123
  - maria.lopez@estudiante.utn.edu.ar / estudiante123
```

### 2. **Verificar inscripciones:**
- Ve a "Mis Inscripciones" en el dashboard
- Observa la columna "Acciones"
- Verifica qué información aparece

### 3. **Posibles causas:**

#### **Causa 1: No eres estudiante**
- **Síntoma:** Aparece "Rol: admin" o similar
- **Solución:** Inicia sesión como estudiante

#### **Causa 2: No tienes inscripciones confirmadas**
- **Síntoma:** Aparece "Estado: inscrito" o similar
- **Solución:** Necesitas cambiar el estado a 'confirmada'

#### **Causa 3: No tienes inscripciones**
- **Síntoma:** La tabla está vacía
- **Solución:** Ejecutar seeders o crear inscripciones

## 🛠️ **SOLUCIONES RÁPIDAS**

### **Si no tienes inscripciones:**
```bash
# Ejecutar seeders
php artisan db:seed --class=InscripcionSeeder
```

### **Si las inscripciones no están confirmadas:**
```sql
-- Cambiar estado de inscripciones a confirmada
UPDATE inscripciones SET estado = 'confirmada' WHERE user_id = [tu_user_id];
```

### **Usuario de prueba garantizado:**
- **Email:** maria.lopez@estudiante.utn.edu.ar
- **Password:** estudiante123
- **Rol:** estudiante
- **Tiene inscripciones confirmadas:** ✅

## 📊 **INFORMACIÓN ADICIONAL**

### **Estados válidos para mostrar el botón:**
- ✅ `confirmada` - Muestra botón "Darme de baja"
- ❌ `inscrito` - No muestra botón
- ❌ `cancelada` - No muestra botón
- ❌ `pendiente` - No muestra botón

### **Roles válidos:**
- ✅ `estudiante` - Puede ver el botón
- ❌ `admin` - No ve el botón (tiene otros controles)

---

**📝 Próximo paso:** Inicia sesión como estudiante y dime qué información de debug ves en la columna "Acciones".
