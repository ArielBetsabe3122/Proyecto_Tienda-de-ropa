# Backend Laravel - Tienda de Ropa NOVA STYLE

Backend completo con autenticacion (login, registro, logout) usando
Laravel Sanctum, base de datos MySQL y todas las tablas de una tienda
de ropa real.

---

## Lo que hay aqui

```
backend/
├── app/
│   ├── Http/Controllers/Api/AuthController.php  (login/registro/logout)
│   └── Models/                                   (10 modelos Eloquent)
├── bootstrap/app.php                             (configuracion de la app)
├── config/
│   ├── cors.php                                  (permite llamadas desde Vue)
│   └── sanctum.php                               (config de tokens)
├── database/
│   ├── migrations/                               (11 archivos para crear tablas)
│   └── seeders/                                  (datos de ejemplo)
├── routes/api.php                                (rutas de la API)
└── .env.example                                  (plantilla de configuracion)
```

---

## Requisitos previos

Antes de empezar, asegurate de tener instalado en tu maquina:

1. **PHP 8.2+** (XAMPP ya lo trae)
2. **Composer** - https://getcomposer.org/download/
3. **MySQL** corriendo (XAMPP)
4. **Git** (opcional pero util)

Verifica en una terminal:
```
php -v
composer --version
```

Si alguno no aparece, instalalo antes de continuar.

---

## Paso 1: Crear el proyecto Laravel base

Abre una terminal y corre:

```
cd C:\xampp\htdocs
composer create-project laravel/laravel tienda-backend
cd tienda-backend
```

Esto crea un Laravel limpio en `C:\xampp\htdocs\tienda-backend` y tarda
unos minutos.

---

## Paso 2: Instalar Laravel Sanctum

Sanctum es lo que va a manejar los tokens de login. En la terminal,
dentro de `tienda-backend`:

```
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

---

## Paso 3: Copiar los archivos de este `backend/`

Desde esta carpeta `backend` que esta en tu Escritorio, copia los
archivos hacia el proyecto Laravel que acabas de crear.

**REEMPLAZA estos archivos** (es decir, sobreescribe los que ya estan):

| De aqui (backend/)                                | A tu proyecto Laravel (tienda-backend/)            |
|---------------------------------------------------|---------------------------------------------------|
| `bootstrap/app.php`                               | `bootstrap/app.php`                               |
| `routes/api.php`                                  | `routes/api.php`                                  |
| `config/cors.php`                                 | `config/cors.php`                                 |
| `config/sanctum.php`                              | `config/sanctum.php`                              |
| `app/Models/User.php`                             | `app/Models/User.php`                             |

**AGREGA estos nuevos archivos:**

| De aqui (backend/)                                | A tu proyecto Laravel (tienda-backend/)            |
|---------------------------------------------------|---------------------------------------------------|
| `app/Http/Controllers/Api/AuthController.php`     | `app/Http/Controllers/Api/AuthController.php`     |
| Resto de `app/Models/*` (los 10 modelos)          | `app/Models/`                                     |
| Todo `database/migrations/*`                      | `database/migrations/` (BORRA primero los que vienen) |
| Todo `database/seeders/*`                         | `database/seeders/` (REEMPLAZA todos)             |

> **Nota:** En `database/migrations/` Laravel viene con migraciones por
> defecto (users, password_reset_tokens, etc.). **Borra los archivos
> que vienen** y deja solo los mios. Los mios ya incluyen la tabla users
> con los campos extra.

---

## Paso 4: Crear la base de datos en phpMyAdmin

1. Abre `http://localhost/phpmyadmin`
2. Crea una base de datos llamada `tienda_ropa` con cotejamiento
   `utf8mb4_unicode_ci`

(Si ya la creaste antes, no hace falta volver a crearla.)

---

## Paso 5: Configurar el .env

En tu proyecto Laravel (`tienda-backend`) abre el archivo `.env` y
modifica/agrega lo siguiente:

```
APP_NAME="Tienda Ropa Backend"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_ropa
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DOMAIN=localhost
```

Guarda y limpia la cache de configuracion:

```
php artisan config:clear
```

---

## Paso 6: Ejecutar migraciones y seeders

```
php artisan migrate --seed
```

Esto:
- Crea las 11 tablas en `tienda_ropa`
- Carga datos de ejemplo (tallas, colores, categorias)
- Crea un usuario admin y un cliente de prueba
- Crea 2 productos demo con variantes

**Si ves un error de "Specified key was too long"**, edita
`app/Providers/AppServiceProvider.php` y dentro del metodo `boot()`
agrega:

```php
\Illuminate\Support\Facades\Schema::defaultStringLength(191);
```

Luego corre `php artisan migrate:fresh --seed`.

---

## Paso 7: Levantar el servidor

```
php artisan serve
```

Te dira:
```
Server running on [http://127.0.0.1:8000]
```

**Deja esa terminal abierta**.

---

## Paso 8: Probar que funciona

Abre otra terminal y prueba el endpoint de registro:

```
curl -X POST http://127.0.0.1:8000/api/register ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"name\":\"Test\",\"email\":\"test@test.com\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}"
```

Debe responder con un JSON que incluye `user` y `token`.

O mas facil: abre tu Vue (`npm run dev` en la otra carpeta) y prueba
el formulario de registro y login.

---

## Credenciales de prueba (creadas por los seeders)

| Tipo     | Email                | Contraseña    |
|----------|----------------------|---------------|
| Admin    | admin@tienda.com     | admin123      |
| Cliente  | cliente@tienda.com   | cliente123    |

Usa estas para probar el login sin necesidad de registrar.

---

## Como conectar tu frontend Vue

En la carpeta del frontend (Proyecto_Tienda-de-ropa-Creacion-del-proyecto):

1. Abre el `.env`
2. Confirma que diga: `VITE_API_URL=http://127.0.0.1:8000/api`
3. Si tienes `npm run dev` corriendo, **detenlo con Ctrl+C** y vuelvelo
   a correr (Vue lee `.env` solo al iniciar).
4. Listo. Login y registro deberian funcionar contra tu BD real.

---

## Endpoints disponibles

### Publicos (no requieren token)

- `POST /api/register` - Registrar usuario
- `POST /api/login` - Iniciar sesion

### Privados (requieren `Authorization: Bearer <token>`)

- `POST /api/logout` - Cerrar sesion
- `GET /api/me` - Datos del usuario logeado

---

## Tablas creadas en la base de datos

1. **users** - usuarios (admin/cliente)
2. **personal_access_tokens** - tokens de Sanctum
3. **categorias** - categorias de productos
4. **tallas** - tallas (XS, S, M, L, XL, XXL)
5. **colores** - colores con codigo hex
6. **productos** - prendas
7. **producto_imagenes** - galeria por producto
8. **producto_variantes** - inventario por talla+color
9. **carritos** - carrito de cada usuario
10. **carrito_items** - items del carrito
11. **pedidos** - ordenes de compra
12. **pedido_items** - items de cada pedido

---

## Errores comunes

### Error 500 al hacer login/register

Mira la terminal donde corre `php artisan serve`, ahi sale el error
exacto. Si dice algo de "table doesn't exist", probablemente faltan
las migraciones, corre:

```
php artisan migrate:fresh --seed
```

### Error "Class AuthController not found"

Asegurate de que el archivo `AuthController.php` este en
`app/Http/Controllers/Api/AuthController.php` (con la subcarpeta `Api/`).

### CORS error en el navegador

El archivo `config/cors.php` ya esta configurado, pero si tu Vue corre
en otro puerto (no el 5173) agregalo a la lista `allowed_origins`.

### "Personal access token table doesn't exist"

Sanctum no se instalo correctamente. Corre:

```
php artisan migrate
```

Y verifica que `php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"`
se haya ejecutado.

### "Class Laravel\Sanctum\HasApiTokens not found"

Falto instalar Sanctum. Corre:

```
composer require laravel/sanctum
```

### El frontend no puede conectar (network error)

- Verifica que `php artisan serve` siga corriendo (no detenido).
- Verifica que el `.env` del frontend tenga la URL correcta.
- Reinicia el servidor del frontend (`npm run dev`).

---

## Para apagar todo

- Backend: en su terminal presiona `Ctrl + C`
- Frontend: en su terminal presiona `Ctrl + C`

## Para volver a prender todo

Abre dos terminales:

**Terminal 1 (backend):**
```
cd C:\xampp\htdocs\tienda-backend
php artisan serve
```

**Terminal 2 (frontend):**
```
cd C:\Users\sauls\Desktop\Proyecto_Tienda-de-ropa-Creacion-del-proyecto
npm run dev
```

Y abre `http://localhost:5173` en el navegador.

---

## Siguientes pasos (cuando quieras avanzar mas)

Cuando quieras agregar funcionalidad nueva (ver productos, carrito, etc),
crea controladores en `app/Http/Controllers/Api/` y agregalos a
`routes/api.php` dentro del grupo `auth:sanctum`.

Ejemplo para listar productos:

```php
// app/Http/Controllers/Api/ProductoController.php
class ProductoController extends Controller
{
    public function index()
    {
        return Producto::with('categoria', 'variantes')->where('activo', true)->get();
    }
}

// routes/api.php (fuera del middleware auth si quieres que sea publico)
Route::get('/productos', [ProductoController::class, 'index']);
```

Pero eso ya es para mas adelante. Por ahora con login y registro tienes
una base solida.
