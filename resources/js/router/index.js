import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const routes = [
  {
    path: '/login',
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
      {
        path: '',
        name: 'Home',
        redirect: () => {
          const auth = useAuthStore();
          if (auth.isDocenteAfiliado) return '/mis-aportes';
          if (auth.isSecretarioHacienda) return '/finanzas/planilla-daf';
          if (auth.isSecretarioGeneral) return '/padron';
          return '/usuarios';
        },
      },
      // M1: Seguridad y Acceso
      {
        path: 'cambiar-clave',
        redirect: '/',
      },
      {
        path: 'usuarios',
        name: 'UsuariosRoles',
        component: () => import('@/Pages/Seguridad/UsuariosRoles.vue'),
      },
      {
        path: 'backups',
        name: 'Backups',
        component: () => import('@/Pages/Seguridad/Backups.vue'),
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
      },
      // M3: Aportes y Finanzas
      {
        path: 'finanzas/planilla-daf',
        name: 'PlanillaDaf',
        component: () => import('@/Pages/Finanzas/PlanillaDaf.vue'),
      },
      {
        path: 'finanzas/egresos',
        name: 'Egresos',
        component: () => import('@/Pages/Finanzas/Egresos.vue'),
      },
      {
        path: 'mis-aportes',
        name: 'MisAportes',
        component: () => import('@/Pages/Docente/MisAportes.vue'),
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
      },
      {
        path: 'comunicacion/pendientes',
        name: 'AvisosPendientes',
        component: () => import('@/Pages/Comunicacion/AvisosPendientes.vue'),
      },
      {
        path: 'calendario',
        name: 'Calendario',
        component: () => import('@/Pages/Docente/CalendarioInstitucional.vue'),
      },
      // M6: Trámites Gremiales
      {
        path: 'mis-tramites',
        name: 'MisTramites',
        component: () => import('@/Pages/Tramites/MisTramites.vue'),
      },
      {
        path: 'tramites/bandeja',
        name: 'BandejaTramites',
        component: () => import('@/Pages/Tramites/BandejaTramites.vue'),
      },
    ],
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

  // Si la ruta es pública
  if (to.meta.public) {
    return next();
  }

  // Si la ruta requiere autenticación y no ha iniciado sesión
  if (to.meta.auth && !auth.isLoggedIn) {
    return next('/login');
  }

  // Si va al login pero ya inició sesión
  if (to.meta.guest && auth.isLoggedIn) {
    return next('/');
  }

  // Planilla DAF y cierre de mes habilitado para Secretario/a de Hacienda y Secretario/a General
  if (to.path.includes('/finanzas/planilla-daf') && !auth.isSecretarioHacienda && !auth.isSecretarioGeneral) {
    if (auth.isPresidente) {
      return next('/finanzas/egresos');
    }
    if (auth.isDocenteAfiliado) {
      return next('/mis-aportes');
    }
    return next('/');
  }

  next();
});

export default router;
