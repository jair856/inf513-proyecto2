# Casos de uso de la Versión 1 del sistema AUPFICH

Esta carpeta tiene **28 casos de uso**, uno por archivo. Salen de las **31 historias de usuario de prioridad Alta** del documento Word (ver `docs/historias/historias-alta-v1.md`).

## Actores

| Actor | Descripción |
|---|---|
| Usuario | Persona con cuenta registrada, para funciones comunes de acceso. |
| Docente Afiliado | Docente de base afiliado; usuario final. |
| Secretario/a General | Padrón, comunicaciones y trámites. |
| Secretario/a de Hacienda | Aportes, egresos y balances. |
| Presidente | Administra cuentas y roles, autoriza egresos y avisos, y gestiona los respaldos. |

El sistema **no** es un actor. Las validaciones y procesos automáticos se describen dentro de cada flujo.

## Lista de casos de uso

| CU | Nombre | Módulo | Actor(es) | Historias |
|---|---|---|---|---|
| [CU-01](CU-01-iniciar-sesion.md) | Iniciar sesión | Seguridad y acceso | Usuario | HU-01 |
| [CU-02](CU-02-cambiar-contrasena.md) | Cambiar contraseña | Seguridad y acceso | Usuario | HU-02 |
| [CU-03](CU-03-cerrar-sesion-por-inactividad.md) | Cerrar sesión por inactividad | Seguridad y acceso | Usuario | HU-03 |
| [CU-04](CU-04-crear-cuenta-y-asignar-rol-a-un-cargo.md) | Crear cuenta y asignar rol a un cargo | Seguridad y acceso | Presidente | HU-04 |
| [CU-05](CU-05-registrar-docente-afiliado.md) | Registrar docente afiliado | Padrón de afiliados | Secretario/a General | HU-07 |
| [CU-06](CU-06-cambiar-estado-de-afiliacion.md) | Cambiar estado de afiliación | Padrón de afiliados | Secretario/a General | HU-08 |
| [CU-07](CU-07-buscar-docente.md) | Buscar docente | Padrón de afiliados | Secretario/a General, Secretario/a de Hacienda, Presidente | HU-10 |
| [CU-08](CU-08-digitar-aportes-de-la-planilla-mensual-daf.md) | Digitar aportes de la planilla mensual DAF | Aportes y finanzas | Secretario/a de Hacienda | HU-14 |
| [CU-09](CU-09-validar-total-de-la-planilla-y-cerrar-el-mes.md) | Validar total de la planilla y cerrar el mes | Aportes y finanzas | Secretario/a de Hacienda | HU-15 |
| [CU-10](CU-10-consultar-mis-aportes.md) | Consultar mis aportes | Aportes y finanzas | Docente Afiliado | HU-17 |
| [CU-11](CU-11-emitir-certificado-digital-con-codigo-qr.md) | Emitir certificado digital con código QR | Aportes y finanzas | Docente Afiliado | HU-19 |
| [CU-12](CU-12-registrar-solicitud-de-egreso.md) | Registrar solicitud de egreso | Aportes y finanzas | Secretario/a de Hacienda | HU-20 |
| [CU-13](CU-13-autorizar-o-rechazar-egreso.md) | Autorizar o rechazar egreso | Aportes y finanzas | Presidente | HU-22, HU-23 |
| [CU-14](CU-14-restringir-documentos-reservados.md) | Restringir documentos reservados | Gestión documental | Presidente | HU-32 |
| [CU-15](CU-15-publicar-acta-o-resolucion.md) | Publicar acta o resolución | Gestión documental | Secretario/a General | HU-33 |
| [CU-16](CU-16-publicar-balance.md) | Publicar balance | Gestión documental | Secretario/a de Hacienda | HU-34 |
| [CU-17](CU-17-buscar-documentos-publicados.md) | Buscar documentos publicados | Gestión documental | Docente Afiliado | HU-35 |
| [CU-18](CU-18-redactar-comunicado-o-convocatoria.md) | Redactar comunicado o convocatoria | Comunicación institucional | Secretario/a General | HU-38, HU-39 |
| [CU-19](CU-19-aprobar-o-devolver-aviso.md) | Aprobar o devolver aviso | Comunicación institucional | Presidente | HU-44, HU-45 |
| [CU-20](CU-20-consultar-calendario-institucional.md) | Consultar calendario institucional | Comunicación institucional | Docente Afiliado | HU-46 |
| [CU-21](CU-21-solicitar-certificacion-gremial.md) | Solicitar certificación gremial | Trámites gremiales | Docente Afiliado | HU-48 |
| [CU-22](CU-22-registrar-reclamo-ante-la-daf.md) | Registrar reclamo ante la DAF | Trámites gremiales | Docente Afiliado | HU-49 |
| [CU-23](CU-23-consultar-estado-de-mis-tramites.md) | Consultar estado de mis trámites | Trámites gremiales | Docente Afiliado | HU-50 |
| [CU-24](CU-24-ver-bandeja-de-tramites-recibidos.md) | Ver bandeja de trámites recibidos | Trámites gremiales | Secretario/a General | HU-51 |
| [CU-25](CU-25-resolver-certificacion-gremial.md) | Resolver certificación gremial | Trámites gremiales | Secretario/a General | HU-52 |
| [CU-26](CU-26-resolver-reclamo-ante-la-daf.md) | Resolver reclamo ante la DAF | Trámites gremiales | Secretario/a General | HU-53 |
| [CU-27](CU-27-notificar-por-correo-la-resolucion-de-un-tramite.md) | Notificar por correo la resolución de un trámite | Trámites gremiales | Docente Afiliado | HU-55 |
| [CU-28](CU-28-gestionar-copias-de-seguridad.md) | Gestionar copias de seguridad | Seguridad y acceso | Presidente | HU-63 |

## Relaciones entre casos de uso

| Origen | Relación | Destino |
|---|---|---|
| CU-02 Cambiar contraseña | `<<extend>>` | CU-01 Iniciar sesión |
| CU-03 Cerrar sesión por inactividad | `<<extend>>` | CU-01 Iniciar sesión |
| CU-06 Cambiar estado de afiliación | `<<include>>` | CU-07 Buscar docente |
| CU-08 Digitar aportes de la planilla DAF | `<<include>>` | CU-07 Buscar docente |
| CU-22 Registrar reclamo ante la DAF | `<<include>>` | CU-10 Consultar mis aportes |
| CU-25 Resolver certificación gremial | `<<include>>` | CU-27 Notificar por correo |
| CU-26 Resolver reclamo ante la DAF | `<<include>>` | CU-27 Notificar por correo |

## Diagramas a dibujar en draw.io

Un diagrama por módulo y uno general. Guardar en `diagramas/`.

| Archivo | Contenido |
|---|---|
| `diagramas/01-seguridad-y-acceso.drawio` | Seguridad y acceso: CU-01, CU-02, CU-03, CU-04, CU-28 |
| `diagramas/02-padron-de-afiliados.drawio` | Padrón de afiliados: CU-05, CU-06, CU-07 |
| `diagramas/03-aportes-y-finanzas.drawio` | Aportes y finanzas: CU-08, CU-09, CU-10, CU-11, CU-12, CU-13 |
| `diagramas/04-gestion-documental.drawio` | Gestión documental: CU-14, CU-15, CU-16, CU-17 |
| `diagramas/05-comunicacion-institucional.drawio` | Comunicación institucional: CU-18, CU-19, CU-20 |
| `diagramas/06-tramites-gremiales.drawio` | Trámites gremiales: CU-21, CU-22, CU-23, CU-24, CU-25, CU-26, CU-27 |
| `diagramas/00-general.drawio` | Vista general: los 6 módulos como paquetes y los 5 actores |
