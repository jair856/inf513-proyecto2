# Diagramas de secuencia de la Versión 1 (AUPFICH)

Esta carpeta tiene **28 archivos `.md`, uno por caso de uso (CU-01 a CU-28)**, con **29 diagramas de secuencia** (CU-28 tiene dos: copia manual y respaldo automático). Salen de tres fuentes que se conectan entre sí:

| Fuente | Qué aporta a la secuencia | Dónde está |
|---|---|---|
| Historias de usuario Alta (31 HU, 107 PH) | Los criterios de aceptación que el diagrama debe cumplir | `docs/historias/historias-alta-v1.md` |
| Casos de uso (28 CU) | El orden de los pasos, los flujos alternos A1, A2… y los actores | `docs/casos-de-uso/` |
| Diagramas de componentes (8 DC) | Los participantes (pantallas, componentes, datos, servicios) y quién puede llamar a quién | `docs/componentes/` |

Regla de oro: **cada participante es un componente del diagrama de componentes y cada llamada entre componentes es una flecha que ya existe allí.** Esto se comprobó con un script: 0 llamadas sin flecha.

## Lista de diagramas

| Archivo | Caso de uso | Historias | Diagrama de componentes | Diagramas | Participantes | Mensajes | Archivo draw.io |
|---|---|---|---|---|---|---|---|
| [DS-01-iniciar-sesion.md](DS-01-iniciar-sesion.md) | CU-01 Iniciar sesión | HU-01 | DC-01 Seguridad y acceso | 1 | 8 | 22 | `DS-01-iniciar-sesion.drawio` |
| [DS-02-cambiar-contrasena.md](DS-02-cambiar-contrasena.md) | CU-02 Cambiar contraseña | HU-02 | DC-01 Seguridad y acceso | 1 | 5 | 15 | `DS-02-cambiar-contrasena.drawio` |
| [DS-03-cerrar-sesion-por-inactividad.md](DS-03-cerrar-sesion-por-inactividad.md) | CU-03 Cerrar sesión por inactividad | HU-03 | DC-01 Seguridad y acceso | 1 | 5 | 12 | `DS-03-cerrar-sesion-por-inactividad.drawio` |
| [DS-04-crear-cuenta-y-asignar-rol-a-un-cargo.md](DS-04-crear-cuenta-y-asignar-rol-a-un-cargo.md) | CU-04 Crear cuenta y asignar rol a un cargo | HU-04 | DC-01 Seguridad y acceso | 1 | 6 | 20 | `DS-04-crear-cuenta-y-asignar-rol-a-un-cargo.drawio` |
| [DS-05-registrar-docente-afiliado.md](DS-05-registrar-docente-afiliado.md) | CU-05 Registrar docente afiliado | HU-07 | DC-02 Padrón de afiliados | 1 | 5 | 14 | `DS-05-registrar-docente-afiliado.drawio` |
| [DS-06-cambiar-estado-de-afiliacion.md](DS-06-cambiar-estado-de-afiliacion.md) | CU-06 Cambiar estado de afiliación | HU-08 | DC-02 Padrón de afiliados | 1 | 6 | 18 | `DS-06-cambiar-estado-de-afiliacion.drawio` |
| [DS-07-buscar-docente.md](DS-07-buscar-docente.md) | CU-07 Buscar docente | HU-10 | DC-02 Padrón de afiliados | 1 | 6 | 15 | `DS-07-buscar-docente.drawio` |
| [DS-08-digitar-aportes-de-la-planilla-mensual-daf.md](DS-08-digitar-aportes-de-la-planilla-mensual-daf.md) | CU-08 Digitar aportes de la planilla mensual DAF | HU-14 | DC-03 Aportes y finanzas | 1 | 7 | 16 | `DS-08-digitar-aportes-de-la-planilla-mensual-daf.drawio` |
| [DS-09-validar-total-de-la-planilla-y-cerrar-el-mes.md](DS-09-validar-total-de-la-planilla-y-cerrar-el-mes.md) | CU-09 Validar total de la planilla y cerrar el mes | HU-15 | DC-03 Aportes y finanzas | 1 | 5 | 15 | `DS-09-validar-total-de-la-planilla-y-cerrar-el-mes.drawio` |
| [DS-10-consultar-mis-aportes.md](DS-10-consultar-mis-aportes.md) | CU-10 Consultar mis aportes | HU-17 | DC-03 Aportes y finanzas | 1 | 4 | 14 | `DS-10-consultar-mis-aportes.drawio` |
| [DS-11-emitir-certificado-digital-con-codigo-qr.md](DS-11-emitir-certificado-digital-con-codigo-qr.md) | CU-11 Emitir certificado digital con código QR | HU-19 | DC-03 Aportes y finanzas | 1 | 8 | 19 | `DS-11-emitir-certificado-digital-con-codigo-qr.drawio` |
| [DS-12-registrar-solicitud-de-egreso.md](DS-12-registrar-solicitud-de-egreso.md) | CU-12 Registrar solicitud de egreso | HU-20 | DC-03 Aportes y finanzas | 1 | 7 | 15 | `DS-12-registrar-solicitud-de-egreso.drawio` |
| [DS-13-autorizar-o-rechazar-egreso.md](DS-13-autorizar-o-rechazar-egreso.md) | CU-13 Autorizar o rechazar egreso | HU-22, HU-23 | DC-03 Aportes y finanzas | 1 | 7 | 21 | `DS-13-autorizar-o-rechazar-egreso.drawio` |
| [DS-14-restringir-documentos-reservados.md](DS-14-restringir-documentos-reservados.md) | CU-14 Restringir documentos reservados | HU-32 | DC-04 Gestión documental | 1 | 7 | 19 | `DS-14-restringir-documentos-reservados.drawio` |
| [DS-15-publicar-acta-o-resolucion.md](DS-15-publicar-acta-o-resolucion.md) | CU-15 Publicar acta o resolución | HU-33 | DC-04 Gestión documental | 1 | 6 | 21 | `DS-15-publicar-acta-o-resolucion.drawio` |
| [DS-16-publicar-balance.md](DS-16-publicar-balance.md) | CU-16 Publicar balance | HU-34 | DC-04 Gestión documental | 1 | 6 | 20 | `DS-16-publicar-balance.drawio` |
| [DS-17-buscar-documentos-publicados.md](DS-17-buscar-documentos-publicados.md) | CU-17 Buscar documentos publicados | HU-35 | DC-04 Gestión documental | 1 | 6 | 15 | `DS-17-buscar-documentos-publicados.drawio` |
| [DS-18-redactar-comunicado-o-convocatoria.md](DS-18-redactar-comunicado-o-convocatoria.md) | CU-18 Redactar comunicado o convocatoria | HU-38, HU-39 | DC-05 Comunicación institucional | 1 | 5 | 25 | `DS-18-redactar-comunicado-o-convocatoria.drawio` |
| [DS-19-aprobar-o-devolver-aviso.md](DS-19-aprobar-o-devolver-aviso.md) | CU-19 Aprobar o devolver aviso | HU-44, HU-45 | DC-05 Comunicación institucional | 1 | 7 | 21 | `DS-19-aprobar-o-devolver-aviso.drawio` |
| [DS-20-consultar-calendario-institucional.md](DS-20-consultar-calendario-institucional.md) | CU-20 Consultar calendario institucional | HU-46 | DC-05 Comunicación institucional | 1 | 4 | 18 | `DS-20-consultar-calendario-institucional.drawio` |
| [DS-21-solicitar-certificacion-gremial.md](DS-21-solicitar-certificacion-gremial.md) | CU-21 Solicitar certificación gremial | HU-48 | DC-06 Trámites gremiales | 1 | 6 | 20 | `DS-21-solicitar-certificacion-gremial.drawio` |
| [DS-22-registrar-reclamo-ante-la-daf.md](DS-22-registrar-reclamo-ante-la-daf.md) | CU-22 Registrar reclamo ante la DAF | HU-49 | DC-06 Trámites gremiales | 1 | 6 | 17 | `DS-22-registrar-reclamo-ante-la-daf.drawio` |
| [DS-23-consultar-estado-de-mis-tramites.md](DS-23-consultar-estado-de-mis-tramites.md) | CU-23 Consultar estado de mis trámites | HU-50 | DC-06 Trámites gremiales | 1 | 4 | 14 | `DS-23-consultar-estado-de-mis-tramites.drawio` |
| [DS-24-ver-bandeja-de-tramites-recibidos.md](DS-24-ver-bandeja-de-tramites-recibidos.md) | CU-24 Ver bandeja de trámites recibidos | HU-51 | DC-06 Trámites gremiales | 1 | 6 | 18 | `DS-24-ver-bandeja-de-tramites-recibidos.drawio` |
| [DS-25-resolver-certificacion-gremial.md](DS-25-resolver-certificacion-gremial.md) | CU-25 Resolver certificación gremial | HU-52 | DC-06 Trámites gremiales | 1 | 6 | 11 | `DS-25-resolver-certificacion-gremial.drawio` |
| [DS-26-resolver-reclamo-ante-la-daf.md](DS-26-resolver-reclamo-ante-la-daf.md) | CU-26 Resolver reclamo ante la DAF | HU-53 | DC-06 Trámites gremiales | 1 | 5 | 11 | `DS-26-resolver-reclamo-ante-la-daf.drawio` |
| [DS-27-notificar-por-correo-la-resolucion-de-un-tramite.md](DS-27-notificar-por-correo-la-resolucion-de-un-tramite.md) | CU-27 Notificar por correo la resolución de un trámite | HU-55 | DC-06 Trámites gremiales | 1 | 7 | 11 | `DS-27-notificar-por-correo-la-resolucion-de-un-tramite.drawio` |
| [DS-28-gestionar-copias-de-seguridad.md](DS-28-gestionar-copias-de-seguridad.md) | CU-28 Gestionar copias de seguridad | HU-63 | DC-01 Seguridad y acceso | 2 | 8 | 41 | `DS-28-gestionar-copias-de-seguridad.drawio` |

Los `.drawio` se guardan en `diagramas/secuencia/`.

## Cómo leer los diagramas

| Elemento | Significado |
|---|---|
| Figura de palito | Actor: Usuario, Docente Afiliado, Secretario/a General, Secretario/a de Hacienda o Presidente. |
| Caja `XXX-NN Nombre` | Componente, pantalla, dato o servicio. El código es el del diagrama de componentes (ver `docs/componentes/README.md`). |
| Caja sin código | Participante que no es un componente: «Cualquier pantalla del sistema», «Servidor de correo electrónico (sistema externo)» y «Persona que verifica el certificado». |
| Flecha continua | Mensaje o llamada. El texto es la acción; `nombre(datos)` indica una llamada a un componente. |
| Flecha punteada | Respuesta. |
| `alt` / `else` | Alternativas. Sus títulos usan los nombres del caso de uso: `A1. …`, `A2. …`. |
| `opt` | Pasos que ocurren solo a veces. |
| `loop` | Pasos que se repiten. |
| `Note` | Aclaración o salto a otro diagrama (por ejemplo, «ver DS-07»). |

Los mensajes no llevan número. La tabla «Cobertura del caso de uso» de cada archivo une cada paso del caso de uso (y cada criterio de aceptación de la historia) con el mensaje o bloque donde se ve.

El sistema nunca es actor: las validaciones y los procesos automáticos (cierre de sesión a los 15 minutos, respaldo diario) son componentes.

## Relaciones entre diagramas

| Diagrama | Se apoya en | Por qué |
|---|---|---|
| DS-01 Iniciar sesión | DS-02 | El primer ingreso exige cambiar la contraseña (CU-02 extiende CU-01). |
| DS-03 Cerrar sesión por inactividad | DS-01 | Después del cierre, toda acción exige iniciar sesión (CU-03 extiende CU-01). |
| DS-06 Cambiar estado de afiliación | DS-07 | CU-06 incluye CU-07 (búsqueda). |
| DS-08 Digitar aportes | DS-07, DS-09 | CU-08 incluye CU-07 y continúa con CU-09 (cierre del mes). |
| DS-22 Registrar reclamo | DS-10 | CU-22 incluye CU-10 (historial de aportes). |
| DS-21 Solicitar certificación | DS-11 | Sugiere el certificado automático (CU-11). |
| DS-19 Aprobar o devolver aviso | DS-18, DS-20 | Recibe los avisos de CU-18 y publica las convocatorias en el calendario (CU-20). |
| DS-24 Ver bandeja | DS-25, DS-26 | Continúa con CU-25 o CU-26. |
| DS-25 y DS-26 | DS-27 | CU-25 y CU-26 incluyen CU-27 (notificación por correo). |
| DS-12 Registrar egreso | DS-13 | Presidente recibe el aviso y decide en CU-13. |

## Qué componente aparece en qué secuencias

Sirve para comprobar que ningún componente quedó sin uso. Los tres almacenes internos de los servicios (SRV-D1, SRV-D2 y SRV-D3) no aparecen porque son detalle interno de cada servicio.

| Componente | Diagramas de secuencia |
|---|---|
| SEG-01 Autenticación | DS-01, DS-02, DS-03, DS-28 |
| SEG-02 Gestión de contraseñas | DS-01, DS-02 |
| SEG-03 Control de sesión | DS-03 |
| SEG-04 Control de acceso por rol | DS-01, DS-07, DS-14, DS-17, DS-18, DS-19 |
| SEG-05 Gestión de cuentas y roles | DS-04, DS-05 |
| SEG-06 Gestión de copias de seguridad | DS-28 |
| SEG-07 Planificador de respaldo automático | DS-28 |
| SEG-D1 Cuentas, cargos y roles | DS-01, DS-02, DS-04 |
| SEG-D2 Historial de copias | DS-28 |
| SEG-D3 Almacén de copias | DS-28 |
| SEG-P1 Pantalla de acceso | DS-01, DS-02, DS-03 |
| SEG-P2 Panel Usuarios y roles | DS-04 |
| SEG-P3 Panel Copia de seguridad | DS-28 |
| PAD-01 Registro de afiliados | DS-05 |
| PAD-02 Estado de afiliación | DS-06 |
| PAD-03 Búsqueda de docentes | DS-06, DS-07, DS-08 |
| PAD-D1 Padrón de afiliados | DS-05, DS-06, DS-07, DS-27 |
| PAD-D2 Historial de estado | DS-06 |
| PAD-P1 Pantallas del padrón | DS-05, DS-06 |
| PAD-P2 Buscador de docentes | DS-07 |
| FIN-01 Planilla mensual DAF | DS-08 |
| FIN-02 Cierre de mes | DS-08, DS-09 |
| FIN-03 Consulta de aportes | DS-10, DS-11, DS-22 |
| FIN-04 Emisión de certificado con QR | DS-11, DS-21 |
| FIN-05 Verificación de certificado | DS-11 |
| FIN-06 Solicitud de egresos | DS-12 |
| FIN-07 Autorización de egresos | DS-13 |
| FIN-D1 Aportes por docente y mes | DS-08, DS-09, DS-10 |
| FIN-D2 Meses cerrados | DS-09 |
| FIN-D3 Certificados emitidos | DS-11 |
| FIN-D4 Egresos | DS-12, DS-13 |
| FIN-D5 Saldo | DS-13 |
| FIN-P1 Pantallas de Hacienda | DS-08, DS-09, DS-12 |
| FIN-P2 Pantallas de Presidente | DS-13 |
| FIN-P3 Pantallas del docente | DS-10, DS-11 |
| FIN-P4 Página pública de verificación | DS-11 |
| DOC-01 Repositorio documental | DS-14, DS-15, DS-16, DS-17 |
| DOC-02 Publicación de actas y resoluciones | DS-15 |
| DOC-03 Publicación de balances | DS-16 |
| DOC-04 Restricción de documentos reservados | DS-14 |
| DOC-05 Búsqueda de documentos públicos | DS-17 |
| DOC-D1 Datos de los documentos | DS-14, DS-15, DS-16, DS-17 |
| DOC-P1 Pantalla de publicación | DS-15, DS-16 |
| DOC-P2 Pantalla de documentos reservados | DS-14 |
| DOC-P3 Buscador de documentos | DS-17 |
| COM-01 Redacción de avisos | DS-18 |
| COM-02 Aprobación de avisos | DS-19 |
| COM-03 Calendario institucional | DS-19, DS-20 |
| COM-D1 Avisos | DS-18, DS-19, DS-20 |
| COM-P1 Pantalla de redacción | DS-18 |
| COM-P2 Pantalla de avisos pendientes | DS-19 |
| COM-P3 Calendario institucional | DS-20 |
| TRA-01 Seguimiento de trámites | DS-23 |
| TRA-02 Solicitud de certificación | DS-21 |
| TRA-03 Registro de reclamo ante la DAF | DS-22 |
| TRA-04 Bandeja de trámites | DS-24 |
| TRA-05 Resolución de certificaciones | DS-24, DS-25, DS-27 |
| TRA-06 Resolución de reclamos | DS-24, DS-26, DS-27 |
| TRA-07 Notificación de resolución | DS-25, DS-26, DS-27 |
| TRA-D1 Trámites | DS-21, DS-22, DS-23, DS-24, DS-25, DS-26 |
| TRA-P1 Pantallas del docente | DS-21, DS-22, DS-23 |
| TRA-P2 Pantallas de Secretaría General | DS-24, DS-25, DS-26 |
| SRV-01 Auditoría | DS-01, DS-04, DS-08, DS-13, DS-14, DS-19, DS-28 |
| SRV-02 Avisos y notificaciones | DS-12, DS-27 |
| SRV-03 Gestión de archivos | DS-12, DS-15, DS-16, DS-21, DS-22, DS-25 |

## Pendientes que afectan las secuencias

Vienen de los diagramas de componentes y de los casos de uso. El detalle está en los archivos indicados.

| # | Tema | Dónde se ve | Sugerencia |
|---|---|---|---|
| 1 | Los comunicados aprobados no tienen pantalla de lectura (HU-47 es Media) | DS-19, DS-20 | Subir HU-47 a Alta y agregar su secuencia. |
| 2 | El rechazo de trámites no existe (HU-54 es Media), aunque HU-50 y HU-55 lo mencionan | DS-23, DS-27 | Subir HU-54 a Alta y agregar su secuencia. |
| 3 | No se define de dónde sale el saldo que descuenta un egreso autorizado | DS-13 | Confirmar con la directiva. |
| 4 | Secretario/a de Hacienda debe ver el motivo del rechazo, pero no hay pantalla para consultar egresos | DS-13 | Agregar una historia de consulta de egresos o definir dónde se muestra. |
| 5 | Verificación del QR sin iniciar sesión | DS-11 | Confirmar que sea pública. |
| 6 | ¿Descargar una copia anterior exige la contraseña de Presidente? | DS-28 | Confirmar con la directiva. |
| 7 | Pantalla donde se lee el aviso del portal (CU-12 y CU-27) | DS-12, DS-27 | Definir dónde lo ve el usuario. |

## Reglas para mantenerlos

- Si cambia un caso de uso, actualiza su secuencia y su tabla de cobertura. Si cambia un componente, revisa en la tabla de arriba qué secuencias lo usan.
- No agregues participantes ni llamadas que no existan en los diagramas de componentes. Si hace falta una llamada nueva, agrega primero la flecha en el diagrama de componentes.
- Ver `GUIA_Antigravity_secuencia_drawio.md` para generar y actualizar los `.drawio`.
