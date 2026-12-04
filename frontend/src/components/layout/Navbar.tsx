import React, { useEffect, useState } from 'react';
import { Menu, ArrowLeftRight, LogOut, ChevronDown, Bell, Trash2 } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';
import { api } from '@/services/api';
import { useNavigate } from 'react-router-dom';
import { ControlesTema } from '@/components/layout/ControlesTema';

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
  const { user, cargoActivo, roles, switchRole, logout, puede } = useAuth();
  const navigate = useNavigate();
  const [cambiandoRol, setCambiandoRol] = useState<boolean>(false);
  const [menuUsuarioAbierto, setMenuUsuarioAbierto] = useState<boolean>(false);
  const [menuNotificaciones, setMenuNotificaciones] = useState(false);
  const [notificaciones, setNotificaciones] = useState<Array<{id:number; titulo:string; mensaje:string; enlace?:string|null; leido:boolean}>>([]);
  const [noLeidas, setNoLeidas] = useState(0);

  useEffect(() => {
    let activo = true;
    const cargar = async () => {
      try {
        const res = await api.get('/notificaciones');
        if (activo) {
          setNotificaciones(res.data.notificaciones || []);
          setNoLeidas(res.data.no_leidas || 0);
        }
      } catch { /* conserva la navegación aunque las notificaciones no respondan */ }
    };
    void cargar();
    const timer = window.setInterval(() => void cargar(), 60000);
    return () => { activo = false; window.clearInterval(timer); };
  }, [cargoActivo, user?.id]);

  const abrirNotificacion = async (n: (typeof notificaciones)[number]) => {
    if (!n.leido) await api.post(`/notificaciones/${n.id}/leer`).catch(() => undefined);
    setMenuNotificaciones(false);
    void navigate(n.enlace || (puede('estadisticas.ver') ? '/dashboard' : '/mis-aportes'));
  };

  const limpiarRevisadas = async () => {
    try {
      await api.delete('/notificaciones/leidas');
      setNotificaciones((actuales) => actuales.filter((notificacion) => !notificacion.leido));
    } catch {
      // Si falla el servidor, se conservan las notificaciones en pantalla.
    }
  };

  const initial = user?.name ? user.name.charAt(0).toUpperCase() : 'U';
  const rolAlternativo = roles.find((rol) => rol !== cargoActivo);

  const handleSwitchRol = async () => {
    if (!rolAlternativo || cambiandoRol) return;
    setCambiandoRol(true);
    try {
      await switchRole(rolAlternativo);
    } catch {
      // Ignorar si hay error
    } finally {
      setCambiandoRol(false);
    }
  };

  return (
    <>
      <header className="topbar d-flex align-items-center justify-content-between gap-2 px-2 px-sm-3 px-md-4 py-2 bg-body border-bottom sticky-top shadow-sm">
        {/* Izquierda: Botón Menú Móvil */}
        <div className="d-flex align-items-center flex-shrink-0">
          <button
            type="button"
            className="btn btn-outline-secondary btn-sm d-lg-none d-flex align-items-center justify-content-center"
            style={{ minWidth: '40px', minHeight: '40px', padding: 0 }}
            onClick={onToggleMobile}
            aria-label="Abrir menú"
          >
            <Menu size={20} />
          </button>
        </div>

        {/* Derecha: Acciones, Switch Rol, Perfil */}
        <div className="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 ms-auto flex-nowrap">
          <ControlesTema />
          <div className="position-relative">
            <button
              type="button"
              className="btn btn-sm btn-outline-secondary position-relative d-flex align-items-center justify-content-center"
              style={{ width: '36px', height: '36px', padding: 0 }}
              aria-label={`Notificaciones, ${noLeidas} sin leer`}
              onClick={() => setMenuNotificaciones((abierto) => !abierto)}
            >
              <Bell size={18} />
              {noLeidas > 0 && <span className="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{noLeidas > 99 ? '99+' : noLeidas}</span>}
            </button>
            {menuNotificaciones && <div className="dropdown-menu dropdown-menu-end navbar-dropdown-panel show position-absolute end-0 mt-2 shadow border p-2" style={{ zIndex: 1060, width: 'min(360px, calc(100vw - 24px))' }}>
              <div className="d-flex align-items-center justify-content-between px-2 py-1">
                <span className="fw-bold">Notificaciones</span>
                {notificaciones.some((notificacion) => notificacion.leido) && (
                  <button type="button" className="btn btn-sm btn-outline-secondary py-1 px-2" title="Limpiar notificaciones revisadas" aria-label="Limpiar notificaciones revisadas" onClick={() => void limpiarRevisadas()}>
                    <Trash2 size={14} />
                  </button>
                )}
              </div>
              {notificaciones.length === 0 ? <div className="small text-secondary px-2 py-3">No tienes notificaciones.</div> : notificaciones.map((n) => <button key={n.id} type="button" className={`dropdown-item text-wrap rounded-2 ${n.leido ? '' : 'bg-primary-subtle'}`} onClick={() => void abrirNotificacion(n)}><span className="fw-semibold d-block">{n.titulo}</span><span className="small text-secondary">{n.mensaje}</span></button>)}
            </div>}
          </div>

          {/* Botón de cambio de rol para directivos */}
          {rolAlternativo && (
            <button
              type="button"
              className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 px-2 px-md-3 py-1 flex-shrink-0"
              onClick={handleSwitchRol}
              disabled={cambiandoRol}
              title={`Cambiar a ${formatearNombreCargo(rolAlternativo)}`}
              aria-label={`Cambiar a ${formatearNombreCargo(rolAlternativo)}`}
            >
              <ArrowLeftRight size={15} />
              <span className="d-inline d-sm-none">Rol</span>
              <span className="d-none d-sm-inline">Cambiar a {formatearNombreCargo(rolAlternativo)}</span>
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
                <button
                  type="button"
                  tabIndex={-1}
                  aria-label="Cerrar menú de usuario"
                  className="position-fixed top-0 start-0 w-100 h-100 border-0 bg-transparent p-0"
                  style={{ zIndex: 1040, cursor: 'default' }}
                  onClick={() => setMenuUsuarioAbierto(false)}
                />
                <div
                  className="dropdown-menu dropdown-menu-end navbar-dropdown-panel show position-absolute end-0 mt-2 shadow-lg border rounded-3 p-2"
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

    </>
  );
};
