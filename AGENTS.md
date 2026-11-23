# AGENTS.md

Reglas obligatorias para cualquier modificación futura en este proyecto.

## Stack

- **Laravel** + **Sanctum (Bearer)** + **Vue 3 SPA** (`<script setup>`, Composition API, Pinia, vue-router, Bootstrap 5 y Bootstrap Icons) + **PostgreSQL**. No usa Inertia. Tailwind está instalado pero inactivo: no activarlo.

---

## Backend (laravel-patterns, php-pro, laravel-security)

- **Controladores delgados**: solo reciben la request y devuelven la respuesta JSON. No contienen lógica de negocio.
- **Validación**: toda la validación va en `app/Http/Requests/`.
- **Lógica de negocio reutilizable**: va en `app/Actions/` o `app/Services/`.
- **Permisos**: se definen en `app/Policies/`.

---

## Seguridad y contraseñas

- El **CI es la contraseña inicial** de usuarios y docentes. Se valida únicamente con `Hash::check()` y se almacena con `Hash::make()`.
- **Cambio de contraseña**: ruta `auth/change-password` y pantalla `CambiarClave.vue`. El cambio obligatorio en el primer ingreso se retiró por decisión del docente de la materia (22/11/2026): `must_change_password` se crea en `false` y no se fuerza; el middleware `EnsurePasswordChanged` y el modal permanecen en el código pero sin efecto. El cambio opcional desde el perfil es trabajo futuro. No se implementan invitaciones ni restablecimiento de contraseña.
- **Ni el CI ni la contraseña deben devolverse en respuestas HTTP**.
- El cambio de contraseña debe **requerir la contraseña actual y la confirmación de la nueva**.

---

## Autorización V1

- **Solo Presidente** gestiona usuarios.
- **Solo Secretaría de Hacienda** crea y elimina aportes y cierra el mes.
- **Secretaría General y Secretaría de Hacienda** registran solicitudes de egreso; **solo el Presidente** las autoriza o rechaza; **solo Secretaría de Hacienda** las ejecuta con comprobante y monto real (justificativo obligatorio si difiere). El saldo baja al ejecutar, no al autorizar.
- **Solo Secretaría General** registra docentes y cambia su estado de afiliación.
- **Presidente, Secretaría General y Secretaría de Hacienda** pueden buscar y listar docentes.
- **Solo Secretaría General y Presidente** consultan el historial de estados de un docente.
- **Solo Secretaría General** crea avisos y edita los propios en estado borrador o devuelto.
- **Solo Presidente** aprueba o devuelve avisos pendientes de aprobación.
- El módulo de Trámites fue retirado (decisión del 19/11/2026): no existen certificación gremial, reclamo DAF, Bandeja ni Mis Trámites.
- **Buzón**: el Docente Afiliado crea mensajes (`POST /api/buzon`) y consulta los propios (`GET /api/buzon/mios`); Presidente, Secretaría General y Hacienda listan (`GET /api/buzon`); solo Secretaría General y Hacienda atienden (`POST /api/buzon/{id}/atender`); el Presidente solo lee. Un mensaje resuelto no admite nueva respuesta (422).
- **Solo Docente Afiliado** consulta sus propios aportes.
- Cada cuenta ve las notificaciones propias (`user_id`) y las dirigidas a su **CARGO ACTIVO** (`cargo_destino`); puede marcar como leídas las propias y las dirigidas a su cargo activo, nunca las de otro cargo. En Modo Docente no ve las del cargo institucional.
- Para decidir permisos usar `isPresidente()`, `isSecretarioGeneral()`, `isSecretarioHacienda()` o `isDocenteAfiliado()` (cargo activo), **nunca** `$user->cargo`. Un solo titular activo por cargo directivo.
- Cambiar el cargo o desactivar una cuenta **revoca todos los tokens Sanctum** del usuario afectado.
- El **último Presidente activo** no puede degradarse ni desactivarse a sí mismo (ni desde Usuarios ni al cambiar el estado de su docente en el Padrón; devuelve 422).
- El CI y la contraseña **nunca** se incluyen en respuestas HTTP, tampoco dentro de relaciones anidadas.
- El login es único: un código (`codigo_docente` de 3 a 6 dígitos, o `codigo_acceso` para quien no es docente) más la contraseña. `codigo_acceso` es único entre cuentas activas; en un relevo se desactiva al titular anterior y la cuenta nueva usa el mismo código.

---

## Diagramas y documentación

- Los diagramas de secuencia **DS-04, DS-06 y DS-07 no son fuente normativa** cuando contradicen los casos de uso.
- El **diagrama general no es una matriz de permisos**; asocia actores a módulos completos y sobreconcede acceso.
- Para autorización, la fuente de verdad son los casos de uso, las historias de usuario y las reglas de esta sección.
- La documentación previa que menciona Trámites está pendiente de corrección.

---

## Pendientes V2

Ya implementado: cierre de sesión por inactividad de 15 minutos.

- Envío real de correos de notificación.
- Bitácora de auditoría y su pantalla de consulta: retiradas de esta versión; AuditoriaService no guarda nada.

---

## Base de datos (supabase-postgres-best-practices)

- Consultas optimizadas para PostgreSQL.
- Uso de **Eloquent Scopes**.
- Prevención de problemas **N+1** (eager loading / `with()`).

---

## Frontend reutilizable (vue-best-practices, impeccable)

- **Componentes compartidos**: `resources/js/components/` (`AppLayout.vue`, `ConfirmDialog.vue`, `AvisosHost.vue`, `BuscadorDocente.vue`, `EstadoVacio.vue`).
- **Páginas**: `resources/js/Pages/<Carpeta>/`.
- **Lógica compartida**: `resources/js/composables/` (`useArchivo.ts`, `useAppearance.ts`, `useInitials.ts`, `useFechas.ts`, `useConfirm.ts`, `useAviso.ts`).
- **Sistema de confirmaciones y avisos**: Prohibido usar `window.alert()` o `window.confirm()`. Usar `confirmar({titulo, mensaje, textoConfirmar, peligro})` de `useConfirm.ts` (devuelve `Promise<boolean>`) y `avisar(mensaje, tipo, persistente)` de `useAviso.ts`.
- **Modales propios (.modal-dialog-custom)**: La caja roja de error va DENTRO del form, justo encima de los botones de acción, sin clase `small`, con `role="alert"` y el ícono con `aria-hidden="true"`.
- **Estados vacíos**: Usar el componente compartido `EstadoVacio.vue` (ícono, título, explicación y botón de acción opcional).
- **Prohibido duplicar tablas o formularios entre páginas**: reutilizar componentes existentes.
- El cliente HTTP único es la instancia `api` de `resources/js/stores/auth.ts`; no crear otra instancia de Axios.
- Las tablas usan la clase `.tabla-tarjetas` de `resources/css/app.css`.
- Después de tocar `.vue`, `.js` o `.css`, el desarrollador corre `npm run build`.

---

## Archivos y correo

- Ningún archivo se sirve directamente desde `/storage`; la visualización y descarga pasan por endpoints autenticados. Documentos y comprobantes usan `abrirArchivo(endpoint)` de `resources/js/composables/useArchivo.ts`.
- `NotificacionService` solo registra `Log::info` y no envía correo real.
- Backups: retirados de esta versión (decisión del 21/11/2026); trabajo futuro.
- La carga masiva de docentes se hace con `php artisan docentes:importar archivo.csv` (simula por defecto; `--aplicar` escribe). Los CSV con datos reales no se versionan.

---

## Verificación (ponytail, agent-browser)

Antes de dar por terminada una tarea:

1. Revisar el **diff** para eliminar código innecesario (cambio más pequeño posible que resuelve el tema).
2. Probar el **flujo real en el navegador** antes de considerar la tarea completa.

El agente NO ejecuta php artisan test, npm run build, migrate ni db:seed ni hace commit: lo hace el desarrollador. Las pruebas usan SQLite en memoria; nunca ejecutar migrate:fresh ni RefreshDatabase contra la base de desarrollo.
