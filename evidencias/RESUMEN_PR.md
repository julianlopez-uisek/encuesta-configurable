# Resumen del Pull Request — mejora-encuesta

## Prompt usado
“Agrega una mejora pequeña y comprobable a `/encuesta`: un contador `Pregunta X de Y`, manteniendo el diseño responsive y la accesibilidad. Propón el plan antes de editar, ejecuta la comprobación y no toques la validación del backend.”

## Plan aplicado
1. Filtrar las preguntas activas para obtener el total.
2. Contar respuestas no vacías.
3. Mostrar el contador en la columna de contexto junto a la barra de progreso.
4. Verificar que el contador se actualiza al responder.

## Qué se corrigió
Se añadió el contador dinámico y una barra de progreso visual. No se modificaron reglas de obligatoriedad, transacción ni límite de 500 caracteres.

## Cómo comprobarlo
Abrir `/encuesta`, observar “Pregunta 1 de 3”, completar una respuesta y comprobar que cambia el número de respuestas y el porcentaje de la barra. Intentar enviar sin completar una obligatoria para verificar que el error sigue visible.
