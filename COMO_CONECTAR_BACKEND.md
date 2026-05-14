# Como conectar este Vue al backend Laravel de tu compañero

Este proyecto Vue ya esta listo para hablar con un backend Laravel.
Cuando tu compañero te pase su backend, sigue estos pasos.

## Resumen rapido

1. Tu compañero corre su backend (`php artisan serve`)
2. Tu cambias 1 linea en el archivo `.env` (la URL)
3. Tu corres tu frontend (`npm run dev`)
4. Listo, login y registro funcionan contra la base de datos

---

## Paso a paso detallado

### 1. Asegurate que tu compañero te diga la URL de su backend

Suele ser una de estas:

- `http://127.0.0.1:8000/api`  (cuando usa `php artisan serve`)
- `http://localhost:8000/api`  (mismo caso)
- `http://localhost/tienda-backend/public/api`  (cuando usa XAMPP)

Pidesela.

### 2. Configura la URL en tu archivo .env

Abre el archivo `.env` que esta en la raiz del proyecto (al lado del `package.json`).

Veras una linea asi:

```
VITE_API_URL=http://127.0.0.1:8000/api
```

Cambia la URL por la que te dio tu compañero. **Importante:** debe terminar
en `/api` (sin slash al final).

### 3. Reinicia el servidor de Vue

Si tienes `npm run dev` corriendo, **detenlo con Ctrl+C** y vuelvelo a
correr para que tome la nueva URL:

```
npm run dev
```

Vue lee el `.env` solo al iniciar, por eso hay que reiniciarlo.

### 4. Haz que tu compañero corra su backend

El debe tener su backend corriendo al mismo tiempo. Si usa Laravel:

```
cd C:\xampp\htdocs\tienda-backend
php artisan serve
```

### 5. Prueba el login y el registro

Abre `http://localhost:5173` en el navegador. Ve a:

- `/login` para iniciar sesion
- `/registro` para crear una cuenta nueva

---

## Que rutas (endpoints) espera el backend

Tu backend Laravel debe exponer estas rutas en `routes/api.php`:

### POST /api/login

**Recibe:**
```json
{
  "email": "usuario@correo.com",
  "password": "contraseña123"
}
```

**Responde (exito):**
```json
{
  "user": {
    "id": 1,
    "name": "Juan Perez",
    "email": "usuario@correo.com",
    "rol": "cliente"
  },
  "token": "abc123xyz..."
}
```

**Responde (error 401):** credenciales invalidas
**Responde (error 422):** datos invalidos

### POST /api/register

**Recibe:**
```json
{
  "name": "Juan Perez",
  "email": "usuario@correo.com",
  "password": "contraseña123",
  "password_confirmation": "contraseña123",
  "telefono": "5555555555"
}
```

**Responde (exito):** mismo formato que login (user + token)

### POST /api/logout

Opcional. Recibe el token en el header `Authorization: Bearer <token>`.

---

## Comparte estas reglas con tu compañero

Si tu compañero quiere saber como deben llamarse las rutas y que
respuestas dar, pasale este archivo. Asi se ahorran malentendidos.

Tambien comparte estos detalles tecnicos:

- El frontend usa `axios` con `withCredentials: true`.
- El frontend envia y espera JSON (`Content-Type: application/json`).
- Despues del login, el frontend guarda el token en `localStorage` y lo
  manda en cada peticion como `Authorization: Bearer <token>`.
- Por eso el backend necesita CORS configurado y, idealmente,
  Laravel Sanctum.

---

## Errores comunes y soluciones

### "No se puede conectar con el servidor"

- Verifica que el backend este corriendo (`php artisan serve` no detenido).
- Verifica que la URL en `.env` sea correcta.
- Verifica que reiniciaste `npm run dev` despues de cambiar el `.env`.

### CORS error en la consola del navegador

El backend tiene que permitir peticiones desde tu Vue. Tu compañero
debe configurar el archivo `config/cors.php` de Laravel para permitir
`http://localhost:5173`.

### Error 419 (CSRF token mismatch)

Si tu compañero usa sesiones, dile que use **Laravel Sanctum** en su
lugar (es el estandar para SPA + API). Sanctum no necesita CSRF para
rutas con token.

### "Las contraseñas no coinciden" pero si coinciden

Bug local del Vue. Asegurate de no tener espacios en blanco al inicio
o final de las contraseñas.

---

## Archivos que cree/modifique

- `src/services/api.ts` - Configuracion de axios (NUEVO)
- `src/services/auth.ts` - Funciones de login/register/logout (NUEVO)
- `src/views/LoginView.vue` - Reemplaze credenciales fijas por API real
- `src/views/RegistrarUsuario.vue` - Construido desde cero
- `.env` - Variable de entorno con la URL del backend (NUEVO)
- `.env.example` - Plantilla del .env para quien clone el proyecto (NUEVO)

## Archivos que NO modifique

- `LandingView.vue` - tu pagina de inicio se mantiene igual
- `HomeView.vue`, `AboutView.vue` - sin cambios
- `router/index.ts` - ya tenia las rutas necesarias
- `package.json` - axios ya estaba instalado

---

## Si te confundes

Vuelve aqui y revisa el paso a paso. Lo unico que cambia segun el setup
de tu compañero es la URL del `.env`. Todo lo demas ya esta listo.
