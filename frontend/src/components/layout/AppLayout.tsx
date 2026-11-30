import React, { useState } from 'react';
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

  return (
    <div className="d-flex min-vh-100 bg-body">
      {/* Barra Lateral Dinámica */}
      <Sidebar
        mobileAbierto={mobileAbierto}
        onCerrarMobile={() => setMobileAbierto(false)}
      />

      {/* Contenido Principal */}
      <div className="main-content flex-grow-1 d-flex flex-column min-vh-100">
        {/* Barra Superior */}
        <Navbar onToggleMobile={() => setMobileAbierto((prev) => !prev)} />

        {/* Cuerpo de la Página */}
        <main className="page-body flex-grow-1 p-3 p-md-4">
          <BannerCambioClave onAbrirModal={() => setModalClaveAbierto(true)} />
          <Outlet />
        </main>

        {/* Pie de Página */}
        <Footer />
      </div>

      {/* Modal de cambio de contraseña activado desde el banner */}
      <ModalCambioPassword
        abierto={modalClaveAbierto}
        onCerrar={() => setModalClaveAbierto(false)}
      />

      {/* Banner de invitación para notificaciones Web Push */}
      <NotificacionesPushBanner />
    </div>
  );
};
