# 🏋️ GymApp - Sistema de Gestión para Gimnasio

Aplicación web moderna y profesional para la gestión completa de un gimnasio, desarrollada con Laravel 11, Livewire y TailwindCSS.

## ✨ Características Principales

### 👥 Gestión de Usuarios

- Registro y administración completa de clientes
- Estados: Activo / Inactivo / Vencido
- Información detallada: documento, teléfono, correo, fechas
- Historial completo de pagos por usuario
- Vista de perfil individual con toda la información

### 💰 Pagos y Suscripciones

- Registro de pagos con múltiples métodos (efectivo, transferencia)
- Cálculo automático según plan seleccionado:
    - Días personalizados: $5,000 por día
    - Semanal: $20,000
    - Quincenal: $35,000
    - Mensual: $60,000
- Soporte para adjuntar comprobantes de pago
- Historial completo de transacciones
- Extensión automática de suscripciones

### ⏱️ Control de Vigencia Automático

- Comando programado que verifica vencimientos diariamente
- Cambio automático de estado a "Inactivo" al vencer
- Sistema de notificaciones (preparado para envío de emails)
- Renovación automática al registrar nuevo pago

### 🏋️ Módulo de Rutinas

- Gestión de rutinas por el administrador
- Niveles: Principiante, Intermedio, Avanzado
- Objetivos personalizables
- Rutinas destacadas
- Vista pública sin necesidad de autenticación
- Diseño atractivo con imágenes

### 📊 Reportes y Estadísticas

- Dashboard con métricas en tiempo real
- Exportación a PDF de reportes generales
- Estadísticas de ingresos mensuales
- Usuarios activos vs inactivos
- Vencimientos próximos
- (Excel preparado para implementación futura)

### 🎨 UI/UX Premium

- Diseño dark mode moderno y elegante
- Colores energéticos (naranja primario)
- Totalmente responsive (móvil, tablet, escritorio)
- Animaciones y transiciones suaves
- Sidebar de navegación intuitivo
- Iconografía clara y consistente

## 🛠️ Stack Tecnológico

- **Backend:** Laravel 11
- **Frontend:** Livewire 4 + Blade Components
- **Estilos:** TailwindCSS (vía CDN)
- **Base de Datos:** MySQL
- **Autenticación:** Laravel Breeze
- **PDF:** DomPDF
- **Interactividad:** Alpine.js

## 📋 Requisitos

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- Node.js y NPM (para compilar assets)

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
cd c:/laragon/www/Gimnasio
```

### 2. Configurar base de datos

Crear la base de datos en MySQL:

```sql
CREATE DATABASE gimnasio;
```

Configurar el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gimnasio
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Instalar dependencias

```bash
composer install
npm install
```

### 4. Generar key de aplicación

```bash
php artisan key:generate
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

Esto creará:

- Usuario administrador: `admin@gimnasio.com` / `password`
- Usuarios de ejemplo con diferentes estados
- Estructura completa de base de datos

### 6. Compilar assets

```bash
npm run dev
```

### 7. Iniciar servidor

```bash
php artisan serve
```

La aplicación estará disponible en: `http://localhost:8000`

## 👤 Credenciales de Acceso

**Administrador:**

- Email: `admin@gimnasio.com`
- Contraseña: `password`

**Usuarios de prueba:**

- Email: `juan@gimnasio.com` / `password` (Activo)
- Email: `maria@gimnasio.com` / `password` (Vencido)

## 📅 Tareas Programadas

Para que el sistema verifique automáticamente los vencimientos, configurar el cron:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

O ejecutar manualmente:

```bash
php artisan subscription:check
```

## 🗂️ Estructura del Proyecto

```
app/
├── Console/Commands/
│   └── CheckSubscriptions.php      # Comando de verificación de vencimientos
├── Http/
│   ├── Controllers/Admin/
│   │   └── ReportController.php    # Exportación de reportes
│   └── Middleware/
│       └── EnsureUserIsAdmin.php   # Middleware de autorización
├── Livewire/
│   ├── Payments/
│   │   ├── Create.php              # Registro de pagos
│   │   └── Index.php               # Listado de pagos
│   ├── Routines/
│   │   ├── Create.php              # Crear rutinas
│   │   └── Index.php               # Gestión de rutinas
│   └── Users/
│       ├── Index.php               # Listado de usuarios
│       └── Show.php                # Detalle de usuario
├── Models/
│   ├── Payment.php
│   ├── Routine.php
│   └── User.php
└── Services/
    └── PaymentService.php          # Lógica de cálculos

resources/views/
├── admin/
│   └── reports.blade.php           # Dashboard de reportes
├── exports/
│   └── report-pdf.blade.php        # Template PDF
├── layouts/
│   ├── app.blade.php               # Layout admin
│   └── guest.blade.php             # Layout público
├── livewire/
│   ├── payments/
│   ├── routines/
│   └── users/
├── routines/
│   └── public.blade.php            # Vista pública de rutinas
├── dashboard.blade.php             # Dashboard principal
└── welcome.blade.php               # Landing page
```

## 🔐 Seguridad

- Middleware `admin` protege rutas administrativas
- Validación de roles en cada acción sensible
- Protección CSRF en todos los formularios
- Sanitización de inputs
- Hashing de contraseñas con Bcrypt

## 🎯 Próximas Mejoras Sugeridas

- [ ] Exportación a Excel (paquete ya instalado: maatwebsite/excel)
- [ ] Envío real de emails de notificación
- [ ] Sistema de notificaciones en tiempo real
- [ ] Gráficos interactivos con Chart.js
- [ ] Módulo de asistencia con QR
- [ ] App móvil con API REST
- [ ] Sistema de reservas de clases
- [ ] Integración con pasarelas de pago

## 📝 Notas de Desarrollo

### Comandos Útiles

```bash
# Limpiar cachés
php artisan optimize:clear

# Cachear rutas (producción)
php artisan route:cache

# Cachear configuración (producción)
php artisan config:cache

# Ver rutas
php artisan route:list

# Crear componente Livewire
php artisan make:livewire NombreComponente
```

### Convenciones de Código

- PSR-12 para estilo de código PHP
- Nombres de rutas en snake_case
- Componentes Livewire en PascalCase
- Variables en camelCase

## 🐛 Troubleshooting

**Error de permisos en storage:**

```bash
chmod -R 775 storage bootstrap/cache
```

**Error de migraciones:**

```bash
php artisan migrate:fresh --seed
```

**Livewire no funciona:**

```bash
php artisan livewire:publish --config
php artisan optimize:clear
```

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 👨‍💻 Autor

Desarrollado con ❤️ para la gestión moderna de gimnasios.

---

**¿Necesitas ayuda?** Revisa la documentación de Laravel: https://laravel.com/docs
