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
