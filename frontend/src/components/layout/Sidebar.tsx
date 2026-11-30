import React, { useEffect, useState, useCallback } from 'react';
import { NavLink } from 'react-router-dom';
import {
  LayoutDashboard,
  Shield,
  FileClock,
  Users,
  Wallet,
  Receipt,
  ShieldCheck,
  FolderOpen,
  Megaphone,
  CheckCircle,
  Calendar,
  Inbox,
  MessageSquare,
  FileText,
  LogOut,
  X,
  LucideIcon,
} from 'lucide-react';
import { api } from '@/services/api';
import { MenuItemData } from '@/types/auth';
import { useAuth } from '@/hooks/useAuth';

interface SidebarProps {
  mobileAbierto: boolean;
  onCerrarMobile: () => void;
}

const iconoMap: Record<string, LucideIcon> = {
  LayoutDashboard,
  Shield,
  FileClock,
  Users,
  Wallet,
  Receipt,
  ShieldCheck,
  FolderOpen,
  Megaphone,
  CheckCircle,
  Calendar,
  Inbox,
  MessageSquare,
};

export const Sidebar: React.FC<SidebarProps> = ({ mobileAbierto, onCerrarMobile }) => {
  const { cargoActivo, logout } = useAuth();
  const [items, setItems] = useState<MenuItemData[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);

  const cargarMenu = useCallback(async () => {
    setCargando(true);
    try {
      const res = await api.get('/menu');
      const data = res.data;
      const menuItems: MenuItemData[] = Array.isArray(data)
        ? data
        : Array.isArray(data?.items)
        ? data.items
        : [];
      setItems(menuItems);
    } catch {
      setItems([]);
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarMenu();
  }, [cargoActivo, cargarMenu]);

  const renderIcono = (nombreIcono: string) => {
    const IconComponent = iconoMap[nombreIcono] || FileText;
    return <IconComponent size={20} className="flex-shrink-0" />;
  };

  return (
    <>
      {/* Fondo oscuro móvil */}
      {mobileAbierto && (
        <div
          className="sidebar-overlay d-lg-none position-fixed top-0 start-0 w-100 h-100"
          style={{ backgroundColor: 'rgba(0, 0, 0, 0.5)', zIndex: 1040 }}
          onClick={onCerrarMobile}
        />
      )}

      <aside
        id="sidebar"
        className={`sidebar ${mobileAbierto ? 'mobile-open show' : ''}`}
        style={{
          transform: mobileAbierto ? 'translateX(0)' : undefined,
        }}
      >
        {/* Cabecera del Sidebar */}
        <div className="sidebar-brand d-flex align-items-center justify-content-between">
          <NavLink
            to="/dashboard"
            className="d-flex align-items-center gap-2 text-decoration-none"
            onClick={onCerrarMobile}
          >
            <img
              src="/images/logo-horizontal.png"
              alt="Logo AUPFICH"
              style={{ maxHeight: '42px', maxWidth: '180px', objectFit: 'contain' }}
              onError={(e) => {
                // Fallback si la imagen no carga
                const target = e.currentTarget;
                target.style.display = 'none';
              }}
            />
            <span className="brand-text d-none text-white fw-bold fs-5">AUPFICH</span>
          </NavLink>

          <button
            type="button"
            className="btn btn-sm text-white-50 d-lg-none p-1"
            onClick={onCerrarMobile}
            aria-label="Cerrar barra lateral"
          >
            <X size={22} />
          </button>
        </div>

        {/* Navegación dinámica */}
        <nav className="sidebar-nav py-3" aria-label="Menú principal de navegación">
          <div className="nav-group-label px-3 mb-2 small text-uppercase fw-bold text-white-50">
            Navegación
          </div>

          {cargando ? (
            <div className="text-center py-4 text-white-50 small">
              <div className="spinner-border spinner-border-sm me-2" role="status" />
              Cargando menú...
            </div>
          ) : !Array.isArray(items) || items.length === 0 ? (
            <div className="text-center py-3 text-white-50 small px-3">
              No hay accesos disponibles para este rol.
            </div>
          ) : (
            <ul className="list-unstyled mb-0 px-2">
              {items.map((item) => (
                <li key={item.id} className="mb-1">
                  <NavLink
                    to={item.ruta}
                    className={({ isActive }) =>
                      `nav-item d-flex align-items-center gap-3 px-3 py-2 rounded-2 text-decoration-none ${
                        isActive ? 'active fw-bold' : ''
                      }`
                    }
                    onClick={onCerrarMobile}
                  >
                    {renderIcono(item.icono)}
                    <span className="text-truncate">{item.etiqueta}</span>
                  </NavLink>
                </li>
              ))}
            </ul>
          )}
        </nav>

        {/* Pie de Barra Lateral: Botón Cerrar Sesión */}
        <div className="sidebar-footer p-3 border-top border-white-10 mt-auto">
          <button
            type="button"
            className="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 py-2"
            onClick={() => void logout()}
          >
            <LogOut size={18} />
            <span>Cerrar Sesión</span>
          </button>
        </div>
      </aside>
    </>
  );
};
