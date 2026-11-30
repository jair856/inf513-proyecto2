import React, { useEffect, useState, useRef } from 'react';
import { useLocation } from 'react-router-dom';
import { Eye, ShieldCheck } from 'lucide-react';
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
  const anioActual = new Date().getFullYear();
  const location = useLocation();
  const lastTrackedKeyRef = useRef<string | null>(null);
  const [contadorVisitas, setContadorVisitas] = useState<number | null>(null);

  useEffect(() => {
    const patron = resolverPatronRuta(location.pathname);
    const trackingKey = `${patron}:${location.key || location.pathname}`;

    // Guarda contra el doble disparo de React StrictMode en desarrollo
    if (lastTrackedKeyRef.current === trackingKey) {
      return;
    }
    lastTrackedKeyRef.current = trackingKey;

    let cancelado = false;
    api
      .post('/visitas', { ruta: patron })
      .then((res) => {
        if (!cancelado && res.data?.total !== undefined) {
          setContadorVisitas(res.data.total);
        }
      })
      .catch(() => {
        // En caso de fallo de red, conservar estado previo
      });

    return () => {
      cancelado = true;
    };
  }, [location.pathname, location.key]);

  return (
    <footer className="footer bg-body-tertiary border-top py-3 mt-auto">
      <div className="container-fluid px-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div className="text-secondary small d-flex align-items-center gap-1">
          <ShieldCheck size={16} className="text-primary flex-shrink-0" />
          <span>
            © {anioActual} <strong>AUPFICH</strong> — Asociación Universitaria de Profesores (FICCT - UAGRM).
          </span>
        </div>

        <div className="d-flex align-items-center gap-3">
          <div
            className="badge bg-secondary-subtle text-body border d-flex align-items-center gap-2 px-3 py-2 shadow-xs"
            title="Total de visitas registradas a esta sección (contador persistente con trigger)"
            style={{ fontSize: '0.85rem' }}
          >
            <Eye size={15} className="text-primary" />
            <span>
              Visitas a esta sección:{' '}
              <strong className="font-monospace text-primary">
                {contadorVisitas !== null ? contadorVisitas.toLocaleString('es-BO') : '...'}
              </strong>
            </span>
          </div>
        </div>
      </div>
    </footer>
  );
};
