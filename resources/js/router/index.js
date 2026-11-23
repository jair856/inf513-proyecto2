import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const roleHome = (auth) => {
  if (auth.isDocenteAfiliado) return '/mis-aportes';
  if (auth.isSecretarioHacienda) return '/finanzas/planilla-daf';
  if (auth.isSecretarioGeneral) return '/padron';
  return '/usuarios';
};

const routes = [
  {
    path: '/',
    name: 'Inicio',
    component: () => import('@/Pages/Public/InicioPublico.vue'),
    meta: { public: true },
  },
  {
    path: '/ingresar',
    alias: '/login',
    name: 'Login',
    component: () => import('@/Pages/Auth/Login.vue'),
    meta: { guest: true },
  },
  {
    path: '/verificar/:codigo?',
    redirect: '/',
  },
  {
    path: '/',
    component: () => import('@/components/AppLayout.vue'),
    meta: { auth: true },
    children: [
      // M1: Seguridad y Acceso
      {
        path: 'cambiar-clave',
        redirect: '/',
      },
      {
        path: 'usuarios',
        name: 'UsuariosRoles',
        component: () => import('@/Pages/Seguridad/UsuariosRoles.vue'),
        meta: { roles: ['presidente'] },
      },
      {
        path: 'auditoria',
        redirect: '/',
      },
      // M2: Padrón de Afiliados
      {
        path: 'padron',
        name: 'PadronAfiliados',
        component: () => import('@/Pages/Padron/PadronAfiliados.vue'),
        meta: { roles: ['presidente', 'secretario_general', 'secretario_hacienda'] },
      },
      // M3: Aportes y Finanzas
      {
        path: 'finanzas/planilla-daf',
        name: 'PlanillaDaf',
        component: () => import('@/Pages/Finanzas/PlanillaDaf.vue'),
        meta: { roles: ['secretario_hacienda'] },
      },
      {
        path: 'finanzas/egresos',
        name: 'Egresos',
        component: () => import('@/Pages/Finanzas/Egresos.vue'),
        meta: { roles: ['presidente', 'secretario_general', 'secretario_hacienda'] },
      },
      {
        path: 'mis-aportes',
        name: 'MisAportes',
        component: () => import('@/Pages/Docente/MisAportes.vue'),
        meta: { roles: ['docente_afiliado'] },
      },
      {
        path: 'certificado-qr',
        redirect: '/mis-aportes',
      },
      // M4: Gestión Documental
      {
        path: 'documentos',
        name: 'Documentos',
        component: () => import('@/Pages/Documentos/RepositorioDocumental.vue'),
      },
      // M5: Comunicación Institucional
      {
        path: 'comunicacion/redaccion',
        name: 'RedaccionAvisos',
        component: () => import('@/Pages/Comunicacion/RedaccionAvisos.vue'),
        meta: { roles: ['secretario_general'] },
      },
      {
        path: 'comunicacion/pendientes',
        name: 'AvisosPendientes',
        component: () => import('@/Pages/Comunicacion/AvisosPendientes.vue'),
        meta: { roles: ['presidente'] },
      },
      {
        path: 'mi-buzon',
        name: 'MiBuzon',
        component: () => import('@/Pages/Comunicacion/MiBuzon.vue'),
        meta: { roles: ['docente_afiliado'] },
      },
      {
        path: 'buzon',
        name: 'BandejaBuzon',
        component: () => import('@/Pages/Comunicacion/BandejaBuzon.vue'),
        meta: { roles: ['presidente', 'secretario_general', 'secretario_hacienda'] },
      },
      {
        path: 'calendario',
        name: 'Calendario',
        component: () => import('@/Pages/Docente/CalendarioInstitucional.vue'),
      },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, _from, next) => {
  const auth = useAuthStore();

  // Si hay token pero aún no se cargó el usuario en Pinia
  if (auth.token && !auth.user) {
    await auth.fetchMe();
  }

  // Si va a la raíz "/"
  if (to.path === '/') {
    if (auth.isLoggedIn) {
      return next(roleHome(auth));
    }
    return next();
  }

  // Si va a la página de login / ingresar pero ya está autenticado
  if (to.meta.guest && auth.isLoggedIn) {
    return next(roleHome(auth));
  }

  // Si la ruta es pública
  if (to.meta.public) {
    return next();
  }

  // Si la ruta requiere autenticación y no ha iniciado sesión
  if (to.meta.auth && !auth.isLoggedIn) {
    return next('/ingresar');
  }

  // Guard por rol: cada pantalla declara sus cargos permitidos en meta.roles.
  const allowedRoles = to.meta.roles;
  if (allowedRoles && !allowedRoles.includes(auth.user?.cargo)) {
    return next(roleHome(auth));
  }

  next();
});

export default router;
