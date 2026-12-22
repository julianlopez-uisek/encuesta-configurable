# Rumbo — Encuesta configurable

Aplicación de una sola encuesta para personas que quieren abrir un negocio. El administrador configura preguntas y la persona participante recibe una recomendación contextual por respuesta.

## Requisitos

- Docker Desktop con Docker Compose.
- Node.js 22+ para ejecutar la vista frontend.
- Git.

En este entorno de trabajo la vista de Preview se ejecuta con Vite para que la funcionalidad sea comprobable. El backend Laravel 12 + MariaDB queda descrito en `docker-compose.yml` y puede levantarse en un equipo con Docker y PHP dentro de contenedores.

## Levantar

```powershell
powershell -ExecutionPolicy Bypass -File .\preparar.ps1
npm install
npm run dev
```

Frontend: `http://localhost:3000` · API Laravel: `http://localhost:8000`.

## Cuenta de demostración

- Usuario: `admin@rumbo.test`
- Contraseña: `password`

## Rutas

- `/` — inicio.
- `/admin` — inicio de sesión y gestión de preguntas.
- `/encuesta` — encuesta pública con contador, validación y recomendaciones.
- `GET /api/preguntas` — preguntas activas.
- `POST /api/envios` — crea un envío transaccional.

## Pruebas

```bash
docker compose exec backend php artisan test
```

La CI usa SQLite para aislar las pruebas y ejecuta Composer, genera `APP_KEY` y corre PHPUnit. El job CD depende de CI, solo corre en `main`, construye la imagen etiquetada con el SHA, la exporta con `docker save` y la sube como artefacto.

## Persistencia

El volumen `mariadb_data` está declarado en Compose. Para comprobarlo, registra un envío y ejecuta:

```bash
docker compose down
docker compose up -d
# vuelve a consultar la tabla envios
```

No uses `docker compose down -v`, porque elimina el volumen y los datos.

## Entrega

- `ESPECIFICACION.md`: ocho secciones de requisitos.
- `PLAN.md`: cuatro etapas y comprobaciones.
- `evidencias/`: TDD rojo/verde, resumen de PR y guía de entrega.
- `.github/workflows/ci.yml`: CI y CD.
- `backend/tests/Feature`: pruebas de envío, validación e inactividad.
