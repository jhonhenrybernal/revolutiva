---
name: revolutiva-desarrollo-laravel
description: Diseñar y construir THINK OS sobre el Laravel existente. Usar para estructura MVC, acciones de negocio, alta y aislamiento de organizaciones, ingreso de candidatos, integraciones externas y agenda.
---

# Desarrollo Laravel de Revolutiva

## Antes de intervenir

1. Lee el `AGENTS.md` del repositorio y las guías en `.agents/laravel-boost/AGENTS.md`. En el espacio completo, consulta también su `AGENTS.md` dos niveles arriba. Las rutas `docs/` y `Documentacion/` siguientes parten del espacio completo.
2. Parte de `Documentacion/Definicion_Analisis_THINK_OS_V0.4.docx`, en particular la sección 8, o de la versión vigente indicada en `docs/README.md`. Contrasta el alcance con `docs/control/decisiones.md` y la autorización de la etapa con `docs/control/etapas.md`.
3. Revisa los lockfiles, rutas, modelos, migraciones y pruebas actuales. La base observada en noviembre de 2026 incluye Laravel 13 sobre PHP 8.3, Vue/Inertia, Fortify, equipos, membresías, invitaciones y una acción `CreateTeam`. El equipo activo y su control de membresía todavía no prueban aislamiento por base de datos. Comprueba el estado real antes de proponer trabajo.
4. Distingue evaluación, prueba técnica aislada y construcción. Ejecuta solo lo que el usuario haya autorizado. Antes de elegir dependencias, consulta [Paquetes y plan de validación](references/paquetes.md).

## Cómo distribuir las responsabilidades

- Mantén las vistas en `resources/js/pages/`, las entradas HTTP en `app/Http/Controllers/` y la validación de forma en Form Requests. Aplica políticas de acceso en el servidor.
- Usa acciones enfocadas en `app/Actions/` para operaciones de negocio reutilizables. Sigue el patrón de `app/Actions/Teams/CreateTeam.php`. Por ejemplo, ambos canales convergen en una acción de registro de candidatos después de resolver y autorizar el destino. Confirma el contrato de cada canal antes de compartir validaciones.
- Usa Eloquent para representar entidades y persistencia. Separa los datos centrales de la operación de cada organización. Conserva Fortify y los flujos de equipos existentes mientras se acuerda si un equipo se vincula a un tenant o cumple una función distinta.
- Reserva los servicios y adaptadores para límites técnicos como selección de la conexión y comunicación con proveedores. Usa un conector por sistema externo y configuración por organización. En cola, conserva la organización autorizada, vuelve a establecer su contexto al ejecutar y límpialo al terminar.
- Introduce clases y carpetas cuando un caso de uso autorizado las necesite. La estructura propuesta orienta la ubicación de responsabilidades y no obliga a generar archivos vacíos.

## Flujos que deben mantenerse

- **Alta central.** El panel registra la organización. La preparación de su base debe admitir reintentos seguros y el espacio queda habilitado cuando el esquema está listo. Define el mecanismo según permisos del entorno.
- **Ingreso directo.** La solicitud debe identificar una organización verificable. Para E2 público, acuerda cómo se resuelve el destino antes de escribir. Una identidad de ruta o cabecera por sí sola no concede acceso.
- **Ingreso externo.** Vincula la credencial de la conexión al cliente, adapta los datos y reutiliza la acción de registro. Define qué viaja, en qué dirección, con qué frecuencia, cuál sistema prevalece y cómo reconocer reenvíos antes de implementar sincronización.
- **Agenda.** Conserva los dos escenarios definidos: el equipo fija la cita o el candidato elige dentro de una franja. THINK OS valida la disponibilidad al confirmar y evita reservas duplicadas para el mismo recurso. El adaptador del calendario gestiona el evento externo.

Al implementar un flujo autorizado, verifica el comportamiento desde su entrada real. Para cambios multicliente prueba dos organizaciones, acceso cruzado denegado y escritura en la base correcta. Mantén las pruebas de autenticación y equipos existentes como cobertura de regresión. Reporta las pruebas realmente ejecutadas.
