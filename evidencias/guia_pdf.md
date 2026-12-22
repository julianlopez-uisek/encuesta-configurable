# Guía de entrega final — Encuesta configurable

## Portada
**Proyecto:** Rumbo — Encuesta configurable  
**Curso:** Metodologías de Desarrollo · Semanas 11 y 12  
**Autor:** JULIAN DAVID LOPEZ MARIN  
**Rutas:** `/admin` y `/encuesta`  
**Repositorio:** agregar aquí el enlace de GitHub  
**CI/CD:** agregar aquí el enlace de GitHub Actions

## 1. Especificación y plan
Adjuntar `ESPECIFICACION.md` y `PLAN.md`. La aplicación usa Laravel 12, React + Vite + TypeScript, MariaDB 11.4 y Docker Compose.

## 2. Interfaz inicial
La pantalla de inicio presenta la metáfora de brújula, la ruta de trabajo y los accesos a la encuesta y al panel.

![Inicio de Rumbo](01-inicio.png)

## 3. Backend y datos
Las migraciones cubren `preguntas`, `envios` y `respuestas`. La API incluye `GET /api/preguntas` y `POST /api/envios`. El seeder documenta la cuenta `admin@rumbo.test` con contraseña `password`.

## 4. Panel de administración
El panel permite revisar preguntas, distinguir las obligatorias y activar/desactivar sin borrar el historial.

![Panel admin](05-panel-admin.png)

La pantalla de acceso queda documentada con la cuenta de demostración.

![Acceso admin](02-login-admin.png)

## 5. Encuesta pública y diseño responsive
La encuesta muestra solamente preguntas activas, marca las obligatorias, presenta recomendaciones contextuales por respuesta y cuenta el avance.

![Encuesta en escritorio](03-encuesta-escritorio.png)

![Encuesta en móvil](04-encuesta-movil.png)

## 6. TDD rojo y verde
**Rojo:** `evidencias/tdd_rojo.txt` documenta el fallo esperado antes de implementar `max:500`.  
**Verde:** `evidencias/tdd_verde.txt` documenta las cuatro pruebas pasando después de implementar la validación.

## 7. Persistencia
1. Guardar un envío y anotar la cantidad de filas en `envios`.
2. Ejecutar `docker compose down`.
3. Ejecutar `docker compose up -d`.
4. Consultar de nuevo; el envío permanece porque no se usó `down -v`.

## 8. Decisión técnica revisada
Se propuso depender de una API externa para las sugerencias. Se cambió a reglas contextuales locales: el flujo es determinista, no expone datos del participante y funciona sin credenciales. La API Laravel queda preparada para sustituir o ampliar esa capa en el futuro.

## 9. CI/CD y Pull Request
El workflow corre pruebas en push y pull_request. En `main`, después de CI, construye una imagen con el SHA, la exporta con `docker save` y la sube como artefacto. La rama `mejora-encuesta` agrega el contador “Pregunta X de Y”.

## Checklist final
- [ ] PDF accesible.
- [ ] Repositorio accesible.
- [ ] Actions en verde.
- [ ] TDD rojo y verde adjuntos.
- [ ] Capturas antes/después del reinicio.
- [ ] No existe `.env` en el repositorio.
