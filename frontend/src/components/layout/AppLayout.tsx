import React, { useEffect, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { Sidebar } from '@/components/layout/Sidebar';
import { Navbar } from '@/components/layout/Navbar';
import { Footer } from '@/components/layout/Footer';
import { BannerCambioClave } from '@/components/common/BannerCambioClave';
import { ModalCambioPassword } from '@/components/common/ModalCambioPassword';
import { NotificacionesPushBanner } from '@/components/common/NotificacionesPushBanner';

export const AppLayout: React.FC = () => {
  const [mobileAbierto, setMobileAbierto] = useState<boolean>(false);
  const [modalClaveAbierto, setModalClaveAbierto] = useState<boolean>(false);

  useEffect(() => {
    document.body.classList.toggle('sidebar-body-lock', mobileAbierto);
    if (!mobileAbierto) return;

    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setMobileAbierto(false);
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => {
      document.body.classList.remove('sidebar-body-lock');
      window.removeEventListener('keydown', handleKeyDown);
    };
  }, [mobileAbierto]);

  return (
    <div className="d-flex min-vh-100 bg-body">
      {/* Barra Lateral Dinámica */}
      <Sidebar
        mobileAbierto={mobileAbierto}
        onCerrarMobile={() => setMobileAbierto(false)}
        onAbrirCambioPassword={() => setModalClaveAbierto(true)}
        onNavegar={() => setModalClaveAbierto(false)}
      />

      {/* Contenido Principal */}
      <div className="main-content flex-grow-1 d-flex flex-column min-vh-100 min-w-0">
        {/* Barra Superior */}
        <Navbar onToggleMobile={() => setMobileAbierto((prev) => !prev)} />

        {/* Cuerpo de la Página */}
        <main className="page-body flex-grow-1 p-3 p-md-4">
          <BannerCambioClave onAbrirModal={() => setModalClaveAbierto(true)} />
          {modalClaveAbierto ? (
            <ModalCambioPassword abierto onCerrar={() => setModalClaveAbierto(false)} />
          ) : (
            <Outlet />
          )}
        </main>

        {/* Pie de Página */}
        <Footer />
      </div>

      {/* Modal de cambio de contraseña activado desde el banner */}

      {/* Banner de invitación para notificaciones Web Push */}
      <NotificacionesPushBanner />
    </div>
  );
};
