# CU-28: Gestionar copias de seguridad

| Campo | Detalle |
|---|---|
| **ID** | CU-28 |
| **Nombre** | Gestionar copias de seguridad |
| **Módulo** | Seguridad y acceso |
| **Actor(es)** | Presidente |
| **Historias de usuario** | HU-63 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite a Presidente generar y descargar copias de seguridad de la base de datos y los archivos del sistema, y consultar su historial. Además, el sistema genera un respaldo automático diario.

## Precondiciones

- Presidente tiene la sesión iniciada.

## Postcondiciones

- La copia de seguridad queda generada y registrada en el historial.
- La acción queda en la auditoría.

## Flujo principal

1. Presidente abre “Administración > Copia de seguridad”.
2. Presidente elige “Generar copia manual”.
3. Selecciona el alcance: diario, mensual, semestral, anual o por gestión.
4. El sistema solicita la contraseña de Presidente.
5. Presidente confirma su contraseña.
6. El sistema valida la contraseña y genera la copia de la base de datos y de los archivos.
7. El sistema nombra el archivo con fecha, hora y período de corte.
8. Presidente descarga el archivo comprimido (.zip / .sql).
9. El sistema registra la copia en el historial y en la auditoría.

## Flujos alternativos

- **A1. Contraseña incorrecta (paso 6):** el sistema no genera la copia.
- **A2. Falla la generación (paso 6):** el sistema marca la copia como “Fallida” y lo registra en el historial y en la auditoría.
- **A3. Consultar historial:** Presidente ve fecha y hora, tipo (automática o manual), período, tamaño, estado (exitoso o fallido) y responsable.
- **Proceso programado (sin actor):** cada día, a la hora programada (por ejemplo 00:00), el sistema genera una copia completa sin interrumpir el funcionamiento y la registra en el historial como “Automática” y en la auditoría.

## Reglas de negocio

- Se pide la contraseña de Presidente antes de generar o descargar una copia manual.
- Todo evento de respaldo (automático, manual, descarga o error) se registra en la auditoría.

## Criterios de aceptación (de las historias de usuario)

**HU-63: Copia de seguridad (Backup) manual y automática de la base de datos y del sistema** (5 PH)

- [ ] El sistema genera de manera automática cada día una copia de seguridad (backup) completa de la base de datos y de los archivos del sistema a una hora programada (ej. 00:00 hrs) sin interrumpir el funcionamiento regular de la plataforma.
- [ ] El actor Presidente dispone de una sección de "Copia de Seguridad (Backup)" dentro del panel de administración para ejecutar respaldos de forma manual en cualquier momento.
- [ ] Al solicitar el respaldo manual, el sistema permite al Presidente seleccionar el alcance o periodicidad del respaldo: diario (del día en curso), mensual, semestral, anual o por gestión (todo el periodo de mandato de la directiva).
- [ ] El sistema solicita la confirmación de la contraseña de acceso del Presidente antes de iniciar la generación o descarga de cualquier copia de seguridad manual por motivos de seguridad.
- [ ] Una vez generado el backup (manual o automático), el sistema permite al Presidente descargar el archivo comprimido (.zip / .sql) con nomenclatura estándar que identifica fecha, hora y periodo de corte.
- [ ] El sistema presenta un historial de copias de seguridad realizadas donde se detalla: fecha y hora, tipo (automática o manual), periodicidad/corte seleccionado, tamaño del archivo, estado (exitoso o fallido) y actor responsable.
- [ ] Cada acción relacionada con el backup (generación automática, ejecución manual, descarga o error) se registra automáticamente en la bitácora de auditoría del sistema (HU-06).

## Notas y dependencias con la Versión 1

- La historia remite a la bitácora de auditoría (HU-06), de prioridad Media. En la Versión 1 los eventos se registran, pero la pantalla para consultarlos queda para después.
- El respaldo automático lo ejecuta el sistema a una hora programada; no se modela como actor.

## Para el diagrama en draw.io

- Actor(es): Presidente.
- Óvalo: “CU-28 Gestionar copias de seguridad”.
