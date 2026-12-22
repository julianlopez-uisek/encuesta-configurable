# ESPECIFICACIÓN — Encuesta configurable

## 1. Aplicación
Encuesta configurable para personas que quieren abrir un negocio. El administrador configura preguntas y el participante responde para recibir recomendaciones accionables.

## 2. Tecnologías
Laravel 12 como API REST, React + Vite + TypeScript para las pantallas, MariaDB 11.4 para datos y Docker Compose para desarrollo reproducible.

## 3. Estructura
`backend/` contiene Laravel, `frontend/` contiene React, `docker-compose.yml` describe servicios, `preparar.ps1` automatiza el arranque, `evidencias/` concentra pruebas y capturas.

## 4. Funciones
`/admin`: inicio de sesión y CRUD de preguntas, activación y obligatoriedad. `/encuesta`: preguntas activas, respuestas, contador y sugerencia por respuesta.

## 5. Datos
Tablas `preguntas`, `envios` y `respuestas`. Cada respuesta guarda un snapshot del texto de la pregunta. El envío se escribe en transacción y conserva historial.

## 6. Diseño
CSS propio en `frontend/src/estilos.css` con variables de color, tipografía, espaciado y bordes. Diseño responsive, foco visible, etiquetas y mensajes comprensibles.

## 7. Calidad
Validación en servidor, límite de 500 caracteres, pruebas de funcionalidad, README, CI con SQLite y CD de imagen Docker.

## 8. Forma de trabajo
Plan por etapas, cambios pequeños, commits por etapa, rama `mejora-encuesta`, Pull Request documentado y evidencias reproducibles.
