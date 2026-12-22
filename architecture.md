# Arquitectura y diseño

## Arquitectura
- `frontend/`: React + Vite + TypeScript, con rutas visuales `/admin` y `/encuesta`.
- `backend/`: Laravel 12 API REST con modelos, migraciones, seeders, controladores y pruebas de funcionalidad.
- `docker-compose.yml`: servicios `backend` y `mariadb`, con volumen persistente.
- La demo de Preview usa almacenamiento local del navegador para que el flujo sea comprobable sin credenciales externas; la API Laravel queda lista para ejecutar con Docker en un equipo con PHP/Docker.

## Dirección visual: Brújula emprendedora
**Design Movement:** editorial institucional cálido, con bloques de tablero y señales de progreso.

**Principios:** claridad antes que decoración; decisiones guiadas; confianza con energía emprendedora; accesibilidad visible.

**Filosofía de color:** marfil como espacio de trabajo, azul petróleo para confianza y coral para acciones/recomendaciones. El contraste alto y los estados explícitos evitan que la interfaz dependa solo del color.

**Paradigma de layout:** composición asimétrica tipo panel de ruta: una columna de contexto fija y una columna principal de acciones, con tarjetas apiladas en móvil.

**Elementos distintivos:** marca circular de brújula, etiquetas numeradas de progreso y tarjetas de recomendación con borde coral.

**Interacción:** cada respuesta devuelve una micro-recomendación contextual; crear o desactivar preguntas actualiza el flujo visible inmediatamente.

**Animación:** transiciones cortas de 180–240 ms, entrada suave de tarjetas y ningún movimiento que impida leer o completar la encuesta.

**Tipografía:** Manrope para titulares y texto de interfaz; pesos 500/700/800. Interfaz con tamaños fluidos y foco visible.

**Esencia:** una brújula práctica para convertir decisiones de negocio en próximos pasos. Personalidad: clara, optimista, rigurosa.

**Voz:** directa y acompañante. Ejemplos: “Empieza con una decisión concreta” y “Tu siguiente paso ya tiene forma”.

**Marca:** símbolo circular con punto cardinal y línea coral; palabra “RUMBO” en mayúsculas espaciadas.

**Color de marca:** `#123B4A` azul petróleo.
