# AGENTS.md

Reglas obligatorias para cualquier modificación futura en este proyecto.

## Stack y estructura

- **Estructura independiente**: `backend/` (API Laravel) y `frontend/` (SPA React + Vite), cada una con su propio `.env` y comandos (`php`/`composer` dentro de `backend/`, `npm` dentro de `frontend/`). Nada de frontend nuevo dentro de `backend/` ni a la inversa. *(Nota: mientras dure la migración y hasta el Corte 5, el código Laravel y el frontend Vue legado permanecen sin borrarse antes de tiempo.)*
- **Backend**: **Laravel** + **Sanctum (Bearer)** + **Spatie Laravel Permission** + **PostgreSQL**. No usa Inertia.
- **Frontend**: **React + TypeScript** (`.tsx`/`.ts`), **Vite** (`@vitejs/plugin-react`), **Axios**, **React Router** (`createBrowserRouter` + `ProtectedRoute`), **React Context** (`AuthContext`), **react-hook-form** + **zod**, **Recharts**, **Bootstrap 5.3 CSS** (solo CSS, variables CSS y `data-bs-theme`; prohibidos `bootstrap.js` y `react-bootstrap`) y **lucide-react**. Tailwind está instalado en el legado Vue pero inactivo: no activarlo ni usarlo.

---

## Backend (laravel-patterns, php-pro, laravel-security)

- **Controladores delgados**: solo reciben la request y devuelven la respuesta JSON. No contienen lógica de negocio.
- **Validación**: toda la validación va en `app/Http/Requests/`.
- **Lógica de negocio reutilizable**: va en `app/Services/`. **No existe `app/Actions/` y no se crea.**
- **Permisos**: se definen en `app/Policies/` y las rutas API protegidas usan middleware `permiso:modulo.accion` por grupo de rutas, además de Policies por recurso.
- **Idioma**: todo mensaje visible para el usuario va en español (`lang/es`, `APP_LOCALE=es`, `APP_FALLBACK_LOCALE=es`, respuestas JSON de error en español).
- **Pagos electrónicos**: **fuera de alcance**. El sistema no realiza cobros ni pagos en línea; no implementar nada de pagos.

---

## Seguridad y contraseñas

- El **CI es la contraseña inicial** de usuarios y docentes. Se valida únicamente con `Hash::check()` y se almacena con `Hash::make()`.
- **Cambio de contraseña**: ruta `auth/change-password` y cambio voluntario desde `ModalCambioPassword.tsx` en el `Navbar` (la página `CambiarClave` se elimina; no se duplica formulario). `EnsurePasswordChanged` (`password.changed`) se retira de las rutas protegidas; `must_change_password` es solo una bandera informativa (`UsuarioController::store` la crea en `true`, `auth/change-password` la pasa a `false`, y el frontend muestra `BannerCambioClave.tsx` descartable). No se implementan invitaciones ni restablecimiento de contraseña.
- **Ni el CI de la cuenta de usuario ni la contraseña deben devolverse en respuestas HTTP**. Por decisión aprobada para el Padrón (25/11/2026), el CI del docente se visualiza en `GET /api/docentes` y en la tabla del padrón para su identificación por parte de la directiva; las cuentas de usuario (`users`, `auth`) nunca devuelven CI ni contraseñas.
- El cambio de contraseña debe **requerir la contraseña actual y la confirmación de la nueva**.

---

## Autorización V1 (Spatie + rol activo)

- **Spatie Permission**: roles = cargos (`presidente`, `secretario_general`, `secretario_hacienda`, `docente_afiliado`) y permisos `modulo.accion`. `users.cargo` se conserva por compatibilidad y para abilities del token (`cargo:*`), sincronizado vía `syncRoles`.
- **Rol activo**: los permisos efectivos se evalúan sobre el **rol activo** del token Sanctum (`tienePermisoActivo()` / `permisosActivos()` en `User`), **nunca** `$user->cargo` ni `$user->can()` directo si un usuario tiene varios roles. En frontend, las guardas usan `puede('modulo.accion')`, el menú viene de `GET /api/menu`, y el backend sigue siendo la autoridad.
- **Solo Presidente** gestiona usuarios.
- **Solo Secretaría de Hacienda** registra los aportes globales de la planilla DAF y aportes de la federación, y cierra el mes (el registro se consolida automáticamente en el saldo institucional).
- **Secretaría General y Secretaría de Hacienda** registran solicitudes de egreso; **solo el Presidente** las autoriza o rechaza; **solo Secretaría de Hacienda** las ejecuta con comprobante y monto real (justificativo obligatorio si difiere). El saldo baja al ejecutar, no al autorizar.
- **Solo Secretaría General** registra docentes, edita sus datos y cambia su estado de afiliación.
- **Presidente, Secretaría General y Secretaría de Hacienda** pueden buscar y listar docentes.
- **Solo Secretaría General y Presidente** consultan el historial de estados de un docente.
- **Solo Secretaría General** crea avisos y edita los propios en estado borrador o devuelto.
- **Solo Presidente** aprueba o devuelve avisos pendientes de aprobación.
- **Repositorio Documental**: Presidente, Secretaría General y Secretaría de Hacienda pueden publicar cualquiera de los 4 tipos de documentos institucionales (Acta, Resolución, Reporte Financiero/Balance, Otro), elegir si se publica para docentes o se reserva para la directiva, y cambiar la condición de reservado/público (Liberar / Reservar).
- El módulo de Trámites fue retirado (decisión del 19/11/2026): no existen certificación gremial, reclamo DAF, Bandeja ni Mis Trámites.
- **Buzón**: el Docente Afiliado crea mensajes (`POST /api/buzon`) y consulta los propios (`GET /api/buzon/mios`); Presidente, Secretaría General y Hacienda listan (`GET /api/buzon`) y atienden/responden (`POST /api/buzon/{id}/atender`). Un mensaje resuelto no admite nueva respuesta (422).
- **Transparencia Institucional (Portal Docente)**: Docentes y directiva consultan mes a mes el saldo inicial acumulado del mes anterior, ingresos recaudados (DAF y federación), egresos ejecutados con sus comprobantes de respaldo descargables y saldo disponible resultante. La digitación individual de cuotas de 100 Bs por docente fue retirada y reemplazada por la consolidación general del período.
- Cada cuenta ve las notificaciones propias (`user_id`) y las dirigidas a su **CARGO ACTIVO** (`cargo_destino`); puede marcar como leídas las propias y las dirigidas a su cargo activo, nunca las de otro cargo. En Modo Docente no ve las del cargo institucional.
- Un solo titular activo por cargo directivo.
- Cambiar el cargo o desactivar una cuenta **revoca todos los tokens Sanctum** del usuario afectado.
- El **último Presidente activo** no puede degradarse ni desactivarse a sí mismo (ni desde Usuarios ni al cambiar el estado de su docente en el Padrón; devuelve 422).
- El CI de cuentas de usuario y la contraseña **nunca** se incluyen en respuestas HTTP, tampoco dentro de relaciones anidadas (el CI del docente es visible exclusivamente en el Padrón para la directiva).
- El login es único: un código (`codigo_docente` de 3 a 4 dígitos, o `codigo_acceso` para quien no es docente) más la contraseña. `codigo_acceso` es único entre cuentas activas; en un relevo se desactiva al titular anterior y la cuenta nueva usa el mismo código.

---

## Diagramas y documentación

- Los diagramas de secuencia **DS-04, DS-06 y DS-07 no son fuente normativa** cuando contradicen los casos de uso.
- El **diagrama general no es una matriz de permisos**; asocia actores a módulos completos y sobreconcede acceso.
- Para autorización, la fuente de verdad son los casos de uso, las historias de usuario, `docs/MATRIZ_ACCESO.md` (matriz cargo × permiso aprobada) y las reglas de esta sección.
- La documentación previa que menciona Trámites está pendiente de corrección.

---

## Auditoría y pendientes V2

- **Auditoría**: las acciones críticas y los inicios de sesión (exitosos y fallidos con IP) pasan por `AuditoriaService::registrar()` hacia `audit_logs`, consultables en `Bitacora.tsx` (solo lectura, permiso `auditoria.ver`). **Nunca** se registran contraseñas.
- **Cierre de sesión por inactividad**: 15 minutos en cliente y servidor (`Sanctum::authenticateAccessTokensUsing()`).
- **Pendientes V2**: envío real de correos de notificación.

---

## Base de datos (supabase-postgres-best-practices)

- Consultas optimizadas para PostgreSQL.
- Uso de **Eloquent Scopes** (p. ej. en búsqueda global `/api/buscar` para evitar N+1).
- Prevención de problemas **N+1** (eager loading / `with()`).

---

## Frontend reutilizable (React + TypeScript, impeccable)

- **Componentes compartidos** (`frontend/src/components/`):
  - `layout/`: `AppLayout.tsx`, `PublicLayout.tsx`, `Navbar.tsx`, `Sidebar.tsx` (menú dinámico desde `/api/menu`), `Footer.tsx` (contador de visitas), `ControlesTema.tsx` (temas Niños/Jóvenes/Adultos, Día/Noche con `data-bs-theme`, accesibilidad).
  - `common/`: `ConfirmDialog.tsx`, `EstadoVacio.tsx`, `ModalCambioPassword.tsx`, `BannerCambioClave.tsx`, `NotificacionesPushBanner.tsx`.
  - `busquedas/`: `BuscadorGlobal.tsx`.
  - `tablas/`: `TablaTarjetas.tsx` (clase `.tabla-tarjetas`).
- **Páginas**: `frontend/src/pages/<Carpeta>/`.
- **Estado, navegación y hooks**:
  - `frontend/src/context/`: `AuthContext.tsx`, `AvisoProvider.tsx`, `ConfirmProvider.tsx`.
  - `frontend/src/router/`: `index.tsx` (`createBrowserRouter`) y `ProtectedRoute.tsx` (token y permiso requerido).
  - `frontend/src/hooks/`: `useAuth.ts`, `usePermisos.ts`, `useArchivo.ts`, `useAviso.ts`, `useConfirm.ts`, `useFechas.ts`, `useTema.ts`.
- **Formularios y validación**: usar `react-hook-form` + `zod` con mapa de errores en español (`frontend/src/lib/zod-es.ts`); errores 422 de Laravel mostrados dentro del formulario/modal. Todo texto visible para el usuario va en español.
- **Sistema de confirmaciones y avisos**: Prohibido usar `window.alert()` o `window.confirm()`. Usar `confirmar({titulo, mensaje, textoConfirmar, peligro})` de `useConfirm.ts` (devuelve `Promise<boolean>`) y `avisar(mensaje, tipo, persistente)` de `useAviso.ts` mediante `ConfirmProvider` y `AvisoProvider`.
- **Modales propios (.modal-dialog-custom)**: La caja roja de error va DENTRO del form, justo encima de los botones de acción, sin clase `small`, con `role="alert"` y el ícono con `aria-hidden="true"`.
- **Estados vacíos y tablas**: Usar `EstadoVacio.tsx` (ícono, título, explicación y botón de acción opcional) y `TablaTarjetas.tsx` (clase `.tabla-tarjetas`).
- **Prohibido duplicar tablas o formularios entre páginas**: reutilizar componentes existentes.
- **Cliente HTTP único**: todas las peticiones HTTP pasan únicamente por `frontend/src/services/api.ts` (instancia Axios con interceptores `Bearer` y manejo de `401`/`403`/`422`); no crear otra instancia de Axios. Las descargas usan `responseType: 'blob'`.
- **Estilos**: solo CSS de Bootstrap 5.3 + variables CSS (sin `bootstrap.js` ni `react-bootstrap`).
- **Build y tipado**: después de tocar `.tsx`, `.ts` o `.css` en `frontend/`, ejecutar `npm run build` y `npm run types:check` (`tsc --noEmit`).

---

## Archivos y correo

- Ningún archivo se sirve directamente desde `/storage`; la visualización y descarga pasan por endpoints autenticados. Documentos y comprobantes usan `abrirArchivo(endpoint)` de `frontend/src/hooks/useArchivo.ts` (Axios `responseType: 'blob'`).
- Los documentos institucionales admiten formatos ofimáticos y de texto: PDF, Word (.doc, .docx), Excel (.xls, .xlsx), PowerPoint (.ppt, .pptx), OpenDocument (.odt, .ods, .odp), texto plano (.txt, .csv, .rtf) con límite de 20 MB.
- `NotificacionService` solo registra `Log::info` y no envía correo real.
- Backups: retirados de esta versión (decisión del 21/11/2026); trabajo futuro.
- La carga masiva de docentes se hace con `php artisan docentes:importar archivo.csv` (simula por defecto; `--aplicar` escribe). Los CSV con datos reales no se versionan.

---

## Verificación y flujo de trabajo (ponytail, agent-browser)

- **Flujo de trabajo**: trabajar en la rama `feature/migracion-react` siguiendo el orden de cortes del plan (`0 → 1a → 1b → 1c → 2 → 3 → 4a → 4b → 5 → 6`). No borrar el código Vue existente hasta el Corte 5.
- **Tests**: todo endpoint nuevo lleva al menos un test. Las pruebas de unidad/integración usan SQLite en memoria (excepto pruebas de triggers PostgreSQL); nunca ejecutar `migrate:fresh` ni `RefreshDatabase` contra la base de desarrollo.

Antes de dar por terminada una tarea o cerrar un corte:

1. Revisar el **diff** para eliminar código innecesario (cambio más pequeño posible que resuelve el tema).
2. Ejecutar `php artisan test` (en `backend/`), `npm run build` y `npm run types:check` (`tsc --noEmit`, en `frontend/`).
3. Probar el **flujo real en el navegador** antes de considerar el corte completo.
4. Marcar en la sección 9 del plan los criterios cumplidos, hacer commit claro (`corte X: ...`) y esperar confirmación antes del siguiente corte.
