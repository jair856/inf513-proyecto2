# Diagramas de componentes de la Versión 1 (AUPFICH)

Esta carpeta tiene **8 diagramas de componentes**, uno por archivo `.md`. Salen de los **28 casos de uso** y de las **31 historias de prioridad Alta** (107 PH) del Word `AUPFICH_Historias_de_Usuario.docx`.

Cada archivo tiene: tabla de datos, diagrama en Mermaid, tabla de componentes (con sus CU y HU), interfaces, dependencias, supuestos a confirmar y el prompt para abrirlo en draw.io con Antigravity.

## Lista de diagramas

| Archivo | Diagrama | Casos de uso | Historias | Archivo draw.io |
|---|---|---|---|---|
| [00-vista-general.md](00-vista-general.md) | Vista general: aplicación web, 6 módulos, servicios, datos y correo | CU-01 a 28 | 31 | `00-vista-general.drawio` |
| [01-seguridad-y-acceso.md](01-seguridad-y-acceso.md) | Seguridad y acceso | CU-01, 02, 03, 04, 28 | HU-01, 02, 03, 04, 63 | `01-seguridad-y-acceso.drawio` |
| [02-padron-de-afiliados.md](02-padron-de-afiliados.md) | Padrón de afiliados | CU-05, 06, 07 | HU-07, 08, 10 | `02-padron-de-afiliados.drawio` |
| [03-aportes-y-finanzas.md](03-aportes-y-finanzas.md) | Aportes y finanzas | CU-08 a 13 | HU-14, 15, 17, 19, 20, 22, 23 | `03-aportes-y-finanzas.drawio` |
| [04-gestion-documental.md](04-gestion-documental.md) | Gestión documental | CU-14 a 17 | HU-32, 33, 34, 35 | `04-gestion-documental.drawio` |
| [05-comunicacion-institucional.md](05-comunicacion-institucional.md) | Comunicación institucional | CU-18, 19, 20 | HU-38, 39, 44, 45, 46 | `05-comunicacion-institucional.drawio` |
| [06-tramites-gremiales.md](06-tramites-gremiales.md) | Trámites gremiales | CU-21 a 27 | HU-48, 49, 50, 51, 52, 53, 55 | `06-tramites-gremiales.drawio` |
| [07-servicios-transversales.md](07-servicios-transversales.md) | Auditoría, avisos y notificaciones, archivos | 14 CU como usuarios | 14 HU | `07-servicios-transversales.drawio` |

Los `.drawio` se guardan en `diagramas/componentes/`.

## Cómo leer los diagramas

| Elemento | Significado |
|---|---|
| Rectángulo `«componente»` | Pieza lógica del sistema con una responsabilidad. |
| Rectángulo `«módulo»` | Módulo completo (en la vista general) o componente de otro módulo (borde punteado). |
| Cilindro | Datos que guarda el sistema. |
| Borde punteado | Algo que está fuera del módulo del diagrama: otro módulo, un servicio o un sistema externo. |
| Línea continua | Un componente usa directamente a otro. |
| Línea punteada con etiqueta | Dependencia entre componentes o módulos. La etiqueta es la interfaz (por ejemplo `IBuscarDocente`) o lo que se pide. |
| Capas | Presentación (pantallas), lógica (componentes del módulo) y datos. |

Los actores no se dibujan en los diagramas de componentes. Cada pantalla indica en su descripción qué rol la usa. El sistema nunca es actor; el servidor de correo aparece como sistema externo.

## Códigos de componentes

| Prefijo | Módulo |
|---|---|
| GEN | Vista general |
| SEG | Seguridad y acceso |
| PAD | Padrón de afiliados |
| FIN | Aportes y finanzas |
| DOC | Gestión documental |
| COM | Comunicación institucional |
| TRA | Trámites gremiales |
| SRV | Servicios transversales |

`P` después del prefijo (por ejemplo `FIN-P1`) es una pantalla; `D` (por ejemplo `FIN-D1`) son datos.

## Trazabilidad: historia → caso de uso → componentes

| HU | CU | Componentes |
|---|---|---|
| HU-01 | CU-01 | SEG-P1, SEG-01, SEG-04, SRV-01 |
| HU-02 | CU-02 | SEG-P1, SEG-02 |
| HU-03 | CU-03 | SEG-03 |
| HU-04 | CU-04 | SEG-P2, SEG-05, SRV-01 |
| HU-07 | CU-05 | PAD-P1, PAD-01, SEG-05 |
| HU-08 | CU-06 | PAD-P1, PAD-02, PAD-03 |
| HU-10 | CU-07 | PAD-P2, PAD-03 |
| HU-14 | CU-08 | FIN-P1, FIN-01, PAD-03, SRV-01 |
| HU-15 | CU-09 | FIN-P1, FIN-02 |
| HU-17 | CU-10 | FIN-P3, FIN-03 |
| HU-19 | CU-11 | FIN-P3, FIN-P4, FIN-04, FIN-05 |
| HU-20 | CU-12 | FIN-P1, FIN-06, SRV-02, SRV-03 |
| HU-22 | CU-13 | FIN-P2, FIN-07, SRV-01 |
| HU-23 | CU-13 | FIN-P2, FIN-07, SRV-01 |
| HU-32 | CU-14 | DOC-P2, DOC-04, DOC-01, SRV-01 |
| HU-33 | CU-15 | DOC-P1, DOC-02, DOC-01, SRV-03 |
| HU-34 | CU-16 | DOC-P1, DOC-03, DOC-01, SRV-03 |
| HU-35 | CU-17 | DOC-P3, DOC-05, DOC-01 |
| HU-38 | CU-18 | COM-P1, COM-01 |
| HU-39 | CU-18 | COM-P1, COM-01, COM-02, COM-03 |
| HU-44 | CU-19 | COM-P2, COM-02, SRV-01 |
| HU-45 | CU-19 | COM-P2, COM-02 |
| HU-46 | CU-20 | COM-P3, COM-03 |
| HU-48 | CU-21 | TRA-P1, TRA-02, FIN-04 |
| HU-49 | CU-22 | TRA-P1, TRA-03, FIN-03 |
| HU-50 | CU-23 | TRA-P1, TRA-01 |
| HU-51 | CU-24 | TRA-P2, TRA-04 |
| HU-52 | CU-25 | TRA-P2, TRA-05, TRA-07 |
| HU-53 | CU-26 | TRA-P2, TRA-06, TRA-07 |
| HU-55 | CU-27 | TRA-07, SRV-02 |
| HU-63 | CU-28 | SEG-P3, SEG-06, SEG-07, SRV-01, SRV-03 |

## Decisiones y pendientes que afectan los diagramas

| # | Tema | Qué pasa en la Versión 1 | Sugerencia |
|---|---|---|---|
| 1 | Tecnología | El Word no define lenguaje, base de datos ni servidor. Los diagramas son lógicos. | Decidir el stack y agregar los nombres después. |
| 2 | Comunicados sin lectura | Un comunicado aprobado se publica, pero ninguna historia Alta crea la pantalla para leerlo (HU-47 es Media). | Subir HU-47 a Alta (2 PH). |
| 3 | Rechazo de trámites | HU-50 y HU-55 hablan de “Rechazado”, pero HU-54 es Media. | Subir HU-54 a Alta (2 PH). |
| 4 | Saldo de egresos | HU-22 “descuenta del saldo”, pero no se define de dónde sale el saldo. | Confirmar con la directiva. |
| 5 | Verificación del QR | CU-11 pide una página de verificación; no se dice si es pública. | Confirmar que no exige iniciar sesión. |
| 6 | Auditoría sin pantalla | Se registran eventos, pero HU-06 (consulta) es Media. | Aceptarlo o subir HU-06 a Alta. |
| 7 | Contraseña olvidada | HU-05 es Media. | Aceptarlo o subir HU-05 a Alta. |
| 8 | Avisos en el portal | CU-12 y CU-27 piden un aviso en el portal, sin pantalla definida. | Definir dónde lo ve el usuario. |

## Reglas para mantenerlos

- Si cambia el Word, actualiza primero las historias y los casos de uso, y después estos diagramas. Ver `GUIA_Antigravity_componentes_drawio.md`, sección 6.3.
- No agregues componentes que no vengan de un caso de uso de la Versión 1.
- Cada componente nuevo debe tener ID, responsabilidad, CU y HU en la tabla de su archivo.
- Los diagramas de secuencia (`docs/secuencia/`) usan estos componentes como participantes y solo llaman entre sí por las flechas de estos diagramas. Si agregas o quitas una flecha, revisa qué secuencias la usan en `docs/secuencia/README.md`.
