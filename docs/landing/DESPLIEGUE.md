# Despliegue de la landing (rama `landing-v2`)

Nota para quien publique esta rama en revolutiva.com.co.

## 1. Frontend: esta rama no trae build compilado

La rama `landing-v2` **no incluye cambios en `public/build/`**, a propósito: solo lleva código fuente (`resources/js`, `resources/css`). El build que está en el repositorio sigue siendo el de `main` (commit `6efccae`, "Habilitar build compilado") y **no contiene la landing nueva**.

Al desplegar hay que generar el build con uno de estos dos caminos:

- **Opción A (recomendada): el servidor compila.** En cada despliegue, correr `npm ci && npm run build`. Con esto se puede volver a poner `/public/build` en `.gitignore` y dejar de versionar archivos compilados.
- **Opción B: build en el repositorio.** Después de hacer merge a `main`, compilar en local con `npm run build` y hacer commit de `public/build/` en `main`.

## 2. Base de datos

```
php artisan migrate
```

Crea las tablas `contact_leads` (formulario "Hablemos") y `launch_subscribers` (lista "Avísame del lanzamiento" de THiNK OS).

## 3. Correo

Cada formulario envía un aviso por correo. En el `.env` del servidor:

- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` (SMTP de la cuenta que envía).
- `MAIL_FROM_ADDRESS` y `MAIL_FROM_NAME`.
- `CONTACT_LEADS_EMAIL=revolutivath@gmail.com` (a dónde llegan los avisos).

## 4. Cola de trabajos

Los avisos por correo salen en cola (`QUEUE_CONNECTION=database`). Si no hay un worker corriendo, los datos se guardan pero **el correo nunca sale**:

```
php artisan queue:work --tries=3
```

Debe quedar como proceso permanente (Supervisor, systemd o el programador del hosting).

## 5. Pendientes antes de salir a producción

- Publicar la **política de tratamiento de datos personales** (Ley 1581 de 2012) y enlazarla en el footer y en la casilla de autorización de los formularios. Hoy apuntan a `#`.
- Confirmar la autorización escrita de cada logo de cliente publicado.
