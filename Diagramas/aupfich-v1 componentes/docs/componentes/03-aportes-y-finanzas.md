# Diagrama de componentes 03: Aportes y finanzas

| Campo | Detalle |
|---|---|
| **ID** | DC-03 |
| **Módulo** | Aportes y finanzas |
| **Casos de uso** | CU-08, CU-09, CU-10, CU-11, CU-12, CU-13 |
| **Historias (Alta)** | HU-14, HU-15, HU-17, HU-19, HU-20, HU-22, HU-23 |
| **Archivo draw.io** | `diagramas/componentes/03-aportes-y-finanzas.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra cómo se digitan y cierran los aportes de la planilla DAF, cómo el docente consulta sus aportes y emite su certificado con QR, y cómo se registran y autorizan los egresos. La DAF no es un sistema conectado: la planilla es impresa y la digita la Secretaría de Hacienda.

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    FIN_P1["«componente»<br/>FIN-P1 Pantallas de Hacienda<br/>(planilla, cierre, solicitud de egreso)"]
    FIN_P2["«componente»<br/>FIN-P2 Pantallas de Presidente<br/>(egresos pendientes)"]
    FIN_P3["«componente»<br/>FIN-P3 Pantallas del docente<br/>(mis aportes, certificado)"]
    FIN_P4["«componente»<br/>FIN-P4 Página pública de verificación<br/>(destino del código QR)"]
  end

  subgraph LOG["Capa de lógica: módulo Aportes y finanzas"]
    FIN_01["«componente»<br/>FIN-01 Planilla mensual DAF"]
    FIN_02["«componente»<br/>FIN-02 Cierre de mes"]
    FIN_03["«componente»<br/>FIN-03 Consulta de aportes"]
    FIN_04["«componente»<br/>FIN-04 Emisión de certificado con QR"]
    FIN_05["«componente»<br/>FIN-05 Verificación de certificado"]
    FIN_06["«componente»<br/>FIN-06 Solicitud de egresos"]
    FIN_07["«componente»<br/>FIN-07 Autorización de egresos"]
  end

  subgraph DAT["Datos"]
    FIN_D1[("Aportes por docente y mes")]
    FIN_D2[("Meses cerrados")]
    FIN_D3[("Certificados emitidos")]
    FIN_D4[("Egresos")]
    FIN_D5[("Saldo")]
  end

  subgraph CON["Módulo que usa este módulo"]
    TRA["«módulo»<br/>TRA-02 y TRA-03<br/>Solicitud de certificación y reclamo"]
  end

  subgraph EXT["Otros módulos y servicios"]
    PAD_03["«módulo»<br/>PAD-03 Búsqueda de docentes"]
    AUD["«servicio»<br/>SRV-01 Auditoría"]
    AVI["«servicio»<br/>SRV-02 Avisos y notificaciones"]
    ARC["«servicio»<br/>SRV-03 Gestión de archivos"]
  end

  FIN_P1 --> FIN_01
  FIN_P1 --> FIN_02
  FIN_P1 --> FIN_06
  FIN_P2 --> FIN_07
  FIN_P3 --> FIN_03
  FIN_P3 --> FIN_04
  FIN_P4 -->|"código del QR"| FIN_05

  FIN_01 -.->|"IBuscarDocente"| PAD_03
  FIN_01 --> FIN_D1
  FIN_01 -.->|"¿mes cerrado?"| FIN_02
  FIN_02 --> FIN_D2
  FIN_02 -->|"suma los aportes del mes"| FIN_D1
  FIN_03 --> FIN_D1
  FIN_04 -->|"verifica cuotas al día"| FIN_03
  FIN_04 --> FIN_D3
  FIN_05 --> FIN_D3

  FIN_06 --> FIN_D4
  FIN_07 --> FIN_D4
  FIN_07 -->|"descuenta si autoriza"| FIN_D5

  FIN_01 -.->|"aportes digitados"| AUD
  FIN_07 -.->|"decisión de egreso"| AUD
  FIN_06 -.->|"aviso a Presidente"| AVI
  FIN_06 -.->|"comprobante"| ARC

  TRA -.->|"IHistorialAportes · ICertificado"| FIN_03

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class FIN_P1,FIN_P2,FIN_P3,FIN_P4,FIN_01,FIN_02,FIN_03,FIN_04,FIN_05,FIN_06,FIN_07 comp;
  class FIN_D1,FIN_D2,FIN_D3,FIN_D4,FIN_D5 data;
  class PAD_03,AUD,AVI,ARC,TRA ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre componentes o módulos; cilindro = datos; borde punteado = pertenece a otro módulo o servicio.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| FIN-P1 | Pantallas de Hacienda | Planilla mensual, cierre del mes y solicitud de egreso. Rol: Secretario/a de Hacienda. | CU-08, 09, 12 | HU-14, 15, 20 |
| FIN-P2 | Pantallas de Presidente | Lista de egresos pendientes, detalle con comprobante, botones Autorizar y Rechazar. | CU-13 | HU-22, 23 |
| FIN-P3 | Pantallas del docente | Tabla “Mis aportes” con filtro por año y botón “Emitir certificado”. Se adapta al celular. | CU-10, 11 | HU-17, 19 |
| FIN-P4 | Página pública de verificación | Página a la que apunta el QR. Muestra si el certificado es válido. | CU-11 | HU-19 |
| FIN-01 | Planilla mensual DAF | Registra el aporte por docente y mes (cuota fija de 100 Bs). Impide repetir mes y modificar un mes cerrado. Guarda quién digitó y cuándo. | CU-08 | HU-14 |
| FIN-02 | Cierre de mes | Pide el total impreso, lo compara con la suma digitada, muestra la diferencia y solo cierra si coinciden. Bloquea el mes cerrado. | CU-09 | HU-15 |
| FIN-03 | Consulta de aportes | Lista mes, monto y estado (conciliado o pendiente) de un docente. Solo sus propios aportes. | CU-10 | HU-17 |
| FIN-04 | Emisión de certificado con QR | Habilita la emisión solo si el docente está al día. Si hay meses pendientes, muestra el detalle. Genera el PDF con código QR. | CU-11 | HU-19 |
| FIN-05 | Verificación de certificado | Recibe el código del QR y responde si el certificado es válido. | CU-11 | HU-19 |
| FIN-06 | Solicitud de egresos | Valida fecha, concepto, monto, beneficiario y comprobante. Crea la solicitud “Pendiente de autorización” sin afectar el saldo. | CU-12 | HU-20 |
| FIN-07 | Autorización de egresos | Autoriza (pasa a “Autorizado” y descuenta del saldo) o rechaza con motivo obligatorio. Solo Presidente. Bloquea la solicitud autorizada. | CU-13 | HU-22, 23 |
| FIN-D1 | Aportes por docente y mes | Monto, mes, estado y responsable. | CU-08, 10 | HU-14, 17 |
| FIN-D2 | Meses cerrados | Mes, total de la planilla y fecha de cierre. | CU-09 | HU-15 |
| FIN-D3 | Certificados emitidos | Código de verificación, docente y fecha de emisión. | CU-11 | HU-19 |
| FIN-D4 | Egresos | Fecha, concepto, monto, beneficiario, estado, motivo de rechazo y referencia al comprobante. | CU-12, 13 | HU-20, 22, 23 |
| FIN-D5 | Saldo | Saldo institucional que descuentan los egresos autorizados. | CU-13 | HU-22 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IBuscarDocente | PAD-03 | FIN-01 | Elegir al docente al digitar la planilla. |
| IHistorialAportes | FIN-03 | TRA-03 (CU-22) | Mostrar al docente sus aportes para elegir los meses del reclamo. |
| ICertificado | FIN-04 | TRA-02 (CU-21) | Sugerir el certificado automático cuando solo se necesita acreditar aportes al día. |
| IAvisar | SRV-02 | FIN-06 | Avisar a Presidente de una solicitud pendiente. |
| IGuardarArchivo | SRV-03 | FIN-06 | Guardar el comprobante. |
| IRegistrarAuditoria | SRV-01 | FIN-01, FIN-07 | Registrar quién digitó cada aporte y las decisiones sobre egresos. |

## Dependencias con otros módulos

- **Entra:** Trámites gremiales usa FIN-03 y FIN-04.
- **Sale:** Padrón (búsqueda), auditoría, avisos y archivos.

## Supuestos y puntos a confirmar

1. **Saldo.** Las historias Alta dicen que el egreso “descuenta del saldo”, pero no definen de dónde sale el saldo (por ejemplo, aportes conciliados menos egresos autorizados). Confirmar con la directiva.
2. **Conciliado.** Se asume que un aporte pasa a “Conciliado” al cerrar el mes (CU-09). Confirmar.
3. **Verificación del QR.** Se asume que la página de verificación es pública (sin iniciar sesión), porque la verifica quien recibe el certificado. Confirmar.
4. **Certificados emitidos (FIN-D3).** Se guarda el código para poder verificarlo después. Las historias no lo dicen de forma explícita, pero el QR lo necesita.
5. Reportes económicos (HU-24 a HU-28), adjunto de la planilla escaneada (HU-16), alerta de omisión (HU-18) y egresos de cafetería (HU-21) son Media o Baja y quedan fuera.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/03-aportes-y-finanzas.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
