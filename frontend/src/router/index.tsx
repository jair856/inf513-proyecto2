import { createBrowserRouter, Navigate } from 'react-router-dom';
import { PublicLayout } from '@/components/layout/PublicLayout';
import { AppLayout } from '@/components/layout/AppLayout';
import { ProtectedRoute } from '@/router/ProtectedRoute';
import { setRouterNavigate } from '@/services/api';

import { Login } from '@/pages/auth/Login';
import { PortalPrincipal } from '@/pages/publico/PortalPrincipal';
import { Dashboard } from '@/pages/dashboard/Dashboard';
import { PadronAfiliados } from '@/pages/padron/PadronAfiliados';
import { PlanillaDaf } from '@/pages/finanzas/PlanillaDaf';
import { Egresos } from '@/pages/finanzas/Egresos';
import { MisAportes } from '@/pages/finanzas/MisAportes';
import { Documentos } from '@/pages/documentos/Documentos';
import { RedaccionAvisos } from '@/pages/comunicacion/RedaccionAvisos';
import { AvisosPendientes } from '@/pages/comunicacion/AvisosPendientes';
import { Calendario } from '@/pages/comunicacion/Calendario';
import { BandejaBuzon } from '@/pages/comunicacion/BandejaBuzon';
import { MiBuzon } from '@/pages/comunicacion/MiBuzon';
import { UsuariosRoles } from '@/pages/seguridad/UsuariosRoles';
import { Bitacora } from '@/pages/seguridad/Bitacora';

export const router = createBrowserRouter(
  [
    // Rutas Públicas
    {
      path: '/',
      element: <PublicLayout />,
      children: [
        {
          index: true,
          element: <PortalPrincipal />,
        },
        {
          path: 'login',
          element: <Login />,
        },
      ],
    },

    // Rutas Protegidas (Panel Interno)
    {
      element: (
        <ProtectedRoute>
          <AppLayout />
        </ProtectedRoute>
      ),
      children: [
        {
          path: 'dashboard',
          element: (
            <ProtectedRoute permisoRequerido="estadisticas.ver">
              <Dashboard />
            </ProtectedRoute>
          ),
        },
        {
          path: 'usuarios',
          element: (
            <ProtectedRoute permisoRequerido="usuarios.ver">
              <UsuariosRoles />
            </ProtectedRoute>
          ),
        },
        {
          path: 'auditoria',
          element: (
            <ProtectedRoute permisoRequerido="auditoria.ver">
              <Bitacora />
            </ProtectedRoute>
          ),
        },
        {
          path: 'padron',
          element: (
            <ProtectedRoute permisoRequerido="docentes.ver">
              <PadronAfiliados />
            </ProtectedRoute>
          ),
        },
        {
          path: 'finanzas/planilla-daf',
          element: (
            <ProtectedRoute permisoRequerido="aportes.ver">
              <PlanillaDaf />
            </ProtectedRoute>
          ),
        },
        {
          path: 'finanzas/egresos',
          element: (
            <ProtectedRoute permisoRequerido="egresos.ver">
              <Egresos />
            </ProtectedRoute>
          ),
        },
        {
          path: 'mis-aportes',
          element: (
            <ProtectedRoute permisoRequerido="finanzas.ver-transparencia">
              <MisAportes />
            </ProtectedRoute>
          ),
        },
        {
          path: 'documentos',
          element: (
            <ProtectedRoute permisoRequerido="documentos.ver">
              <Documentos />
            </ProtectedRoute>
          ),
        },
        {
          path: 'comunicacion/redaccion',
          element: (
            <ProtectedRoute permisoRequerido="avisos.crear">
              <RedaccionAvisos />
            </ProtectedRoute>
          ),
        },
        {
          path: 'comunicacion/pendientes',
          element: (
            <ProtectedRoute permisoRequerido="avisos.aprobar">
              <AvisosPendientes />
            </ProtectedRoute>
          ),
        },
        {
          path: 'calendario',
          element: (
            <ProtectedRoute permisoRequerido="avisos.ver">
              <Calendario />
            </ProtectedRoute>
          ),
        },
        {
          path: 'buzon',
          element: (
            <ProtectedRoute permisoRequerido="buzon.ver-todos">
              <BandejaBuzon />
            </ProtectedRoute>
          ),
        },
        {
          path: 'mi-buzon',
          element: (
            <ProtectedRoute permisoRequerido="buzon.enviar">
              <MiBuzon />
            </ProtectedRoute>
          ),
        },
      ],
    },

    // Ruta de captura para 404 / rutas desconocidas
    {
      path: '*',
      element: <Navigate to="/" replace />,
    },
  ],
  {
    basename: import.meta.env.BASE_URL,
  }
);

// Conectar router a interceptor Axios
setRouterNavigate((to: string) => {
  void router.navigate(to);
});

export default router;
