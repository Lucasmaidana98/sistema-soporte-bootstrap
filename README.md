# Sistema Soporte Bootstrap

Un sistema de soporte técnico desarrollado con Laravel y Bootstrap usando el template SB Admin 2. Implementa un sistema robusto de autenticación, roles y gestión de usuarios con metodología TDD.

## 🚀 Características

- **Autenticación completa**: Login, registro y logout
- **Sistema de roles**: Admin, User, Support
- **Panel de administración**: Gestión de usuarios y roles
- **Validaciones robustas**: Con mensajes en español
- **Testing completo**: Tests unitarios y de integración
- **UI moderna**: SB Admin 2 con Bootstrap
- **Metodología TDD**: Test-Driven Development

## 🛠️ Tecnologías

- **Backend**: Laravel 12.21.0
- **Frontend**: Bootstrap 4 + SB Admin 2
- **Base de Datos**: SQLite (configurable)
- **Testing**: PHPUnit
- **PHP**: 8.3.6

## 📋 Requisitos

- PHP >= 8.3
- Composer
- Node.js (para assets)

## ⚡ Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/lukka/sistema-soporte-bootstrap.git
cd sistema-soporte-bootstrap
```

2. **Instalar dependencias**
```bash
composer install
npm install
```

3. **Configurar entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**
```bash
php artisan migrate --seed
```

5. **Iniciar servidor**
```bash
php artisan serve
```

## 👥 Usuarios por Defecto

Después de ejecutar los seeders, tendrás estos usuarios disponibles:

| Email | Contraseña | Rol |
|-------|------------|-----|
| admin@sistema-soporte.com | password | Admin |
| support@sistema-soporte.com | password | Support |
| test@example.com | password | User |

## 🧪 Testing

Ejecutar todos los tests:
```bash
php artisan test
```

Ejecutar solo tests unitarios:
```bash
php artisan test --testsuite=Unit
```

Ejecutar solo tests de funcionalidad:
```bash
php artisan test --testsuite=Feature
```

### 📊 Estadísticas de Tests

- **Tests totales**: 49
- **Assertions**: 122
- **Tests unitarios**: 18 (modelos)
- **Tests de integración**: 31 (controladores)

## 🔐 Roles y Permisos

### Admin
- Acceso completo al sistema
- Gestión de usuarios y roles
- Eliminación de registros

### Support
- Gestión de usuarios
- Visualización de roles
- Soporte técnico

### User
- Acceso básico al dashboard
- Gestión de perfil propio

## 🎨 Interfaz

El sistema utiliza **SB Admin 2**, un template moderno de Bootstrap que incluye:

- Dashboard responsivo
- Navegación intuitiva
- Formularios con validación
- Tablas paginadas
- Modales y alertas
- Iconos FontAwesome

## 🏗️ Arquitectura

### Modelos
- **User**: Sistema de usuarios con relaciones many-to-many con roles
- **Role**: Sistema de roles con usuarios asociados

### Validaciones
- **LoginRequest**: Validación de credenciales
- **RegisterRequest**: Validación completa de registro
- **StoreRoleRequest/UpdateRoleRequest**: Validación de roles
- **StoreUserRequest/UpdateUserRequest**: Validación de usuarios

### Controladores
- **AuthController**: Autenticación y dashboard
- **RoleController**: CRUD completo de roles
- **UserController**: CRUD completo de usuarios

## 📁 Estructura del Proyecto

```
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controladores
│   │   └── Requests/        # Validaciones
│   └── Models/              # Modelos Eloquent
├── database/
│   ├── migrations/          # Migraciones
│   └── seeders/            # Seeders
├── resources/
│   └── views/              # Vistas Blade
├── tests/
│   ├── Feature/            # Tests de integración
│   └── Unit/               # Tests unitarios
└── routes/
    └── web.php             # Rutas web
```

## 🔧 Configuración

### Base de Datos
Por defecto usa SQLite. Para cambiar a MySQL, actualiza `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_soporte
DB_USERNAME=root
DB_PASSWORD=
```

### Validaciones
Las validaciones incluyen:
- Emails con formato RFC
- Contraseñas seguras (mayúscula, minúscula, número, carácter especial)
- Nombres solo con letras y espacios
- Roles con formato específico

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit tus cambios (`git commit -am 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

## 📝 Casos de Uso

### Administrador del Sistema
- Gestiona usuarios y sus roles
- Controla accesos y permisos
- Elimina registros cuando es necesario
- Visualiza estadísticas del sistema

### Agente de Soporte
- Crea y edita usuarios
- Visualiza información de roles
- Brinda soporte técnico a usuarios
- Accede al panel administrativo limitado

### Usuario Final
- Accede a su dashboard personalizado
- Edita su perfil personal
- Visualiza información básica del sistema
- Navega por las funcionalidades disponibles

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👨‍💻 Autor

Desarrollado con ❤️ siguiendo metodología TDD y las mejores prácticas de Laravel.

---

**Nota**: Este sistema fue desarrollado como una demostración de un stack completo Laravel + Bootstrap con autenticación robusta y sistema de roles.
