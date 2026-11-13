# AGENTS.md

Reglas obligatorias para cualquier modificación futura en este proyecto.

## Stack

- **Laravel** + **Inertia.js** + **Vue 3** (`<script setup>`, Composition API) + **PostgreSQL**.

---

## Backend (laravel-patterns, php-pro, laravel-security)

- **Controladores delgados**: solo reciben la request y devuelven la respuesta Inertia. No contienen lógica de negocio.
- **Validación**: toda la validación va en `app/Http/Requests/`.
- **Lógica de negocio reutilizable**: va en `app/Actions/` o `app/Services/`.
- **Permisos**: se definen en `app/Policies/`.

---

## Seguridad y contraseñas

- El **CI es la contraseña inicial temporal** de usuarios y docentes. Se valida únicamente con `Hash::check()` y se almacena con `Hash::make()`.
- El **cambio de contraseña desde el perfil será una funcionalidad futura**. En esta fase no se implementa cambio obligatorio, invitaciones ni restablecimiento de contraseña.
- **Ni el CI ni la contraseña deben devolverse en respuestas HTTP**.
- El cambio futuro de contraseña deberá **requerir la contraseña actual y la confirmación de la nueva**.

---

## Autorización V1

- **Solo Presidente** gestiona usuarios y backups.
- **Solo Secretaría de Hacienda** crea y elimina aportes, cierra el mes y registra egresos.
- **Solo Presidente** autoriza o rechaza egresos.
- **Solo Secretaría General** registra docentes y cambia su estado de afiliación.
- **Presidente, Secretaría General y Secretaría de Hacienda** pueden buscar y listar docentes.
- **Solo Secretaría General y Presidente** consultan el historial de estados de un docente.
- **Solo Secretaría General** crea avisos y edita los propios en estado borrador o devuelto.
- **Solo Presidente** aprueba o devuelve avisos pendientes de aprobación.
- **Solo Secretaría General y Presidente** ven la bandeja, inician revisión y rechazan trámites.
- **Solo Secretaría General** resuelve certificaciones y reclamos.
- **Solo Docente Afiliado** crea y consulta sus propios trámites y aportes.
- Las notificaciones dirigidas a un cargo son visibles para ese cargo, pero **solo el destinatario directo puede marcarlas como leídas**.
- Cambiar el cargo o desactivar una cuenta **revoca todos los tokens Sanctum** del usuario afectado.
- El **último Presidente activo** no puede degradarse ni desactivarse a sí mismo.
- El CI y la contraseña **nunca** se incluyen en respuestas HTTP, tampoco dentro de relaciones anidadas.

---

## Diagramas y documentación

- Los diagramas de secuencia **DS-04, DS-06 y DS-07 no son fuente normativa** cuando contradicen los casos de uso.
- El **diagrama general no es una matriz de permisos**; asocia actores a módulos completos y sobreconcede acceso.
- Para autorización, la fuente de verdad son los casos de uso, las historias de usuario y las reglas de esta sección.

---

## Pendientes V2

- Certificado con verificación QR.
- Cierre de sesión por inactividad de 15 minutos.
- Backups automáticos programados.
- Envío real de correos de notificación.
- Pantalla de consulta de auditoría.

---

## Base de datos (supabase-postgres-best-practices)

- Consultas optimizadas para PostgreSQL.
- Uso de **Eloquent Scopes**.
- Prevención de problemas **N+1** (eager loading / `with()`).

---

## Frontend reutilizable (vue-best-practices, impeccable)

- **Componentes atómicos genéricos**: `resources/js/Components/UI/`.
- **Componentes de negocio compartidos**: `resources/js/Components/Shared/`.
- **Lógica compartida**: `resources/js/Composables/`.
- **Prohibido duplicar tablas o formularios entre páginas**: reutilizar componentes existentes.

---

## Verificación (ponytail, agent-browser)

Antes de dar por terminada una tarea:

1. Revisar el **diff** para eliminar código innecesario (cambio más pequeño posible que resuelve el tema).
2. Probar el **flujo real en el navegador** antes de considerar la tarea completa.

Antes de proponer un commit, ejecutar `php artisan test`. Las pruebas usan SQLite en memoria; nunca ejecutar migrate:fresh ni RefreshDatabase contra la base de desarrollo.