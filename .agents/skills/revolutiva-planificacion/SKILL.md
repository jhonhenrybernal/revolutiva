---
name: revolutiva-planificacion
description: Organizar y dar seguimiento a entregas, dependencias, aprobaciones y actividades de THINK OS. Usar para ordenar el backlog o preparar la planificación a partir del avance real.
---

# Planificación de Revolutiva

Las fuentes `docs/` y `Documentacion/` se encuentran en la raíz del espacio completo, dos niveles por encima del repositorio Laravel.

1. Lee `docs/README.md`, `docs/control/etapas.md`, `docs/control/decisiones.md` y `docs/control/trazabilidad.md`. Consulta la versión vigente de Definición y Análisis y la metodología de `revolutiva-documentacion`. Comprueba evidencia de código para distinguir lo existente de lo pendiente.
2. Separa fase de ingeniería, entrega de producto y actividad técnica. Una aprobación funcional no cierra el diseño, la elección de un paquete ni el permiso de construcción. Revisa con el usuario qué actividad debe realizarse en la etapa vigente.
3. Organiza el trabajo en entregables pequeños. Para cada actividad indica resultado, dependencia, evidencia de aceptación y estado. Reutiliza los códigos RF, CU, HU, CA y CP que existan. Deja como pendientes las relaciones, fechas, estimaciones y responsables sin evidencia.
4. Presenta las decisiones que condicionan el siguiente paso. Solicita aprobación explícita antes de avanzar de etapa y registra versión, fecha, alcance y evidencia en `docs/control/etapas.md`. Usa `revolutiva-desarrollo-laravel` para evaluar el diseño técnico. Una planificación por sí sola no autoriza instalaciones, cambios de código, despliegues ni creación de tickets externos.

## Punto de partida para ordenar el trabajo

| Frente | Actividad que permite continuar | Resultado verificable |
| --- | --- | --- |
| E1 · Home pública | Comparar la portada existente con el alcance, contenido y acción principal validados. | Diferencias identificadas y aceptación de E1 definida. |
| E2 · Formulario básico | Acordar destino por organización, campos y consentimiento. Validar el aislamiento y el camino desde la Home según corresponda. | Criterios trazables a RF-002 y RF-003. Se sabe dónde queda cada registro. |
| Diseño multicliente | Validar el vínculo equipo–organización y la viabilidad del alta y de una base por cliente. Comparar los paquetes con evidencia en una prueba autorizada. | Decisión técnica registrada y escenarios de aislamiento vinculados a RNF-002 y CP-032. |
| Agenda de entrevistas | Definir calendario organizador, reglas de las franjas y envío de correos. Evaluar Google en una cuenta de prueba cuando se autorice. | Ambos recorridos se pueden revisar y cada evento tiene una regla de confirmación. |
| Integraciones externas | Priorizar el primer sistema y definir contrato, dirección, frecuencia, origen de referencia y duplicados. | La integración tiene criterios de aceptación, reglas de acceso y una entrega asignada cuando se apruebe. |

Usa este orden como referencia de dependencias. Mantén E1 antes de E2 y separa el trabajo técnico que habilita E2 de las capacidades que aún no tienen una entrega asignada.
