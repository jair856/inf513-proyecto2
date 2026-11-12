# Diagrama de secuencia DS-28: Gestionar copias de seguridad

| Campo | Detalle |
|---|---|
| **ID** | DS-28 |
| **Caso de uso** | [CU-28 Gestionar copias de seguridad](../casos-de-uso/CU-28-gestionar-copias-de-seguridad.md) |
| **Historias (Alta)** | HU-63 |
| **Actor(es)** | Presidente (copia manual) y proceso programado (copia automática) |
| **Diagrama de componentes** | DC-01 ([01-seguridad-y-acceso.md](../componentes/01-seguridad-y-acceso.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-28-gestionar-copias-de-seguridad.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Presidente genera y descarga copias de seguridad manuales con alcance elegido y confirmando su contraseña, y consulta el historial. Aparte, el sistema genera una copia automática diaria. Son dos diagramas: A (manual) y B (automático).

## Diagrama A: copia manual

```mermaid
sequenceDiagram
  actor P as Presidente
  participant SEG_P3 as SEG-P3 Panel Copia de seguridad
  participant SEG_06 as SEG-06 Gestión de copias de seguridad
  participant SEG_01 as SEG-01 Autenticación
  participant SEG_D2 as SEG-D2 Historial de copias
  participant SEG_D3 as SEG-D3 Almacén de copias
  participant SRV_01 as SRV-01 Auditoría
  P->>SEG_P3: abre «Administración > Copia de seguridad»
  P->>SEG_P3: elige «Generar copia manual»
  P->>SEG_P3: selecciona el alcance: diario, mensual, semestral, anual o por gestión
  SEG_P3->>SEG_06: solicitarCopia(alcance)
  SEG_06-->>SEG_P3: pide la contraseña de Presidente
  SEG_P3-->>P: solicita la contraseña
  P->>SEG_P3: confirma su contraseña
  SEG_P3->>SEG_06: confirmar(contraseña)
  SEG_06->>SEG_01: IAutenticar (validar la contraseña de Presidente)
  SEG_01-->>SEG_06: resultado
  alt A1. Contraseña incorrecta
    SEG_06-->>SEG_P3: no genera la copia
    SEG_P3-->>P: muestra el error
  else Contraseña correcta
    SEG_06->>SEG_06: generar la copia de la base de datos y de los archivos
    SEG_06->>SEG_06: nombrar el archivo con fecha, hora y período de corte
    alt A2. Falla la generación
      SEG_06->>SEG_D2: registrar la copia como «Fallida»
      SEG_06->>SRV_01: registrar el error
      SEG_06-->>SEG_P3: copia fallida
    else Copia generada
      SEG_06->>SEG_D3: guardar el archivo comprimido (.zip / .sql)
      SEG_06->>SEG_D2: registrar la copia (fecha y hora, tipo Manual, período, tamaño, estado Exitoso, responsable)
      SEG_06->>SRV_01: registrar la copia
      SEG_06-->>SEG_P3: copia lista
      P->>SEG_P3: descarga el archivo
      SEG_P3->>SEG_06: descargar(copia)
      SEG_06->>SEG_D3: leer el archivo
      SEG_D3-->>SEG_06: archivo
      SEG_06->>SRV_01: registrar la descarga
      SEG_06-->>SEG_P3: archivo comprimido
      SEG_P3-->>P: entrega la descarga
    end
  end
  opt A3. Consultar el historial
    P->>SEG_P3: abre el historial de copias
    SEG_P3->>SEG_06: verHistorial()
    SEG_06->>SEG_D2: leer el historial
    SEG_D2-->>SEG_06: copias registradas
    SEG_06-->>SEG_P3: historial
    SEG_P3-->>P: muestra fecha y hora, tipo, período, tamaño, estado y responsable
  end
```

## Diagrama B: respaldo automático diario

```mermaid
sequenceDiagram
  participant SEG_07 as SEG-07 Planificador de respaldo automático
  participant SEG_06 as SEG-06 Gestión de copias de seguridad
  participant SEG_D3 as SEG-D3 Almacén de copias
  participant SEG_D2 as SEG-D2 Historial de copias
  participant SRV_01 as SRV-01 Auditoría
  loop Cada día a la hora programada (por ejemplo 00:00)
    SEG_07->>SEG_06: ejecutar el respaldo automático completo
    SEG_06->>SEG_06: generar la copia de la base de datos y de los archivos sin interrumpir el sistema
    alt Falla la generación
      SEG_06->>SEG_D2: registrar la copia como «Fallida»
      SEG_06->>SRV_01: registrar el error
    else Copia generada
      SEG_06->>SEG_D3: guardar el archivo con fecha, hora y período
      SEG_06->>SEG_D2: registrar la copia como «Automática» y «Exitoso»
      SEG_06->>SRV_01: registrar la copia automática
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Presidente | Actor | — |
| SEG-P3 Panel Copia de seguridad | Pantalla | DC-01 |
| SEG-06 Gestión de copias de seguridad | Componente | DC-01 |
| SEG-01 Autenticación | Componente | DC-01 |
| SEG-D2 Historial de copias | Datos | DC-01 |
| SEG-D3 Almacén de copias | Datos | DC-01 |
| SRV-01 Auditoría | Servicio | DC-07 |
| SEG-07 Planificador de respaldo automático | Componente | DC-01 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3 (HU-63: sección de copia de seguridad, alcance elegido) | Diagrama A: primeros 3 mensajes |
| Pasos 4 a 6 y A1 (HU-63: confirma la contraseña de Presidente) | Diagrama A: mensajes a SEG-01 y alt «A1» |
| Paso 7 (HU-63: nomenclatura con fecha, hora y período) | Diagrama A: mensaje «nombrar el archivo…» |
| Paso 8 (HU-63: descarga del archivo comprimido) | Diagrama A: bloque «Copia generada» |
| Paso 9 y A2 (HU-63: historial y auditoría, incluidos los errores) | Diagrama A: mensajes a SEG-D2 y SRV-01 |
| A3 (HU-63: historial con fecha, tipo, período, tamaño, estado y responsable) | Diagrama A: bloque opt «A3» |
| Proceso programado (HU-63: respaldo automático diario) | Diagrama B completo |

## Supuestos y puntos a confirmar

1. Se pide la contraseña antes de generar la copia. El caso de uso también dice «o descargar»: confirmar si descargar una copia anterior del historial exige volver a ingresar la contraseña.
2. El respaldo automático lo dispara SEG-07, un proceso del sistema. No es un actor.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-28-gestionar-copias-de-seguridad.md y docs/secuencia/DS-28-gestionar-copias-de-seguridad.md.
Con el MCP drawio, abre cada diagrama Mermaid (A y B) por separado usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
