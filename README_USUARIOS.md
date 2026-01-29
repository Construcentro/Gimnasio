# Sistema de Gestión de Gimnasio

## Cambios Implementados

### 1. Registro Público Deshabilitado
- ✅ Se ha deshabilitado el registro público de usuarios
- ✅ Solo los administradores pueden crear nuevos usuarios
- ✅ Los administradores pueden asignar roles (admin, instructor, user)

### 2. Campos Adicionales en Usuarios
Se agregaron los siguientes campos al perfil de usuario:

**Información Física:**
- Peso (kg)
- Estatura (m/cm)
- Género (Masculino/Femenino/Otro)
- Fecha de Nacimiento

**Información de Emergencia:**
- Contacto de Emergencia (nombre)
- Teléfono de Emergencia
- Condiciones Médicas

### 3. Gestión de Usuarios

**Para Administradores:**
- ✅ Crear nuevos usuarios con todos los campos
- ✅ Editar información completa de usuarios
- ✅ Asignar roles y estados
- ✅ Ver información detallada de cada usuario
- ✅ Gestionar contraseñas de usuarios

**Para Usuarios:**
- ✅ Editar su propio perfil
- ✅ Actualizar información personal y física
- ✅ Cambiar su contraseña
- ✅ Gestionar información de emergencia

## Credenciales de Acceso

### Usuario Administrador por Defecto
```
Email: admin@gimnasio.com
Password: admin123
```

## Instalación y Configuración

### Si es una instalación nueva:

```bash
# 1. Ejecutar migraciones
php artisan migrate

# 2. Ejecutar seeders para crear el usuario admin
php artisan db:seed --class=AdminUserSeeder
```

### Si ya tienes la base de datos:

```bash
# Solo ejecutar la nueva migración
php artisan migrate

# Crear el usuario admin
php artisan db:seed --class=AdminUserSeeder
```

## Uso del Sistema

### Como Administrador:

1. **Crear Usuario:**
   - Ir a "Gestión de Usuarios"
   - Click en "Nuevo Usuario"
   - Completar todos los campos requeridos
   - Asignar rol (admin/instructor/user)
   - Establecer estado inicial

2. **Editar Usuario:**
   - Ir a "Gestión de Usuarios"
   - Click en el usuario deseado
   - Click en "Editar Usuario"
   - Modificar los campos necesarios
   - Guardar cambios

3. **Cambiar Contraseña de Usuario:**
   - En la edición de usuario
   - Completar el campo "Nueva Contraseña"
   - Dejar vacío si no desea cambiarla

### Como Usuario Regular:

1. **Editar Perfil:**
   - Click en tu nombre (esquina superior derecha)
   - Seleccionar "Profile"
   - Actualizar información personal
   - Guardar cambios

2. **Cambiar Contraseña:**
   - En la página de perfil
   - Sección "Update Password"
   - Ingresar contraseña actual y nueva
   - Confirmar cambios

## Estructura de Archivos Modificados

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ProfileController.php (sin cambios)
│   └── Requests/
│       └── ProfileUpdateRequest.php (actualizado)
├── Livewire/
│   └── Users/
│       ├── Create.php (nuevo)
│       ├── Edit.php (nuevo)
│       ├── Index.php (existente)
│       └── Show.php (existente)
└── Models/
    └── User.php (actualizado)

database/
├── migrations/
│   └── 2026_01_21_153827_add_profile_fields_to_users_table.php (nuevo)
└── seeders/
    ├── AdminUserSeeder.php (nuevo)
    └── DatabaseSeeder.php (actualizado)

resources/views/
├── livewire/
│   └── users/
│       ├── create.blade.php (nuevo)
│       ├── edit.blade.php (nuevo)
│       ├── index.blade.php (actualizado)
│       └── show.blade.php (actualizado)
└── profile/
    └── partials/
        └── update-profile-information-form.blade.php (actualizado)

routes/
├── auth.php (actualizado - registro deshabilitado)
└── web.php (actualizado - nuevas rutas)
```

## Notas Importantes

1. **Seguridad:** El registro público está completamente deshabilitado. Solo los administradores pueden crear cuentas.

2. **Roles Disponibles:**
   - `admin`: Acceso completo al sistema
   - `instructor`: Acceso a gestión de rutinas
   - `user`: Acceso básico (perfil y rutinas asignadas)

3. **Campos Opcionales:** Todos los nuevos campos son opcionales, permitiendo flexibilidad en el registro.

4. **Validaciones:** 
   - Email único en el sistema
   - Documento único (si se proporciona)
   - Contraseña mínimo 8 caracteres

## Soporte

Para cualquier problema o pregunta, contactar al administrador del sistema.
