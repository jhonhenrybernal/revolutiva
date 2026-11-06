# Metodología de ingeniería de software

Esta secuencia organiza entregables de software; no reemplaza las etapas de selección de la metodología T.H.I.N.K. Las diferencias entre manual, playbook y backlog deben resolverse con el usuario.

## Etapas y criterios de salida

Las plantillas se encuentran en `../assets/plantillas/`, relativas a este archivo. Los destinos se expresan relativos a la raíz del proyecto. Todas las transiciones requieren aprobación explícita del entregable y su versión según SKILL.md.

| Etapa | Preguntas e insumos | Plantillas | Destino | Criterio para solicitar aprobación |
| --- | --- | --- | --- | --- |
| 1. Inicio | ¿Qué problema se aborda y quién decide? Fuentes y participantes confirmados. | acta-inicio.md | docs/01-inicio/ | Objetivos, gobierno, fuentes, riesgos y pendientes identificados. |
| 2. Alcance | ¿Qué entra, qué queda fuera y cómo se controlan cambios? Acta aprobada. | alcance.md | docs/02-alcance/ | Límites y entregables verificables, sin alcance supuesto. |
| 3. Levantamiento | ¿Cómo opera hoy y qué necesitan los actores? Alcance aprobado y evidencia. | levantamiento.md | docs/03-levantamiento/ | Fuentes, flujo actual/propuesto, dudas y discrepancias documentados. |
| 4. Análisis | ¿Qué comportamiento debe satisfacer el sistema y cómo se acepta? Levantamiento aprobado. | requisitos.md, casos-uso.md, historias-usuario.md | docs/04-analisis/ | Requisitos verificables, escenarios alternos, criterios y enlaces consistentes. |
| 5. Diseño UX/UI | ¿Qué flujo e interfaz satisfacen los requisitos? Análisis aprobado. | ux-ui.md | docs/05-diseno/ | Estados, navegación, permisos y accesibilidad revisables con referencias. |
| 6. Diseño técnico | ¿Cómo se resuelve y con qué restricciones? Bases previas aprobadas y código actual. | arquitectura.md, modelo-datos.md, apis.md | docs/06-arquitectura/ | Separación actual/propuesto, decisiones y contratos trazables; ausencia de API justificada si aplica. |
| 7. Planificación | ¿En qué orden, con qué dependencias y validaciones? Diseños aprobados. | planificacion.md | docs/07-planificacion/ | Trabajo vinculado a historias/requisitos, responsables y estimaciones confirmados o pendientes explícitos. |
| 8. Construcción y seguimiento documental | ¿Qué se implementó realmente? Plan aprobado y evidencia de cambios autorizados por separado. | historias-usuario.md, arquitectura.md | Destinos originales | Diferencias contra diseño, decisiones y evidencia registradas. Esta skill solo documenta; no construye. |
| 9. Verificación y aceptación | ¿Qué evidencia demuestra los criterios? Requisitos y versión objetivo. | pruebas.md | docs/08-pruebas/ | Cobertura RF/RNF, resultados reales, defectos y aceptación registrados; no simular ejecuciones. |
| 10. Entrega, operación y mejora | ¿Qué se entrega, cómo se opera y qué queda pendiente? Aceptación previa. | planificacion.md (apartado entrega y operación) | docs/09-entrega/ | Versión, pendientes, soporte, recuperación, aceptación y aprendizaje documentados; no ejecutar despliegues. |

Crear cada destino solo al iniciar su etapa autorizada. La aprobación de esta infraestructura documental no aprueba ninguna etapa del producto.

## Ciclo de interacción

Trabajar un paso a la vez: revisar fuentes, plantear preguntas concretas, preparar borrador, validar con el usuario, corregir y presentar versión para aprobación. Si falta un dato esencial, mantenerlo pendiente y no afirmar que el criterio de salida se cumple. Permitir volver a una etapa anterior y registrar el impacto. Acordar con el usuario cualquier cambio de secuencia; no saltar controles de aprobación.

## Identificadores y trazabilidad

Buscar primero IDs existentes; conservar, por ejemplo, CU-01 y ADR-001 del documento de arquitectura. Para nuevos elementos usar el siguiente número libre: RF-NNN (funcional), RNF-NNN (no funcional), HU-NNN, CU-NNN, CA-NNN (criterio), CP-NNN (prueba) y ADR-NNN. Mantener equivalencias si hay formatos históricos diferentes; nunca renumerar silenciosamente.

Mantener `docs/control/trazabilidad.md` como mapa único: fuente y sección → RF/RNF → CU si aplica → HU → CA → CP → evidencia y resultado. Enlazar archivos y encabezados existentes. Cada requisito debe tener validación prevista; cada historia debe indicar origen y criterios; cada prueba debe indicar qué valida. Para RNF o tareas técnicas sin historia, justificar `No aplica` y conservar la relación directa con CP. Registrar filas por relación cuando haya cardinalidad múltiple.

Antes de pedir aprobación, revisar IDs duplicados, referencias inexistentes, historias sin requisito, requisitos sin prueba prevista, criterios no cubiertos y pruebas sin origen. Una prueba diseñada no equivale a ejecutada ni aprobada. Los huecos permanecen visibles y bloquean el cierre cuando afectan el criterio de salida.

## Versiones y cambios

Cada entregable lleva código, versión, fecha, responsable, estado, fuentes y registro de revisión. Estados documentales: Borrador, En revisión, Aprobado y Requiere revisión. Los resultados de pruebas tienen estados independientes: No ejecutada, Aprobada, Fallida, Bloqueada. Registrar la aprobación en el control de etapas con evidencia real; nunca reutilizarla para versiones posteriores sin evaluar impacto.
