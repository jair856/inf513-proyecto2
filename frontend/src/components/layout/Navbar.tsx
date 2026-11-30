import React, { useState } from 'react';
import { Menu, ArrowLeftRight, KeyRound, LogOut, ChevronDown } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';
import { ControlesTema } from '@/components/layout/ControlesTema';
import { ModalCambioPassword } from '@/components/common/ModalCambioPassword';
import { BuscadorGlobal } from '@/components/busquedas/BuscadorGlobal';

interface NavbarProps {
  onToggleMobile: () => void;
}

const formatearNombreCargo = (cargo?: string | null): string => {
  if (!cargo) return 'Usuario';
  switch (cargo) {
    case 'presidente':
      return 'Presidente';
    case 'secretario_general':
      return 'Secretario/a General';
    case 'secretario_hacienda':
      return 'Secretario/a de Hacienda';
    case 'docente_afiliado':
      return 'Docente Afiliado';
    default:
      return cargo.replace(/_/g, ' ');
  }
};

export const Navbar: React.FC<NavbarProps> = ({ onToggleMobile }) => {
  const { user, cargoActivo, hasDirectivaRole, isDocenteAfiliado, switchRole, logout } = useAuth();
  const [modalPasswordAbierto, setModalPasswordAbierto] = useState<boolean>(false);
  const [cambiandoRol, setCambiandoRol] = useState<boolean>(false);
  const [menuUsuarioAbierto, setMenuUsuarioAbierto] = useState<boolean>(false);

  const initial = user?.name ? user.name.charAt(0).toUpperCase() : 'U';

  const handleSwitchRol = async () => {
    if (!user || cambiandoRol) return;
    setCambiandoRol(true);
    try {
      if (isDocenteAfiliado) {
        // Volver a cargo directivo
        const destino = user.cargo_institucional || 'presidente';
        await switchRole(destino);
      } else {
        // Cambiar a modo docente
        await switchRole('docente_afiliado');
      }
    } catch {
      // Ignorar si hay error
    } finally {
      setCambiandoRol(false);
    }
  };

  return (
    <>
      <header className="topbar d-flex align-items-center justify-content-between px-3 px-md-4 py-2 bg-body border-bottom sticky-top shadow-sm">
        {/* Izquierda: Botón Menú Móvil + Título */}
        <div className="d-flex align-items-center gap-3">
          <button
            type="button"
            className="btn btn-outline-secondary btn-sm d-lg-none d-flex align-items-center justify-content-center p-2"
            onClick={onToggleMobile}
            aria-label="Abrir menú"
          >
            <Menu size={20} />
          </button>
          <div className="d-none d-sm-block">
            <span className="fw-semibold text-primary" style={{ fontSize: '1.05rem' }}>
              Sistema Institucional AUPFICH
            </span>
          </div>
        </div>

        {/* Centro: Buscador Global (visible en medianas y grandes pantallas) */}
        <div className="d-none d-md-block mx-3 flex-grow-1" style={{ maxWidth: '420px' }}>
          <BuscadorGlobal />
        </div>

        {/* Derecha: Acciones, Switch Rol, Controles Tema, Perfil */}
        <div className="d-flex align-items-center gap-2 gap-md-3">
          {/* Controles de tema y accesibilidad */}
          <ControlesTema />

          {/* Botón de cambio de rol para directivos */}
          {hasDirectivaRole && (
            <button
              type="button"
              className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 px-2 px-md-3 py-1"
              onClick={handleSwitchRol}
              disabled={cambiandoRol}
              title={
                isDocenteAfiliado
                  ? `Cambiar a rol ${formatearNombreCargo(user?.cargo_institucional)}`
                  : 'Cambiar a Modo Docente Afiliado'
              }
            >
              <ArrowLeftRight size={15} />
              <span className="d-none d-md-inline">
                {isDocenteAfiliado
                  ? formatearNombreCargo(user?.cargo_institucional)
                  : 'Modo Docente'}
              </span>
            </button>
          )}

          {/* Menú de Usuario */}
          <div className="position-relative">
            <button
              type="button"
              className="btn btn-sm d-flex align-items-center gap-2 p-1 border rounded-pill bg-body-tertiary"
              onClick={() => setMenuUsuarioAbierto(!menuUsuarioAbierto)}
              aria-expanded={menuUsuarioAbierto}
              aria-label="Menú de cuenta de usuario"
            >
              <div
                className="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                style={{ width: '32px', height: '32px', fontSize: '0.9rem' }}
              >
                {initial}
              </div>
              <div className="d-none d-md-flex flex-column text-start pe-2" style={{ lineHeight: '1.2' }}>
                <span className="fw-semibold small text-truncate" style={{ maxWidth: '140px' }}>
                  {user?.name || 'Usuario'}
                </span>
                <span className="text-secondary" style={{ fontSize: '0.72rem' }}>
                  {formatearNombreCargo(cargoActivo)}
                </span>
              </div>
              <ChevronDown size={14} className="text-secondary d-none d-md-block pe-1" />
            </button>

            {menuUsuarioAbierto && (
              <>
                <div
                  className="position-fixed top-0 start-0 w-100 h-100"
                  style={{ zIndex: 1040 }}
                  onClick={() => setMenuUsuarioAbierto(false)}
                />
                <div
                  className="dropdown-menu dropdown-menu-end show position-absolute end-0 mt-2 shadow-lg border rounded-3 p-2"
                  style={{ zIndex: 1050, minWidth: '220px' }}
                >
                  <div className="px-3 py-2 border-bottom mb-1">
                    <div className="fw-bold text-truncate">{user?.name}</div>
                    <div className="small text-secondary text-truncate">{user?.email}</div>
                    <div className="badge bg-primary-subtle text-primary border border-primary-subtle mt-1">
                      {formatearNombreCargo(cargoActivo)}
                    </div>
                  </div>

                  <button
                    type="button"
                    className="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2"
                    onClick={() => {
                      setMenuUsuarioAbierto(false);
                      setModalPasswordAbierto(true);
                    }}
                  >
                    <KeyRound size={16} className="text-secondary" />
                    <span>Cambiar contraseña</span>
                  </button>

                  <div className="dropdown-divider my-1" />

                  <button
                    type="button"
                    className="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2 text-danger"
                    onClick={() => {
                      setMenuUsuarioAbierto(false);
                      void logout();
                    }}
                  >
                    <LogOut size={16} />
                    <span>Cerrar sesión</span>
                  </button>
                </div>
              </>
            )}
          </div>
        </div>
      </header>

      {/* Modal voluntario de cambio de contraseña */}
      <ModalCambioPassword
        abierto={modalPasswordAbierto}
        onCerrar={() => setModalPasswordAbierto(false)}
      />
    </>
  );
};
