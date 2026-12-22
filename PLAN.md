# PLAN — Encuesta configurable

## Etapa 1 — Esqueleto y Docker
Crear Laravel 12 en `backend/`, React + Vite + TypeScript en `frontend/`, Compose con API y MariaDB 11.4, `.env.example`, `.gitignore` y `preparar.ps1`. Comprobar con `docker compose ps`, `npm --prefix frontend run dev` y visita a `/`.

## Etapa 2 — Backend y datos
Crear migraciones, modelos, seeder de administrador demo, autenticación de administración, CRUD de preguntas, `GET /api/preguntas` y `POST /api/envios`. Comprobar con `php artisan migrate --seed`, `php artisan route:list` y las pruebas Feature.

## Etapa 3 — Pantallas y diseño
Crear `estilos.css` con variables y construir `/admin` y `/encuesta`. Comprobar crear pregunta obligatoria, validación visible, envío correcto y desactivación con conservación de historial. Revisar también viewport móvil.

## Etapa 4 — Pruebas, TDD y entrega
Agregar Feature tests, ejecutar rojo para el límite de 500 caracteres, implementar la regla y ejecutar verde. Configurar CI/CD, README, resumen de PR, guía PDF, persistencia con Compose y commit por etapa.
