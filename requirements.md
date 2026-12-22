# Requisitos del producto

1. Una aplicación para configurar y responder una sola encuesta dirigida a personas que desean abrir un negocio.
2. El administrador inicia sesión y administra preguntas: crear, editar, activar/desactivar y marcar como obligatorias.
3. La encuesta pública muestra solamente preguntas activas, indica las obligatorias y entrega una sugerencia por respuesta.
4. El servidor rechaza envíos sin respuestas obligatorias y no guarda registros parciales.
5. Ninguna respuesta supera 500 caracteres.
6. MariaDB conserva preguntas, envíos y respuestas; desactivar una pregunta no elimina historial.
7. El frontend usa React + Vite + TypeScript y CSS propio con variables, responsive y accesible.
8. El backend usa Laravel 12, Docker Compose y MariaDB 11.4.
9. Deben existir pruebas de envío válido, obligatoria ausente y pregunta inactiva, además del ciclo TDD rojo-verde para 500 caracteres.
10. El repositorio documenta comandos, usuario de demostración, rutas, CI/CD, persistencia y decisión técnica revisada.
