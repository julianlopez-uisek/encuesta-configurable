# Rama `mejora-encuesta`

Mejora implementada: contador “Pregunta X de Y” y barra de progreso en `/encuesta`.

La vista calcula el total a partir de preguntas activas y actualiza el avance a partir de respuestas no vacías. Es una mejora pequeña, reversible y verificable, aislada de la API y de las reglas de persistencia.
