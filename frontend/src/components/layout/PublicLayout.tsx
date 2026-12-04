import React from 'react';
import { Outlet, Link, useLocation } from 'react-router-dom';
import { LogIn, Home, ArrowRight } from 'lucide-react';
import { Footer } from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import { ControlesTema } from '@/components/layout/ControlesTema';
import { BuscadorGlobal } from '@/components/busquedas/BuscadorGlobal';

export const PublicLayout: React.FC = () => {
  const { isLoggedIn, puede } = useAuth();
  const location = useLocation();
  const esLogin = location.pathname === '/login';

  return (
    <div className="d-flex flex-column min-vh-100 bg-body">
      {/* Header Público */}
      <header className="navbar navbar-expand bg-body border-bottom px-2 px-sm-3 px-md-4 py-2 sticky-top shadow-sm">
        <div className="container-fluid px-0 d-flex align-items-center justify-content-between gap-2">
          {/* Logo institucional */}
          <Link to="/" className="navbar-brand d-flex align-items-center gap-2 me-1 me-sm-3 text-decoration-none">
            <img
              src="/images/logo-horizontal.png"
              alt="Logo AUPFICH"
              className="public-brand-logo"
              style={{ maxHeight: '44px', maxWidth: '200px', objectFit: 'contain' }}
              onError={(e) => {
                const target = e.currentTarget;
                target.style.display = 'none';
              }}
            />
            <span className="fw-bold fs-5 text-primary d-none d-sm-inline">AUPFICH</span>
          </Link>

          {!esLogin && (
            <div className="d-none d-md-block mx-3 flex-grow-1" style={{ maxWidth: '380px' }}>
              <BuscadorGlobal esPublico />
            </div>
          )}

          {/* Acciones y controles */}
          <div className="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 flex-shrink-0">
            <ControlesTema />
            {isLoggedIn ? (
              <Link
                to={puede('estadisticas.ver') ? '/dashboard' : '/mis-aportes'}
                className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-2 px-sm-3"
                aria-label="Ir al Sistema"
              >
                <span className="d-none d-sm-inline">Ir al Sistema</span>
                <ArrowRight size={16} />
              </Link>
            ) : esLogin ? (
              <Link
                to="/"
                className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 px-2 px-sm-3"
                aria-label="Portal Público"
              >
                <Home size={16} />
                <span className="d-none d-sm-inline">Portal Público</span>
              </Link>
            ) : (
              <Link
                to="/login"
                className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-2 px-sm-3"
                aria-label="Iniciar Sesión"
              >
                <LogIn size={16} />
                <span className="d-none d-sm-inline">Iniciar Sesión</span>
              </Link>
            )}
          </div>
        </div>
      </header>

      {/* Buscador público accesible en móviles */}
      {!esLogin && (
        <div className="d-md-none bg-body border-bottom px-3 py-2">
          <BuscadorGlobal esPublico anchoMaximo="100%" />
        </div>
      )}

      {/* Contenido Público */}
      <main className="flex-grow-1">
        <Outlet />
      </main>

      {/* Pie de Página */}
      <Footer />
    </div>
  );
};
