# Matriz de Acceso AUPFICH (Cargo × Permiso)

Documento normativo de autorización RBAC (Spatie Laravel Permission) para la plataforma AUPFICH.

## Reglas de evaluación

- **Roles (`roles.name`, `guard_name = 'web'`):** `presidente`, `secretario_general`, `secretario_hacienda`, `docente_afiliado`.
- **Rol activo:** Los usuarios directivos que además tienen `docente_id` poseen dos roles asignados (su cargo directivo y `docente_afiliado`) y alternan mediante `POST /api/auth/switch-role`, el cual emite un token Sanctum con habilidad `cargo:<rol_activo>`.
- **Evaluación efectiva:** Tanto el middleware `permiso:modulo.accion` como las Policies (`app/Policies/`) evalúan los permisos del **rol activo** (`User::tienePermisoActivo()`), nunca la unión de roles ni `$user->cargo` directo.
- **Rutas autenticadas sin permiso específico:** `auth/me`, `auth/logout`, `auth/switch-role`, `auth/change-password`, `notificaciones/*` y `push/*` requieren únicamente `auth:sanctum` y sus reglas por propiedad/cargo activo (`NotificacionPortalPolicy`, `PushSubscriptionPolicy`).

---

## Matriz cargo × permiso

| Permiso (`modulo.accion`) | `presidente` | `secretario_general` | `secretario_hacienda` | `docente_afiliado` | Endpoints / Policy asociados |
|---|:---:|:---:|:---:|:---:|---|
| `usuarios.ver` | ✅ | ❌ | ❌ | ❌ | `GET /api/usuarios` (`UserPolicy::index`) |
| `usuarios.crear` | ✅ | ❌ | ❌ | ❌ | `POST /api/usuarios` (`UserPolicy::create`) |
| `usuarios.cambiar-cargo` | ✅ | ❌ | ❌ | ❌ | `PUT /api/usuarios/{user}/cargo` (`UserPolicy::updateCargo`) |
| `usuarios.activar` | ✅ | ❌ | ❌ | ❌ | `POST /api/usuarios/{user}/toggle-activo` (`UserPolicy::toggleActivo`) |
| `docentes.ver` | ✅ | ✅ | ✅ | ❌ | `GET /api/docentes`, `GET /api/docentes/search` (`DocentePolicy::index`, `search`) |
| `docentes.crear` | ❌ | ✅ | ❌ | ❌ | `POST /api/docentes` (`DocentePolicy::create`) |
| `docentes.editar` | ❌ | ✅ | ❌ | ❌ | `PUT /api/docentes/{docente}` (`DocentePolicy::update`) |
| `docentes.cambiar-estado` | ❌ | ✅ | ❌ | ❌ | `POST /api/docentes/{docente}/cambiar-estado` (`DocentePolicy::cambiarEstado`) |
| `docentes.ver-historial` | ✅ | ✅ | ❌ | ❌ | `GET /api/docentes/{docente}/historial-estados` (`DocentePolicy::historialEstados`) |
| `aportes.ver` | ❌ | ❌ | ✅ | ❌ | `GET /api/finanzas/estado-mes`, `GET /api/finanzas/cierres` (`AportePolicy::estadoMes`) |
| `aportes.registrar` | ❌ | ❌ | ✅ | ❌ | `POST /api/finanzas/aporte-docente`, `POST /api/finanzas/aporte-federacion` (`AportePolicy::create`) |
| `finanzas.cerrar-mes` | ❌ | ❌ | ✅ | ❌ | `POST /api/finanzas/cerrar-mes` (`AportePolicy::cerrarMes`) |
| `finanzas.ver-transparencia` | ✅ | ✅ | ✅ | ✅ | `GET /api/finanzas/transparencia-mensual`, `GET /api/finanzas/egresos/{egreso}/comprobante-ejecucion` (`EgresoPolicy::descargarComprobanteEjecucion`) |
| `finanzas.ver-saldo` | ✅ | ✅ | ✅ | ❌ | `GET /api/finanzas/saldo` (`EgresoPolicy::saldo`) |
| `egresos.ver` | ✅ | ✅ | ✅ | ❌ | `GET /api/finanzas/egresos` (`EgresoPolicy::index`) |
| `egresos.crear` | ❌ | ✅ | ✅ | ❌ | `POST /api/finanzas/egresos` (`EgresoPolicy::create`) |
| `egresos.autorizar` | ✅ | ❌ | ❌ | ❌ | `POST /api/finanzas/egresos/{egreso}/autorizar` (`EgresoPolicy::autorizar`) |
| `egresos.rechazar` | ✅ | ❌ | ❌ | ❌ | `POST /api/finanzas/egresos/{egreso}/rechazar` (`EgresoPolicy::rechazar`) |
| `egresos.ejecutar` | ❌ | ❌ | ✅ | ❌ | `POST /api/finanzas/egresos/{egreso}/ejecutar` (`EgresoPolicy::ejecutar`) |
| `documentos.ver` | ✅ | ✅ | ✅ | ✅ | `GET /api/documentos`, `GET /api/documentos/{documento}/archivo` (`DocumentoPolicy::descargarArchivo` + `scopeVisiblesPara`) |
| `documentos.ver-reservados` | ✅ | ❌* | ❌* | ❌ | Presidente ve todos los documentos reservados; *Secretario General y Hacienda ven reservados solo si su cargo está en `cargos_habilitados` |
| `documentos.crear` | ✅ | ✅ | ✅ | ❌ | `POST /api/documentos` (`DocumentoPolicy::create`) |
| `documentos.cambiar-reservado` | ✅ | ✅ | ✅ | ❌ | `POST /api/documentos/{documento}/toggle-reservado` (`DocumentoPolicy::toggleReservado`) |
| `avisos.ver` | ✅ | ✅ | ✅ | ✅ | `GET /api/avisos`, `GET /api/avisos/calendario` (filtrado de estados por rol activo en controlador) |
| `avisos.crear` | ❌ | ✅ | ❌ | ❌ | `POST /api/avisos` (`AvisoPolicy::create`) |
| `avisos.editar` | ❌ | ✅ | ❌ | ❌ | `PUT /api/avisos/{aviso}` (`AvisoPolicy::update`, además exige autoría `redactado_por === user.id`) |
| `avisos.aprobar` | ✅ | ❌ | ❌ | ❌ | `GET /api/avisos/pendientes`, `POST /api/avisos/{aviso}/aprobar` (`AvisoPolicy::pendientes`, `aprobar`) |
| `avisos.devolver` | ✅ | ❌ | ❌ | ❌ | `POST /api/avisos/{aviso}/devolver` (`AvisoPolicy::devolver`) |
| `buzon.enviar` | ❌ | ❌ | ❌ | ✅ | `POST /api/buzon`, `GET /api/buzon/mios` (`MensajeBuzonPolicy::create`, `viewOwn`) |
| `buzon.ver-todos` | ✅ | ✅ | ✅ | ❌ | `GET /api/buzon` (`MensajeBuzonPolicy::viewAny`) |
| `buzon.atender` | ✅ | ✅ | ✅ | ❌ | `POST /api/buzon/{mensajeBuzon}/atender` (`MensajeBuzonPolicy::atender`) |
| `estadisticas.ver` | ✅ | ✅ | ✅ | ❌ | `GET /api/estadisticas` (Corte 4a) |
| `auditoria.ver` | ✅ | ❌ | ❌ | ❌ | `GET /api/auditoria` y `Bitacora.tsx` (Corte 4b) |
