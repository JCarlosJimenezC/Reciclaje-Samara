# Reciclaje Sámara

> Sistema de gestión de reciclaje para la localidad de **Sámara, Guanacaste, Costa Rica**.

> **Nota:** Este proyecto requiere PHP y .NET instalados localmente. No es compatible con GitHub Pages (que solo sirve HTML/CSS/JS estático). Para verlo en funcionamiento siga las instrucciones de instalación más abajo.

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

## Requisitos previos

| Herramienta | Versión mínima | Descarga |
|-------------|---------------|---------|
| PHP | 8.2 | https://www.php.net/downloads |
| Composer | 2.x | https://getcomposer.org |
| .NET SDK | 10.0 | https://dotnet.microsoft.com/download |

Verifica que estén instalados:
```bash
php --version
composer --version
dotnet --version
```

---

## Instalación paso a paso

### 1. Clonar o descargar el proyecto

```bash
# Si usas Git
git clone <url-del-repositorio> Reciclaje-Samara
cd Reciclaje-Samara

# O simplemente descarga el ZIP y descomprímelo
```

---

### 2. Configurar el backend (Laravel)

Abre una terminal y ejecuta **en orden**:

```bash
cd backend-laravel
```

**Instalar dependencias PHP:**
```bash
composer install
```

**Configurar variables de entorno:**
```bash
# En Windows (PowerShell)
copy .env.example .env

# En Mac/Linux
cp .env.example .env
```

**Generar clave de la aplicación:**
```bash
php artisan key:generate
```

**Crear las tablas en la base de datos:**
```bash
php artisan migrate
```

**Cargar datos de prueba** (materiales, estaciones y 5 usuarios de Sámara):
```bash
php artisan db:seed
```

**Levantar el servidor:**
```bash
php artisan serve
```

El backend queda disponible en **http://localhost:8000**

Panel de administración: **http://localhost:8000/admin**

> Deja esta terminal abierta mientras uses la aplicación.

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

### 3. Correr el cliente C# (estación de reciclaje)

Abre **una segunda terminal** (sin cerrar la del backend) y ejecuta:

```bash
cd cliente-csharp/EstacionReciclaje
dotnet run
```

**Usuarios de prueba disponibles:**

| Nombre | Cédula |
|--------|--------|
| María Vargas Mora | `5-0123-0456` |
| Carlos Jiménez Solís | `5-0234-0567` |
| Ana Rojas Campos | `5-0345-0678` |
| Luis Pérez Ulate | `5-0456-0789` |
| Sofía Murillo Vega | `5-0567-0890` |

### Flujo de uso en la estación

1. Ingrese la **cédula** del ciudadano
2. El sistema consulta la API y muestra su nombre y puntos actuales
3. Seleccione el **material** de la lista numerada
4. Ingrese la **cantidad** en kg (o la unidad indicada)
5. Confirme — el sistema muestra los puntos que recibirá
6. El registro se guarda en Laravel y se actualiza el total de puntos

### Configurar otra URL de API (opcional)

Si el servidor Laravel corre en otra máquina o puerto, edite la línea 3 de `Program.cs`:

```csharp
const string API_BASE = "http://localhost:8000/api/";
//                       ^^^^^^^^^^^^^^^^^^^^^^^^^^^
//                       Cambie esto por la IP/puerto real
```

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

## Solución de problemas comunes

| Error | Solución |
|-------|----------|
| `php: command not found` | Instalar PHP desde https://www.php.net/downloads y agregarlo al PATH |
| `composer: command not found` | Instalar Composer desde https://getcomposer.org |
| `dotnet: command not found` | Instalar .NET SDK desde https://dotnet.microsoft.com/download |
| `No application encryption key has been specified` | Ejecutar `php artisan key:generate` |
| `SQLSTATE: no such table` | Ejecutar `php artisan migrate` |
| Cliente C# muestra "Error al conectar" | Verificar que `php artisan serve` esté corriendo en otra terminal |
| Puerto 8000 ocupado | Usar `php artisan serve --port=8080` y actualizar `API_BASE` en `Program.cs` |

---

*Proyecto desarrollado para la comunidad de Sámara, Guanacaste, Costa Rica.*
