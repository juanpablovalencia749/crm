# CRM

Sistema de gestión de clientes construido con Laravel, Vue 3 y MySQL.

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js 18+ y npm
- MySQL 8.0+
- Extensiones de PHP: `bcmath`, `ctype`, `json`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenxml`, `xml`

## Configuración del entorno

### 1. Clonar e instalar dependencias

```bash
composer install
npm install
```

### 2. Configurar base de datos MySQL

Crea una base de datos MySQL:

```sql
CREATE DATABASE crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Variables de entorno

Copia el archivo de ejemplo y ajústalo:

```bash
cp .env.example .env
```

Edita `.env` con los datos de tu base de datos:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

> Si usas Laravel Sail (Docker), los valores por defecto usan `sail` como usuario y `password` como contraseña.

### 4. Generar clave de aplicación

```bash
php artisan key:generate
```

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

Esto creará las tablas: `users`, `clients`, `contacts`, `sessions`, `cache`, `jobs`.

### 6. Iniciar servidores

```bash
php artisan serve
npm run dev
```

- Backend: `http://localhost:8000`
- Frontend con recarga en caliente: se sirve desde Vite en el puerto que indique la terminal.

## Comandos útiles

| Comando | Descripción |
|---|---|
| `composer run dev` | Inicia servidor PHP y Vite simultáneamente |
| `npm run build` | Compila assets para producción |
| `php artisan migrate` | Ejecuta migraciones pendientes |
| `php artisan migrate:fresh` | Reinicia la base de datos desde cero |
| `php artisan migrate:fresh --seed` | Reinicia DB y ejecuta seeders |
| `php artisan queue:work` | Procesa trabajos en cola |

## Estructura del proyecto

```
app/
├── Http/Controllers/   # Controladores (ClientController, ContactController)
├── Http/Requests/       # Validaciones (StoreClientRequest, UpdateClientRequest)
├── Models/              # Modelos Eloquent (Client, Contact, User)
resources/js/
├── components/
│   ├── clients/         # Componentes de clientes (lista, tarjeta, formulario)
│   ├── contacts/        # Componentes de contactos
│   ├── ui/              # Componentes de UI reutilizables (shadcn/vue)
│   └── common/          # Diálogos y componentes compartidos
├── stores/              # Pinia stores
└── lib/                 # Utilidades (cn, etc.)
```
