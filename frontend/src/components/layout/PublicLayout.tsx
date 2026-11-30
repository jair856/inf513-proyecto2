import React from 'react';
import { Outlet, Link, useLocation } from 'react-router-dom';
import { LogIn, Home, ArrowRight } from 'lucide-react';
import { ControlesTema } from '@/components/layout/ControlesTema';
import { Footer } from '@/components/layout/Footer';
import { BuscadorGlobal } from '@/components/busquedas/BuscadorGlobal';
import { useAuth } from '@/hooks/useAuth';

export const PublicLayout: React.FC = () => {
  const { isLoggedIn } = useAuth();
  const location = useLocation();
  const esLogin = location.pathname === '/login';

  return (
    <div className="d-flex flex-column min-vh-100 bg-body">
      {/* Header Público */}
      <header className="navbar navbar-expand bg-body border-bottom px-3 px-md-4 py-2 sticky-top shadow-sm">
        <div className="container-fluid px-0 d-flex align-items-center justify-content-between">
          {/* Logo institucional */}
          <Link to="/" className="navbar-brand d-flex align-items-center gap-2 me-3 text-decoration-none">
            <img
              src="/images/logo-horizontal.png"
              alt="Logo AUPFICH"
              style={{ maxHeight: '44px', maxWidth: '200px', objectFit: 'contain' }}
              onError={(e) => {
                const target = e.currentTarget;
                target.style.display = 'none';
              }}
            />
            <span className="fw-bold fs-5 text-primary">AUPFICH</span>
          </Link>

          {/* Buscador público (solo visible fuera de login en pantallas medianas+) */}
          {!esLogin && (
            <div className="d-none d-md-block mx-3 flex-grow-1" style={{ maxWidth: '380px' }}>
              <BuscadorGlobal esPublico />
            </div>
          )}

          {/* Acciones y controles */}
          <div className="d-flex align-items-center gap-2 gap-md-3">
            <ControlesTema />

            {isLoggedIn ? (
              <Link
                to="/dashboard"
                className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3"
              >
                <span>Ir al Sistema</span>
                <ArrowRight size={16} />
              </Link>
            ) : esLogin ? (
              <Link
                to="/"
                className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 px-3"
              >
                <Home size={16} />
                <span>Portal Público</span>
              </Link>
            ) : (
              <Link
                to="/login"
                className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3"
              >
                <LogIn size={16} />
                <span>Iniciar Sesión</span>
              </Link>
            )}
          </div>
        </div>
      </header>

      {/* Contenido Público */}
      <main className="flex-grow-1">
        <Outlet />
      </main>

      {/* Pie de Página */}
      <Footer />
    </div>
  );
};
