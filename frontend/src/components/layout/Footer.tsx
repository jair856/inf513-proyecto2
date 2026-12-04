import React, { useEffect, useRef, useState } from 'react';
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
  const currentTrackingKeyRef = useRef<string | null>(null);
  const [visitas, setVisitas] = useState<number | 'error' | null>(null);

  useEffect(() => {
    const patron = resolverPatronRuta(location.pathname);
    const trackingKey = `${patron}:${location.key || location.pathname}`;
    currentTrackingKeyRef.current = trackingKey;
    setVisitas(null);

    // Guarda contra el doble disparo de React StrictMode en desarrollo
    if (lastTrackedKeyRef.current === trackingKey) {
      return;
    }
    lastTrackedKeyRef.current = trackingKey;

    void api
      .post<{ total: number }>('/visitas', { ruta: patron })
      .then(({ data }) => {
        if (
          currentTrackingKeyRef.current === trackingKey &&
          Number.isSafeInteger(data.total) &&
          data.total >= 0
        ) {
          setVisitas(data.total);
        }
      })
      .catch(() => {
        if (currentTrackingKeyRef.current === trackingKey) {
          setVisitas('error');
        }
      });
  }, [location.pathname, location.key]);

  const textoVisitas =
    visitas === null
      ? 'Cargando contador de visitas…'
      : visitas === 'error'
        ? 'Contador de visitas no disponible.'
        : `Visitas de esta página: ${new Intl.NumberFormat('es-BO').format(visitas)}`;

  return (
    <footer className="mt-auto border-top bg-body-tertiary">
      <div className="container-fluid d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 px-3 px-md-4 py-3 text-center text-sm-start">
        <span className="small text-body-secondary">© {new Date().getFullYear()} AUPFICH</span>
        <span className="small text-body-secondary" role="status" aria-live="polite" aria-atomic="true">
          {textoVisitas}
        </span>
      </div>
    </footer>
  );
};
