# Historias de usuario de prioridad Alta (Versión 1)

Extraídas del Word `AUPFICH_Historias_de_Usuario.docx`. Si el Word cambia, volver a generar este archivo (ver `GUIA_Antigravity_drawio.md`).

| ID | Historia | Actor | PH | Módulo |
|---|---|---|---|---|
| HU-01 | Inicio de sesión con control de acceso por rol | Usuario | 3 | Seguridad y acceso |
| HU-02 | Cambio de contraseña | Usuario | 3 | Seguridad y acceso |
| HU-03 | Cierre de sesión por inactividad | Usuario | 2 | Seguridad y acceso |
| HU-04 | Creación de cuenta y asignación de rol a un cargo | Presidente | 5 | Seguridad y acceso |
| HU-07 | Registro de docente afiliado | Secretario/a General | 5 | Padrón de afiliados |
| HU-08 | Cambio de estado de afiliación | Secretario/a General | 3 | Padrón de afiliados |
| HU-10 | Búsqueda rápida de docentes | Secretario/a General, Secretario/a de Hacienda y Presidente | 3 | Padrón de afiliados |
| HU-14 | Digitación de aportes de la planilla mensual DAF | Secretario/a de Hacienda | 5 | Aportes y finanzas |
| HU-15 | Validación del total de la planilla y cierre del mes | Secretario/a de Hacienda | 3 | Aportes y finanzas |
| HU-17 | Consulta de mis aportes | Docente Afiliado | 3 | Aportes y finanzas |
| HU-19 | Emisión de Certificado Digital con Código QR | Docente Afiliado | 5 | Aportes y finanzas |
| HU-20 | Registro de solicitud de egreso | Secretario/a de Hacienda | 5 | Aportes y finanzas |
| HU-22 | Autorización de egreso | Presidente | 3 | Aportes y finanzas |
| HU-23 | Rechazo de egreso con motivo | Presidente | 3 | Aportes y finanzas |
| HU-32 | Restricción de documentos reservados | Presidente | 3 | Gestión documental |
| HU-33 | Publicación de actas y resoluciones | Secretario/a General | 3 | Gestión documental |
| HU-34 | Publicación de balances | Secretario/a de Hacienda | 3 | Gestión documental |
| HU-35 | Búsqueda de documentos publicados | Docente Afiliado | 3 | Gestión documental |
| HU-38 | Redacción de comunicado | Secretario/a General | 3 | Comunicación institucional |
| HU-39 | Redacción de convocatoria a asamblea | Secretario/a General | 3 | Comunicación institucional |
| HU-44 | Aprobación y publicación de avisos | Presidente | 3 | Comunicación institucional |
| HU-45 | Devolución de aviso con observaciones | Presidente | 2 | Comunicación institucional |
| HU-46 | Calendario institucional de asambleas y eventos | Docente Afiliado | 3 | Comunicación institucional |
| HU-48 | Solicitud de certificación gremial | Docente Afiliado | 5 | Trámites gremiales |
| HU-49 | Registro de reclamo ante la DAF | Docente Afiliado | 5 | Trámites gremiales |
| HU-50 | Consulta del estado de mis trámites | Docente Afiliado | 3 | Trámites gremiales |
| HU-51 | Bandeja de trámites recibidos | Secretario/a General | 3 | Trámites gremiales |
| HU-52 | Resolución de certificación gremial | Secretario/a General | 3 | Trámites gremiales |
| HU-53 | Resolución de reclamo ante la DAF | Secretario/a General | 3 | Trámites gremiales |
| HU-55 | Notificación por correo al resolverse un trámite | Docente Afiliado | 3 | Trámites gremiales |
| HU-63 | Copia de seguridad (Backup) manual y automática de la base de datos y del sistema | Presidente | 5 | Seguridad y acceso |

Total: 31 historias, 107 PH.

## Seguridad y acceso

### HU-01: Inicio de sesión con control de acceso por rol

- **Rol (Actor):** Usuario
- **Descripción:** Como Usuario registrado, Quiero iniciar sesión con mi usuario y contraseña, Para acceder solo a las funciones que corresponden a mi cargo o condición de afiliado.
- **Criterios de aceptación:**
  - Si las credenciales son incorrectas, muestra un mensaje de error sin indicar cuál dato falló.
  - El menú muestra solo las opciones del rol (Docente Afiliado, Secretario/a General, Secretario/a de Hacienda o Presidente).
  - Si se intenta una acción fuera del rol, el sistema niega el acceso.
  - Cada ingreso exitoso o fallido queda en el registro de auditoría.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-02: Cambio de contraseña

- **Rol (Actor):** Usuario
- **Descripción:** Como Usuario registrado, Quiero cambiar mi contraseña, Para mantener segura mi cuenta.
- **Criterios de aceptación:**
  - En el primer ingreso el cambio es obligatorio antes de continuar (RN-02).
  - Pide la contraseña actual y la nueva escrita dos veces.
  - No permite conservar la contraseña temporal entregada por Presidente.
  - Después del cambio, la contraseña anterior deja de funcionar.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-03: Cierre de sesión por inactividad

- **Rol (Actor):** Usuario
- **Descripción:** Como Usuario con sesión iniciada, Quiero que mi sesión se cierre sola tras un tiempo sin actividad, Para evitar que otra persona use mi cuenta en un equipo compartido.
- **Criterios de aceptación:**
  - La sesión se cierra tras 15 minutos sin actividad.
  - Al cerrarse, redirige a la pantalla de inicio de sesión.
  - Cualquier acción posterior exige iniciar sesión de nuevo.
- **Estimación / Prioridad:** 2 PH | Alta

### HU-04: Creación de cuenta y asignación de rol a un cargo

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente (que asume las funciones administrativas), Quiero crear la cuenta de un cargo y asignarle su rol, Para que cada persona acceda solo a lo que le corresponde.
- **Criterios de aceptación:**
  - Los roles se asignan al cargo (Presidente, Secretario/a General, Secretario/a de Hacienda), nunca al nombre ni al género de la persona.
  - Al cambiar quien ocupa un cargo, Presidente reasigna el rol y el historial de acciones anteriores se conserva.
  - La cuenta nueva se crea con una contraseña temporal.
  - Ningún otro rol puede crear cuentas ni modificar roles.
- **Estimación / Prioridad:** 5 PH | Alta

## Padrón de afiliados

### HU-07: Registro de docente afiliado

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero registrar a un nuevo docente afiliado con sus datos personales, Para contar con un padrón único y confiable.
- **Criterios de aceptación:**
  - Campos obligatorios: nombres, apellidos, CI, código de docente, carrera, celular, dirección y correo electrónico.
  - No permite duplicar CI ni código de docente.
  - Al guardar, crea la cuenta del docente con rol Docente Afiliado y contraseña temporal.
  - El docente nuevo queda con estado de afiliación “Activo”.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-08: Cambio de estado de afiliación

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero cambiar el estado de afiliación de un docente (activo o inactivo), Para que el padrón refleje la situación actual de cada afiliado.
- **Criterios de aceptación:**
  - Se elige al docente con la búsqueda rápida (HU-10).
  - Pide confirmación antes de aplicar el cambio.
  - Cada cambio guarda fecha, estado anterior, nuevo estado y responsable.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-10: Búsqueda rápida de docentes

- **Rol (Actor):** Secretario/a General, Secretario/a de Hacienda y Presidente
- **Descripción:** Como Secretario/a General, Quiero buscar un docente por nombre, apellido o CI, Para ubicarlo en pocos segundos.
- **Criterios de aceptación:**
  - El autocompletado sugiere resultados desde el tercer carácter escrito.
  - Secretario/a de Hacienda y Presidente usan la misma búsqueda, por ejemplo al digitar la planilla DAF (HU-14).
  - El Docente Afiliado no accede a esta búsqueda; solo ve su propio perfil.
- **Estimación / Prioridad:** 3 PH | Alta

## Aportes y finanzas

### HU-14: Digitación de aportes de la planilla mensual DAF

- **Rol (Actor):** Secretario/a de Hacienda
- **Descripción:** Como Secretario/a de Hacienda, Quiero digitar los aportes de cada docente que figuran en la planilla impresa de la DAF, Para registrar los aportes y mantener las cuentas de los docentes al día.
- **Criterios de aceptación:**
  - Selecciona al docente con la búsqueda rápida (HU-10) y registra el mes y el monto.
  - La cuota fija es de 100 Bs/mes (RN-08).
  - No permite registrar dos veces el mismo mes para el mismo docente.
  - Registra en auditoría quién digitó cada aporte y cuándo.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-15: Validación del total de la planilla y cierre del mes

- **Rol (Actor):** Secretario/a de Hacienda
- **Descripción:** Como Secretario/a de Hacienda, Quiero comparar la suma de los aportes digitados con el total de la planilla y cerrar el mes, Para asegurar que lo registrado coincide con lo que descontó la DAF.
- **Criterios de aceptación:**
  - Pide ingresar el total impreso de la planilla.
  - Si la suma digitada no coincide, muestra la diferencia y no permite cerrar el mes.
  - Una vez cerrado, el mes no se puede modificar.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-17: Consulta de mis aportes

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero ver mes a mes los aportes registrados a mi nombre, Para verificar que la UAGRM me descuenta con regularidad.
- **Criterios de aceptación:**
  - Muestra una tabla con mes, monto y estado (conciliado o pendiente).
  - Solo puedo ver mis propios aportes.
  - Permite filtrar por año.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-19: Emisión de Certificado Digital con Código QR

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero emitir y descargar mi Certificado de Aportes al Día con código QR, Para acreditar mi condición gremial sin realizar trámites presenciales.
- **Criterios de aceptación:**
  - Se habilita el botón de emisión únicamente si el docente está al día en sus cuotas (100 Bs/mes).
  - Si existen meses pendientes, despliega una alerta con el detalle de las cuotas no conciliadas.
  - Genera un archivo PDF con un código QR que permite verificar su validez en la web.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-20: Registro de solicitud de egreso

- **Rol (Actor):** Secretario/a de Hacienda
- **Descripción:** Como Secretario/a de Hacienda, Quiero registrar una solicitud de egreso con su concepto, monto y comprobante, Para someterla a la autorización de Presidente antes de desembolsar el dinero.
- **Criterios de aceptación:**
  - Campos obligatorios: fecha, concepto, monto, beneficiario y comprobante adjunto (PDF o imagen).
  - Toda solicitud nace con estado “Pendiente de autorización” y no afecta el saldo.
  - Secretario/a de Hacienda solo registra la solicitud y no puede autorizarla.
  - Presidente recibe un aviso en el portal de que hay una solicitud pendiente.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-22: Autorización de egreso

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente, Quiero autorizar una solicitud de egreso pendiente, Para asegurar que ningún gasto se desembolse sin mi aprobación.
- **Criterios de aceptación:**
  - Presidente es el único cargo que puede autorizar egresos.
  - Al autorizar, el egreso pasa a “Autorizado” y descuenta del saldo.
  - La decisión queda en auditoría con fecha y cargo responsable.
  - Una solicitud ya autorizada no puede modificarse.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-23: Rechazo de egreso con motivo

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente, Quiero rechazar una solicitud de egreso indicando el motivo, Para frenar gastos no justificados y que Secretario/a de Hacienda conozca la razón.
- **Criterios de aceptación:**
  - El rechazo exige escribir un motivo.
  - El egreso rechazado no descuenta del saldo.
  - Secretario/a de Hacienda puede ver el motivo.
  - La decisión queda en auditoría.
- **Estimación / Prioridad:** 3 PH | Alta

## Gestión documental

### HU-32: Restricción de documentos reservados

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente, Quiero marcar la correspondencia interna y las resoluciones como reservadas, Para que solo puedan verlas los cargos que yo autorice.
- **Criterios de aceptación:**
  - Presidente es el único cargo que puede marcar o quitar la condición de reservado.
  - Los documentos reservados no aparecen en listados ni búsquedas del Docente Afiliado.
  - Solo Presidente y los cargos que ella habilite expresamente pueden abrirlos.
  - Cada cambio de condición queda registrado en auditoría.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-33: Publicación de actas y resoluciones

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero subir en PDF las actas y resoluciones de asamblea, Para que los afiliados conozcan las decisiones tomadas.
- **Criterios de aceptación:**
  - Cada archivo se sube con título, tipo (acta o resolución), fecha y gestión.
  - El repositorio es único y se organiza con etiquetas, sin carpetas.
  - El documento solo es visible para los docentes tras confirmar su publicación.
  - Los documentos reservados (HU-32) no se muestran a los docentes.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-34: Publicación de balances

- **Rol (Actor):** Secretario/a de Hacienda
- **Descripción:** Como Secretario/a de Hacienda, Quiero subir en PDF los balances económicos, Para que los afiliados verifiquen el manejo del dinero.
- **Criterios de aceptación:**
  - Cada balance se sube con título, período y gestión.
  - Puede usarse un PDF exportado de un reporte económico (HU-27).
  - Solo es visible para los docentes tras confirmar su publicación.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-35: Búsqueda de documentos publicados

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero buscar las actas, resoluciones y balances publicados, Para encontrar rápido el documento que necesito.
- **Criterios de aceptación:**
  - Permite buscar por palabra, tipo, fecha o etiqueta.
  - Solo muestra documentos públicos, nunca los reservados.
  - Ordena los resultados del más reciente al más antiguo.
- **Estimación / Prioridad:** 3 PH | Alta

## Comunicación institucional

### HU-38: Redacción de comunicado

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero redactar un comunicado oficial y enviarlo a aprobación, Para informar a los afiliados con contenido revisado.
- **Criterios de aceptación:**
  - Pide título y contenido.
  - Puede guardarse como borrador antes de enviarlo.
  - Al enviarlo queda “Pendiente de aprobación” y no se publica.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-39: Redacción de convocatoria a asamblea

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero redactar una convocatoria a asamblea y enviarla a aprobación, Para citar a los afiliados con la información completa.
- **Criterios de aceptación:**
  - Exige fecha, hora, lugar y orden del día.
  - Al enviarla queda “Pendiente de aprobación”.
  - Una vez aprobada, aparece en el calendario institucional (HU-46).
- **Estimación / Prioridad:** 3 PH | Alta

### HU-44: Aprobación y publicación de avisos

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente, Quiero aprobar un comunicado, convocatoria o evento pendiente, Para garantizar que lo que se publica sea oficial.
- **Criterios de aceptación:**
  - Ningún aviso se publica sin la aprobación de Presidente (RN-04).
  - Al aprobar, el aviso se publica de inmediato o en la fecha programada (HU-41).
  - La decisión queda en auditoría.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-45: Devolución de aviso con observaciones

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente, Quiero devolver un aviso pendiente indicando qué debe corregirse, Para que Secretario/a General lo ajuste antes de publicarlo.
- **Criterios de aceptación:**
  - La devolución exige escribir una observación.
  - Secretario/a General ve la observación junto al aviso devuelto.
  - El aviso devuelto no se publica hasta ser aprobado.
- **Estimación / Prioridad:** 2 PH | Alta

### HU-46: Calendario institucional de asambleas y eventos

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero ver un calendario con las fechas de asambleas y eventos, Para no perder ninguna actividad de la asociación.
- **Criterios de aceptación:**
  - Las convocatorias y eventos aprobados aparecen automáticamente.
  - Al seleccionar una fecha, muestra hora, lugar y orden del día.
  - La vista se adapta a la pantalla del celular.
- **Estimación / Prioridad:** 3 PH | Alta

## Trámites gremiales

### HU-48: Solicitud de certificación gremial

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero solicitar en línea una certificación gremial, Para obtenerla sin ir presencialmente a la oficina.
- **Criterios de aceptación:**
  - El formulario pide el tipo de certificación y el motivo, y permite adjuntar un respaldo opcional.
  - Nombre y código se toman de la sesión; no hay opción anónima (RN-03).
  - Si solo necesita acreditar aportes al día, el sistema sugiere el certificado automático (HU-19).
  - Genera un número de seguimiento con estado inicial “Recibido”.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-49: Registro de reclamo ante la DAF

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero registrar un reclamo por un descuento omitido o incorrecto, Para que la asociación lo gestione ante la DAF.
- **Criterios de aceptación:**
  - Permite elegir el o los meses afectados desde mi historial de aportes (HU-17).
  - Exige una descripción y permite adjuntar un respaldo opcional.
  - Queda identificado con mi nombre y código, sin opción anónima (RN-03).
  - Genera un número de seguimiento con estado inicial “Recibido”.
- **Estimación / Prioridad:** 5 PH | Alta

### HU-50: Consulta del estado de mis trámites

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero ver el estado de mis certificaciones y reclamos, Para saber en qué etapa está cada uno sin tener que preguntar.
- **Criterios de aceptación:**
  - Lista mis trámites con número de seguimiento, tipo, fecha y estado.
  - Estados posibles: Recibido, En revisión, Resuelto o Rechazado.
  - Al abrir uno, veo la respuesta o el motivo del rechazo.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-51: Bandeja de trámites recibidos

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero ver la lista de certificaciones y reclamos recibidos, Para atenderlos en orden y no dejar ninguno sin respuesta.
- **Criterios de aceptación:**
  - Ordena los trámites por antigüedad, del más antiguo al más reciente.
  - Permite filtrar por tipo y por estado.
  - Al abrir un trámite nuevo, su estado cambia a “En revisión”.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-52: Resolución de certificación gremial

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero resolver una certificación gremial y adjuntar el PDF, Para que el docente pueda descargarla desde su portal.
- **Criterios de aceptación:**
  - Exige adjuntar el PDF de la certificación.
  - Cambia el estado a “Resuelto”.
  - El docente puede descargar el PDF desde su portal.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-53: Resolución de reclamo ante la DAF

- **Rol (Actor):** Secretario/a General
- **Descripción:** Como Secretario/a General, Quiero resolver un reclamo registrando su resultado, Para informar al docente qué se logró ante la DAF.
- **Criterios de aceptación:**
  - Exige elegir el resultado: corregido o no procede.
  - Exige escribir una respuesta para el docente.
  - Cambia el estado a “Resuelto”.
- **Estimación / Prioridad:** 3 PH | Alta

### HU-55: Notificación por correo al resolverse un trámite

- **Rol (Actor):** Docente Afiliado
- **Descripción:** Como Docente Afiliado, Quiero recibir un correo cuando mi trámite sea resuelto o rechazado, Para enterarme sin tener que ingresar al portal.
- **Criterios de aceptación:**
  - El correo se envía a la dirección registrada en mi perfil; si la cambio (HU-12), llega a la nueva.
  - Indica número de seguimiento, tipo de trámite y nuevo estado.
  - El aviso también aparece en el portal.
- **Estimación / Prioridad:** 3 PH | Alta

## Seguridad y acceso

### HU-63: Copia de seguridad (Backup) manual y automática de la base de datos y del sistema

- **Rol (Actor):** Presidente
- **Descripción:** Como Presidente (que asume las funciones administrativas), Quiero generar y descargar copias de seguridad de la base de datos y archivos del sistema de forma manual con periodicidad configurable (diaria, mensual, semestral, anual o por gestión), contando además con un respaldo automático diario generado por el sistema, Para garantizar la disponibilidad, integridad y recuperación oportuna de la información institucional y financiera ante cualquier contingencia, pérdida de datos o cierre de gestión directiva.
- **Criterios de aceptación:**
  - El sistema genera de manera automática cada día una copia de seguridad (backup) completa de la base de datos y de los archivos del sistema a una hora programada (ej. 00:00 hrs) sin interrumpir el funcionamiento regular de la plataforma.
  - El actor Presidente dispone de una sección de "Copia de Seguridad (Backup)" dentro del panel de administración para ejecutar respaldos de forma manual en cualquier momento.
  - Al solicitar el respaldo manual, el sistema permite al Presidente seleccionar el alcance o periodicidad del respaldo: diario (del día en curso), mensual, semestral, anual o por gestión (todo el periodo de mandato de la directiva).
  - El sistema solicita la confirmación de la contraseña de acceso del Presidente antes de iniciar la generación o descarga de cualquier copia de seguridad manual por motivos de seguridad.
  - Una vez generado el backup (manual o automático), el sistema permite al Presidente descargar el archivo comprimido (.zip / .sql) con nomenclatura estándar que identifica fecha, hora y periodo de corte.
  - El sistema presenta un historial de copias de seguridad realizadas donde se detalla: fecha y hora, tipo (automática o manual), periodicidad/corte seleccionado, tamaño del archivo, estado (exitoso o fallido) y actor responsable.
  - Cada acción relacionada con el backup (generación automática, ejecución manual, descarga o error) se registra automáticamente en la bitácora de auditoría del sistema (HU-06).
- **Estimación / Prioridad:** 5 PH | Alta

