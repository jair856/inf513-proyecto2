# Auditoría Técnica del Sistema Web AUPFICH

> Documento generado en modo auditoría técnica de solo lectura sobre la rama `design/base-y-movil` (último commit inspeccionado: `8729084`, 2026-11-24). Todas las afirmaciones se sustentan en evidencia verificada en archivos fuente, configuración, migraciones, pruebas e historial de Git; ningún comando de prueba, migración ni seeder fue ejecutado contra bases de datos.

---

## SECCIÓN 1. VERSIONES

### 1.1 Dependencias de backend, frontend y herramientas de desarrollo

Fuentes principales: `composer.json`, `composer.lock`, `package.json`, `package-lock.json` y `.github/workflows/*.yml`.

| Componente | Versión declarada | Versión instalada | Archivo fuente |
| --- | --- | --- | --- |
| PHP (`php`) | `^8.3` | NO VERIFICABLE (plataforma de ejecución; CI prueba `'8.3'`, `'8.4'`, `'8.5'`) | `composer.json:12`, `.github/workflows/tests.yml:25`, `.github/workflows/lint.yml:31` |
| `laravel/framework` | `^13.7` | `v13.15.0` | `composer.json:17`, `composer.lock` |
| `laravel/sanctum` | `^4.0` | `v4.3.2` | `composer.json:18`, `composer.lock` |
| `laravel/fortify` *(inactivo)* | `^1.37.2` | `v1.37.2` | `composer.json:16`, `composer.lock`, `app/Providers/AppServiceProvider.php:21` |
| `spatie/laravel-permission` *(sin uso)* | `^8.0` | `8.0.0` | `composer.json:21`, `composer.lock` |
| `inertiajs/inertia-laravel` *(sin uso)* | `^3.1` | `v3.1.0` | `composer.json:14`, `composer.lock` |
| `barryvdh/laravel-dompdf` *(sin uso)* | `^3.1` | `v3.1.2` | `composer.json:13`, `composer.lock` |
| `laravel/wayfinder` *(sin uso)* | `^0.1.14` | `v0.1.20` | `composer.json:20`, `composer.lock` |
| `laravel/chisel` | `^0.1.0` | `v0.1.1` | `composer.json:15`, `composer.lock` |
| `laravel/tinker` | `^3.0` | `v3.0.2` | `composer.json:19`, `composer.lock` |
| `nesbot/carbon` *(transitivo de Laravel; fechas)* | NO declarada directo | `3.11.4` | `composer.lock`, `app/Providers/AppServiceProvider.php:49` |
| `pestphp/pest` *(dev)* | `^4.7` | `v4.7.2` | `composer.json:32`, `composer.lock` |
| `pestphp/pest-plugin-laravel` *(dev)* | `^4.1` | `v4.1.0` | `composer.json:33`, `composer.lock` |
| `phpunit/phpunit` *(transitivo vía Pest)* | NO declarada directo | `12.5.28` | `composer.lock`, `phpunit.xml` |
| `larastan/larastan` *(dev)* | `^3.9` | `v3.10.0` | `composer.json:25`, `composer.lock`, `phpstan.neon` |
| `laravel/pint` *(dev)* | `^1.27` | `v1.29.1` | `composer.json:28`, `composer.lock`, `pint.json` |
| `laravel/sail` *(dev)* | `^1.53` | `v1.62.0` | `composer.json:29`, `composer.lock` |
| `mockery/mockery` *(dev)* | `^1.6` | `1.6.12` | `composer.json:30`, `composer.lock` |
| `nunomaduro/collision` *(dev)* | `^8.9.3` | `v8.9.4` | `composer.json:31`, `composer.lock` |
| `fakerphp/faker` *(dev)* | `^1.24` | `v1.24.1` | `composer.json:24`, `composer.lock` |
| `vue` | `^3.5.35` | `3.5.35` | `package.json:53`, `package-lock.json` |
| `vue-router` | `^5.1.0` | `5.1.0` | `package.json:55`, `package-lock.json` |
| `pinia` | `^3.0.4` | `3.0.4` | `package.json:48`, `package-lock.json` |
| `axios` | `^1.17.0` | `1.17.0` | `package.json:43`, `package-lock.json` |
| `bootstrap` | `^5.3.8` | `5.3.8` | `package.json:44`, `package-lock.json` |
| `bootstrap-icons` | `^1.13.1` | `1.13.1` | `package.json:45`, `package-lock.json` |
| `@inertiajs/vue3` *(solo en tipos `.d.ts`)* | `^3.3.1` | `3.3.1` | `package.json:39`, `package-lock.json`, `resources/js/types/navigation.ts:1` |
| `@inertiajs/vite` *(sin uso)* | `^3.0.0` | `3.3.1` | `package.json:38`, `package-lock.json` |
| `tailwindcss` *(inactivo)* | `^4.1.1` | `4.3.0` | `package.json:51`, `package-lock.json`, `AGENTS.md:7` |
| `@tailwindcss/vite` *(inactivo en `vite.config.ts`)* | `^4.3.0` | `4.3.0` | `package.json:19`, `package-lock.json`, `vite.config.ts:5-18` |
| `@laravel/passkeys` *(sin uso)* | `^0.2.0` | `0.2.0` | `package.json:40`, `package-lock.json` |
| `@lucide/vue` *(solo tipo `LucideIcon`)* | `^1.17.0` | `1.17.0` | `package.json:41`, `package-lock.json`, `resources/js/types/navigation.ts:2` |
| `@vueuse/core`, `reka-ui`, `vue-sonner`, `clsx`, `tailwind-merge`, `tw-animate-css` *(sin uso)* | ver `package.json` | `12.8.2`, `2.9.10`, `2.0.9`, `2.1.1`, `3.6.0`, `1.4.0` | `package.json:42-56`, `package-lock.json` |
| `vite` *(dev)* | `^8.0.16` | `8.0.16` | `package.json:34`, `package-lock.json` |
| `laravel-vite-plugin` *(dev)* | `^3.1.0` | `3.1.0` | `package.json:29`, `package-lock.json` |
| `@vitejs/plugin-vue` *(dev)* | `^6.0.7` | `6.0.7` | `package.json:21`, `package-lock.json` |
| `typescript` *(dev)* | `^5.2.2` | `5.9.3` | `package.json:32`, `package-lock.json` |
| `vue-tsc` *(dev)* | `^2.2.4` | `2.2.12` | `package.json:35`, `package-lock.json` |
| Paquetes de Excel/CSV (e.g. `maatwebsite/excel`, `phpspreadsheet`) | NO existen | NO existen | `composer.json`, `app/Console/Commands/ImportarDocentes.php:54` (usa `str_getcsv` nativo) |
| Paquetes de códigos QR | NO existen | NO existen | `composer.json`, `package.json` |

### 1.2 PostgreSQL en el proyecto

PostgreSQL no es una dependencia de Composer/NPM sino el motor de base de datos configurado para el proyecto en:
- `.env.example:23-28`: `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE=aupfich`, `DB_USERNAME=asociacion`.
- `config/database.php:87-100`: conexión `'pgsql'` con puerto por defecto `'5432'` y `search_path => 'public'` (nota: la línea 20 mantiene `'default' => env('DB_CONNECTION', 'sqlite')`).
- `AGENTS.md:7,69-71`: declara el stack con **PostgreSQL**.
- Código específico para `pgsql`: operador `ILIKE` condicional (`DB::connection()->getDriverName() === 'pgsql'`) en `app/Http/Controllers/Api/DocenteController.php:31,72` y `app/Http/Controllers/Api/DocumentoController.php:28`; sentencias `DB::statement` específicas de `pgsql` (`ALTER TABLE ... DROP/ADD CONSTRAINT ...`, `ALTER COLUMN ... SET DEFAULT ...`) en `database/migrations/2026_11_11_211904_update_avisos_tipo_constraint.php:13,24`, `database/migrations/2026_11_23_000000_add_ejecucion_to_egresos_table.php:20,43` y `database/migrations/2026_11_24_000000_password_inicial_opcional.php:10,19`; e índices únicos parciales (`WHERE ...`) en `database/migrations/2026_11_13_120000_create_users_one_active_directive_cargo_index.php:10` y `database/migrations/2026_11_22_000000_add_codigo_acceso_to_users_table.php:16`.

---

## SECCIÓN 2. MÓDULOS IMPLEMENTADOS

La aplicación opera como SPA Vue 3 (`resources/views/app.blade.php:20-23`, `routes/web.php:14-16`) que consume endpoints REST bajo `/api/*` (`routes/api.php`) autenticados mediante `laravel/sanctum` con tokens Bearer (`resources/js/stores/auth.ts:13-18`).

### 2.1 Fichas por módulo funcional

#### 1. Acceso, Autenticación y Notificaciones del Portal
- **Nombre en menú / interfaz:** Pantalla pública y acceso (`Acceso al Sistema` en `resources/js/Pages/Auth/Login.vue:132`), botón superior de cambio de rol (`Modo Docente` / cargo institucional en `AppLayout.vue:258-267`), campana `Notificaciones` (`AppLayout.vue:191-255`) y botón `Cerrar Sesión` (`AppLayout.vue:151-160`).
- **Rutas principales (`routes/api.php`):**
  - `POST /api/auth/login` (pública, middleware `throttle:login`) (`routes/api.php:23`)
  - `GET /api/auth/me`, `POST /api/auth/logout`, `POST /api/auth/switch-role`, `POST /api/auth/change-password` (`routes/api.php:28-31`)
  - `GET /api/notificaciones`, `POST /api/notificaciones/{notificacion}/leer`, `POST /api/notificaciones/leer-todas` (`routes/api.php:34-36`)
- **Controladores y modelos:** `AuthController`, `NotificacionController` (`app/Http/Controllers/Api/AuthController.php`, `NotificacionController.php`), `NotificacionService` (`app/Services/NotificacionService.php`); modelos `User`, `Docente`, `NotificacionPortal` (`app/Models/User.php`, `Docente.php`, `NotificacionPortal.php`).
- **Tablas:** `users`, `docentes`, `personal_access_tokens`, `notificaciones_portal`.
- **Páginas / componentes Vue:** `resources/js/Pages/Auth/Login.vue` (ruta `/login`), `resources/js/components/AppLayout.vue` (shell autenticado en `/`).
- **Roles y control de acceso:** Todas las rutas protegidas pasan por `['auth:sanctum', 'password.changed']` (`routes/api.php:26`). `switchRole` valida manualmente si el usuario tiene `docente_id` o retorna a `$user->cargo` y emite nuevo token con habilidad `"cargo:{$targetCargo}"` (`AuthController.php:252-267`). `NotificacionController::consultaVisibles` filtra por `user_id` o `cargo_destino = $user->active_cargo` (`NotificacionController.php:64-73`) y `marcarLeida` aplica `NotificacionPortalPolicy::marcarLeida` (`app/Policies/NotificacionPortalPolicy.php:11-20`). El router SPA aplica guards `meta.guest`, `meta.auth` y `meta.roles` (`resources/js/router/index.js:126-156`).

#### 2. Gestión de Cuentas y Cargos (Seguridad y Sistema)
- **Nombre en menú / interfaz:** Menú `Seguridad y Sistema` → `Usuarios y Cargos` (`AppLayout.vue:35-39`); título de página `Gestión de Cuentas y Cargos` (`resources/js/Pages/Seguridad/UsuariosRoles.vue:6`).
- **Rutas principales (`routes/api.php:39-44`):**
  - `GET /api/usuarios`
  - `POST /api/usuarios`
  - `PUT /api/usuarios/{user}/cargo`
  - `POST /api/usuarios/{user}/toggle-activo`
- **Controladores y modelos:** `UsuarioController`, `RegistroUsuarioRequest`; modelos `User`, `Docente`.
- **Tablas:** `users`, `docentes`, `personal_access_tokens` (revocación de tokens al cambiar cargo o desactivar).
- **Páginas Vue:** `resources/js/Pages/Seguridad/UsuariosRoles.vue` (ruta SPA `/usuarios`).
- **Roles y control de acceso:** Exclusivo del **Presidente** (`UserPolicy`: `index`, `create`, `updateCargo`, `toggleActivo` verifican `$user->isPresidente()`, `app/Policies/UserPolicy.php:10-36`; autorizado tanto en `UsuarioController` mediante `$this->authorize(...)` como en `RegistroUsuarioRequest::authorize()` y en `router/index.js:41`). Impide degradar o desactivar al último Presidente activo (422) y mantiene un solo titular activo por cargo directivo mediante validación de aplicación + índice único parcial en BD (`UsuarioController.php:47-52,119-181,201-227`).

#### 3. Padrón de Docentes Afiliados
- **Nombre en menú / interfaz:** `Padrón de Docentes` (Presidente, `AppLayout.vue:62`), `Padrón de Afiliados` (Secretaría General, `AppLayout.vue:75`), `Consulta de Padrón` (Secretaría de Hacienda, `AppLayout.vue:120`); título de página `Padrón de Docentes Afiliados` (`resources/js/Pages/Padron/PadronAfiliados.vue:5`).
- **Rutas principales (`routes/api.php:47-53`):**
  - `GET /api/docentes/search`
  - `GET /api/docentes`
  - `POST /api/docentes`
  - `POST /api/docentes/{docente}/cambiar-estado`
  - `GET /api/docentes/{docente}/historial-estados`
- **Controladores y modelos:** `DocenteController`, `RegistroDocenteRequest`; modelos `Docente`, `DocenteEstadoHistorial`, `User`. *(Nota: también existe el comando Artisan CLI `docentes:importar` en `app/Console/Commands/ImportarDocentes.php` sin ruta HTTP).*
- **Tablas:** `docentes`, `docente_estado_historial`, `users`, `personal_access_tokens`.
- **Páginas Vue:** `resources/js/Pages/Padron/PadronAfiliados.vue` (ruta SPA `/padron`) y componente compartido `resources/js/components/BuscadorDocente.vue`.
- **Roles y control de acceso (`app/Policies/DocentePolicy.php:11-44`):**
  - `search` e `index`: **Presidente, Secretaría General y Secretaría de Hacienda** (`!$user->isDocenteAfiliado()`).
  - `create` y `cambiarEstado`: solo **Secretaría General** (`$user->isSecretarioGeneral()`). Al cambiar estado a `inactivo`, desactiva la cuenta asociada y revoca tokens; si la cuenta pertenece al último Presidente activo devuelve HTTP 422 (`DocenteController.php:166-176,209-216`).
  - `historialEstados`: **Presidente y Secretaría General** (`$user->isSecretarioGeneral() || $user->isPresidente()`).
  - Guard SPA en `/padron`: `['presidente', 'secretario_general', 'secretario_hacienda']` (`router/index.js:52`).

#### 4. Planilla DAF, Cierre de Mes y Consulta de Aportes
- **Nombre en menú / interfaz:** `Planilla DAF & Cierre` (Secretaría de Hacienda, `AppLayout.vue:104`; página `Planilla Mensual DAF y Cierre de Mes` en `PlanillaDaf.vue:5`) y `Mis Aportes` (Docente Afiliado, `AppLayout.vue:133`; página `Consulta de Mis Aportes` en `MisAportes.vue:5`).
- **Rutas principales (`routes/api.php:58-65`):**
  - `GET /api/finanzas/estado-mes`
  - `GET /api/finanzas/aportes-mes`
  - `POST /api/finanzas/aportes`
  - `DELETE /api/finanzas/aportes/{aporte}`
  - `POST /api/finanzas/cerrar-mes`
  - `GET /api/finanzas/mis-aportes`
- **Controladores y modelos:** `PlanillaAportesController`, `CierreMesRequest`; modelos `Aporte`, `MesCerrado`, `Docente`.
- **Tablas:** `aportes`, `meses_cerrados`, `docentes`, `users`.
- **Páginas Vue:** `resources/js/Pages/Finanzas/PlanillaDaf.vue` (ruta `/finanzas/planilla-daf`) y `resources/js/Pages/Docente/MisAportes.vue` (ruta `/mis-aportes`).
- **Roles y control de acceso (`app/Policies/AportePolicy.php:11-51`):**
  - Gestión de planilla y cierre (`estadoMes`, `listarAportesMes`, `create`, `delete`, `cerrarMes`): solo **Secretaría de Hacienda** (`$user->isSecretarioHacienda()`; también en `CierreMesRequest::authorize()`).
  - `misAportes`: solo **Docente Afiliado** (`$user->isDocenteAfiliado()`), filtrando estrictamente por `$user->docente_id` (`PlanillaAportesController.php:229`).
  - Guards SPA: `/finanzas/planilla-daf` → `['secretario_hacienda']`; `/mis-aportes` → `['docente_afiliado']` (`router/index.js:59,71`).

#### 5. Gestión de Egresos y Saldo Institucional
- **Nombre en menú / interfaz:** `Autorización de Egresos` (Presidente, `AppLayout.vue:44`), `Egresos` (Secretaría General, `AppLayout.vue:91`), `Solicitud de Egresos` (Secretaría de Hacienda, `AppLayout.vue:108`); título de página `Gestión de Egresos y Saldo Institucional` (`resources/js/Pages/Finanzas/Egresos.vue:5`).
- **Rutas principales (`routes/api.php:68-75`):**
  - `GET /api/finanzas/saldo`, `GET /api/finanzas/egresos`
  - `GET /api/finanzas/egresos/{egreso}/comprobante` (nombre `egresos.comprobante`)
  - `POST /api/finanzas/egresos`
  - `POST /api/finanzas/egresos/{egreso}/autorizar`, `POST /api/finanzas/egresos/{egreso}/rechazar`
  - `POST /api/finanzas/egresos/{egreso}/ejecutar`
  - `GET /api/finanzas/egresos/{egreso}/comprobante-ejecucion`
- **Controladores y modelos:** `EgresoController`, `StoreEgresoRequest`, `EjecutarEgresoRequest`, `ArchivoService`, `NotificacionService`; modelos `Egreso`, `Aporte`.
- **Tablas:** `egresos`, `aportes`, `users`, `notificaciones_portal`.
- **Páginas Vue:** `resources/js/Pages/Finanzas/Egresos.vue` (ruta SPA `/finanzas/egresos`).
- **Roles y control de acceso (`app/Policies/EgresoPolicy.php:11-65`):**
  - `index`, `saldo`, `descargarComprobante`, `descargarComprobanteEjecucion`: **Presidente, Secretaría General y Secretaría de Hacienda**.
  - `create`: **Secretaría General o Secretaría de Hacienda**.
  - `autorizar`, `rechazar`: solo **Presidente**.
  - `ejecutar`: solo **Secretaría de Hacienda**.
  - Guard SPA: `['presidente', 'secretario_general', 'secretario_hacienda']` (`router/index.js:65`).

#### 6. Repositorio Documental Institucional
- **Nombre en menú / interfaz:** `Gestión Documental` (Presidente, `AppLayout.vue:50`), `Actas y Resoluciones` (Secretaría General, `AppLayout.vue:79`), `Balances y Reportes` (Secretaría de Hacienda, `AppLayout.vue:116`), `Documentos Públicos` (Docente Afiliado, `AppLayout.vue:141`); título de página `Repositorio Documental Institucional` (`RepositorioDocumental.vue:5`).
- **Rutas principales (`routes/api.php:79-84`):**
  - `GET /api/documentos`, `POST /api/documentos`
  - `GET /api/documentos/{documento}/archivo` (nombre `documentos.archivo`)
  - `POST /api/documentos/{documento}/toggle-reservado`
- **Controladores y modelos:** `DocumentoController`, `StoreDocumentoRequest`, `ArchivoService`; modelo `Documento`.
- **Tablas:** `documentos`, `users`.
- **Páginas Vue:** `resources/js/Pages/Documentos/RepositorioDocumental.vue` (ruta SPA `/documentos`).
- **Roles y control de acceso (`app/Policies/DocumentoPolicy.php:11-47` y `Documento::scopeVisiblesPara` en `app/Models/Documento.php:40-62`):**
  - `index` y `descargarArchivo`: todos los roles autenticados, filtrados por `visiblesPara($user)` (Presidente ve todos; Docente Afiliado solo `publicado = true` y `es_reservado = false`; Secretarías ven `es_reservado = false` o aquellos donde su cargo figura en el JSON `cargos_habilitados`).
  - `create`: `balance` → **Presidente o Secretaría de Hacienda**; `acta` o `resolucion` → **Presidente o Secretaría General**.
  - `toggleReservado`: solo **Presidente**.

#### 7. Comunicación Institucional y Calendario
- **Nombre en menú / interfaz:** `Aprobación de Avisos` (Presidente, `AppLayout.vue:54`), `Redacción de Avisos` (Secretaría General, `AppLayout.vue:83`) y `Calendario Institucional` (todos los roles, `AppLayout.vue:66,95,124,145`). Páginas: `Redacción de Comunicados y Convocatorias`, `Aprobación de Comunicados y Convocatorias` y `Calendario Institucional: Convocatorias, Actividades y Avisos`.
- **Rutas principales (`routes/api.php:87-95`):**
  - `GET /api/avisos`, `GET /api/avisos/pendientes`, `POST /api/avisos`, `PUT /api/avisos/{aviso}`, `POST /api/avisos/{aviso}/aprobar`, `POST /api/avisos/{aviso}/devolver`, `GET /api/avisos/calendario`.
- **Controladores y modelos:** `AvisoController`, `StoreAvisoRequest`, `NotificacionService`; modelo `Aviso`.
- **Tablas:** `avisos`, `users`, `notificaciones_portal`.
- **Páginas Vue:** `RedaccionAvisos.vue` (`/comunicacion/redaccion`), `AvisosPendientes.vue` (`/comunicacion/pendientes`), `CalendarioInstitucional.vue` (`/calendario`).
- **Roles y control de acceso (`app/Policies/AvisoPolicy.php:11-48`, `AvisoController.php:18-37,232-275`):**
  - `create` y `update`: solo **Secretaría General** (en `update`, además solo el autor `redactado_por === $user->id` y únicamente en estado `borrador` o `devuelto`).
  - `pendientes`, `aprobar`, `devolver`: solo **Presidente**.
  - `index`: **Presidente** ve todos; **Secretaría General** ve `borrador`, `pendiente_aprobacion`, `devuelto`, `publicado`; **Secretaría de Hacienda** y **Docente Afiliado** solo ven `publicado` (`AvisoController.php:23-28`).
  - `calendario`: cualquier usuario autenticado (filtra `estado = 'publicado'`).
  - Guards SPA: `/comunicacion/redaccion` → `['secretario_general']`; `/comunicacion/pendientes` → `['presidente']`; `/calendario` → sin restricción adicional de cargo (`router/index.js:88,94,111`).

#### 8. Buzón de Mensajes
- **Nombre en menú / interfaz:** `Mi Buzón` (Docente Afiliado, `AppLayout.vue:137`) y `Buzón de Mensajes` (Presidente, Secretaría General y Hacienda, `AppLayout.vue:58,87,112`).
- **Rutas principales (`routes/api.php:98-103`):**
  - `GET /api/buzon/mios`, `POST /api/buzon`, `GET /api/buzon`, `POST /api/buzon/{mensajeBuzon}/atender`.
- **Controladores y modelos:** `MensajeBuzonController`, `StoreMensajeBuzonRequest`, `AtenderMensajeBuzonRequest`, `NotificacionService`; modelos `MensajeBuzon`, `User`.
- **Tablas:** `mensajes_buzon`, `users`, `notificaciones_portal`.
- **Páginas Vue:** `MiBuzon.vue` (`/mi-buzon`), `BandejaBuzon.vue` (`/buzon`).
- **Roles y control de acceso (`app/Policies/MensajeBuzonPolicy.php:11-37`):**
  - `create` y `viewOwn` (`/mios`): solo **Docente Afiliado**.
  - `viewAny` (`/buzon` GET): **Presidente, Secretaría General y Secretaría de Hacienda**.
  - `atender`: solo **Secretaría General y Secretaría de Hacienda** (el Presidente solo consulta).
  - Guards SPA: `/mi-buzon` → `['docente_afiliado']`; `/buzon` → `['presidente', 'secretario_general', 'secretario_hacienda']` (`router/index.js:100,106`).

---

### 2.2 Funciones en código desactivadas, comentadas, sin ruta o sin menú

1. **Cambio obligatorio y voluntario de contraseña en interfaz:**
   - El middleware `EnsurePasswordChanged` (`app/Http/Middleware/EnsurePasswordChanged.php:9-33`), registrado con alias `'password.changed'` (`bootstrap/app.php:23`) y aplicado al grupo `/api/*` (`routes/api.php:26`), permanece activo en el pipeline, pero sin efecto práctico porque todas las cuentas se crean con `must_change_password = false` y la migración `2026_11_24_000000_password_inicial_opcional.php:14` puso en `false` todas las filas existentes (`AGENTS.md:23`).
   - El componente `ModalCambioPassword.vue` está montado en `AppLayout.vue:292-295` ligado únicamente a `auth.mustChangePassword` (sin botón para abrirlo voluntariamente).
   - La página `resources/js/Pages/Seguridad/CambiarClave.vue` existe completa (210 líneas), pero **no tiene ruta propia ni entrada en el menú**: `/cambiar-clave` redirige a `/` (`resources/js/router/index.js:34-35`). El endpoint `POST /api/auth/change-password` sí sigue activo (`routes/api.php:31`).
2. **Bitácora de auditoría (`AuditoriaService`):**
   - `AuditoriaService::registrar()` es invocado en 26 puntos (incluyendo `AuthController`, `UsuarioController`, `DocenteController`, `PlanillaAportesController`, `EgresoController`, `DocumentoController`, `AvisoController`, `MensajeBuzonController`, `ImportarDocentes`), pero su cuerpo solo devuelve `null` (`app/Services/AuditoriaService.php:12-15`). La ruta SPA `/auditoria` redirige a `/` (`router/index.js:44-45`).
3. **Envío real de correos de notificación (`NotificacionService`):**
   - `NotificacionService::avisar()` solo ejecuta `Log::info(...)` cuando recibe `$emailDestino` (`app/Services/NotificacionService.php:31-34`); ningún controlador pasa `$emailDestino` y `MAIL_MAILER=log` en `.env.example:50`.
4. **Laravel Fortify y registro/restablecimiento de contraseñas:**
   - `AppServiceProvider::register()` desactiva todas las rutas de Fortify mediante `\Laravel\Fortify\Fortify::ignoreRoutes()` (`app/Providers/AppServiceProvider.php:21`), y en `config/fortify.php:163-167` aparecen comentadas `Features::registration()`, `Features::resetPasswords()` y `Features::emailVerification()`.
5. **Tarea programada huérfana en consola (`TeamInvitation`):**
   - `routes/console.php:3-11` programa diariamente la eliminación de `App\Models\TeamInvitation` expiradas, pero el modelo `TeamInvitation` no existe en `app/Models/`.
6. **Pantalla `Home.vue` sin ruta ni menú:**
   - `resources/js/Pages/Home.vue` (plantilla vacía *"Nuevo Sistema"*) no está en `resources/js/router/index.js`; el nombre de ruta `'Home'` en `router/index.js:29-30` ejecuta `redirect: () => roleHome(useAuthStore())`.
7. **Dependencias instaladas sin uso en la lógica de negocio:**
   - Backend: `barryvdh/laravel-dompdf`, `spatie/laravel-permission`, `inertiajs/inertia-laravel`, `laravel/wayfinder`.
   - Frontend: `tailwindcss` / `@tailwindcss/vite` (no cargados en `resources/css/app.css` ni `vite.config.ts`), `reka-ui`, `@vueuse/core`, `vue-sonner`, `clsx`, `tailwind-merge`, `tw-animate-css`.
8. **Comando CLI sin equivalente HTTP:**
   - `php artisan docentes:importar` (`app/Console/Commands/ImportarDocentes.php`) solo funciona por consola; no hay carga masiva CSV en el API ni en Vue.

---

### 2.3 Términos exactos de la interfaz (`resources/js/`)

| Concepto | Términos literales usados en la interfaz (`resources/js/`) | Referencia |
| --- | --- | --- |
| **Planilla** | `"Planilla DAF & Cierre"`, `"Planilla Mensual DAF y Cierre de Mes"`, `"Registrar Aporte de la Planilla Impresa DAF"`, `"Buscar Docente en Planilla:"`, `"Planilla DAF"`, `"Conciliado en Planilla DAF"`, `"No registrado en Planilla"`, `"Descuento institucional por planilla DAF"`, `"Total General Impreso de la Planilla DAF (Bs) *"` | `AppLayout.vue:104`, `PlanillaDaf.vue:5,68,73,226`, `MisAportes.vue:6,149,151` |
| **Aportes** | `"Mis Aportes"`, `"Consulta de Mis Aportes"`, `"Total Aportes Digitados:"`, `"Registrar Aporte"`, `"Estado del Aporte"`, `"Aportes docentes por planilla DAF"`, `"Cuota Mensual Fija: Bs 100.00 / mes"` | `AppLayout.vue:133`, `MisAportes.vue:5,73`, `PlanillaDaf.vue:47,57,114`, `Egresos.vue:29` |
| **Conciliación** | `"Mes Cerrado y Conciliado"`, `"Fecha de Conciliación"`, `"Conciliado en Planilla DAF"`, `"Ingresos Conciliados"`, `"Conciliación mensual de planillas de aportes"`, `"Conciliación y Cierre de Planillas de Aportes"` | `PlanillaDaf.vue:34`, `MisAportes.vue:74,149`, `Egresos.vue:24`, `Login.vue:92,373` |
| **Correspondencia** | **Ausente** (0 ocurrencias en todo `resources/js/`) | Búsqueda en `resources/js/` (`grep`) |
| **Sigla "DAF"** | Presente en interfaz y rutas con la sigla exacta `"DAF"` (Planilla DAF, planilla impresa DAF, aportes retenidos por la DAF) y en la URL `/finanzas/planilla-daf` | `AppLayout.vue:102,104`, `PlanillaDaf.vue:5,68,226`, `MisAportes.vue:6,149`, `Login.vue:89,321,370,375`, `router/index.js:56` |
| **Otros términos relacionados** | Para comunicación con la directiva se usa `"Buzón de Mensajes"` / `"Mi Buzón"` / `"Buzón Docente"` (tipos: `Sugerencia`, `Reclamo`, `Felicitación`). Para documentos de tipo `balance` la UI muestra `"Balances y Reportes"` en el menú y `"Reportes Financieros"` / `"Reporte Financiero"` en filtro/tabla. | `AppLayout.vue:58,116,137`, `MiBuzon.vue:4,83`, `BandejaBuzon.vue:5,33-35`, `RepositorioDocumental.vue:44,374` |

---

## SECCIÓN 3. ELEMENTOS DEL PERFIL

| Elemento del Perfil | Estado actual | Evidencia (archivo:línea o commit) |
| --- | --- | --- |
| **a) Solicitudes o trámites** *(certificación gremial, reclamo DAF, Bandeja, Mis Trámites)* | **retirado** | Tabla `tramites` eliminada en `database/migrations/2026_11_19_000000_drop_tramites_table.php:15-22` (commit `c9470f6`); controlador, modelo, rutas y matriz eliminados en `211c0ef`; vistas y menú retirados en `e9d3cbf`; textos/códigos retirados en `de95ba9`; regla explícita en `AGENTS.md:39`. |
| **b) Peticiones y sugerencias** | **parcial** | No existe un módulo llamado "Peticiones y Sugerencias", pero el módulo **Buzón de Mensajes** recibe mensajes clasificados en tres tipos: `sugerencia`, `reclamo` y `felicitacion` (`StoreMensajeBuzonRequest.php:21`, `database/migrations/2026_11_19_000100_create_mensajes_buzon_table.php:14`, `MiBuzon.vue:5`, `BandejaBuzon.vue:33-35`). |
| **c) Buzón de mensajes** | **presente** | Implementado en backend y frontend (commits `344b324`, `9d7e161`, `b4b9bfc`): tabla `mensajes_buzon` (`2026_11_19_000100_create_mensajes_buzon_table.php`), `MensajeBuzonController.php`, `MensajeBuzonPolicy.php`, rutas `/api/buzon/*` (`routes/api.php:98-103`), vistas `MiBuzon.vue` y `BandejaBuzon.vue`. |
| **d) Cambio obligatorio de contraseña (y cambio voluntario)** | **retirado** (obligatorio) / **parcial** (voluntario) | **Obligatorio:** introducido en commit `0a71b2b` y retirado el 22/11/2026 en `f5812df` y migración `2026_11_24_000000_password_inicial_opcional.php:10-14` (`must_change_password` pasa a default `false` y todos los registros se ponen en `false`; `DocenteController.php:122`, `UsuarioController.php:77`, `ImportarDocentes.php:170`, `DatabaseSeeder.php:68,79,90`). Quedan sin efecto `EnsurePasswordChanged.php` y `ModalCambioPassword.vue` (`AGENTS.md:23`). **Voluntario:** el endpoint `POST /api/auth/change-password` (`routes/api.php:31`, `AuthController.php:287-338`) funciona en backend, pero `CambiarClave.vue` no tiene ruta activa ni enlace de menú (`router/index.js:34-35` redirige `/cambiar-clave` a `/`; `AGENTS.md:23` lo marca trabajo futuro). |
| **e) Bitácora o registro de auditoría de acciones** | **retirado** | La tabla `auditoria_logs` se creaba en `2026_01_01_000009_create_servicios_tables.php:12-20` y fue eliminada en `2026_11_11_233000_drop_unused_tables.php:15` (ya presente desde el commit inicial `fee2585`). `AuditoriaService::registrar()` no persiste nada (`app/Services/AuditoriaService.php:12-15`), `/auditoria` redirige a `/` (`router/index.js:44-45`) y `AGENTS.md:65` confirma su retiro para V2. |
| **f) Certificado con código QR** | **retirado** | La tabla `certificados_emitidos` (`codigo_verificacion`, `valido_hasta`, `estado`) se declaraba en `2026_01_01_000005_create_finanzas_tables.php:38-47` y fue eliminada en `2026_11_11_233000_drop_unused_tables.php:16` (ya presente desde `fee2585`). Las rutas SPA `/verificar/:codigo?` y `/certificado-qr` redirigen a `/` y `/mis-aportes` (`router/index.js:19-21,74-76`). No existen librerías QR ni controladores/servicios de certificados en `app/` o `composer.json`. |
| **g) Agenda institucional o calendario** | **presente** | Endpoint `GET /api/avisos/calendario` (`AvisoController.php:232-275`), modelo `Aviso` (`tipo`: `comunicado`, `convocatoria`, `actividad`, `aviso`; `fecha_evento`, `hora_evento`, `lugar_evento`, `orden_del_dia`), vista `CalendarioInstitucional.vue` y ruta `/calendario` (`router/index.js:109-112`, `AppLayout.vue:64-67`). |
| **h) Repositorio o gestión documental clasificada** | **presente** | Tabla `documentos` (`2026_01_01_000006_create_documentos_table.php`), clasificación por `tipo` (`acta`, `resolucion`, `balance`), `gestion`, `etiquetas`, `es_reservado` y `cargos_habilitados`; controladores/políticas `DocumentoController.php`, `DocumentoPolicy.php`, `Documento::scopeVisiblesPara`, descarga protegida en `/api/documentos/{documento}/archivo` (`useArchivo.ts`), vista `RepositorioDocumental.vue`. |
| **i) Reportes e informes (cuáles y en qué formato)** | **ausente** (generación/exportación) / **parcial** (consulta y subida manual) | No existe generación ni exportación automática de reportes en PDF o Excel (`barryvdh/laravel-dompdf` está en `composer.json:13` pero sin uso en `app/` ni `routes/`; 0 coincidencias de `maatwebsite`/Excel en código). En pantalla existen **consultas**: detalle anual mes a mes en `MisAportes.vue` (JSON `/api/finanzas/mis-aportes`), estado/resumen mensual en `PlanillaDaf.vue` y tarjetas de saldo en `Egresos.vue`; además la categoría `balance` del repositorio admite **subida manual de PDF** etiquetada en la interfaz como `"Reportes Financieros"` (`RepositorioDocumental.vue:44,374`, `StoreDocumentoRequest.php:26`). |

**Otros elementos retirados detectados en el historial de Git:**
- **Copias de seguridad (Backups):** Tabla `backups` eliminada en `database/migrations/2026_11_21_000000_drop_backups_table.php` (commit `dc602ac`, 2026-11-21); `AGENTS.md:96` registra su retiro por decisión del 21/11/2026.

---

## SECCIÓN 4. HISTORIAL DE GIT

### 4.1 Resumen general del repositorio

- **Primer commit:** `fee2585` (`2026-11-12`, autor `daryl`): *"Estado inicial del proyecto descomprimido"*.
- **Último commit:** `8729084` (`2026-11-24`, autor `jair rojas anzoategui`): *"style(ux): implementar principios de microinteracciones, estados de botones y validacion de entradas"*.
- **Número total de commits (`git log --all`):** **137**.
- **Autores (usuarios de Git):**
  - `daryl`: 88 commits
  - `jair rojas anzoategui`: 49 commits

### 4.2 Commits agrupados por semana

| Semana (lunes–domingo; rango real de commits) | Cantidad | Módulos / carpetas más tocados | Mensajes representativos |
| --- | --- | --- | --- |
| **2026-11-09 .. 2026-11-15** *(commits del 12 al 15 nov)* | **28** | `.agents/skills`, `Diagramas/*`, `app/Http`, `resources/js`, `app/Policies`, `tests/Feature` | `fee2585` *"Estado inicial del proyecto descomprimido"*; `cfc8d72` / `f123f89` / `28b7f3c` (*Policies* de acceso); `3323bb3` *"feat(security): un solo titular activo por cargo directivo"*; `3974e53` *"feat(archivos): endpoints protegidos para comprobantes de egresos y documentos"* |
| **2026-11-16 .. 2026-11-22** *(commits del 16 al 22 nov)* | **60** | `resources/js`, `app/Http`, `tests/Feature`, `resources/css`, `app/Models`, `database/migrations`, `AGENTS.md` | `c9470f6` / `211c0ef` / `e9d3cbf` (*Retiro de Trámites*); `344b324` / `9d7e161` (*Buzón de mensajes*); `dc602ac` (*retiro de Backups y egresos para Secretaría General*); `9d6ab5b` (*Egresos en dos pasos*); `a87c6ba` (*Comando docentes:importar*); `f5812df` (*Contraseña inicial sin cambio obligatorio*); `a1aff71` (*.env.example apunta a PostgreSQL*) |
| **2026-11-23 .. 2026-11-29** *(commits del 23 al 24 nov)* | **49** | `resources/js`, `public/images`, `resources/css`, `app/Http`, `AGENTS.md`, `tests/Feature` | `021d848` *"fix(padron): impedir desactivar la cuenta del unico Presidente activo al cambiar estado"*; `ab15676` *"feat(ui): EstadoVacio reutilizable, botones de filtro, limpiar restos de Inertia"*; `14434d2` / `6adf112` (*inicio institucional con logo oficial y login*); `9b3ec09` (*buscador de docentes en usuarios y cargos*); `8729084` (*microinteracciones, estados de botones y validación de entradas*) |

### 4.3 Propuesta de división en sprints *(BORRADOR, a confirmar por los autores)*

| Sprint | Fechas (inicio – fin) | Módulos / foco principal | Commits estimados |
| --- | --- | --- | --- |
| **Sprint 1 — Base, Seguridad y Control de Acceso *(BORRADOR)*** | 2026-11-12 – 2026-11-15 | Inicialización del proyecto, Vite/SPA, Policies por cargo activo, un titular por cargo directivo, descargas protegidas de archivos y tokens de diseño fase 1A | 28 (`fee2585` .. `8ba27a3`) |
| **Sprint 2 — Reestructuración Funcional y Reglas de Negocio *(BORRADOR)*** | 2026-11-16 – 2026-11-22 | Adaptación móvil (`.tabla-tarjetas`), retiro de Trámites y Backups, creación de Buzón de Mensajes, login único por código, egresos en 2 pasos (autorización/ejecución), importador CSV CLI, contraseña inicial opcional y pruebas Pest | 60 (`a642fb7` .. `61407af`) |
| **Sprint 3 — Pulido UI/UX, Identidad Institucional y Validaciones *(BORRADOR)*** | 2026-11-23 – 2026-11-24 | Identidad visual AUP en inicio/login/topbar, `EstadoVacio`, compactación responsiva sin desbordes, detalle modal en Calendario y Buzón, bloqueo de desactivación del último Presidente desde Padrón y mejoras UX finales | 49 (`366d09d` .. `8729084`) |

### 4.4 Remotos y ramas

- **`git remote -v`:** Sin remotos configurados (salida vacía; no hay enlace a GitHub u otro remoto en `.git/config`).
- **Ramas locales existentes (`git branch -a`, 13 ramas):**
  - `design/base-y-movil` *(rama actual / HEAD)*
  - `master`
  - `feat/ajustes-menores`
  - `feat/documentos-backups`
  - `fix/archivos-frontend`
  - `fix/archivos-protegidos`
  - `fix/backups-ui`
  - `fix/bandeja-iniciar-revision`
  - `fix/mensajes-es`
  - `fix/menu-accesos`
  - `fix/notificaciones-layout`
  - `fix/notificaciones-navegacion`
  - `fix/reclamo-meses`

### 4.5 Archivos de planificación y documentación en el repositorio

No existe `README.md` en la raíz del repositorio. Se identificaron los siguientes archivos normativos, de planificación, historias de usuario y documentación:
- `AGENTS.md` (reglas obligatorias de arquitectura, autorización V1, decisiones del 19/11, 21/11 y 22/11/2026, stack y pendientes V2).
- `.github/dependabot.yml`, `.github/workflows/lint.yml`, `.github/workflows/tests.yml`.
- `Diagramas/AUPFICH_Historias_de_Usuario_BACKUP.docx`.
- `Diagramas/aupfich-v1 casos de uso/`:
  - `GEMINI.md`, `GUIA_Antigravity_drawio.md`, `mcp_config.example.json`, `mcp_config.windows.example.json`
  - `docs/fuente/AUPFICH_Historias_de_Usuario.docx`
  - `docs/historias/historias-alta-v1.md`
  - `docs/casos-de-uso/00-indice.md` y `CU-01` .. `CU-28` (`docs/casos-de-uso/CU-*.md`)
  - `diagramas/00-general.drawio` .. `06-tramites-gremiales.drawio`
- `Diagramas/aupfich-v1 componentes/`:
  - `GEMINI.md`, `GUIA_Antigravity_componentes_drawio.md`, `GUIA_Antigravity_drawio.md`, `mcp_config*.json`
  - Copia de `docs/fuente/AUPFICH_Historias_de_Usuario.docx`, `docs/historias/historias-alta-v1.md`, `docs/casos-de-uso/*`
  - `docs/componentes/README.md` y `00-vista-general.md` .. `07-servicios-transversales.md`
  - `diagramas/*.drawio` y `diagramas/componentes/00-vista-general.drawio` .. `07-servicios-transversales.drawio`
- `Diagramas/aupfich-v1 secuencia/`:
  - `GEMINI.md`, `GUIA_Antigravity_secuencia_drawio.md`, `GUIA_Antigravity_componentes_drawio.md`, `GUIA_Antigravity_drawio.md`, `mcp_config*.json`
  - Copia de `docs/fuente/*`, `docs/historias/*`, `docs/casos-de-uso/*`, `docs/componentes/*`
  - `docs/secuencia/README.md` y `DS-01` .. `DS-28` (`docs/secuencia/DS-*.md`)
  - `diagramas/secuencia/01-seguridad-y-acceso.drawio` .. `08-copias-de-seguridad.drawio`
- Diagramas actualizados del proyecto en raíz de `Diagramas/`:
  - `Diagramas/casos de usos/` (`00-general` .. `06-buzon-de-mensajes`, `.drawio` y `.png`)
  - `Diagramas/componentes/` (`00-vista-general` .. `07-servicios-transversales`, `.drawio` y `.png`)
  - `Diagramas/diagrama de clases/` (`diagrama-de-clases.drawio` y `.png`)
  - `Diagramas/modelo entidad relacion/` (`modelo-entidad-relacion.drawio` y `.png`)
  - `Diagramas/secuencias/` (`01-seguridad-y-acceso` .. `08-notificaciones-y-cambio-de-rol`, `.drawio` y `.png`)

---

## SECCIÓN 5. ROLES, PERMISOS Y REGLAS DE NEGOCIO

### 5.1 Roles y permisos definidos en código y seeder

El sistema **no utiliza** `spatie/laravel-permission` ni tablas de roles/permisos; la autorización se resuelve con la columna `users.cargo`, la habilidad `"cargo:<valor>"` del token Sanctum (`User::getActiveCargoAttribute()` en `app/Models/User.php:67-78`) y **8 clases Policy** (`app/Policies/*.php`).

- **Roles definidos (`database/migrations/2026_01_01_000004_add_cargo_and_docente_to_users_table.php:12-17`, `app/Models/User.php:15-19,80-109`):** **4 roles exactos**:
  1. `presidente` (`Presidente`) — cargo directivo.
  2. `secretario_general` (`Secretario General` / `Secretario/a General` en `AppLayout.vue:337`) — cargo directivo.
  3. `secretario_hacienda` (`Secretario de Hacienda` / `Secretario/a de Hacienda` en `AppLayout.vue:339`) — cargo directivo.
  4. `docente_afiliado` (`Docente Afiliado`) — docente afiliado base.
- **Seeder (`database/seeders/DatabaseSeeder.php:14-93`):** siembra **3 registros de `Docente`** (estado `activo`) y **3 cuentas `User`** directivas (`presidente`, `secretario_general`, `secretario_hacienda`), todas vinculadas mediante `docente_id`, con `must_change_password = false` e `is_active = true`, usando el CI hasheado como contraseña inicial (sin siembra de docentes afiliados puros ni tabla de permisos).

**Matriz resumida de capacidades por cargo activo (`app/Policies/*.php`, `routes/api.php`, `tests/Support/AuthorizationRouteMatrix.php:16-64`):**
- **`presidente`:** Gestión completa de usuarios y cargos (`UserPolicy`), consulta/búsqueda e historial en Padrón (`DocentePolicy`: `search`, `index`, `historialEstados`), consulta de egresos/saldo/comprobantes y autorización/rechazo de egresos (`EgresoPolicy`), publicación de documentos (`acta`, `resolucion`, `balance`), consulta total y gestión de reserva documental (`DocumentoPolicy::toggleReservado`), listado de avisos, revisión de pendientes, aprobación y devolución (`AvisoPolicy`), lectura del buzón de mensajes (`MensajeBuzonPolicy::viewAny`), notificaciones propias y del cargo, y cambio a `Modo Docente` si posee `docente_id`.
- **`secretario_general`:** Consulta/búsqueda, registro de nuevos docentes, cambio de estado de afiliación e historial en Padrón (`DocentePolicy`), registro y consulta de egresos/saldo/comprobantes (`EgresoPolicy`), publicación de actas/resoluciones y consulta de documentos públicos o habilitados (`DocumentoPolicy`, `Documento::scopeVisiblesPara`), redacción y edición de avisos propios en `borrador` o `devuelto` (`AvisoPolicy`), lectura y atención del buzón (`MensajeBuzonPolicy`), calendario, notificaciones propias y del cargo, y cambio a `Modo Docente`.
- **`secretario_hacienda`:** Consulta/búsqueda en Padrón (`DocentePolicy`: `search`, `index`), gestión exclusiva de planilla DAF mensual, registro/eliminación de aportes y cierre de mes (`AportePolicy`), registro y consulta de egresos/saldo/comprobantes y ejecución exclusiva de egresos autorizados (`EgresoPolicy`), publicación de balances y consulta de documentos públicos o habilitados (`DocumentoPolicy`), consulta de avisos publicados y calendario (`AvisoController.php:23-24`), lectura y atención del buzón (`MensajeBuzonPolicy`), notificaciones propias y del cargo, y cambio a `Modo Docente`.
- **`docente_afiliado`:** Consulta exclusiva de sus propios aportes (`AportePolicy::misAportes`), creación y consulta de mensajes propios en `Mi Buzón` (`MensajeBuzonPolicy`: `create`, `viewOwn`), consulta y descarga únicamente de documentos publicados no reservados (`Documento::scopeVisiblesPara` en `app/Models/Documento.php:46-49`), consulta de avisos publicados y calendario (`AvisoController.php:23-24`), cambio de rol de regreso a su cargo directivo si posee uno (`AuthController.php:255-257`), notificaciones propias (`user_id`) o del cargo `docente_afiliado` (excluye las de su cargo directivo en Modo Docente).

### 5.2 Denominación de Secretaría de Relaciones

El cargo `"Secretaría de Relaciones"` (o `secretaria_relaciones`) **no existe** en ninguna capa del código (0 coincidencias en `app/`, `database/`, `routes/` y `resources/js/`). Sus funciones asociadas en el sistema (padrón de afiliados, emisión de actas/resoluciones, redacción de comunicados/convocatorias y atención del buzón) recaen en **`secretario_general`** (`Secretario General` / `Secretario/a General` en `User.php:84` y `AppLayout.vue:71-97,337`).

### 5.3 Estado de reglas de negocio (`RN-01`, `RN-03`, `RN-04`, `RN-05`)

| Regla | Estado | Verificación en código (archivo:línea) |
| --- | --- | --- |
| **RN-01:** el docente afiliado ve su perfil en solo lectura | **PARCIAL / IMPLÍCITA** | No existe pantalla dedicada ni ruta `/perfil`; no hay endpoint `PUT`/`PATCH` para editar datos de docente ni usuario propio (`routes/api.php:27-31,47-53`). En `MisAportes.vue:21-38` el docente visualiza tarjetas de solo lectura (`nombres`, `apellidos`, `codigo_docente`, `carrera`) con datos de `GET /api/finanzas/mis-aportes` (`PlanillaAportesController.php:263`) y `GET /api/auth/me` (`AuthController.php:223-238`). En `DocentePolicy.php:11-44` se deniega al docente consultar el padrón general. |
| **RN-03:** no anonimato en mensajes o reclamos | **IMPLEMENTADA** | En el Buzón de Mensajes toda creación exige token autenticado (`routes/api.php:26,100`) y graba `user_id` del remitente (`MensajeBuzonController.php:42`, `2026_11_19_000100_create_mensajes_buzon_table.php:13`). El listado directivo retorna `autor: { id, name }` (`MensajeBuzonController.php:83,164-166`) y lo muestra en columna `Docente` (`BandejaBuzon.vue:67,86`), advirtiendo en `MiBuzon.vue:5`: *"Su mensaje lo verán el Presidente y las Secretarías, con su nombre."* |
| **RN-04:** aprobación mancomunada de egresos entre Presidencia y Hacienda | **PARCIAL (control dual secuencial por roles)** | La **autorización** o **rechazo** la ejecuta **solo el Presidente** (`EgresoPolicy.php:39-51`, `EgresoController.php:133-167,263-302`), no de manera conjunta previa con Hacienda. Sin embargo, para que el gasto se haga efectivo y descuente el saldo existe separación en dos fases y dos roles: Secretaría General o Hacienda solicita (`EgresoPolicy::create`), **Presidente autoriza** y únicamente **Secretaría de Hacienda ejecuta** (`EgresoPolicy::ejecutar`, `EgresoController.php:173-209`), verificando saldo solo al ejecutar. |
| **RN-05:** CITE correlativo | **NO IMPLEMENTADA** | 0 coincidencias de `cite` / `CITE` en todo el código PHP y Vue. No existe generación ni formato de CITE correlativo. |

### 5.4 Formato del CITE generado y reinicio anual

- **NO VERIFICABLE / NO IMPLEMENTADA:** No existe código de generación de CITE en el sistema (`cite` no aparece en modelos, controladores, migraciones ni vistas).

### 5.5 Monto del aporte mensual

- **Valor configurado:** **100.00 Bs / mes** (cuota fija).
- **Evidencia:**
  - Migración `database/migrations/2026_01_01_000005_create_finanzas_tables.php:30`: `$table->decimal('monto', 10, 2)->default(100.00); // 100 Bs/mes cuota fija`.
  - Controlador `app/Http/Controllers/Api/PlanillaAportesController.php:68,79,107`: comentario `"Cuota fija: 100 Bs/mes (RN-08)"` y asignación `$monto = $request->monto ? (float)$request->monto : 100.00;` *(nota: la regla de validación en la línea 79 es `'monto' => 'nullable|numeric'`, sin validación estricta `in:100`)*.
  - Interfaz Vue: `PlanillaDaf.vue:58,107-108,285` (campo `readonly` prellenado en `100.00`) y `MisAportes.vue:45` (`Cuota fija: 100 Bs/mes`).

### 5.6 Estados y flujos de procesos con estados

1. **Egresos (`egresos.estado`):**
   - `pendiente` (al crear solicitud en `EgresoController::store`, línea 105; no altera saldo)
   - → `autorizado` (solo Presidente en `EgresoController::autorizar`, línea 144; suma a `saldo_comprometido`, no descuenta `saldo_disponible`)
   - → `rechazado` (solo Presidente con `motivo_rechazo` en `EgresoController::rechazar`, línea 278; estado final)
   - `autorizado` → `ejecutado` (solo Secretaría de Hacienda con `monto_real`, `comprobante_ejecucion` y `justificativo` si difiere en `EgresoController::ejecutar`, líneas 178–208; descuenta `monto_real` de `saldo_disponible`) (`2026_01_01_000005_create_finanzas_tables.php:57`, `2026_11_23_000000_add_ejecucion_to_egresos_table.php:22`).
2. **Avisos institucionales (`avisos.estado`):**
   - `borrador` o `pendiente_aprobacion` (según `guardar_como_borrador` en `AvisoController::store`, línea 64)
   - `borrador` / `devuelto` → `pendiente_aprobacion` (edición por autor de Secretaría General con `enviar_aprobacion`, `AvisoController::update`, líneas 107–135)
   - `pendiente_aprobacion` → `publicado` (solo Presidente en `AvisoController::aprobar`, línea 168)
   - `pendiente_aprobacion` → `devuelto` (solo Presidente con `observacion` en `AvisoController::devolver`, línea 203) (`2026_01_01_000007_create_avisos_table.php:20-25`).
3. **Buzón de mensajes (`mensajes_buzon.estado`):**
   - `pendiente` (`MensajeBuzonController::store`, línea 46)
   - → `en_proceso` o `resuelto` (`MensajeBuzonController::atender`, líneas 116–121; `AtenderMensajeBuzonRequest.php:20`).
   - `resuelto` bloquea cualquier modificación posterior devolviendo HTTP 422 (`MensajeBuzonController.php:110-114`).
4. **Aportes y Cierre Mensual DAF (`aportes.estado`, `meses_cerrados`):**
   - `aportes.estado` admite enum `['conciliado', 'pendiente']` con default `'conciliado'` (`2026_01_01_000005:31`; el alta graba `'conciliado'` en `PlanillaAportesController.php:114`).
   - En la consulta docente (`PlanillaAportesController::misAportes`, línea 257), el estado calculado por mes es `'conciliado'` (si el mes existe en `meses_cerrados`), `'pendiente'` (si el aporte existe pero el mes sigue abierto) o `'no_registrado'`.
   - Un mes cerrado en `meses_cerrados` bloquea nuevos registros y eliminaciones de aportes para `(mes, gestion)` (`PlanillaAportesController.php:86-91,138-141`).
5. **Docentes y Cuentas (`docentes.estado`, `users.is_active`):**
   - `docentes.estado`: `activo` ↔ `inactivo` (`2026_01_01_000003:21`, `DocenteController.php:152-216`), con traza en `docente_estado_historial` y sincronización automática de `users.is_active` (con revocación de tokens al inactivar y bloqueo 422 si afecta al único Presidente activo).
6. **Documentos y Notificaciones:**
   - `documentos.publicado` (`true` fijo al subir en `DocumentoController.php:84`), `documentos.es_reservado` (`false`/`true` con `cargos_habilitados` JSON en `toggleReservado`), `notificaciones_portal.leido` (`false` → `true`).

---

## SECCIÓN 6. BASE DE DATOS

Conteo verificado sobre `database/migrations/` (21 archivos):
- **Total de archivos de migración:** **21**
- **Tablas creadas a lo largo del historial:** **22** (sin contar la tabla de control `migrations` de Laravel)
- **Tablas eliminadas por migraciones posteriores:** **10** (`password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `auditoria_logs`, `certificados_emitidos`, `tramites`, `backups`)
- **Total de tablas vigentes al final de las migraciones:** **12** (**3** estándar de Laravel/Sanctum + **9** de dominio AUPFICH)

### 6.1 Tablas estándar de Laravel y Sanctum (estado final)

| Tabla | Estado | Columnas principales, PK, FKs, índices y migraciones |
| --- | --- | --- |
| `users` *(extendida para dominio)* | **Vigente** | PK `id` (bigserial/id); `name` (varchar), `email` (varchar, UNIQUE), `email_verified_at` (timestamp nullable), `password` (varchar), `cargo` (enum `['presidente','secretario_general','secretario_hacienda','docente_afiliado']` default `'docente_afiliado'`), `ci` (varchar(20) nullable), `codigo_acceso` (varchar(20) nullable), `must_change_password` (boolean, default `false` tras `2026_11_24`), `is_active` (boolean default `true`), FK `docente_id` (nullable → `docentes.id` ON DELETE SET NULL), `remember_token`, `timestamps`. Índices parciales únicos: `users_one_active_directive_cargo` (`cargo` WHERE `is_active = true AND cargo IN ('presidente','secretario_general','secretario_hacienda')`) y `users_codigo_acceso_active_unique` (`codigo_acceso` WHERE `is_active = true AND codigo_acceso IS NOT NULL`). *(Migraciones `0001_01_01_000000`, `2026_01_01_000004`, `2026_11_11_191222`, `2026_11_13_120000`, `2026_11_22_000000`, `2026_11_24_000000`)*. |
| `sessions` | **Vigente** | PK `id` (varchar); `user_id` (foreignId nullable INDEX), `ip_address` (varchar(45) nullable), `user_agent` (text nullable), `payload` (longText), `last_activity` (int INDEX). *(`0001_01_01_000000`)*. |
| `personal_access_tokens` | **Vigente** | PK `id`; `tokenable_type`/`tokenable_id` (`morphs`), `name` (text), `token` (varchar(64) UNIQUE), `abilities` (text nullable), `last_used_at` (timestamp nullable), `expires_at` (timestamp nullable INDEX), `timestamps`. *(`2026_11_05_222143`)*. |
| `password_reset_tokens` | **Eliminada** | Creada en `0001_01_01_000000` (PK `email`, `token`, `created_at`) y eliminada en `2026_11_11_233000_drop_unused_tables.php:28`. |
| `cache`, `cache_locks` | **Eliminadas** | Creadas en `0001_01_01_000001` y eliminadas en `2026_11_11_233000_drop_unused_tables.php:24-25`. |
| `jobs`, `job_batches`, `failed_jobs` | **Eliminadas** | Creadas en `0001_01_01_000002` y eliminadas en `2026_11_11_233000_drop_unused_tables.php:19-21`. |

### 6.2 Tablas del dominio AUPFICH (vigentes y retiradas)

| Tabla | Estado | Columnas con tipo, PK, FKs, restricciones e índices |
| --- | --- | --- |
| `docentes` | **Vigente** | PK `id`; `nombres` varchar(100), `apellidos` varchar(100), `ci` varchar(25) UNIQUE, `codigo_docente` varchar(30) UNIQUE, `carrera` varchar(150), `celular` varchar(30), `direccion` varchar(255), `email` varchar(150) UNIQUE, `estado` enum(`'activo','inactivo'`) default `'activo'`, `timestamps`. *(`2026_01_01_000003:11-23`)*. |
| `docente_estado_historial` | **Vigente** | PK `id`; FK `docente_id` (→ `docentes.id` ON DELETE CASCADE), `estado_anterior` varchar(20), `estado_nuevo` varchar(20), `fecha` timestamp, FK `responsable_id` (nullable → `users.id` ON DELETE SET NULL), `motivo` text nullable, `timestamps`. *(`2026_01_01_000003:25-34`)*. |
| `meses_cerrados` | **Vigente** | PK `id`; `mes` unsignedTinyInteger, `gestion` unsignedSmallInteger, `total_impreso` decimal(12,2), `total_digitado` decimal(12,2), FK `cerrado_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_cierre` timestamp, `timestamps`. UNIQUE(`mes`, `gestion`). *(`2026_01_01_000005:12-22`)*. |
| `aportes` | **Vigente** | PK `id`; FK `docente_id` (→ `docentes.id` ON DELETE CASCADE), `mes` unsignedTinyInteger, `gestion` unsignedSmallInteger, `monto` decimal(10,2) default `100.00`, `estado` enum(`'conciliado','pendiente'`) default `'conciliado'`, FK `digitado_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_digitacion` timestamp, `timestamps`. UNIQUE(`docente_id`, `mes`, `gestion`). *(`2026_01_01_000005:25-36`)*. |
| `egresos` | **Vigente** | PK `id`; `fecha` date, `concepto` varchar(255), `monto` decimal(12,2), `beneficiario` varchar(150), `comprobante_path` varchar(255), `estado` enum/varchar default `'pendiente'` con CHECK `['pendiente','autorizado','rechazado','ejecutado']` en pgsql (`string(20)` fuera de pgsql), `motivo_rechazo` text nullable, FK `registrado_por` (nullable → `users.id` ON DELETE SET NULL), FK `autorizado_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_autorizacion` timestamp nullable, `monto_real` decimal(12,2) nullable, `justificativo_diferencia` text nullable, `comprobante_ejecucion_path` varchar(255) nullable, FK `ejecutado_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_ejecucion` timestamp nullable, `timestamps`. *(`2026_01_01_000005:50-63`, `2026_11_23_000000:12-27`)*. |
| `documentos` | **Vigente** | PK `id`; `titulo` varchar(200), `tipo` enum(`'acta','resolucion','balance'`), `fecha` date, `gestion` unsignedSmallInteger, `etiquetas` varchar(255) nullable, `archivo_path` varchar(255), `publicado` boolean default `true`, `es_reservado` boolean default `false`, `cargos_habilitados` json nullable, FK `subido_por` (nullable → `users.id` ON DELETE SET NULL), `timestamps`. *(`2026_01_01_000006:11-24`)*. |
| `avisos` | **Vigente** | PK `id`; `tipo` enum/CHECK `['comunicado','convocatoria','actividad','aviso']`, `titulo` varchar(200), `contenido` text, `fecha_evento` date nullable, `hora_evento` varchar(30) nullable, `lugar_evento` varchar(150) nullable, `orden_del_dia` text nullable, `estado` enum(`'borrador','pendiente_aprobacion','publicado','devuelto'`) default `'pendiente_aprobacion'`, `observacion` text nullable, FK `redactado_por` (nullable → `users.id` ON DELETE SET NULL), FK `aprobado_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_publicacion` timestamp nullable, `timestamps`. *(`2026_01_01_000007:11-31`, `2026_11_11_211904:13-16`)*. |
| `notificaciones_portal` | **Vigente** | PK `id`; FK `user_id` (nullable → `users.id` ON DELETE CASCADE), `cargo_destino` varchar(50) nullable, `titulo` varchar(150), `mensaje` text, `enlace` varchar(255) nullable, `leido` boolean default `false`, `timestamps`. *(`2026_01_01_000009:23-32`)*. |
| `mensajes_buzon` | **Vigente** | PK `id`; FK `user_id` INDEX (→ `users.id` ON DELETE CASCADE), `tipo` enum(`'sugerencia','reclamo','felicitacion'`), `asunto` varchar(150), `mensaje` text, `estado` enum(`'pendiente','en_proceso','resuelto'`) default `'pendiente'` INDEX, `respuesta` text nullable, `fecha_estimada` date nullable, FK `respondido_por` (nullable → `users.id` ON DELETE SET NULL), `fecha_respuesta` timestamp nullable, `timestamps`. *(`2026_11_19_000100:11-25`)*. |
| `certificados_emitidos` | **Eliminada** | Creada en `2026_01_01_000005:39-47` (`codigo_verificacion` UNIQUE, FK `docente_id`, `fecha_emision`, `valido_hasta`, `estado`); eliminada en `2026_11_11_233000:16`. |
| `auditoria_logs` | **Eliminada** | Creada en `2026_01_01_000009:12-20`; eliminada en `2026_11_11_233000:15`. |
| `tramites` | **Eliminada** | Creada en `2026_01_01_000008:11-27`; eliminada en `2026_11_19_000000:22`. |
| `backups` | **Eliminada** | Creada en `2026_01_01_000009:35-46`; eliminada en `2026_11_21_000000:11`. |

---

## SECCIÓN 7. PRUEBAS Y SEGURIDAD

### 7.1 Pruebas automatizadas (`tests/`)

- **Estructura existente:** existe `tests/` configurado para **Pest** (`tests/Pest.php`, `tests/TestCase.php`, `tests/Support/AuthorizationRouteMatrix.php`, `tests/Support/AuthorizationTestHelper.php`), con **0 archivos de prueba en `tests/Unit/`** (solo `.gitkeep`) y **22 archivos de prueba en `tests/Feature/`** que declaran **132 casos (`it(...)`)**, varios con datasets parametrizados (por ejemplo `AuthorizationMatrixTest` evalúa 48 entradas × 4 cargos = 192 escenarios).
- **Cobertura por archivo (`tests/Feature/`):**
  - `ApiAuthenticationTest.php` (1 caso): JSON `401` ante petición API sin token ni cabecera `Accept`.
  - `Authorization/ArchivoDescargaTest.php` (22 casos): autorización de descargas inline de comprobantes de egreso/ejecución y documentos públicos/no publicados/reservados, respuestas `404` por rutas manipuladas o archivos faltantes, `401` sin sesión.
  - `Authorization/AuthorizationMatrixTest.php` (1 caso con dataset de 48 entradas): verificación de permisos por los 4 cargos activos sobre todas las rutas API protegidas.
  - `Authorization/AuthorizationRulesTest.php` (7 casos): protección contra degradación/inactivación del último Presidente activo, validación de `docente_id`, visibilidad de avisos para Hacienda, revocación de tokens tras cambio de cargo, `403` en notificaciones ajenas y ocultación de `ci`/`password`/`remember_token`.
  - `Authorization/BuzonTest.php` (5 casos): privacidad de mensajes del docente, notificaciones individuales (`user_id`), inmutabilidad de mensajes resueltos (`422`) y ocultación de credenciales en listados.
  - `Authorization/EgresoEjecucionTest.php` (12 casos): saldo disponible vs comprometido, ejecución con monto real, justificativo obligatorio ante diferencia, bloqueo `422` en estados no autorizados o saldo insuficiente, rechazo `403` a otros cargos y notificación a Presidencia si `monto_real > monto`.
  - `Authorization/EgresoRegistroGeneralTest.php` (4 casos): registro por Secretaría General, denegación a docente y notificación de rechazo al registrador.
  - `Authorization/NotificacionesCargoTest.php` (4 casos): aislamiento en Modo Docente, marcado de notificaciones del cargo activo y denegación `403` de otros cargos.
  - `Authorization/ReactivacionCodigoAccesoTest.php` (2 casos): conflicto `422` al reactivar cuenta con `codigo_acceso` ocupado.
  - `Authorization/RouteCoverageTest.php` (1 caso): paridad exacta entre las rutas API registradas en Laravel y la matriz `AuthorizationRouteMatrix`.
  - `Authorization/UniqueActiveDirectiveCargoTest.php` (5 casos): unicidad de titular activo por cargo directivo en controlador, padrón y restricción única de BD.
  - `Authorization/UsuarioCodigoAccesoTest.php` (5 casos): obligatoriedad sin docente, mayúsculas automáticas, formato válido y reutilización desde cuentas inactivas.
  - `FechasValidacionTest.php` (9 casos): límite `>= 2020-01-01` y bloqueo de fechas futuras en egresos, documentos y avisos.
  - `ImportarDocentesTest.php` (15 casos): comando CLI `docentes:importar` (simulación, `--aplicar`, separadores `,`/`;`, BOM, Windows-1252, duplicados en CSV y BD, sin exponer CI completo).
  - `LimiteArchivosTest.php` (3 casos): topes de 10 MB (egresos/ejecución) y 20 MB (documentos).
  - `LoginCodigoTest.php` (5 casos): autenticación con `codigo_docente` o `codigo_acceso`, relevo de titulares e índice único.
  - `LoginThrottleTest.php` (5 casos): límite de intentos de login por identificador y por IP (`429`).
  - `Padron/RegistroDocenteValidacionTest.php` (10 casos): validación de nombres, correo RFC, celular 8–15 dígitos, código 3–6 dígitos y acentos.
  - `PasswordObligatorioTest.php` (7 casos): middleware `EnsurePasswordChanged`, rutas permitidas, longitud mínima 8, distinto de CI y desbloqueo.
  - `PasswordOpcionalTest.php` (2 casos): creación de cuentas desde Padrón y Usuarios con `must_change_password = false`.
  - `SpanishApiErrorsTest.php` (6 casos): mensajes JSON en español para `404`, `405`, `429`, `403` y `422`.
  - `SpanishApiMessagesTest.php` (1 caso): mensaje de falta de autenticación en español.
- **Resultado de ejecución:** **NO VERIFICABLE (no se ejecutaron)**. Aunque `phpunit.xml:27-29` fuerza `DB_CONNECTION=sqlite` y `DB_DATABASE=:memory:` (reforzado con guardas explícitos en `tests/TestCase.php:13-16` y `tests/Pest.php:12-15`), en cumplimiento de `AGENTS.md:108` (*"El agente NO ejecuta php artisan test..."*) y la Regla 8 no se ejecutó el suite.

### 7.2 Seguridad comprobable en código

- **Protección CSRF:**
  - `routes/web.php:14-16` solo expone `GET /{any}` para servir la vista SPA `app.blade.php` (no tiene formularios POST en grupo `web`).
  - `bootstrap/app.php` no llama a `$middleware->statefulApi()`, por lo que los endpoints `/api/*` reciben autenticación sin estado por token **Sanctum Bearer** en la cabecera `Authorization` (`resources/js/stores/auth.ts:13-18`), sin requerir token CSRF. En `config/sanctum.php:81-85` figura `'validate_csrf_token' => ValidateCsrfToken::class` para escenarios stateful si se habilitaran.
- **Almacenamiento de contraseñas:**
  - Hasheadas con `Hash::make()` (`AuthController.php:322`, `DocenteController.php:119`, `UsuarioController.php:75`, `ImportarDocentes.php:167`, `DatabaseSeeder.php:66,77,88`) y cast `'password' => 'hashed'` (`User.php:43`), verificadas mediante `Hash::check()` (`AuthController.php:62,155,302`).
  - No existe archivo `config/hashing.php` publicado; aplica el valor por defecto del framework (`vendor/laravel/framework/config/hashing.php:18,31-35,66`: algoritmo **`bcrypt`**, `'rehash_on_login' => true`, `'rounds' => env('BCRYPT_ROUNDS', 12)`), en consonancia con `BCRYPT_ROUNDS=12` en `.env.example:16` y `4` en `phpunit.xml:24`.
  - En producción `AppServiceProvider.php:55-63` define `Password::defaults()` (mínimo 12, mixta, letras, números, símbolos y `uncompromised()`), mientras `AuthController::changePassword` valida explícitamente `min:8` (`AuthController.php:291`).
  - `User::$hidden` oculta `'password'`, `'remember_token'` y `'ci'` (`User.php:33-37`); `Docente::$hidden` oculta `'ci'` (`Docente.php:26-28`).
- **Middleware, gates o policies por ruta y rutas sin protección:**
  - Ruta API pública: únicamente `POST /api/auth/login` con `throttle:login` (`routes/api.php:23`).
  - Rutas API protegidas (45): grupo `['auth:sanctum', 'password.changed']` (`routes/api.php:26`).
  - Autorización mediante 8 Policies (`$this->authorize` en controladores / `Gate::authorize` en FormRequests). Las rutas `auth/me`, `auth/logout`, `auth/switch-role`, `auth/change-password`, `notificaciones` (`index`, `leer-todas`), `documentos` (`index`) y `avisos` (`index`, `calendario`) no usan Policy separada porque filtran/operan sobre el usuario o rol autenticado dentro del controlador (`NotificacionController.php:64-73`, `Documento::scopeVisiblesPara`, `AvisoController.php:20-28,241-265`).
  - `RouteCoverageTest.php` valida que no existan rutas API públicas no declaradas ni rutas protegidas fuera de `AuthorizationRouteMatrix`.
- **Respuestas `403` para accesos no autorizados:** Implementado consistentemente mediante `Response::deny('Acceso denegado: ...')` en las 8 Policies, en `AuthController::switchRole` (`AuthController.php:260`) y en `EnsurePasswordChanged` (`EnsurePasswordChanged.php:24-27`).
- **Límite de intentos de inicio de sesión (`RateLimiter` / `throttle`):**
  - Configurado en `AppServiceProvider.php:29-39` (`RateLimiter::for('login')`) y aplicado en `routes/api.php:23` (`middleware('throttle:login')`): **5 intentos por minuto** por combinación normalizada de identificadores (`email`, `numero_registro`, `registro`, `codigo`, `cargo`) + IP, y **30 intentos por minuto** globales por IP. Devuelve HTTP `429` en español (`bootstrap/app.php:61-69`).
- **Validación de archivos subidos y almacenamiento:**
  - Documentos (`StoreDocumentoRequest.php:26`): `required|file|mimes:pdf|max:20480` (PDF, máx. **20 MB**).
  - Egresos y ejecución (`StoreEgresoRequest.php:25`, `EjecutarEgresoRequest.php:29`): `required|file|mimes:pdf,jpg,jpeg,png|max:10240` (máx. **10 MB**).
  - Disco y ubicación (`ArchivoService.php:16-27`, `config/filesystems.php:16,33-36`): `ArchivoService::guardar` valida extensión, renombra a `Str::random(30).'.'.$extension` y almacena con `$file->storeAs("public/{$carpeta}", $filename)` en el disco por defecto (`local` → `storage/app/private`), resultando en `storage/app/private/public/{carpeta}/`.
  - Descarga segura (`ArchivoService.php:32-154`): impide path traversal (`\0`, `\`, `..`, validación por `realpath` bajo `Storage::disk('local')->path('public')`, carpetas y extensiones en lista blanca) y responde con `Content-Disposition: inline`, `X-Content-Type-Options: nosniff` y `Cache-Control: private, no-store`.
- **Sesión, tokens y cabeceras:**
  - `config/session.php`: `driver=database` (21), `lifetime=120` min (35), `expire_on_close=false` (37), `encrypt=false` (50), `http_only=true` (185), `same_site='lax'` (202), `secure=env('SESSION_SECURE_COOKIE')` (`null` por defecto, 172).
  - Tokens Sanctum: expiración `60 * 24` min = 24 horas (`config/sanctum.php:53`).
  - Frontend: cierre automático tras **15 minutos** de inactividad (`resources/js/stores/auth.ts:25,39-62`).
  - No existen cabeceras de seguridad globales adicionales configuradas en middlewares propios (como CSP o HSTS); `X-Content-Type-Options: nosniff` se añade en descargas desde `ArchivoService.php:147`.

### 7.3 Carga de la planilla mensual

- **Formato de archivo aceptado:** **Ninguno** en la interfaz y API web; la carga de la planilla DAF mensual no procesa archivos (ni CSV, ni Excel, ni PDF). El registro se realiza docente por docente en formulario (`PlanillaDaf.vue:66-118`, `POST /api/finanzas/aportes` en `PlanillaAportesController.php:70-128`). *(Nota aparte: para el padrón de docentes sí existe el comando CLI `docentes:importar` en `app/Console/Commands/ImportarDocentes.php` que lee archivos CSV UTF-8/Windows-1252 con separador `,` o `;`)*
- **Columnas/campos esperados (planilla DAF web):** `docente_id` (obligatorio, existente en `docentes`), `mes` (1–12), `gestion` (2020–2050) y `monto` numérico opcional (`100.00` Bs por defecto) (`PlanillaAportesController.php:75-80`). En el cierre de mes (`CierreMesRequest.php:20-24`): `mes`, `gestion` y `total_impreso` (`numeric|min:0`).
- **Validaciones y errores:** Bloquea con HTTP `422` si el mes está cerrado en `meses_cerrados` o si el docente ya tiene aporte registrado en ese `(mes, gestion)` (`PlanillaAportesController.php:86-103`). En Vue los errores se informan vía `avisar(..., 'error')` (`PlanillaDaf.vue:348`).
- **Uso de transacciones (`DB::transaction`):** **No se utiliza** en `PlanillaAportesController` (`storeAporte`, `destroyAporte`, `validarYCerrarMes`). *(Sí se usa `DB::transaction` en el comando CLI `ImportarDocentes::handle` en línea 148).*
- **Manejo de duplicados:** Verificación previa con `Aporte::where(...)->exists()` (`PlanillaAportesController.php:94-97`) más índice único compuesto `unique(['docente_id', 'mes', 'gestion'])` en `aportes` (`2026_01_01_000005:34`).
- **Conciliación:** No existe entidad ni registro de *"depósito consolidado"* bancario; la conciliación valida la suma digitada frente al **`total_impreso` de la planilla impresa DAF** mediante `round($sumaDigitada - $totalImpreso, 2)` en `POST /api/finanzas/cerrar-mes`. Si `abs($diferencia) > 0.001` devuelve `422` (`coincide: false`); si coincide exactamente, inserta el cierre en `meses_cerrados` (`PlanillaAportesController.php:173-209`).

### 7.4 Concurrencia

- **Bloqueos de fila (`lockForUpdate` / `sharedLock`):** **0 ocurrencias** en todo el código PHP.
- **Transacciones explícitas (`DB::transaction`):** **4 ocurrencias** verificadas:
  1. `DocenteController::store` (`DocenteController.php:100-139`): creación conjunta de `Docente` y `User`.
  2. `UsuarioController::updateCargo` (`UsuarioController.php:157-172`): relevo de titularidad, asignación de cargo y borrado de tokens, capturando `UniqueConstraintViolationException` para devolver `422` (`UsuarioController.php:173-181`).
  3. `EgresoController::ejecutar` (`EgresoController.php:201-209`): actualización de campos de ejecución *(la verificación previa de saldo disponible en líneas 185–193 queda fuera de la transacción y sin bloqueo de fila)*.
  4. `ImportarDocentes::handle` (`ImportarDocentes.php:148-175`): carga atómica de filas CSV válidas.
- **Restricciones únicas en base de datos:** `users.email`, `users_one_active_directive_cargo`, `users_codigo_acceso_active_unique`, `docentes.ci`, `docentes.codigo_docente`, `docentes.email`, `meses_cerrados(mes, gestion)`, `aportes(docente_id, mes, gestion)` y `personal_access_tokens.token`.

---

## SECCIÓN 8. DESPLIEGUE Y ENTORNO

- **Archivos de infraestructura/servidor:** No existen archivos de configuración de Nginx, Apache (más allá del `public/` estándar de Laravel si existiese), PHP-FPM, Supervisor, cron del sistema operativo, `Dockerfile`, `docker-compose.yml` ni scripts de despliegue en el repositorio.
- **CI/CD en `.github/`:**
  - `.github/workflows/lint.yml`: workflow `linter` en Ubuntu con PHP `8.4` (`composer install`, `npm install`, `composer lint`, `npm run format`, `npm run lint`).
  - `.github/workflows/tests.yml`: workflow `tests` en Ubuntu con matriz PHP `['8.3', '8.4', '8.5']` y Node `'22'` (`npm i`, `composer install`, copia `.env.example` a `.env`, `php artisan key:generate`, `npm run build`, `composer types:check`, `php artisan test`).
  - `.github/dependabot.yml`: actualización semanal para `github-actions`.
- **Documentación de instalación / operación:** No existe `README.md` en raíz; `AGENTS.md` documenta convenciones del stack, ejecución manual por el desarrollador (`npm run build`, `php artisan test`) y el comando `php artisan docentes:importar`.
- **Variables declaradas en `.env.example` (solo nombres, sin valores sensibles):**
  - Aplicación y localización: `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE`, `APP_MAINTENANCE_DRIVER`, `BCRYPT_ROUNDS`, `LOG_CHANNEL`, `LOG_STACK`, `LOG_DEPRECATIONS_CHANNEL`, `LOG_LEVEL`.
  - Base de datos: `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
  - Sesión, archivos, colas, caché y servicios: `SESSION_DRIVER`, `SESSION_LIFETIME`, `SESSION_ENCRYPT`, `SESSION_PATH`, `SESSION_DOMAIN`, `BROADCAST_CONNECTION`, `FILESYSTEM_DISK`, `QUEUE_CONNECTION`, `CACHE_STORE`, `MEMCACHED_HOST`, `REDIS_CLIENT`, `REDIS_HOST`, `REDIS_PASSWORD`, `REDIS_PORT`, `MAIL_MAILER`, `MAIL_SCHEME`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`, `AWS_*`, `VITE_APP_NAME`.
- **Comandos de compilación, verificación y setup documentados:**
  - `package.json:5-14`: `npm run dev` (`vite`), `npm run build` (`vite build`), `npm run build:ssr` (`vite build && vite build --ssr`), `npm run format` / `format:check`, `npm run lint` / `lint:check`, `npm run types:check` (`vue-tsc --noEmit`).
  - `composer.json:47-81`: `composer setup` (`composer install`, copia `.env.example`, `key:generate`, `migrate --force`, `npm install`, `npm run build`), `composer dev` (`serve` + `queue:listen` + `npm run dev`), `composer lint` / `lint:check` (Pint), `composer types:check` (`phpstan analyse` nivel 7), `composer test` (`config:clear` + `lint:check` + `types:check` + `php artisan test`), `composer ci:check`.

---

## SECCIÓN 9. MÉTRICAS DE CÓDIGO

Medición realizada mediante script Python de conteo exacto de líneas sobre archivos fuente propios del proyecto, **excluyendo** `vendor/`, `node_modules/`, `storage/`, `public/`, `bootstrap/cache/`, `.git/`, `Diagramas/` y `.agents/`:

| Categoría | Archivos | Líneas totales |
| --- | ---: | ---: |
| **PHP propio** (`app/`, `bootstrap/app.php`, `bootstrap/providers.php`, `config/`, `database/factories/`, `database/seeders/`, `routes/`) | 65 | 6 016 |
| **Migraciones PHP** (`database/migrations/`) | 21 | 800 |
| **Pruebas PHP / Pest** (`tests/`) | 26 | 2 440 |
| **Vue / JS / TS** (`resources/js/`) | 35 | 8 472 |
| **CSS** (`resources/css/`) | 1 | 953 |
| **Blade** (`resources/views/`) | 1 | 25 |
| **TOTAL CÓDIGO PROPIO** | **149** | **18 706** |

*(Comando equivalente usado: script en `python` recorriendo directorios de código propio con exclusión de `vendor`, `node_modules`, `storage`, `public`, `bootstrap/cache`, `.git`, `Diagramas` y `.agents`, contabilizando total de líneas mediante `len(splitlines())`)*.

---

## RESUMEN

- **(a) Elementos NO VERIFICABLES:** versión exacta del binario PHP de ejecución (solo declarada `^8.3` en `composer.json:12` y CI `'8.3'–'8.5'`), resultados reales de ejecución de pruebas (`NO VERIFICABLE (no se ejecutaron)` por `AGENTS.md:108` y Regla 8) y formato/cálculo de CITE correlativo (no implementado en código).
- **(b) Diferencias frente al Perfil:** (1) **Trámites gremiales** (`tramites`, certificación gremial, reclamo DAF) fueron retirados (`2026_11_19_000000`, `211c0ef`, `e9d3cbf`); (2) **Peticiones y sugerencias** se canalizan dentro del **Buzón de Mensajes** (`sugerencia`, `reclamo`, `felicitacion`); (3) el **cambio obligatorio de contraseña** fue desactivado (`2026_11_24_000000`, `f5812df`) y el cambio voluntario no tiene vista enlazada en el menú ni router; (4) **Bitácora de auditoría** y **Certificados con código QR** fueron eliminados de BD (`2026_11_11_233000`) y `AuditoriaService` es un stub vacío; (5) **Backups** fueron retirados (`2026_11_21_000000`, `dc602ac`); (6) **Secretaría de Relaciones** y **RN-05 (CITE)** no existen; **RN-04** aplica control secuencial (Presidencia autoriza, Hacienda ejecuta) y **RN-01** carece de vista dedicada de perfil; (7) **Reportes** no generan PDF/Excel automáticos pese a incluir `dompdf`.
- **(c) Incoherencias detectadas en código/configuración:** (1) `routes/console.php:3-11` referencia un modelo inexistente (`App\Models\TeamInvitation`); (2) `.env.example:38,40` configura `QUEUE_CONNECTION=database` y `CACHE_STORE=database` pero `2026_11_11_233000_drop_unused_tables.php:18-26` elimina `jobs`, `cache` y `cache_locks` (lo que afectaría al `RateLimiter` si `.env` copia `.env.example` sin ajuste); (3) `Login.vue:610,621` restringe el input a solo 5 dígitos en `codigo` y 7 dígitos en `password`, pero el backend admite `codigo_acceso` alfanumérico de 3–20 caracteres (`RegistroUsuarioRequest.php:39-41`) y contraseñas cambiadas de ≥8 caracteres (`AuthController.php:291`); (4) `CambiarClave.vue` (sin ruta activa en `router/index.js:34-35`) exige `minlength="6"` frente a `min:8` del API; (5) `bootstrap/app.php:27` referencia `route('login')` sin ruta web nombrada `login`; (6) `composer.json`/`package.json` conservan paquetes sin uso (`inertia`, `fortify`, `spatie/laravel-permission`, `barryvdh/laravel-dompdf`, `tailwindcss`, `reka-ui`); (7) `EgresoController::ejecutar` verifica el saldo disponible fuera del `DB::transaction` y sin `lockForUpdate`.
