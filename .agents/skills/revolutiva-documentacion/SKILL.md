---
name: revolutiva-documentacion
description: Guiar paso a paso la documentación de ingeniería de Revolutiva, con plantillas en español, aprobación entre etapas y trazabilidad de requisitos, historias y pruebas. Usar al crear, revisar u organizar su documentación técnica o funcional.
---

# Documentación de Revolutiva

## Preparación

1. Resolver la raíz del repositorio Laravel a partir de esta skill (`../../..`) y la del espacio completo dos niveles más arriba. Leer ambos `AGENTS.md` y las instrucciones aplicables. Las rutas `docs/` y `Documentacion/` de este procedimiento parten del espacio completo. Si no está disponible, pedir acceso a las fuentes necesarias.
2. Leer `docs/README.md`, el estado en `docs/control/etapas.md`, las decisiones vigentes en `docs/control/decisiones.md` y los hallazgos de `docs/auditoria/auditoria-estructural.md`. Aplicar DEC-001: la herramienta no usará IA; las propuestas anteriores con IA no son alcance vigente. Volver a comprobar los archivos actuales: la auditoría es una fotografía, no una garantía permanente.
3. Leer [la metodología](references/metodologia.md). Identificar etapa, fuentes, versión y última aprobación. Si no hay aprobación comprobable, comenzar por inicio; no inferirla por la existencia de un documento.
4. Explicar qué entregable se completará y formular únicamente las preguntas necesarias para la etapa actual. Reutilizar documentos existentes con referencias a sección/página, conservando sus identificadores. Marcar vacíos como `Pendiente de validación`.

## Trabajo y cierre de cada etapa

- Usar la plantilla correspondiente en [assets/plantillas](assets/plantillas/acta-inicio.md). El catálogo completo y los criterios de salida están en la metodología. Copiar solo la necesaria al destino indicado por `docs/README.md`; no rellenar todas las etapas de una vez.
- Distinguir `Observado en código`, `Propuesto en fuente`, `Confirmado por usuario` y `Pendiente de validación`. Una propuesta del backlog no constituye aprobación ni capacidad implementada.
- Mantener una única fuente por entregable. No trasladar ni reescribir Word/PDF originales automáticamente; enlazarlos, explicar diferencias y solicitar la decisión necesaria para resolver conflictos.
- Actualizar `docs/control/trazabilidad.md` al modificar requisitos, historias, criterios o pruebas. No inventar relaciones; registrar `Pendiente` o `No aplica` con justificación.
- Revisar completitud, enlaces, fuentes, relaciones y contradicciones. Presentar el documento concreto, versión, cambios, dudas y criterio de salida.
- Solicitar: «¿Apruebas la etapa [nombre] y los entregables [rutas y versiones] para avanzar a [siguiente etapa]?». **Detener el avance hasta recibir respuesta explícita.** El silencio, un timeout o una instrucción genérica de continuar no aprueban entregables no identificados. Se permiten correcciones en la etapa actual.
- Registrar la respuesta real en `docs/control/etapas.md`: etapa, documentos/versiones, decisión, persona según lo confirmado, fecha y referencia a mensaje o acta. No completar esos datos por anticipado. Una aprobación condicionada mantiene bloqueada la transición hasta resolver las condiciones.
- Si cambia una base aprobada, registrar impacto, documentos y enlaces afectados, devolver a revisión las aprobaciones afectadas y obtener nueva aprobación antes de usarla como base.

## Límites

Escribir en español. No modificar código funcional, ejecutar migraciones, crear tickets externos, desplegar ni instalar dependencias como parte de esta skill. Planificar construcción u operación no autoriza ejecutarlas. No inventar reglas del negocio ni convertir ejemplos de plantillas en requisitos. Conservar archivos, instrucciones y decisiones existentes; comparar antes de consolidar. No usar respaldos o secretos como material de documentación.
