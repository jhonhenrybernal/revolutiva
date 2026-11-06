# Ingeniería de Revolutiva

El repositorio contiene la aplicación Laravel y sus herramientas de desarrollo. DEC-001 excluye las funciones e integraciones de IA del producto. Boost, PAO y los perfiles de Codex apoyan el desarrollo.

## Fuentes y alcance

En el espacio completo, la documentación está dos niveles por encima de este repositorio. Consulta [el índice](../../docs/README.md), [las decisiones y los enlaces a los seis tableros FigJam](../../docs/control/decisiones.md), [el control de etapas](../../docs/control/etapas.md) y [la trazabilidad](../../docs/control/trazabilidad.md). Si solo está disponible el clon de Laravel, pide acceso a la fuente necesaria antes de dar por confirmado un requisito o diseño.

Usa DEF-TH-001 V0.3 como base aprobada y V0.4 sección 8 para consultar el alcance ampliado y distinguirlo del diseño propuesto. El alta central, la base independiente por organización y los dos canales de ingreso de candidatos están confirmados. Los mecanismos de integración siguen en propuesta. Los tableros conservan antecedentes. Aplica la nota DEC-001 al interpretarlos.

## Coordinación y responsabilidades

El perfil `revolutiva_coordinador` y los especialistas están en [.codex/agents](.codex/agents/). En una sesión abierta desde este repositorio, pide a Codex usar el perfil y la tarea concreta. Selecciona los perfiles según el alcance.

| Perfil | Skill |
| --- | --- |
| Arquitectura | [revolutiva-arquitectura](.agents/skills/revolutiva-arquitectura/SKILL.md) |
| UX/UI | [revolutiva-ux-ui](.agents/skills/revolutiva-ux-ui/SKILL.md) |
| Backend | [revolutiva-backend](.agents/skills/revolutiva-backend/SKILL.md) |
| Frontend | [revolutiva-frontend](.agents/skills/revolutiva-frontend/SKILL.md) |
| Base de datos | [revolutiva-base-datos](.agents/skills/revolutiva-base-datos/SKILL.md) |

Usa [las guías Laravel](.agents/laravel-boost/AGENTS.md) y las skills de [desarrollo](.agents/skills/revolutiva-desarrollo-laravel/SKILL.md), [documentación](.agents/skills/revolutiva-documentacion/SKILL.md) y [planificación](.agents/skills/revolutiva-planificacion/SKILL.md) según corresponda. Aplica las instrucciones más específicas de cada subcarpeta.

Escribe en español, conserva códigos y nombres, y distingue lo observado en el código, lo propuesto y lo aprobado. Mantén trazabilidad entre requisitos, historias y pruebas. Solicita y registra aprobación explícita al avanzar de etapa. Evita copiar credenciales, datos personales o respaldos.
