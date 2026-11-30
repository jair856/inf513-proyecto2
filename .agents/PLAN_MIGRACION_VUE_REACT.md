# Plan de Migración: Vue 3 → React SPA (INF513 - Tecnología Web)

**Proyecto:** AUPFICH — Sistema Web Integral en Arquitectura de 3 Capas  
**Materia:** INF513 - Tecnología Web (UAGRM)  
**Backend:** Laravel + Sanctum + **Spatie Permission (exigido por el docente)** + PostgreSQL (se EXTIENDE, no se conserva tal cual)  
**Frontend actual:** Vue 3 SPA (se reemplaza por React)  
**Frontend objetivo:** React SPA + Vite + Axios + React Router + TypeScript  
**Estructura objetivo:** carpetas `backend/` (API Laravel) y `frontend/` (SPA React + Vite) independientes, cada una con su `.env`, su `README` y sus comandos; en la raíz solo `AGENTS.md`, este plan y `docs/`. Equivale a las 3 capas del docente: `frontend/` = presentación, `backend/` = lógica de negocio, PostgreSQL (`db.tecnoweb.org.bo`) = persistencia.  
**Despliegue:** un solo servidor institucional, en la subruta `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` (ver Corte 6 y Anexo B; los datos del servidor se confirman en el Corte 0).  
**Módulo de pagos electrónicos:** fuera de alcance (este sistema no realiza cobros ni pagos en línea; los aportes y egresos se registran en el sistema, no se cobran ni se pagan por internet)  
**Estado:** Plan cerrado y listo para ejecución. Comenzar por el **Corte 0** y seguir el protocolo de la sección 12.  
**Rama de trabajo:** `feature/migracion-react`

---

## 1. Estado actual del proyecto (lo que se tiene) — VERIFICADO

> **Nota:** las rutas de esta sección describen el proyecto actual **antes de la reestructuración**. Tras el Corte 0 (paso 3), todo lo de Laravel pasa a `backend/` (por ejemplo `app/` → `backend/app/`, `resources/js/` → `backend/resources/js/`) y el nuevo React vive en `frontend/`.

### Backend (Laravel API REST)

**Controladores API (`app/Http/Controllers/Api/`):**
- `AuthController.php` — login, logout, me, switch-role, change-password
- `UsuarioController.php` — CRUD usuarios, cambio de cargo, toggle activo
- `DocenteController.php` — búsqueda, listado, registro, actualización, cambio de estado, historial de estados
- `PlanillaAportesController.php` — estado de mes, cierres, aportes docente/federación, cierre de mes, transparencia mensual
- `EgresoController.php` — saldo, listado egresos, crear, autorizar, rechazar, ejecutar, comprobante de ejecución
- `DocumentoController.php` — listado, crear, descargar archivo, toggle reservado/público
- `AvisoController.php` — listado, pendientes de aprobación, crear, actualizar, aprobar, devolver, calendario
- `MensajeBuzonController.php` — mensajes propios, crear, listado general, atender/responder
- `NotificacionController.php` — listado, marcar leída, marcar todas leídas, eliminar leídas
- `PushSubscriptionController.php` — configuración push, suscribirse, desuscribirse, probar

**Requests de validación (`app/Http/Requests/`):**
- `LoginRequest`, `RegistroUsuarioRequest`, `ActualizarDocenteRequest`, `RegistroDocenteRequest`
- `StoreAvisoRequest`, `StoreDocumentoRequest`, `StoreEgresoRequest`, `StoreMensajeBuzonRequest`
- `AtenderMensajeBuzonRequest`, `EjecutarEgresoRequest`, `CierreMesRequest`, etc.

**Políticas (`app/Policies/`):**
- `UserPolicy`, `DocentePolicy`, `AportePolicy`, `AvisoPolicy`, `DocumentoPolicy`
- `EgresoPolicy`, `MensajeBuzonPolicy`, `NotificacionPortalPolicy`, `PushSubscriptionPolicy`

**Servicios (`app/Services/`):**
- `ArchivoService`, `AuditoriaService` (actualmente `registrar()` es no-op, vacío), `NotificacionService`, `WebPushService`
- **Nota:** `app/Actions/` NO existe. Solo existe `app/Services/`.

**Hallazgo clave:** `AuditoriaService::registrar()` ya es llamado desde 24 sitios en 9 controladores (Auth, Aviso, Docente, Documento, Egreso, MensajeBuzon, PlanillaAportes, Usuario). Revivirlo da cobertura de auditoría de inmediato.
- Firma actual: `registrar(string $accion, mixed $detalles = null, ?User $user = null): void {}`
- `$detalles` es `mixed` (no `string`) y tiene valor por defecto `null`.
- No registra IP actualmente. Dentro del servicio se puede usar `request()->ip()`, `request()->userAgent()` y `request()->path()` sin cambiar las llamadas existentes.

**Modelos (`app/Models/`):**
- `User`, `Docente`, `DocenteEstadoHistorial`, `Aporte`, `Aviso`, `Documento`
- `Egreso`, `MensajeBuzon`, `MesCerrado`, `NotificacionPortal`, `PushSubscription`

**Middlewares:**
- `EnsurePasswordChanged` — alias registrado como `password.changed` en `bootstrap/app.php:25`. Bloquea rutas si `must_change_password === true`, excepto `auth/change-password`, `auth/logout`, `auth/me`.
- `HandleAppearance` — comparte la vista `appearance` desde la cookie `appearance` ?? `'system'`.

**Rutas API (`routes/api.php`):**
- Todas las rutas protegidas bajo `Route::middleware(['auth:sanctum', 'password.changed'])` (no solo `auth:sanctum`).
- `auth/login` es pública con `throttle:login`.
- Endpoints organizados por módulos: `auth/`, `usuarios/`, `docentes/`, `finanzas/`, `documentos/`, `avisos/`, `buzon/`, `notificaciones`, `push/`.

**Base de datos (PostgreSQL):**
- Tablas: `users`, `docentes`, `aportes`, `avisos`, `documentos`, `egresos`, `mensajes_buzon`, `notificaciones_portal`, `push_subscriptions`, `meses_cerrados`, `personal_access_tokens`.
- **No existen aún migraciones para:** `audit_logs`, `page_visits`, `menu_items`.

**Configuración y build existentes:**
- `vite.config.ts` — EXISTE, plugin `@vitejs/plugin-vue`, entrada `resources/js/app.ts`, refresh: true.
- `tsconfig.json` — EXISTE pero configurado para Vue: `"jsx": "preserve"`, `"jsxImportSource": "vue"`, incluye `.vue`.
- `resources/views/app.blade.php` — EXISTE, carga `@vite(['resources/js/app.ts'])`, NO tiene `@viteReactRefresh`.
- `routes/web.php` — EXISTE, catch-all `/{any}` → `view('app')` **YA RESTRINGIDO** a `->where('any', '^(?!api(/|$)).*$')`. NO captura `/api/*`.
- `config/sanctum.php` — EXISTE, `stateful` domains configurados, `'guard' => ['web']`, `'expiration' => 60 * 24`.
- `config/cors.php` — **NO EXISTE** (confirmado).
- Bootstrap 5.3.8 instalado (`data-bs-theme` disponible para modo noche).
- **Inertia está instalado como dependencia** (`inertiajs/inertia-laravel` en composer.json, `@inertiajs/vite` y `@inertiajs/vue3` en package.json) pero NO se usa en rutas ni controladores.

**Sanctum (v4.x) — verificado en `vendor/laravel/sanctum/src/Guard.php`:**
- `Guard::isValidAccessToken()` revisa: expiración global (`created_at` dentro de `expiration` minutos), `expires_at` no pasado, proveedor válido. Luego ejecuta `Sanctum::$accessTokenAuthenticationCallback` si existe.
- `authenticateAccessTokensUsing(callable)` (`src/Sanctum.php:123`) recibe `($accessToken, bool $isValid)` y debe retornar boolean.
- **Orden de ejecución confirmado:** en `Guard::__invoke`, la llamada a `isValidAccessToken()` (que ejecuta el callback) ocurre ANTES de la llamada a `updateLastUsedAt()` (la definición del método está en una línea posterior, pero lo que importa es el orden de las llamadas). Por tanto, `last_used_at` aún NO está actualizado cuando corre el callback. No es un riesgo; el test de los 16 minutos (Corte 1a) lo confirma de forma definitiva.

**Frontend actual (`resources/js/`):**
- Vue 3 + Composition API (`<script setup>`)
- Pinia (`stores/auth.ts`)
- vue-router (`router/index.js`)
- Páginas en `resources/js/Pages/` (`.vue`) — incluido `CambiarClave.vue`
- Componentes en `resources/js/components/` (`.vue`)
- Composable en `resources/js/composables/` (`.ts`)
- `.tabla-tarjetas` class existe en `resources/css/app.css` (línea 491+).
- **No usa Inertia** (no hay referencias en rutas ni controladores, aunque está como dependencia instalada).

**AGENTS.md:** Reglas escritas para Vue 3. Debe actualizarse para React.

**Roles sembrados (DatabaseSeeder):**
- `presidente@aupfich.org` (cargo: presidente, must_change_password: false)
- `general@aupfich.org` (cargo: secretario_general, must_change_password: false)
- `hacienda@aupfich.org` (cargo: secretario_hacienda, must_change_password: false)
- CI = contraseña inicial (hash del CI). Por eso `must_change_password` se usará como aviso (ver Corte 1b, paso 11).
- `UsuarioController::store` (línea ~78) hoy crea los usuarios con `must_change_password = false`. **Hay que cambiarlo a `true`** para que el banner aparezca en cuentas nuevas.

**Autorización (estado actual):** hoy se basa en la columna `users.cargo`, las abilities del token Sanctum (`cargo:*`) y las Policies. `spatie/laravel-permission` puede figurar en `composer.json` pero no está activo (verificar en Corte 0: `User` sin `HasRoles`, sin tablas de Spatie). **El docente exige Spatie**, por lo que el **Corte 1a lo activa de verdad** (ver sección 4, "RBAC con Spatie").

**`/api/me` actual (AuthController::me):** devuelve `id, name, email, cargo, cargo_institucional, must_change_password, docente_id, docente`. **NO devuelve permisos.** Necesita extensión para guardas de frontend.

**`active_cargo` (User::getActiveCargoAttribute):** lee de las habilidades del token (`cargo:*`) o fallback a `$this->cargo`. El rol activo viene del token Sanctum, no solo de la columna `users.cargo`.

---

## 2. Requerimientos del docente (INF513) y cómo se cubren

| Requerimiento | Descripción | Cómo se implementa en React | Estado |
|---|---|---|---|
| Backend Laravel API REST | Endpoints seguros, respuestas JSON puro | Backend se extiende con nuevos endpoints | ⚠️ Por extender |
| React SPA + Vite + Axios | Frontend desacoplado consumiendo API | Proyecto independiente `frontend/` con React + TS | ❌ Por hacer |
| Interceptores Axios centralizados | `Authorization: Bearer <token>` + manejo 401/403/422 | `frontend/src/services/api.ts` | ❌ Por hacer |
| React Router + Protected Routes | Guardias que verifiquen token en localStorage | `frontend/src/router/` con `ProtectedRoute` | ❌ Por hacer |
| PostgreSQL en db.tecnoweb.org.bo | Integridad referencial y restricciones relacionales | Ya configurado, verificar FKs | ✅ Listo (verificar) |
| Sanctum + Spatie | Autenticación Bearer Tokens + RBAC | Sanctum con Bearer tokens. **Spatie se activa** (el docente lo exige): roles = cargos, permisos por acción (`modulo.accion`), Policies basadas en permisos. El rol activo del token (`cargo:*`) determina los permisos efectivos | ⚠️ Por implementar (Corte 1a) |
| Mínimo 2 roles de negocio | Roles del dominio (no Administrador) | Presidente, Secretaría General, Secretaría de Hacienda (sembrados; pasan a ser roles de Spatie) | ✅ Verificado / migrar a Spatie |
| Menú dinámico desde BD | Tabla `menu_items` (con `permiso_requerido`) + endpoint que devuelve solo los ítems cuyo permiso tiene el rol activo | Tabla BD + `GET /api/menu` | ❌ Por hacer |
| Bitácora de auditoría en BD | Login OK, login fallido con IP, acceso a recursos críticos y recursos más accedidos | Tabla `audit_logs`, revivir `AuditoriaService`, pantalla de consulta de solo lectura (permiso `auditoria.ver`); recursos más accedidos vía `page_visits` | ❌ Por hacer |
| 3 temas dinámicos | Niños, Jóvenes, Adultos (identidad visual unificada en todo el sitio, incluidos login y portal público) | Variables CSS + `data-bs-theme` + contexto; controles en `AppLayout` y `PublicLayout` | ❌ Por hacer |
| Modo Día/Noche | Conmutación manual o automática por hora local | Toggle + `data-bs-theme="dark"` | ❌ Por hacer |
| Accesibilidad WCAG | Escalado tipográfico, alto contraste, foco visible | Controles en UI + clases CSS + teclado | ❌ Por hacer |
| Validación doble capa | Frontend (react-hook-form + zod) + Backend (Laravel); **todos los mensajes en español** | Formularios React con mapa de errores de zod en español + Requests con `lang/es` (`APP_LOCALE=es`) | ⚠️ Parcial |
| Contador de visitas en Footer | Contador persistente por página, en el footer de **cada vista** (incluidos login y portal público) | Tablas `page_visits` + `page_counters` (trigger PostgreSQL) + `POST /api/visitas` que devuelve el total | ❌ Por hacer |
| Dashboard estadístico | Gráficas interactivas con métricas negocio y acceso | Recharts + agregados de BD | ❌ Por hacer |
| Búsqueda global en Header | Barra en el header de la página principal (portal público y vista autenticada), con debounce y AbortController | `BuscadorGlobal` en `PublicLayout` y `AppLayout`; `GET /api/buscar` (autenticado) y `GET /api/publico/buscar` (solo contenido público) | ❌ Por hacer |
| Matriz de acceso y middleware | Restricción de rutas y acciones por perfil | Spatie + Policies + middleware `permiso:`; matriz documentada en `docs/MATRIZ_ACCESO.md` | ❌ Por hacer |
| Despliegue | El objetivo pide desarrollar **y desplegar** la plataforma | Corte 6: un solo servidor, subruta de tecnoweb (`frontend/dist` + Laravel en el mismo origen) | ❌ Por hacer |
| Arquitectura de 3 capas | Cliente SPA, API REST y BD separados | `frontend/` y `backend/` independientes + PostgreSQL en `db.tecnoweb.org.bo` | ❌ Por hacer |

**Nota:** el módulo de pagos electrónicos está fuera de alcance: este sistema no realiza cobros ni pagos en línea.

---

## 3. Arquitectura del nuevo frontend (React + TypeScript)

El frontend vivirá en **`frontend/`**, un proyecto Vite independiente (con su `package.json`, `vite.config.ts`, `tsconfig.json` y `.env`), fuera de `backend/`. En desarrollo corren dos servidores (`php artisan serve` en `backend/` y `npm run dev` en `frontend/`) y la comunicación usa **CORS**. En producción se compila (`npm run build`) y `dist/` se publica junto al backend en el mismo servidor (mismo origen; ver Corte 6 y Anexo B). Las rutas de esta sección son relativas a `frontend/`.

```
frontend/src/
├── main.tsx                 # Punto de entrada React
├── App.tsx                  # Componente raíz con Router y Providers
├── index.css                # Estilos globales, variables CSS para temas
├── services/
│   └── api.ts               # Instancia Axios con interceptor request (Bearer) y response (401/403/422)
├── lib/
│   └── zod-es.ts            # Mapa de errores de zod en español (usado por todos los esquemas)
├── context/
│   ├── AuthContext.tsx      # Estado de autenticación (token, user, cargo activo, permisos del rol activo, must_change_password, login, logout, switch-role, inactividad)
│   ├── AvisoProvider.tsx    # Provider para avisar(mensaje, tipo, persistente)
│   └── ConfirmProvider.tsx  # Provider para confirmar({...}) → Promise<boolean>
├── hooks/
│   ├── useAuth.ts           # Hook para autenticación
│   ├── useArchivo.ts        # Hook para abrir/descargar archivos (Axios blob)
│   ├── useAviso.ts          # Hook para avisos
│   ├── useConfirm.ts        # Hook para confirmaciones
│   ├── useFechas.ts         # Hook para formateo de fechas
│   ├── usePermisos.ts       # puede('modulo.accion') según los permisos del rol activo
│   └── useTema.ts           # Hook para manejo de temas (Niños/Jóvenes/Adultos, Día/Noche)
├── router/
│   ├── index.tsx            # Configuración de React Router con createBrowserRouter
│   └── ProtectedRoute.tsx   # Guardia de rutas protegidas + guardas por permiso (cada ruta declara su permiso)
├── components/
│   ├── layout/
│   │   ├── AppLayout.tsx    # Layout principal con Sidebar y Navbar
│   │   ├── Navbar.tsx       # Barra con búsqueda global, selector de tema y menú de usuario
│   │   ├── Sidebar.tsx      # Menú dinámico desde endpoint /api/menu
│   │   ├── Footer.tsx       # Pie de página con contador de visitas (compartido por ambos layouts)
│   │   ├── PublicLayout.tsx # Layout de Login y Portal público: header con búsqueda, controles de tema/accesibilidad y Footer
│   │   └── ControlesTema.tsx # Selector de tema (Niños/Jóvenes/Adultos), día/noche, tamaño de fuente y contraste
│   ├── common/
│   │   ├── ConfirmDialog.tsx
│   │   ├── EstadoVacio.tsx
│   │   ├── ModalCambioPassword.tsx
│   │   ├── BannerCambioClave.tsx   # Aviso no bloqueante si must_change_password === true
│   │   └── NotificacionesPushBanner.tsx
│   ├── busquedas/
│   │   └── BuscadorGlobal.tsx
│   └── tablas/
│       └── TablaTarjetas.tsx
├── pages/
│   ├── auth/
│   │   └── Login.tsx
│   ├── dashboard/
│   │   └── Home.tsx
│   ├── docente/
│   │   ├── MisAportes.tsx
│   │   └── CalendarioInstitucional.tsx
│   ├── finanzas/
│   │   ├── Egresos.tsx
│   │   └── PlanillaDaf.tsx
│   ├── padron/
│   │   └── PadronAfiliados.tsx
│   ├── documentos/
│   │   └── RepositorioDocumental.tsx
│   ├── comunicacion/
│   │   ├── AvisosPendientes.tsx
│   │   ├── BandejaBuzon.tsx
│   │   ├── MiBuzon.tsx
│   │   └── RedaccionAvisos.tsx
│   ├── seguridad/
│   │   ├── UsuariosRoles.tsx   # CambiarClave.tsx eliminado: cambio de clave solo desde modal del Navbar
│   │   └── Bitacora.tsx        # Consulta de audit_logs (solo lectura, permiso auditoria.ver)
│   └── publico/
│       └── PortalPrincipal.tsx
└── assets/
```

---

## 4. Extensiones al backend

El backend **no se conserva tal cual**. Se extiende con (rutas relativas a `backend/`):

### Nuevas tablas de BD
1. **`audit_logs`** — `id`, `user_id` (nullable), `accion`, `detalles` (text), `ip`, `user_agent`, `ruta`, `created_at`
   - Columnas diseñadas a partir de las llamadas reales a `registrar()`: acción como string, detalles como texto descriptivo, user opcional.
   - Se agrega `ip` y `ruta` para cumplir con el requerimiento de registrar IP y recurso accedido.
   - IP, user agent y ruta se obtienen con `request()` dentro del servicio, sin cambiar llamadas existentes.
2. **`page_visits`** — `id`, `ruta` (patrón, ej. `/padron/:id`), `accion` (`ver`/`crear`/`actualizar`/`eliminar`), `user_id` (nullable), `created_at`
   - Eventos de acceso y de acciones: `ver` = visita a una vista (cambio de ruta en el frontend); `crear`/`actualizar`/`eliminar` = registradas por middleware backend.
   - `ruta` guarda el patrón, no la URL real con IDs.
3. **`menu_items`** — `id`, `etiqueta`, `ruta`, `icono`, `orden`, `padre_id` (nullable), `permiso_requerido` (nombre de permiso de Spatie; `null` = visible para cualquier usuario autenticado), `activo`
   - `/api/menu` devuelve solo los ítems cuyo `permiso_requerido` pertenece a los permisos del **rol activo** del token (no a la unión de todos los roles del usuario).
4. **`page_counters`** — `ruta` (patrón, único), `total` (bigint). Contador persistente por página, mantenido por un **trigger de PostgreSQL** al insertar en `page_visits` con `accion = 'ver'` (`INSERT ... ON CONFLICT (ruta) DO UPDATE SET total = page_counters.total + 1`). El footer lee este total en lugar de contar filas; el diagrama del docente menciona "Triggers y Contadores" en la capa de datos.

### RBAC con Spatie (exigido por el docente)
- **Instalación:** publicar migraciones (`php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`), migrar (tablas `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`) y agregar `HasRoles` al modelo `User`.
- **Roles = cargos:** `presidente`, `secretario_general`, `secretario_hacienda` (mismos valores que la columna `users.cargo`) y los demás cargos/roles que existan hoy (verificar en Corte 0).
- **Permisos:** convención `modulo.accion` (p. ej. `egresos.autorizar`). Lista inicial en el Anexo A; la **matriz cargo × permiso** definitiva se deriva de las Policies actuales y se aprueba antes de sembrar.
- **Fuente de verdad:** Spatie. La columna `users.cargo` se conserva por compatibilidad y para las abilities del token, y se sincroniza: `UsuarioController::store` y `updateCargo` hacen `syncRoles`.
- **Rol activo:** el token sigue llevando `cargo:*` (`switch-role` emite uno nuevo). Los permisos efectivos son los del **rol activo**: `User::permisosActivos()` y `User::tienePermisoActivo($permiso)`. Las Policies usan ese método; **no** usar `$user->can()` ni el middleware `permission:` de Spatie si un usuario puede tener varios roles (verificar en Corte 0).
- **Guard:** roles y permisos deben crearse con el mismo `guard_name` con el que Spatie resuelve al `User` autenticado por `auth:sanctum`. Verificarlo en la documentación de `spatie/laravel-permission` y con un test.
- **Middleware de ruta:** middleware propio `permiso:modulo.accion` (alias en `bootstrap/app.php`) basado en `tienePermisoActivo()`, aplicado a los grupos de rutas de `routes/api.php`; las Policies cubren la autorización por recurso. La matriz aprobada se guarda en `docs/MATRIZ_ACCESO.md` como entregable.
- **Seeder** `RolePermissionSeeder` idempotente (crea roles y permisos, `givePermissionTo`, `forgetCachedPermissions()`), llamado desde `DatabaseSeeder`; asigna el rol a los usuarios existentes desde `users.cargo`.
- **Tests:** limpiar la caché de permisos de Spatie en `setUp` y sembrar roles y permisos.

### Nuevos endpoints API
| Endpoint | Método | Descripción | Middleware |
|---|---|---|---|
| `/api/menu` | GET | Devuelve menú dinámico filtrado por los permisos del rol activo | `auth:sanctum` |
| `/api/buscar` | GET | Búsqueda global unificada con scopes por rol (no Policies N+1) | `auth:sanctum` |
| `/api/visitas` | POST | Registra evento de visita y **devuelve el total de la página** (`{ ruta, total }`) para el footer | Público con throttle + whitelist de patrones |
| `/api/estadisticas` | GET | Agregados para dashboard (métricas negocio y acceso) | `auth:sanctum` + `permiso:estadisticas.ver` |
| `/api/publico/buscar` | GET | Búsqueda para la página pública: solo contenido público (documentos públicos y avisos aprobados) | Público con throttle |
| `/api/auditoria` | GET | Consulta paginada de `audit_logs` (filtros por fecha, usuario y acción) | `auth:sanctum` + `permiso:auditoria.ver` |

### Cambios en controladores existentes
- `AuthController::login` — registrar login exitoso y login fallido con IP. Guardar usuario intentado en `detalles`, nunca contraseña. (Ya registra fallido; agregar exitoso con IP si falta).
- `AuditoriaService::registrar()` — revivir implementación para escribir en `audit_logs`. Envolver en try/catch para no tumbar la operación de negocio si el INSERT falla. Obtener IP, user agent y ruta con `request()` dentro del servicio.
- `AuthController::me` — extender para devolver `cargo_activo`, `roles`, `permisos` del rol activo, las abilities del token y `must_change_password` (necesario para guardas y banner en frontend).
- Controlador de `/api/visitas` — usar `$request->user('sanctum')` para asociar `user_id` cuando hay token, aunque la ruta sea públicamente accesible.
- Endpoint `auth/change-password` se mantiene (cambio voluntario desde el perfil) y debe poner `must_change_password = false`.
- `UsuarioController::store` y `updateCargo` — `syncRoles` con el cargo (Spatie).
- `UsuarioController::store` — crear usuarios con `must_change_password = true` (la contraseña inicial es el CI). El flag solo alimenta un aviso en el frontend; ya no bloquea rutas.
- `DatabaseSeeder` — decidir si las cuentas sembradas (contraseña = CI) quedan con `must_change_password = true` (ver sección 11).
- Rutas protegidas — quitar el alias `password.changed` del grupo `['auth:sanctum', 'password.changed']` en `routes/api.php`.

### Recursos críticos para auditoría
Autorizar/ejecutar egresos, cierre de mes, cambio de cargo, descarga de documentos reservados, cambio de estado de docente, creación/edición de usuarios.

### Configuración
- **Idioma:** `APP_LOCALE=es` y `APP_FALLBACK_LOCALE=es`; publicar `lang/` (`php artisan lang:publish`) y traducir `validation`, `auth`, `passwords` y `pagination`; definir `attributes()` con nombres de campo legibles; respuestas JSON de error (403/404/429/500) en español.
- **IP real:** configurar `trustProxies` si hay proxy o balanceador delante (ver Corte 6).
- `config/cors.php` — crear: orígenes permitidos leídos de `FRONTEND_URL` (desarrollo: `http://localhost:5173`). En producción frontend y API comparten origen, así que CORS no interviene.
- **API pura:** al terminar el Corte 5 el backend no sirve vistas del SPA (sin Blade ni catch-all en `routes/web.php`).
- `config/sanctum.php` — la app usa solo tokens Bearer: dejar `SANCTUM_STATEFUL_DOMAINS` vacío y no activar el middleware stateful (`statefulApi()`) para evitar errores 419/CSRF. Verificar en el Corte 0.
- Expiración de inactividad (15 min) en servidor — **Opción A:** `Sanctum::authenticateAccessTokensUsing()` en `AppServiceProvider`. **Verificado en `vendor/laravel/sanctum/src/Guard.php`:** en `__invoke`, `isValidAccessToken()` (que ejecuta el callback) se llama antes que `updateLastUsedAt()`, por lo que `last_used_at` aún NO está actualizado al evaluar el callback. Si `last_used_at` es null, usar `created_at` como respaldo. El `expiration` de 24h convive con los 15 min de inactividad.

---

## 5. Cómo se sirve el SPA (desarrollo y producción)

- **Desarrollo:** `frontend/` corre con Vite (`npm run dev`, puerto 5173) y consume `VITE_API_URL=http://localhost:8000/api`; `backend/` corre con `php artisan serve` (puerto 8000). CORS habilitado para `FRONTEND_URL`.
- **Durante la migración:** el backend sigue sirviendo el Vue actual (`resources/views/app.blade.php` y el catch-all de `routes/web.php`) hasta el Corte 5; no se tocan antes.
- **Corte 5:** se eliminan del backend la vista Blade del SPA, el catch-all de `routes/web.php`, `resources/js/`, `vite.config.ts`, `tsconfig.json` y `package.json` (el backend ya no usa Node).
- **Producción (un solo servidor, subruta `/inf513/grupoXXcc/proyecto2`):** `frontend/dist` y Laravel conviven en el mismo origen. El build usa `VITE_BASE` y `VITE_API_URL` relativos a la subruta, el router usa `basename`, y un `.htaccess` envía `/api/*` a Laravel y hace fallback a `index.html` para las rutas del SPA. Ver Anexo B.

---

## 6. Plan de ejecución por cortes (con Corte 0 de verificación)

> **Convención de rutas y comandos:** las rutas de Laravel se leen relativas a `backend/` y las de React relativas a `frontend/`. `php`, `composer` y `php artisan` se ejecutan dentro de `backend/`; `npm` dentro de `frontend/`.

### Corte 0: Preparación y verificación (media sesión, sin escribir código de la migración)
**Ya verificado en el proyecto original** (no repetir salvo que la copia difiera; reconfirmar con los comandos indicados si hay dudas): roles sembrados (Presidente, Secretaría General, Secretaría de Hacienda), `/api/me` sin cargo activo ni abilities, rol activo en `cargo` + abilities del token, orden de Sanctum, `Fortify::ignoreRoutes()` en `AppServiceProvider`, Inertia en `composer.json` y `navigation.ts`, catch-all de `web.php` ya restringido.

**Pasos:**
1. **Estado del repositorio:** `git status` limpio, misma rama/commit base que quien coordina el plan; crear la rama `feature/migracion-react`.
2. **Línea base:** `php artisan test` y `npm run build` antes de tocar nada; anotar resultados (si algo ya falla, no es de la migración).
3. **Reestructurar el repositorio** (una sola vez, por una sola persona, en commits que **solo muevan archivos** sin cambiar contenido):
   - Crear `backend/` y mover con `git mv` todo el Laravel actual: `app/`, `bootstrap/`, `config/`, `database/`, `lang/`, `public/`, `resources/`, `routes/`, `storage/`, `tests/`, `artisan`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `vite.config.ts`, `tsconfig.json`, `phpunit.xml`, `.env.example`, etc.
   - Dejar en la raíz solo `AGENTS.md`, `PLAN_MIGRACION_VUE_REACT.md`, `docs/`, `README.md` y un `.gitignore` raíz. Crear `frontend/` vacío (se inicializa en el Corte 1c).
   - Desde `backend/`: `composer install`, `php artisan test` y `npm run build`; el Vue actual debe seguir funcionando y la línea base del paso 2 debe repetirse con el mismo resultado.
   - Commit aparte (`chore: mover Laravel a backend/`). La otra persona parte de ese commit.
4. **Actualizar `AGENTS.md` al stack React** (antes de escribir código). Usar la sección 8 como guía: conservar las reglas de backend, reemplazar las de frontend (Vue → React/TS), y añadir las reglas nuevas de la sección 8. Incluir la estructura `backend/` + `frontend/` y sus comandos. Mostrar el diff al responsable para aprobación antes de continuar.
5. **Verificar FKs y constraints** reales en las migraciones de PostgreSQL.
6. **Revisar `config/sanctum.php`:** `stateful` domains y si el middleware stateful está activo en el grupo `api` (riesgo de 419/CSRF con Bearer).
7. **Verificar Spatie y el modelo de autorización actual:**
   - `grep -n "HasRoles\|HasPermissions" app/Models/User.php` y `php artisan migrate:status | grep -i "permission\|role"`.
   - Inventario de comprobaciones por cargo: `grep -rn "cargo" app/Policies app/Http app/Models` (Policies, controladores, middleware, abilities).
   - Leer `AuthController::switch-role`: ¿un usuario puede tener **varios** cargos? ¿cómo se emite el token? Esto decide si hace falta la lógica de "rol activo" de la sección 4.
   - Listar los cargos/valores distintos que existen hoy en `users.cargo`.
8. **Confirmar con los greps** (solo si hay dudas): `grep -n "accessTokenAuthenticationCallback\|updateLastUsedAt" vendor/laravel/sanctum/src/Guard.php`, `grep -rn "Fortify" app/ config/ bootstrap/`, `grep -rni inertia app/ bootstrap/ config/ resources/ vite.config.ts`.
9. **Idioma:** revisar `APP_LOCALE`, `APP_FALLBACK_LOCALE` y si existe `lang/es/` (validación, auth, passwords); anotar qué falta traducir.
10. **Contenido "público":** ver en el modelo y las migraciones qué significa público hoy en `documentos` (toggle reservado/público) y `avisos` (estados de aprobación); alimenta el buscador público del Corte 4a.
11. **Base de datos de tests:** revisar `phpunit.xml`/`.env.testing`: si los tests usan SQLite, los triggers de PostgreSQL no se ejecutan (afecta al Corte 3).
12. **Despliegue:** confirmar con el docente o la materia: la URL exacta y el `grupoXXcc` real (se conoce la base `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` por las clases), versión de PHP y Composer del servidor, `mod_rewrite`/`.htaccess`, si `backend/` puede quedar fuera del directorio público, método de subida (FTP/SSH/Git) y credenciales de `db.tecnoweb.org.bo`; y si habrá proxy delante.
13. **Reportar** hallazgos. Si algo contradice este plan, **detenerse y ajustar el plan antes del Corte 1a**.

### Corte 1a: RBAC con Spatie (exigido por el docente)
1. Publicar y ejecutar las migraciones de Spatie; agregar `HasRoles` a `User`; verificar el `guard_name` correcto con `auth:sanctum`.
2. **Matriz cargo × permiso:** a partir del inventario del Corte 0 y del Anexo A, construir la matriz (qué permisos tiene cada cargo, replicando lo que hoy permiten las Policies y las comprobaciones por cargo). **Presentarla para aprobación antes de sembrar** y guardarla aprobada en `docs/MATRIZ_ACCESO.md` (entregable para la defensa).
3. Crear `RolePermissionSeeder` (idempotente): roles = cargos, permisos de la matriz, `givePermissionTo`; llamarlo desde `DatabaseSeeder`; asignar el rol a los usuarios existentes a partir de `users.cargo`.
4. En `User`: `permisosActivos()` y `tienePermisoActivo($permiso)`, calculados desde el rol activo (`active_cargo`).
5. Sincronizar roles: `UsuarioController::store` y `updateCargo` hacen `syncRoles`; `switch-role` valida que el usuario tenga ese rol y emite el token con `cargo:*`.
6. Adaptar las Policies (y las comprobaciones directas por cargo en controladores) para que consulten `tienePermisoActivo()`. El comportamiento debe quedar **igual** que antes.
7. Crear el middleware `permiso:modulo.accion` (alias en `bootstrap/app.php`, basado en `tienePermisoActivo()`) y aplicarlo a los grupos de rutas de `routes/api.php` según la matriz aprobada.
8. **Tests:** cada cargo tiene exactamente los permisos de la matriz; 403 desde las Policies y desde el middleware `permiso:` cuando falta el permiso; con varios roles solo cuentan los del rol activo (si aplica); roles y permisos usan el guard correcto.
9. **Regresión:** `php artisan test` completo en verde antes de pasar al 1b.

### Corte 1b: Backend — CORS, Sanctum, inactividad, /api/me, menú dinámico, auditoría
1. Crear `config/cors.php` con los orígenes permitidos leídos de `FRONTEND_URL` (desarrollo: `http://localhost:5173`) y agregar `FRONTEND_URL` a `.env.example`.
2. Aplicar lo decidido en Corte 0 sobre `config/sanctum.php`: solo Bearer, `SANCTUM_STATEFUL_DOMAINS` vacío y sin middleware stateful.
3. **Expiración de inactividad de 15 min en servidor (Opción A):** `Sanctum::authenticateAccessTokensUsing()` en `AppServiceProvider`. Callback recibe `($accessToken, bool $isValid)`; devolver `false` si `$isValid` es falso o si el último uso (`last_used_at`, o `created_at` si es null) supera 15 minutos. El `expiration` global de 24 h convive con esta regla.
4. Crear tabla `audit_logs` con migración.
5. Revivir `AuditoriaService::registrar()` con try/catch, escribir en `audit_logs`, obtener IP/user_agent/ruta con `request()`.
6. Extender `AuthController::login` para registrar login exitoso y login fallido con IP. Guardar usuario intentado en `detalles`, nunca contraseña.
7. Extender `AuthController::me` para devolver `cargo_activo`, `roles`, `permisos` del rol activo, las abilities del token y `must_change_password` (necesario para guardas y banner en frontend).
8. Crear tabla `menu_items` (con `permiso_requerido`) y su seeder para los tres cargos, usando los nombres de permiso de la matriz aprobada en el Corte 1a.
9. Crear endpoint `GET /api/menu` que devuelva el menú filtrado por los permisos del rol activo.
10. **Quitar el alias `password.changed`** del grupo de rutas protegidas en `routes/api.php`. El cambio de contraseña es opcional; nada se bloquea.
11. **`must_change_password` como bandera informativa:** `UsuarioController::store` pasa a crear con `true`; `auth/change-password` lo pone en `false`; aplicar a las cuentas sembradas lo que se decida en la sección 11.
12. **Test de `/api/menu`:** cada cargo ve solo los ítems cuyo permiso tiene.
13. **Test de auditoría:** un login fallido deja registro con IP en `audit_logs`.
14. **Test de `/api/me`:** devuelve cargo activo, roles, permisos del rol activo, abilities y `must_change_password`.
15. **Test de API pura:** un endpoint inexistente bajo `/api/` devuelve 404 JSON, no HTML.
16. **Test de inactividad:** token sin uso por 16 minutos (viaje en el tiempo con `travel`/`setTestNow`) recibe 401.
17. **Test de no bloqueo:** un usuario con `must_change_password = true` puede usar rutas protegidas.
18. **Idioma español (backend):** `APP_LOCALE=es`, `lang/es` completo (validation, auth, passwords, pagination), `attributes()` legibles y respuestas JSON de error en español.
19. **Test de idioma:** un login o formulario con datos inválidos devuelve el mensaje de validación en español.

### Corte 1c: Frontend — Proyecto Vite, TypeScript, Auth, Router, Layout, Providers
1. Crear el proyecto en `frontend/`: `npm create vite@latest frontend -- --template react-ts` (sin `laravel-vite-plugin` ni Blade) y borrar el contenido de ejemplo.
2. `frontend/vite.config.ts`: plugin `@vitejs/plugin-react` y `base: process.env.VITE_BASE ?? '/'` (en producción será la subruta del servidor).
3. Crear `frontend/.env.example` y `.env` con `VITE_API_URL=http://localhost:8000/api` y `VITE_BASE=/`. En `package.json`, script `types:check` = `tsc --noEmit` (la plantilla ya trae el `tsconfig` para React).
4. Instalar dependencias: `react`, `react-dom`, `react-router-dom`, `axios`, `@types/react`, `@types/react-dom`, `@vitejs/plugin-react`, `lucide-react`, `react-hook-form`, `zod`, `@hookform/resolvers`, `recharts`, `date-fns`.
5. Decisión de estilos: solo CSS de Bootstrap 5.3.8 + componentes propios (no `react-bootstrap`).
6. Crear `frontend/src/services/api.ts` (con `baseURL = import.meta.env.VITE_API_URL`) con interceptores request (Bearer) y response. El 401 **no** se trata como sesión expirada si la petición es a `auth/login`, `/api/visitas` o `/api/publico/*` (rutas públicas). Para 401 en rutas protegidas: logout con mensaje "sesión expirada por inactividad" y redirigir a `/login`. 403 → aviso genérico. 422 → errores de validación.
7. Crear `context/AuthContext.tsx` con login, logout, usuario, token, cargo activo, permisos del rol activo, `must_change_password`, inactividad 15 min. En `switch-role` el backend emite un token nuevo: `AuthContext` debe **reemplazar el token y recargar menú, permisos y datos del usuario**. Exponer `hooks/usePermisos.ts` con `puede('modulo.accion')`.
8. Crear `context/AvisoProvider.tsx` y `context/ConfirmProvider.tsx` (montados en `App.tsx`, necesarios por el interceptor).
9. Crear `hooks/useAviso.ts` y `hooks/useConfirm.ts` (Providers ya creados en este corte).
10. Definir puente entre interceptor de Axios y React: exportar `router` desde `router/index.tsx` e invocar `router.navigate('/login')` desde el interceptor al recibir 401 en ruta protegida. Montar `AuthProvider`, `AvisoProvider` y `ConfirmProvider` envolviendo `<RouterProvider router={router} />` en `App.tsx`.
11. Crear `router/index.tsx` y `ProtectedRoute.tsx` con guardia por token y por permiso: cada ruta declara el permiso requerido (el mismo nombre que `menu_items.permiso_requerido`). El router se crea con `createBrowserRouter(rutas, { basename: import.meta.env.BASE_URL })` para funcionar bajo la subruta del servidor. El backend sigue siendo la autoridad; el frontend solo oculta y redirige.
12. Implementar `AppLayout.tsx`, `Navbar.tsx`, `Sidebar.tsx` (consumiendo `/api/menu`), `Footer.tsx` y `PublicLayout.tsx` (header con espacio para el buscador y los controles de tema/accesibilidad, más `Footer`), que usarán `Login` y `PortalPrincipal`. El contador del footer se conecta en el Corte 3, los controles de tema en el Corte 3 y el buscador en el Corte 4a.
13. Navbar incluye menú de usuario que abre `ModalCambioPassword` (cambio voluntario de contraseña).
14. Crear `BannerCambioClave.tsx` dentro de `AppLayout`: visible si `must_change_password === true`, descartable por sesión (`sessionStorage`), con botón que abre `ModalCambioPassword`; desaparece al cambiar la clave.
15. Página `Login.tsx` (dentro de `PublicLayout`) y redirección según cargo activo.
16. `npm run build` para verificar compilación (debe hacerse tras crear al menos `main.tsx` y `App.tsx` mínimos).

### Corte 2: Un módulo completo de punta a punta (ej. Padrón de Afiliados)
1. Página `PadronAfiliados.tsx` con tabla, búsqueda, formulario CRUD.
2. Validación con `react-hook-form` + `zod`: crear `src/lib/zod-es.ts` (mapa de errores de zod en español) y usarlo en **todos** los esquemas; errores 422 de Laravel mostrados en modal.
3. Componente `EstadoVacio.tsx`, `ConfirmDialog.tsx`, `TablaTarjetas.tsx`.
4. Hook `useArchivo.ts` (descarga con Axios blob) — se ejercitará plenamente en Documentos (Corte 4b).
5. **Test para endpoints de Padron (store, update, delete).**

### Corte 3: Temas, accesibilidad y visitas
1. Definir elección y persistencia del tema: selector manual, persistido en `localStorage` (no columna en `users`, por simplicidad). Modo automático por hora local del cliente.
2. Sistema de 3 temas (Niños, Jóvenes, Adultos) + Día/Noche con `data-bs-theme` de Bootstrap 5.3 (según la documentación oficial: `data-bs-theme="dark"` en `<html>` fuerza modo oscuro).
3. Controles de accesibilidad: escalado tipográfico, alto contraste, foco visible, navegación por teclado. Viven en `ControlesTema` y se muestran en `AppLayout` **y** `PublicLayout` (todo el sitio, incluidos login y portal público).
4. Adaptar `HandleAppearance`: decidir si se elimina o se adapta, evitando dos fuentes de verdad para modo noche (actualmente usa cookie `appearance`).
5. Migraciones `page_visits` (eventos) y `page_counters` (contador por página) con **trigger de PostgreSQL** que incrementa `page_counters` al insertar un evento `ver`; endpoint `POST /api/visitas` (público con throttle y whitelist de **patrones de ruta**, no URLs reales; usar `$request->user('sanctum')` para asociar `user_id` cuando hay token; devuelve `{ ruta, total }`).
6. Middleware backend en POST/PUT/DELETE para registrar visitas de acciones crear/actualizar/eliminar.
7. `Footer` (compartido por `AppLayout` y `PublicLayout`): llama a `POST /api/visitas` en cada cambio de ruta (con guarda `ref` contra el doble disparo de StrictMode) y muestra el total de la página. Verificar que aparece en login, portal público y vistas internas.
8. Verificar contraste WCAG 4.5:1 en las 6 combinaciones (3 temas × día/noche).
9. **Tests:** `/api/visitas` (registra el evento y devuelve el total) y del trigger (`page_counters` incrementa solo con `ver`). El test del trigger requiere PostgreSQL de pruebas; si `phpunit.xml` usa SQLite, configurar una conexión PostgreSQL de testing (ver Corte 0).

### Corte 4a: Búsqueda global y dashboard (requisitos puntuales del docente)
1. Búsqueda global con debounce y `AbortController`: `BuscadorGlobal` en el header de `AppLayout` (`GET /api/buscar`, scopes de consulta según rol, no Policies N+1) y de `PublicLayout` (`GET /api/publico/buscar`, solo contenido público, con throttle).
2. Dashboard estadístico con Recharts con 4 gráficas concretas:
   - Aportes por mes (barras)
   - Egresos por estado (pastel)
   - Visitas por vista (barras horizontales, desde `page_counters`)
   - Logins por día (línea, desde `audit_logs`)
3. **Tests:** `/api/buscar` (filtra por rol) y `/api/publico/buscar` (nunca devuelve contenido reservado ni no aprobado).
4. **Test para `/api/estadisticas`.**

### Corte 4b: Resto de módulos
1. Finanzas (Egresos, Planilla DAF), Documentos (incluye descarga de archivos con `useArchivo` + Axios blob), Avisos, Buzón, Seguridad (Usuarios), Portal Público (dentro de `PublicLayout`).
2. Pantalla `Bitacora.tsx` (solo lectura, permiso `auditoria.ver`): tabla paginada de `audit_logs` con filtros por fecha, usuario y acción, y resumen de intentos fallidos por IP; endpoint `GET /api/auditoria`; **test** del endpoint (403 sin permiso).
3. Notificaciones push (service worker, clave VAPID).
4. Calendario institucional.

### Corte 5: Limpieza y verificación final
1. En `backend/`: eliminar `resources/js/` (Vue), `resources/views/app.blade.php` y demás vistas del SPA, el catch-all de `routes/web.php`, `vite.config.ts`, `tsconfig.json`, `package.json`, `package-lock.json` y `node_modules/` (el backend ya no usa Node). Eliminar también `HandleAppearance` y su registro si ya no se usa (ver sección 11).
2. **Antes de quitar paquetes, buscar referencias** (desde `backend/`): `grep -rni inertia app/ bootstrap/ config/ resources/` y `grep -rn "Fortify" app/ config/ bootstrap/`.
3. Comprobar que `frontend/package.json` no contiene Vue, Pinia, vue-router ni Inertia.
4. Quitar de `composer.json` (solo si no hay referencias): `composer remove laravel/fortify inertiajs/inertia-laravel`. Antes, borrar `Fortify::ignoreRoutes()` de `AppServiceProvider`, `config/fortify.php`, `config/inertia.php`, y cualquier trait o middleware de Fortify/Inertia (p. ej. `HandleInertiaRequests`). Después: `composer dump-autoload`.
5. **Spatie se conserva** (exigido por el docente): no quitar `spatie/laravel-permission`.
6. Correr `php artisan test` (en `backend/`), `npm run build` y `npm run types:check` (en `frontend/`); todo debe pasar.
7. Revisar `AGENTS.md` (actualizado en Corte 0) y corregir lo que haya cambiado durante la migración.
8. Probar el flujo completo en el navegador con los tres cargos.

### Corte 6: Despliegue (un solo servidor, subruta de tecnoweb)
**Datos de partida** (vienen de las clases, no están verificados en este plan; se confirman en el Corte 0, paso 12): URL `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` y base de datos en `db.tecnoweb.org.bo`.
1. Si el servidor no cumple algo necesario (versión de PHP que exige Laravel, `mod_rewrite`, `.htaccess`), avisar antes de seguir y replantear.
2. **Build del frontend con la subruta:** `VITE_BASE=/inf513/grupoXXcc/proyecto2/` y `VITE_API_URL=/inf513/grupoXXcc/proyecto2/api`; luego `npm ci && npm run build` en `frontend/` (genera `frontend/dist/`).
3. `backend/.env` de producción: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2`, `APP_LOCALE=es`, credenciales de BD y `SANCTUM_STATEFUL_DOMAINS` vacío.
4. **Armar el paquete de despliegue** (propuesta en el Anexo B): contenido de `frontend/dist/` + `index.php` de Laravel ajustado + `.htaccess` en la carpeta pública de la subruta; el resto de `backend/` (app, vendor, etc.) fuera de esa carpeta si es posible.
5. **IP real en la bitácora:** si hay proxy o balanceador delante, configurar `trustProxies` y comprobar con un login fallido que `audit_logs.ip` guarda la IP del cliente, no la del proxy.
6. Respaldo de la BD; `composer install --no-dev --optimize-autoloader` (en el servidor o subiendo `vendor/`) y `php artisan migrate --force`.
7. Sembrar en producción solo lo necesario (roles, permisos, `menu_items`). No dejar cuentas de prueba con contraseña = CI sin avisar del cambio de clave.
8. `php artisan config:cache`, `route:cache`, `view:cache`; permisos de `storage/` y `bootstrap/cache/`; `php artisan storage:link` si `ArchivoService` usa disco público (ajustar el enlace a la nueva ubicación).
9. Prueba de humo en producción con los tres cargos: login (OK y fallido), menú según cargo, un CRUD, descarga de archivo, búsqueda (pública y autenticada), dashboard, contador en el footer, temas y accesibilidad, bitácora; **refrescar (F5) una ruta interna del SPA sin recibir 404** y comprobar que `/api/...` devuelve JSON.
10. Anotar URL, cuentas para la defensa y procedimiento de rollback.

---

## 7. Decisiones técnicas tomadas

| Decisión | Opción seleccionada | Justificación |
|---|---|---|
| Lenguaje frontend | TypeScript (`.tsx`, `.ts`) | El proyecto ya usa `.ts`; la plantilla de Vite trae `tsconfig` para React |
| Estado de auth | React Context (`AuthContext`) | Suficiente para auth; evita dependencia extra |
| Avisos/Confirmaciones | Providers (`AvisoProvider`, `ConfirmProvider`) | `useAviso` y `useConfirm` necesitan montarse en `App.tsx` |
| Validación formularios | `react-hook-form` + `zod` | Estándar en React; `zodResolver` verificado con la documentación oficial |
| Gráficas | Recharts | Más ligero y reactivo que Chart.js; `ResponsiveContainer` verificado |
| Estilos | Bootstrap 5.3.8 CSS + variables CSS | Ya instalado; `data-bs-theme` para modo noche (verificado con la documentación oficial) |
| JS de Bootstrap | No usar `bootstrap.js` (choca con React) | Solo CSS, componentes propios |
| Descargas de archivos | Axios con `responseType: 'blob'` | `<a href>` no envía Bearer token |
| Estructura del repositorio | Carpetas `backend/` (Laravel) y `frontend/` (React + Vite) independientes | Refleja las 3 capas del docente; cada capa con su `.env`, dependencias y comandos |
| Build tool | Vite + `@vitejs/plugin-react` | Estándar para React, rápido |
| Validación de tipos | `tsc --noEmit` en script `types:check` | `tsconfig.json` de la plantilla; Vite solo transpila |
| `vite.config.ts` | Nuevo en `frontend/` (plugin React, `base` por variable de entorno) | El de `backend/` (Vue) se elimina en el Corte 5 |
| Entrada Blade | Desaparece del backend en el Corte 5 | API pura; el SPA se sirve como archivos estáticos (`frontend/dist`) |
| Catch-all route | **YA RESTRINGIDO** a `^(?!api(/|$)).*$` | No requiere modificación |
| Persistencia del tema | `localStorage` (selector manual) | Simplicidad; sin columna extra en `users` |
| `page_visits` ruta | Patrón (ej. `/padron/:id`), no URL con IDs | Whitelist finita, no se guardan IDs |
| `useArchivo` prueba | En módulo Documentos (Corte 4b), no Padron | Padron no descarga archivos |
| Expiración de inactividad | Opción A: `authenticateAccessTokensUsing()` en `AppServiceProvider` | En `Guard::__invoke`, `isValidAccessToken()` se llama antes que `updateLastUsedAt()`; `last_used_at` aún no está actualizado al evaluar. `expiration` de 24 h convive con los 15 min de inactividad. |
| StrictMode doble conteo | Guarda con `ref` en el efecto (no desactivar) | Solo ocurre en desarrollo |
| Cambio de contraseña | Opcional, desde menú de usuario en Navbar | Ninguna ruta lo obliga; `password.changed` quitado de rutas protegidas. `must_change_password` es solo una bandera informativa: `store` lo crea en `true` y el frontend muestra un banner descartable (la contraseña inicial es el CI). |
| `menu_items` y permisos | Columna `permiso_requerido` (permiso de Spatie) | El menú se filtra por los permisos del rol activo; ítems sin permiso = visibles para todo usuario autenticado |
| Spatie | **Se activa** (exigido por el docente) | Roles = cargos, permisos `modulo.accion`, Policies sobre permisos del rol activo; `users.cargo` se conserva y se sincroniza |
| `AGENTS.md` | Se actualiza en el Corte 0, se revisa en el Corte 5 | Los agentes deben seguir reglas de React desde el primer corte |
| Idioma | Todo mensaje visible en español | Laravel `lang/es` + `APP_LOCALE=es`; mapa de errores de zod en español |
| Layout público | `PublicLayout` compartido por Login y Portal | Footer, controles de tema/accesibilidad y buscador deben estar en cada vista del sitio |
| Contador de visitas | `page_visits` (eventos) + `page_counters` por trigger de PostgreSQL | El footer lee un total; el diagrama del docente menciona triggers y contadores |
| Búsqueda pública | `GET /api/publico/buscar`, solo contenido público | El buscador va en el header de la página principal, que puede ser el portal público |
| Middleware de rutas | `permiso:modulo.accion` + Policies | "Restricción de rutas y acciones" del docente; matriz en `docs/MATRIZ_ACCESO.md` |
| Bitácora consultable | Pantalla de solo lectura con permiso `auditoria.ver` | Hace demostrable el registro de accesos |
| Pagos electrónicos | Fuera de alcance | El sistema no realiza cobros ni pagos en línea |
| Despliegue | Corte 6: un solo servidor institucional, subruta `/inf513/grupoXXcc/proyecto2`, `frontend/dist` + Laravel en el mismo origen | Dato del servidor tomado de las clases; confirmar en el Corte 0 |
| Desarrollo vs. producción | Desarrollo: dos servidores + CORS (`FRONTEND_URL`); producción: mismo origen, sin CORS | Mantiene el desacople y evita CORS en producción |
| Subruta | `VITE_BASE`, `basename` del router y `VITE_API_URL` relativos a la subruta | Sin esto fallan assets, rutas y llamadas a la API bajo `/inf513/grupoXXcc/proyecto2` |
| Página CambiarClave | Eliminada (solo queda `UsuariosRoles.tsx` en seguridad) | El cambio voluntario se hace desde el modal del Navbar; se evita duplicar formulario |
| React Router | `createBrowserRouter` + middleware/loader | Patrón verificado con la documentación oficial (`/remix-run/react-router`) |
| `app/Actions/` | No se crea | No existe en el proyecto; lógica de negocio va en `app/Services/` |
| Inertia/Fortify en composer | `composer remove` en Corte 5 | `inertiajs/inertia-laravel` y `laravel/fortify` están en composer.json pero no se usan; Fortify ya tiene `ignoreRoutes()` en AppServiceProvider |

---

## 8. Cumplimiento de reglas del AGENTS.md (adaptado a React)

| Regla actual (Vue) | Equivalente en React |
|---|---|
| Controladores delgados en Laravel | Se conserva igual |
| Validación en `app/Http/Requests/` | Se conserva igual |
| Lógica de negocio en `app/Actions/` o `app/Services/` | Solo `app/Services/` existe; `app/Actions/` no existe, no se crea |
| Permisos en `app/Policies/` | Se conserva, pero las Policies consultan permisos de Spatie del rol activo (`tienePermisoActivo()`) |
| Pinia para estado global | `AuthContext` (React Context) |
| vue-router para navegación | React Router con `createBrowserRouter` + `ProtectedRoute` |
| `api` de `stores/auth.ts` | `src/services/api.ts` con interceptores |
| `useConfirm.ts` / `useAviso.ts` | `src/hooks/useConfirm.ts` / `src/hooks/useAviso.ts` + Providers |
| Prohibido `window.alert()` / `window.confirm()` | Se mantiene, usar Providers y hooks |
| Modales `.modal-dialog-custom` con error dentro del form | Se mantiene en `.tsx` |
| Tablas con clase `.tabla-tarjetas` | Componente `TablaTarjetas.tsx` reutilizable (clase existe en `resources/css/app.css`) |
| `npm run build` tras tocar frontend | Se mantiene; además `tsc --noEmit` (script `types:check`) |

**Reglas nuevas que debe incluir el `AGENTS.md` actualizado:**

| Regla nueva | Detalle |
|---|---|
| Stack frontend | React + TypeScript (`.tsx`/`.ts`) en `frontend/src/`; Vite con `@vitejs/plugin-react`; solo CSS de Bootstrap 5.3 (sin `bootstrap.js`, sin `react-bootstrap`) |
| Estructura | `backend/` y `frontend/` independientes: nada de frontend dentro de `backend/` ni a la inversa; `.env` separados; `php`/`composer` en `backend/` y `npm` en `frontend/` |
| Formularios | `react-hook-form` + `zod`; mensajes en español; errores 422 de Laravel dentro del modal/form |
| Peticiones HTTP | Solo mediante `src/services/api.ts` (interceptores Bearer y 401/403/422); descargas con `responseType: 'blob'` |
| Autorización | Spatie: roles = cargos y permisos `modulo.accion`; Policies sobre los permisos del **rol activo** del token (`cargo:*`); el menú viene de `GET /api/menu`; el frontend usa `puede('modulo.accion')` pero el backend es la autoridad |
| Auditoría | Acciones críticas pasan por `AuditoriaService::registrar()`; nunca se registran contraseñas |
| Avisos y confirmaciones | `useAviso` / `useConfirm` (Providers); prohibidos `window.alert()` y `window.confirm()` |
| Tests | Todo endpoint nuevo lleva al menos un test; correr `php artisan test` antes de cerrar un corte |
| Capas | No existe `app/Actions/`; la lógica reutilizable va en `app/Services/` |
| Pagos | Fuera de alcance: el sistema no realiza cobros ni pagos en línea; no implementar nada de pagos |
| Idioma | Todo texto visible para el usuario va en español: Laravel (`lang/es`, `APP_LOCALE=es`, respuestas JSON de error) y frontend (mapa de errores de zod en español) |
| Rutas API protegidas | Middleware `permiso:modulo.accion` por grupo de rutas, además de Policies por recurso |
| Flujo de trabajo | Rama `feature/migracion-react`; no borrar Vue hasta el Corte 5; seguir el orden de cortes del plan |

---

## 9. Criterios de aceptación medibles

- [x] **Corte 0 completado:** rama creada, línea base de tests y build anotada, repositorio reestructurado en `backend/` y `frontend/` (línea base repetida con el mismo resultado), `AGENTS.md` actualizado a React y aprobado, FKs verificadas, Sanctum (stateful/CSRF) revisado, Spatie y autorización actual inventariados (incluido cómo funciona `switch-role`).
- [x] **Spatie activo (RBAC):** `User` usa `HasRoles`; tablas de Spatie migradas; roles = cargos y permisos sembrados con `RolePermissionSeeder`; usuarios existentes migrados desde `users.cargo`; Policies consultan permisos del rol activo; matriz cargo × permiso aprobada; tests por cargo en verde y regresión completa sin fallos.
- [x] **Backend extendido:** tablas `audit_logs`, `page_visits`, `page_counters` (con trigger) y `menu_items` (con `permiso_requerido`) creadas; endpoints `/api/menu`, `/api/buscar`, `/api/publico/buscar`, `/api/visitas`, `/api/estadisticas` y `/api/auditoria` funcionan con al menos un test cada uno.
- [x] **Backend sin pagos:** ningún endpoint de pagos electrónicos implementado (fuera de alcance: el sistema no procesa pagos en línea).
- [x] **Expiración de inactividad servidor:** token sin uso por más de 15 min recibe 401 (verificado con test de viaje en el tiempo, 16 minutos).
- [x] **`/api/me` con permisos:** devuelve cargo activo, roles, permisos del rol activo, abilities del token y `must_change_password` (verificado con test).
- [ ] **API pura:** al terminar el Corte 5 el backend no sirve vistas del SPA (sin Blade ni catch-all); un endpoint inexistente bajo `/api/` devuelve 404 JSON (verificado con test).
- [x] **Auditoría:** un login fallido deja registro en `audit_logs` con IP, usuario intentado, fecha/hora (verificado con test).
- [ ] **Cambio de contraseña opcional:** el usuario puede cambiar su contraseña desde el menú de usuario; ninguna ruta lo obliga. `password.changed` (`EnsurePasswordChanged`) no está en el grupo de rutas protegidas. `must_change_password` es solo bandera informativa: `UsuarioController::store` crea usuarios con `true`, `change-password` lo pone en `false`, y el frontend muestra `BannerCambioClave` descartable (verificado con test de no bloqueo y con prueba manual).
- [x] **401 no trata login como sesión expirada:** el interceptor excluye `auth/login`, `/api/visitas` y `/api/publico/*` de la lógica de "sesión expirada".
- [x] **Frontend React:** en `frontend/`, `npm run build` y `npm run types:check` compilan sin errores.
- [x] **Autenticación:** login guarda token en `localStorage`, interceptor Axios inyecta `Bearer`, 401 en rutas protegidas limpia token y muestra mensaje "sesión expirada por inactividad", redirige a `/login`.
- [x] **Guardas de ruta:** `ProtectedRoute` bloquea acceso sin token y sin el permiso requerido por la ruta (el backend responde 403 igualmente).
- [ ] **Menú dinámico:** 3 roles de negocio ven menús distintos (verificado probando con Presidente, Secretaría General y Secretaría de Hacienda).
- [x] **Temas:** 3 temas (Niños, Jóvenes, Adultos) + Día/Noche funcionan, también en login y portal público; contraste mínimo 4.5:1 en las 6 combinaciones.
- [x] **Accesibilidad:** controles de escalado tipográfico y alto contraste funcionales; foco visible en modales; navegación por teclado.
- [x] **Contador de visitas:** persistente en BD (`page_visits` + `page_counters` con trigger), visible en el footer de **todas** las vistas (login, portal público y vistas internas); `/api/visitas` con throttle y whitelist de patrones y devuelve el total.
- [x] **Dashboard:** 4 gráficas interactivas con Recharts (aportes por mes, egresos por estado, visitas por vista, logins por día).
- [x] **Búsqueda global:** barra en el header del portal público y de la vista autenticada, con debounce y `AbortController`; la autenticada filtra por scopes según rol y la pública solo devuelve contenido público.
- [ ] **Validación:** mensajes íntegramente en español en cliente (mapa de zod) y servidor (`lang/es`, `APP_LOCALE=es`); errores 422 de Laravel mostrados en modal dentro del form.
- [x] **Descargas:** archivos se descargan con Bearer token (Axios blob) — probado en módulo Documentos.
- [x] **Tests:** al menos un test por endpoint nuevo en el Corte donde se crea.
- [ ] **Limpieza:** `backend/` sin archivos Vue, sin `package.json`/Node y sin Blade del SPA; `frontend/package.json` sin Vue/Pinia/vue-router/Inertia; `laravel/fortify` e `inertiajs/inertia-laravel` removidos de `backend/composer.json` (si no se usan).
- [ ] **AGENTS.md actualizado:** actualizado en el Corte 0 (stack React y reglas nuevas de la sección 8) y revisado en el Corte 5.
- [ ] **Flujo real:** probado en navegador de principio a fin.
- [x] **Matriz y middleware de rutas:** `docs/MATRIZ_ACCESO.md` aprobada; las rutas de `routes/api.php` usan `permiso:modulo.accion`; sin permiso, 403.
- [x] **Bitácora consultable:** pantalla `Bitacora.tsx` de solo lectura con permiso `auditoria.ver` (verificado con test del endpoint).
- [ ] **Despliegue:** plataforma desplegada en `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` (con el grupo real), con prueba de humo de los tres cargos, refresco (F5) en rutas internas sin 404 y la IP real registrada en `audit_logs`.

---

## 10. Riesgos y consideraciones

- **AGENTS.md:** las reglas del frontend están escritas para Vue 3; se actualizan en el Corte 0 para que los agentes no sigan reglas de Vue mientras escriben React.
- **No usar Inertia:** confirmado que el proyecto no usa Inertia en rutas ni controladores, aunque está como dependencia instalada. Se usará Axios + React Router desacoplado.
- **Trabajar en rama:** usar `feature/migracion-react` y no borrar Vue hasta tener paridad funcional.
- **Sanctum stateful/CSRF:** revisar `config/sanctum.php` para evitar errores 419 en POSTs con Bearer.
- **Expiración de inactividad en servidor:** no es un riesgo abierto (orden verificado en `Guard::__invoke`). Mantener el test de 16 minutos como prueba definitiva. Desajuste conocido: el servidor solo cuenta peticiones a la API; si el cliente reinicia su timer con clics y teclas, el usuario podría recibir 401 tras leer una página 15 minutos. Mitigación: mensaje claro de "sesión expirada por inactividad"; el POST de `/api/visitas` en cada cambio de ruta (con Bearer) también renueva el último uso.
- **`/api/me` y guardas:** el frontend decide por permisos del rol activo; el backend sigue siendo la autoridad (Policies). El menú es solo UX.
- **Inertia y Fortify en composer:** están en `composer.json` aunque no se usan en rutas ni controladores. Fortify ya tiene `ignoreRoutes()` y no choca con `/login`. Quitarlos en el Corte 5 siguiendo los pasos de limpieza (borrar primero `ignoreRoutes()` y configs, luego `composer remove`, luego `composer dump-autoload` y tests).
- **Contraseña inicial = CI:** al ser opcional el cambio, las cuentas conservan una clave fácil de adivinar. Mitigación acordada: `store` crea con `must_change_password = true` y el frontend muestra un banner persistente hasta que la persona cambie la clave; `throttle:login` limita intentos.
- **Refactor de autorización (Corte 1a):** adaptar 9 Policies y comprobaciones por cargo puede introducir regresiones. Mitigación: matriz aprobada antes de codificar, comportamiento idéntico, tests por cargo y suite completa en verde.
- **Spatie con Sanctum:** verificar `guard_name`; limpiar la caché de permisos (`forgetCachedPermissions()`) tras sembrar y en los tests; no usar `$user->can()` si hay varios roles por usuario.
- **Dos fuentes de verdad (`cargo` y roles de Spatie):** se evita sincronizando en `store`, `updateCargo` y el seeder; Spatie manda.
- **Reestructuración del repositorio:** mover Laravel a `backend/` cambia rutas en comandos, IDE, `phpunit.xml`, scripts y despliegue. Mitigación: un solo commit que solo mueva archivos, línea base repetida y una sola persona que lo haga.
- **Despliegue en subruta:** sin `base` de Vite, `basename` del router y `VITE_API_URL` relativos, fallan los assets, las rutas y las llamadas a la API. Además el servidor de la materia puede tener limitaciones (versión de PHP, `mod_rewrite`, imposibilidad de dejar `backend/` fuera del directorio público): confirmarlo antes del Corte 6.
- **CORS solo en desarrollo:** en producción frontend y API comparten origen; no probar el despliegue con la configuración de desarrollo.
- **Tests y triggers:** si `phpunit.xml` usa SQLite, los triggers de PostgreSQL no se ejecutan; usar PostgreSQL de pruebas para el test del contador.
- **Búsqueda pública:** exponer solo contenido público (documentos públicos, avisos aprobados) y con throttle; probar que nunca filtra contenido reservado.
- **Datos de prueba en producción:** las cuentas sembradas tienen contraseña = CI; no dejarlas sin aviso de cambio de clave en el despliegue.
- **`/api/buscar` con scopes, no Policies:** evitar N+1 en búsqueda global.
- **`HandleAppearance`:** decidir si eliminar o adaptar, evita dos fuentes de verdad para modo noche (actualmente usa cookie `appearance`).
- **React.StrictMode en dev:** `useEffect` ligado a `location.pathname` se ejecuta dos veces, puede duplicar conteo de visitas. Usar guarda con `ref` o aceptar en desarrollo.
- **Corte 4a adelantado:** búsqueda y dashboard son requisitos puntuales del docente, se hacen antes del resto de módulos.
- **Bootstrap:** versión 5.3.8 instalada, `data-bs-theme` disponible; decisión tomada: solo CSS, componentes propios.
- **Auditoría columnas:** diseñadas a partir de llamadas reales a `registrar()` (acción, detalles, user opcional) más `ip` y `ruta` agregadas.
- **`app/Actions/` no existe:** no se crea; toda la lógica reutilizable va en `app/Services/`.

---

## 11. Decisiones abiertas (resolver antes del corte indicado)

| Decisión | Quién | Antes de | Notas |
|---|---|---|---|
| ~~¿El docente exige Spatie?~~ | — | — | **Resuelta: sí lo exige.** Se activa en el Corte 1a |
| ¿Cuentas sembradas con `must_change_password = true`? | Responsable del proyecto | Corte 1b, paso 11 | Tienen contraseña = CI; si son cuentas reales conviene `true` para que vean el banner; si son solo de prueba se puede dejar en `false` |
| Matriz cargo × permiso (Anexo A) | Responsable del proyecto | Corte 1a, paso 2 | Derivada de las Policies actuales; se aprueba antes de sembrar |
| ¿Qué es "contenido público" para el buscador público? | Quien ejecute el Corte 4a, con el responsable | Corte 4a | Hay `documentos` con toggle reservado/público y `avisos` con aprobación; confirmar los criterios exactos |
| Datos del servidor de la materia: `grupoXXcc` real, versión de PHP/Composer, `mod_rewrite`, ubicación de `backend/` fuera del directorio público, método de subida | Responsable del proyecto (consultar al docente) | Corte 0, paso 12 | Se conoce la URL base `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` por las clases; el resto no está verificado. También decide `trustProxies` |
| Mover Laravel a `backend/` | Una sola persona (acordar con el compañero) | Corte 0, paso 3 | Un único commit de solo movimientos; la otra persona parte de ese commit |
| `HandleAppearance`: ¿eliminar o adaptar? | Quien ejecute el Corte 3 | Corte 3, paso 4 | Evitar dos fuentes de verdad para el modo noche (hoy usa la cookie `appearance`) |

---

## 12. Protocolo de ejecución (para el equipo y para los agentes)

1. **Orden estricto:** Corte 0 → 1a → 1b → 1c → 2 → 3 → 4a → 4b → 5 → 6. No saltar cortes ni adelantar trabajo de uno posterior.
2. **Una sola persona (o agente) por corte** en la misma rama, para evitar conflictos. Si dos personas trabajan en paralelo, repartir por cortes distintos y sincronizar con `git pull` antes de empezar cada uno. El movimiento de carpetas del Corte 0 lo hace una sola persona, en un commit que solo mueve archivos.
3. **Al terminar cada corte:** correr `php artisan test`, `npm run build` y `tsc --noEmit`; marcar los criterios de la sección 9 cumplidos; hacer commit con mensaje claro (`corte 1a: ...`); reportar y esperar confirmación antes del siguiente.
4. **Si el código real contradice el plan:** detenerse, reportar la diferencia con evidencia (archivo y línea) y proponer el ajuste al plan. No improvisar ni asumir.
5. **No hacer:** implementar pagos; borrar código Vue antes del Corte 5; usar `window.alert()` / `window.confirm()`; usar `bootstrap.js` o `react-bootstrap`; crear `app/Actions/`; mostrar o registrar contraseñas.
6. **Cambios al plan:** se editan en este mismo archivo (y se anotan en la sección 13) para que ambas copias del proyecto no diverjan.
7. **Definición de "corte terminado":** pasos hechos, tests nuevos pasando, build y typecheck sin errores, criterios marcados y commit realizado.

---

## 13. Historial de correcciones (informativo; la fuente de verdad son las secciones 1 a 12)

1. **`routes/web.php` catch-all:** El plan original afirmaba que el catch-all capturaba `/api/lo-que-sea`. **FALSO.** El archivo actual YA está restringido a `^(?!api(/|$)).*$`. No requiere modificación.
2. **Middleware de rutas API:** El plan decía `auth:sanctum`. **CORRECCIÓN:** es `['auth:sanctum', 'password.changed']`, donde `password.changed` es el alias de `EnsurePasswordChanged` en `bootstrap/app.php`.
3. **Firma de `AuditoriaService::registrar()`:** El plan decía `registrar(string $accion, string $detalles, ?User $user = null)`. **CORRECCIÓN:** es `registrar(string $accion, mixed $detalles = null, ?User $user = null): void {}`. `$detalles` es `mixed` con default `null`.
4. **`/api/me` no devuelve permisos:** El plan asumía que ya los devolvía. **CORRECCIÓN:** solo devuelve `id, name, email, cargo, cargo_institucional, must_change_password, docente_id, docente`. Necesita extensión.
5. **`app/Actions/` no existe:** El plan mencionaba lógica en `app/Actions/` o `app/Services/`. **CORRECCIÓN:** solo existe `app/Services/`. No se crea `app/Actions/`.
6. **Inertia instalado:** El plan decía "No usa Inertia" sin matices. **CORRECCIÓN:** está como dependencia instalada (composer.json y package.json) pero no se usa en rutas ni controladores.
7. **Corte 1a item 10:** Decía "Quitar `EnsurePasswordChanged`". **CORRECCIÓN:** se debe quitar el alias `password.changed` del grupo de rutas.
8. **Corte 1a item 11:** Decía "Restringir catch-all". **CORRECCIÓN:** ya está restringido, solo verificar.
9. **Documentación oficial:** Todas las decisiones de librerías (Sanctum, React Router, Bootstrap `data-bs-theme`, react-hook-form/zod, Recharts, Axios) fueron verificadas contra la documentación oficial.
10. **Orden de Sanctum verificado:** en `Guard::__invoke`, `isValidAccessToken()` (con el callback) se llama antes que `updateLastUsedAt()`; `last_used_at` aún no está actualizado al evaluar el callback.
11. **Fortify ya tiene `ignoreRoutes()`:** `AppServiceProvider` línea 22 llama `Fortify::ignoreRoutes()`, por lo que no registra rutas que choquen con `/login` de React. Seguir instalado en composer; considerar `composer remove` en Corte 5.
12. **Inertia en composer:** `inertiajs/inertia-laravel` está en `composer.json` y `resources/js/types/navigation.ts` importa `InertiaLinkProps`. Considerar `composer remove` en Corte 5.
13. **`must_change_password` como bandera informativa:** no bloquea rutas (`password.changed` quitado). `UsuarioController::store` lo ponía en `false`; se cambia a `true` y el frontend muestra un banner descartable.
14. *(Sustituido por el punto 34: el nuevo frontend ya no usa Blade)* **`@viteReactRefresh` antes de `@vite`:** en `app.blade.php`, `@viteReactRefresh` debe ir antes de `@vite(['resources/js/src/main.tsx'])`.
15. **Puente interceptor → `router.navigate`:** con `createBrowserRouter`, exportar `router` e invocar `router.navigate('/login')` desde el interceptor es más simple que callbacks. Providers montados envolviendo `<RouterProvider />` en `App.tsx`.
16. *(Sustituido por el punto 24)* **"Cargo activo" en lugar de "permisos":** la autorización se basa en `cargo` + abilities del token (`cargo:*`), no en permisos Spatie. `menu_items` pasó a usar `permiso_requerido` al activarse Spatie (ver 24).
17. **Tildes corregidas:** `/api/estadísticas` → `/api/estadisticas` (3 apariciones en criterios y tabla de endpoints).

---

18. **`UsuarioController::store`** pasa de crear con `must_change_password = false` a `true` (la contraseña inicial es el CI); se agrega `BannerCambioClave` y un test de no bloqueo.
19. **`menu_items.cargos_permitidos` (jsonb)** reemplazó a `cargo_requerido`; después sustituido por `permiso_requerido` (ver 24).
20. **`AGENTS.md`** se actualiza en el Corte 0 (antes se dejaba para el Corte 5).
21. **Corte 0 reducido** a lo realmente pendiente; se agregan rama, línea base de tests/build y verificación de Spatie.
22. **Corte 5** detalla la limpieza segura de Fortify e Inertia (`ignoreRoutes()`, configs, `composer remove`, `dump-autoload`, tests).
23. **Corte 1a** (backend) renumerado (se eliminó el paso "10b") y se agregó el test de no bloqueo. *(Numeración posterior: ese corte pasó a ser el 1b.)*
24. **Spatie confirmado como requisito del docente:** se activa de verdad en el nuevo **Corte 1a** (roles = cargos, permisos `modulo.accion`, Policies sobre el rol activo, `/api/me` con permisos, `menu_items.permiso_requerido`). El backend resto pasó a **1b** y el frontend a **1c**. Ya no se evalúa quitar `spatie/laravel-permission`.
25. **Pagos electrónicos:** se mantienen fuera de alcance; el motivo es que este sistema no realiza cobros ni pagos en línea.
26. **Despliegue:** nuevo **Corte 6** (el objetivo del docente incluye desplegar), con `trustProxies` para la IP real de la bitácora.
27. **Idioma:** pasos de Laravel (`lang/es`, `APP_LOCALE`) y de zod (mapa de errores en español).
28. **Layout público:** `PublicLayout` con footer, controles de tema/accesibilidad y buscador para Login y Portal.
29. **Contador:** tabla `page_counters` mantenida por un trigger de PostgreSQL; el footer lee el total (el diagrama del docente menciona triggers y contadores).
30. **Middleware `permiso:`** en rutas y matriz de acceso como entregable (`docs/MATRIZ_ACCESO.md`).
31. **Bitácora consultable:** pantalla de solo lectura con permiso `auditoria.ver`.
32. **Búsqueda pública:** `GET /api/publico/buscar` limitado a contenido público.
33. **Estructura `backend/` + `frontend/`:** el Laravel actual se mueve a `backend/` y el nuevo React nace en `frontend/` como proyecto Vite independiente (reemplaza la decisión de `resources/js/src/` dentro de Laravel).
34. **Sección 5 reemplazada:** ya no hay entrada Blade para el nuevo frontend; la vista Blade y el catch-all se eliminan del backend en el Corte 5 (API pura).
35. **CORS:** real en desarrollo (`FRONTEND_URL`); en producción, mismo origen.
36. **Despliegue en subruta de tecnoweb:** `VITE_BASE`, `basename` del router, `VITE_API_URL` relativo y `.htaccess` (Anexo B). Los datos del servidor vienen de las clases y se confirman en el Corte 0.
37. **Corte 0** incorpora el paso de reestructuración del repositorio.
38. **Verificación Corte 0:** el plan reside en `.agents/PLAN_MIGRACION_VUE_REACT.md`; `DocumentoPolicy::toggleReservado` habilita a los 3 cargos directivos (no solo Presidente); en `avisos` el estado publicado es `'publicado'` (no `'aprobado'`); `bootstrap/app.php` ya incluye `trustProxies(at: '*')` y no activa `statefulApi()`.
39. **Corte 1c Frontend completado:** SPA React + Vite + TypeScript inicializado en `frontend/`; cliente `src/services/api.ts` con manejo de 401/403/422 y exclusión de rutas públicas; mapa de errores Zod en español (`src/lib/zod-es.ts`); `AuthContext` con rol activo, abilities, permisos, cambio de rol con nuevo token y temporizador de inactividad de 15 minutos; `AvisoProvider` y `ConfirmProvider` sin `window.alert`/`window.confirm`; layouts `AppLayout` y `PublicLayout` con `Sidebar` dinámico desde `/api/menu`, `Navbar` con menú de usuario y `ModalCambioPassword`, `BannerCambioClave` descartable, `Footer`, `ControlesTema`; router con `createBrowserRouter`, `ProtectedRoute` y vistas base para todas las rutas del menú institucional; `npm run types:check` (`tsc -b --noEmit`) y `npm run build` en verde con 0 errores; suite backend (`php artisan test`) en verde (223/223).
40. **Corte 2 Padrón de Afiliados completado:** `PadronAfiliados.tsx` implementado con paginación, filtros de estado (`Todos`, `Activos`, `Inactivos`), búsqueda rápida con `BuscadorDocente.tsx` (autocompletado, debounce y sugerencias), `ModalDocente.tsx` con `react-hook-form` + `zod` y caja de error 422 dentro del formulario, `ModalCambiarEstadoDocente.tsx` para transiciones de estado de afiliación con motivo y `ModalHistorialEstadosDocente.tsx` para auditoría de cambios; factory `DocenteFactory` y suite de pruebas `DocenteCrudTest.php` (6 tests: listado por roles, búsqueda rápida, creación con cuenta asociada, restricción de creación por Presidencia, edición y cambio de estado con historial); suite backend en verde con 229 tests y PHPStan en verde.
41. **Corte 3 Temas, Accesibilidad y Visitas completado:** tablas `page_visits` y `page_counters` creadas con trigger en BD (compatible con PostgreSQL y SQLite) que incrementa `page_counters.total` automáticamente al insertar eventos con `accion = 'ver'`; endpoint `POST /api/visitas` público con throttle y whitelist de 15 patrones de ruta normativos devolviendo `{ ruta, total }`; middleware `RegistrarAccionVisita` en el pipeline API registrando mutaciones exitosas (crear, actualizar, eliminar); suite de tests `VisitasCounterTest` (5 tests en verde); sistema de 3 temas (Niños, Jóvenes, Adultos) + Día/Noche (`data-bs-theme="dark"`) con modo automático por hora local (18:00 a 06:00 noche), controles de escalado tipográfico (`sm`, `md`, `lg`) y alto contraste en `ControlesTema.tsx` y `useTema.ts`; `Footer.tsx` conectado a `/api/visitas` con rastreo dinámico de ruta y guarda `ref` contra doble disparo en StrictMode; suite backend en verde con 234 tests (1108 aserciones) y PHPStan en verde.

---

## Anexo A. Permisos propuestos (punto de partida; validar contra las Policies actuales)

Convención `modulo.accion`. La columna "Cargos" **no** se rellena aquí: se deriva de lo que hoy permiten las Policies y se aprueba en el Corte 1a, paso 2.

| Permiso | Acción cubierta | Origen probable |
|---|---|---|
| `usuarios.ver` / `usuarios.crear` / `usuarios.cambiar-cargo` / `usuarios.activar` | Gestión de usuarios | `UsuarioController`, `UserPolicy` |
| `docentes.ver` / `docentes.crear` / `docentes.editar` / `docentes.cambiar-estado` / `docentes.ver-historial` | Padrón de afiliados | `DocenteController`, `DocentePolicy` |
| `aportes.ver` / `aportes.registrar` | Aportes de docentes y federación | `PlanillaAportesController`, `AportePolicy` |
| `finanzas.cerrar-mes` / `finanzas.ver-transparencia` / `finanzas.ver-saldo` | Cierre de mes, transparencia y saldo | `PlanillaAportesController`, `EgresoController` |
| `egresos.ver` / `egresos.crear` / `egresos.autorizar` / `egresos.rechazar` / `egresos.ejecutar` | Ciclo de egresos | `EgresoController`, `EgresoPolicy` |
| `documentos.ver` / `documentos.crear` / `documentos.ver-reservados` / `documentos.cambiar-reservado` | Repositorio documental | `DocumentoController`, `DocumentoPolicy` |
| `avisos.ver` / `avisos.crear` / `avisos.editar` / `avisos.aprobar` / `avisos.devolver` | Avisos y calendario | `AvisoController`, `AvisoPolicy` |
| `buzon.enviar` / `buzon.atender` / `buzon.ver-todos` | Buzón | `MensajeBuzonController`, `MensajeBuzonPolicy` |
| `estadisticas.ver` | Dashboard estadístico | Nuevo (`/api/estadisticas`) |
| `auditoria.ver` | Consulta de la bitácora | Nuevo (`/api/auditoria`, `Bitacora.tsx`) |

Las notificaciones y el push no requieren permiso específico (cualquier usuario autenticado sobre lo propio). El menú, el buscador global y el dashboard deben respetar estos mismos permisos.

---

## Anexo B. Despliegue en tecnoweb (propuesta; verificar en el servidor)

Esta es una **propuesta** basada en la URL `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2` y en un servidor Apache. No se ha probado en ese servidor: el Corte 0 (paso 12) confirma lo que se necesita (PHP, `mod_rewrite`, ubicación de `backend/`) y el Corte 6 la valida con la prueba de humo.

**Estructura en el servidor (propuesta)**

```
<carpeta pública de la subruta>        → https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2/
├── index.html + assets/               # contenido de frontend/dist/
├── index.php                          # entrada de Laravel (ajustada)
└── .htaccess                          # reglas de reescritura

<carpeta privada, fuera del directorio público si el servidor lo permite>
└── backend/                           # app, bootstrap, config, database, routes, storage, vendor, .env ...
```

El `index.php` de Laravel va en la **raíz de la subruta** (no en una subcarpeta `api/`): así Laravel toma la subruta como base y las rutas de `routes/api.php` (prefijo `api`) coinciden con `/api/...`. Se verifica con una petición a `/api/...` en el Corte 6.

**`index.php`** (adaptar al `public/index.php` de tu versión de Laravel; solo cambian las rutas a `vendor/`, `bootstrap/` y `storage/`):

```php
<?php
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ajustar "../backend" a la ubicación real de backend/ respecto de esta carpeta
if (file_exists($maintenance = __DIR__.'/../backend/storage/framework/maintenance.php')) {
    require $maintenance;
}
require __DIR__.'/../backend/vendor/autoload.php';

(require_once __DIR__.'/../backend/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

**`.htaccess`** (reemplazar `grupoXXcc` por el real):

```apache
RewriteEngine On
RewriteBase /inf513/grupoXXcc/proyecto2/

# Pasar el encabezado Authorization (Bearer) a PHP
RewriteCond %{HTTP:Authorization} .
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

# 1) La API va a Laravel
RewriteRule ^api(/|$) index.php [L]

# 2) Archivos y carpetas reales (assets del frontend) se sirven tal cual
RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

# 3) Cualquier otra ruta es del SPA: devolver index.html
RewriteRule ^ index.html [L]
```

Requiere `mod_rewrite` y que `AllowOverride` permita `.htaccess`. Si el servidor no pasa el encabezado `Authorization`, el login funcionará pero las rutas protegidas darán 401: es la primera comprobación de la prueba de humo.

**Comprobaciones del despliegue**
1. `https://www.tecnoweb.org.bo/inf513/grupoXXcc/proyecto2/` carga el login con sus assets (sin 404 de CSS/JS).
2. F5 sobre una ruta interna del SPA no da 404.
3. Una petición a `/api/...` devuelve JSON (no HTML).
4. Login correcto y `/api/me` devuelve el usuario (el encabezado `Authorization` llega a Laravel).
5. `audit_logs.ip` guarda la IP del cliente.

---

**Siguiente paso:** comenzar por el **Corte 0** (preparación y verificación), siguiendo el protocolo de la sección 12.
