# CU-01: Iniciar sesión

| Campo | Detalle |
|---|---|
| **ID** | CU-01 |
| **Nombre** | Iniciar sesión |
| **Módulo** | Seguridad y acceso |
| **Actor(es)** | Usuario |
| **Historias de usuario** | HU-01 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | CU-02 y CU-03 extienden este caso de uso (<<extend>>). |

## Descripción

Permite a un usuario registrado autenticarse con su usuario y contraseña y acceder solo a las opciones que corresponden a su cargo o condición de afiliado.

## Precondiciones

- El usuario tiene una cuenta activa (creada en CU-04 o CU-05).

## Postcondiciones

- Sesión iniciada y menú acorde al rol.
- El ingreso queda registrado en la auditoría.

## Flujo principal

1. El usuario abre la pantalla de inicio de sesión.
2. El usuario ingresa su usuario y contraseña y presiona “Ingresar”.
3. El sistema valida las credenciales.
4. El sistema verifica si es el primer ingreso; si lo es, se ejecuta CU-02 antes de continuar.
5. El sistema identifica el rol del usuario y muestra el menú solo con las opciones permitidas.
6. El sistema registra el ingreso exitoso en la auditoría.

## Flujos alternativos

- **A1. Credenciales incorrectas (paso 3):** el sistema muestra un mensaje de error sin indicar cuál dato falló, registra el intento fallido en la auditoría y vuelve al paso 2.
- **A2. Acción fuera del rol (en cualquier momento):** si el usuario intenta una acción que no corresponde a su rol, el sistema niega el acceso.

## Reglas de negocio

- RN-02: cambio obligatorio de contraseña en el primer ingreso.
- El acceso a cada función depende del rol (Docente Afiliado, Secretario/a General, Secretario/a de Hacienda o Presidente).

## Criterios de aceptación (de las historias de usuario)

**HU-01: Inicio de sesión con control de acceso por rol** (3 PH)

- [ ] Si las credenciales son incorrectas, muestra un mensaje de error sin indicar cuál dato falló.
- [ ] El menú muestra solo las opciones del rol (Docente Afiliado, Secretario/a General, Secretario/a de Hacienda o Presidente).
- [ ] Si se intenta una acción fuera del rol, el sistema niega el acceso.
- [ ] Cada ingreso exitoso o fallido queda en el registro de auditoría.

## Para el diagrama en draw.io

- Actor(es): Usuario.
- Óvalo: “CU-01 Iniciar sesión”.
- Relaciones: CU-02 y CU-03 extienden este caso de uso (<<extend>>).
