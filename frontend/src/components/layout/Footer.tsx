import React, { useEffect, useRef } from 'react';
import { useLocation } from 'react-router-dom';
import { api } from '@/services/api';

const resolverPatronRuta = (pathname: string): string => {
  if (pathname === '' || pathname === '/') return '/';
  if (pathname === '/login') return '/login';
  if (pathname.startsWith('/finanzas/planilla-daf')) return '/finanzas/planilla-daf';
  if (pathname.startsWith('/finanzas/egresos')) return '/finanzas/egresos';
  if (pathname.startsWith('/mis-aportes')) return '/mis-aportes';
  if (pathname.startsWith('/comunicacion/redaccion')) return '/comunicacion/redaccion';
  if (pathname.startsWith('/comunicacion/pendientes')) return '/comunicacion/pendientes';
  if (pathname.startsWith('/mi-buzon')) return '/mi-buzon';
  if (pathname.startsWith('/buzon')) return '/buzon';
  if (pathname.startsWith('/calendario')) return '/calendario';
  if (pathname.startsWith('/documentos')) return '/documentos';
  if (pathname.startsWith('/padron')) return '/padron';
  if (pathname.startsWith('/usuarios')) return '/usuarios';
  if (pathname.startsWith('/auditoria')) return '/auditoria';
  if (pathname.startsWith('/dashboard')) return '/dashboard';
  return '/';
};

export const Footer: React.FC = () => {
  const location = useLocation();
  const lastTrackedKeyRef = useRef<string | null>(null);

  useEffect(() => {
    const patron = resolverPatronRuta(location.pathname);
    const trackingKey = `${patron}:${location.key || location.pathname}`;

    // Guarda contra el doble disparo de React StrictMode en desarrollo
    if (lastTrackedKeyRef.current === trackingKey) {
      return;
    }
    lastTrackedKeyRef.current = trackingKey;

    void api.post('/visitas', { ruta: patron }).catch(() => {
      // En caso de fallo de red, silenciar
    });
  }, [location.pathname, location.key]);

  return null;
};
