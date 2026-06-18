# Reciclaje Sámara

Sistema de gestión de reciclaje para la localidad de **Sámara, Guanacaste, Costa Rica**.

## Arquitectura

```
┌─────────────────────────┐        HTTP/REST        ┌─────────────────────┐
│  Cliente C# (.NET 10)   │ ───────────────────────► │  Backend Laravel 13  │
│  Estación de reciclaje  │                          │  API + Panel Admin   │
│  (consola)              │ ◄─────────────── JSON ── │  SQLite              │
└─────────────────────────┘                          └─────────────────────┘
```

Laravel es el **único dueño de la base de datos** (SQLite). El cliente C# nunca accede directamente al archivo `.sqlite` — todo pasa por la API REST. Esto permite conectar múltiples estaciones físicas sin riesgo de corrupción de datos.

---

## Estructura del proyecto

```
Reciclaje-Samara/
├── backend-laravel/          # API REST + panel web admin
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── Api/          # MaterialController, UsuarioController,
│   │   │   │                 # RegistroController, ReporteController
│   │   │   └── Admin/        # DashboardController, MaterialController,
│   │   │                     # EstacionController, UsuarioController
│   │   └── Models/           # Usuario, Material, Estacion, RegistroReciclaje
│   ├── database/
│   │   ├── database.sqlite
│   │   ├── migrations/
│   │   └── seeders/ReciclajeSeeder.php
│   └── routes/
│       ├── api.php           # Endpoints REST
│       └── web.php           # Panel admin (/admin)
└── cliente-csharp/
    └── EstacionReciclaje/
        ├── Models/           # Usuario.cs, Material.cs, RegistroReciclaje.cs
        ├── Services/         # ApiService.cs
        └── Program.cs        # Flujo principal de la estación
```

---

## Levantar el backend

### Requisitos
- PHP 8.x
- Composer 2.x

### Pasos

```bash
cd backend-laravel

# Instalar dependencias (ya hecho si clonaste el repo con vendor/)
composer install

# Copiar variables de entorno
cp .env.example .env
php artisan key:generate

# Crear la base de datos y correr migraciones
php artisan migrate

# Cargar datos de prueba (materiales, estaciones y usuarios de Sámara)
php artisan db:seed

# Levantar el servidor
php artisan serve
```

El backend queda disponible en **http://localhost:8000**

Panel de administración: **http://localhost:8000/admin**

---

## Endpoints API

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/materiales` | Lista de materiales activos y sus puntos |
| GET | `/api/materiales/{id}` | Detalle de un material |
| GET | `/api/usuarios/{cedula}` | Datos del usuario + puntos acumulados |
| POST | `/api/usuarios` | Registrar nuevo usuario |
| GET | `/api/usuarios/{cedula}/historial` | Historial de reciclaje del usuario |
| POST | `/api/registros` | Crear un registro de reciclaje |
| GET | `/api/reportes/resumen` | Totales por material (panel admin) |

### Ejemplo POST /api/registros

```json
{
  "usuario_id":  1,
  "material_id": 1,
  "estacion_id": 1,
  "cantidad_kg": 2.5
}
```

---

## Correr el cliente C#

### Requisitos
- .NET 10 SDK

### Configurar la URL de la API

En `cliente-csharp/EstacionReciclaje/Program.cs`, línea 3:

```csharp
const string API_BASE = "http://localhost:8000/api/";
```

Si el servidor Laravel corre en otra dirección, cámbiala aquí. También puedes cambiar el `ESTACION_ID` (línea 4) para identificar qué estación física es esta terminal.

### Ejecutar

```bash
cd cliente-csharp/EstacionReciclaje
dotnet run
```

### Flujo de uso en la estación

1. El operario ingresa la **cédula** del ciudadano
2. El sistema valida el usuario contra la API y muestra sus puntos
3. Se selecciona el **material** de la lista
4. Se ingresa la **cantidad** (kg, litros, etc.)
5. Se muestra un preview de los puntos a ganar
6. Al confirmar, se envía el registro a Laravel
7. Se muestra la confirmación con el nuevo total de puntos

---

## Panel de administración

Disponible en `http://localhost:8000/admin`

- **Dashboard**: estadísticas generales, gráfica por material, top 5 recicladores, registros recientes
- **Materiales**: CRUD completo (nombre, puntos por kg/unidad, activar/desactivar)
- **Estaciones**: CRUD de puntos de recolección
- **Usuarios**: listado con ranking, historial individual por usuario

---

## Base de datos

```
usuarios            materiales           estaciones
────────────        ──────────────       ──────────────
id                  id                   id
nombre              nombre               nombre
cedula (unique)     puntos_por_kg        ubicacion
email               unidad               activa
telefono            descripcion          created_at
puntos_totales      activo               updated_at
created_at          created_at
updated_at          updated_at

registros_reciclaje
───────────────────
id
usuario_id   → usuarios.id
material_id  → materiales.id
estacion_id  → estaciones.id
cantidad_kg
puntos_obtenidos
notas
created_at
updated_at
```

---

## Materiales configurados (por defecto)

| Material | Puntos por unidad |
|----------|-------------------|
| Plástico PET | 15 pts/kg |
| Vidrio | 8 pts/kg |
| Papel / Cartón | 5 pts/kg |
| Aluminio | 30 pts/kg |
| Aceite usado | 20 pts/litro |
| Electrónicos | 25 pts/kg |

---

*Proyecto desarrollado para la comunidad de Sámara, Guanacaste, Costa Rica.*
