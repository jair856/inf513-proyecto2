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
  KeyRound,
  X,
  LucideIcon,
} from 'lucide-react';
import { api } from '@/services/api';
import { MenuItemData } from '@/types/auth';
import { useAuth } from '@/hooks/useAuth';

interface SidebarProps {
  mobileAbierto: boolean;
  onCerrarMobile: () => void;
  onAbrirCambioPassword: () => void;
  onNavegar: () => void;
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

export const Sidebar: React.FC<SidebarProps> = ({
  mobileAbierto,
  onCerrarMobile,
  onAbrirCambioPassword,
  onNavegar,
}) => {
  const { cargoActivo, puede } = useAuth();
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
        <button
          type="button"
          tabIndex={-1}
          aria-label="Cerrar menú lateral"
          className="sidebar-overlay d-lg-none position-fixed top-0 start-0 w-100 h-100 border-0 p-0"
          style={{ backgroundColor: 'rgba(0, 0, 0, 0.5)' }}
          onClick={onCerrarMobile}
        />
      )}

      <aside
        id="sidebar"
        aria-label="Navegación lateral"
        className={`sidebar ${mobileAbierto ? 'mobile-open show' : ''}`}
      >
        {/* Cabecera del Sidebar */}
        <div className="sidebar-brand d-flex align-items-center justify-content-between">
          <NavLink
            to={puede('estadisticas.ver') ? '/dashboard' : '/mis-aportes'}
            className="d-flex align-items-center gap-2 text-decoration-none"
            onClick={onCerrarMobile}
          >
            <img
              src="/images/logo-horizontal.png"
              alt="Logo AUPFICH"
              className="sidebar-logo"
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
            className="btn btn-sm text-white d-lg-none d-inline-flex align-items-center justify-content-center flex-shrink-0 border-0 p-2"
            style={{ minWidth: '40px', minHeight: '40px' }}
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
          ) : (
            <ul className="list-unstyled mb-0 px-2">
              {!Array.isArray(items) || items.length === 0 ? (
                <li className="text-center py-3 text-white-50 small px-3">
                  No hay accesos disponibles para este rol.
                </li>
              ) : items.map((item) => (
                <li key={item.id} className="mb-1">
                  <NavLink
                    to={item.ruta}
                    className={({ isActive }) =>
                      `nav-item d-flex align-items-center gap-3 px-3 py-2 rounded-2 text-decoration-none ${
                        isActive ? 'active fw-bold' : ''
                      }`
                    }
                    onClick={() => {
                      onNavegar();
                      onCerrarMobile();
                    }}
                  >
                    {renderIcono(item.icono)}
                    <span className="sidebar-item-label">{item.etiqueta}</span>
                  </NavLink>
                </li>
              ))}
              <li className="mb-1">
                <button
                  type="button"
                  className="nav-item d-flex align-items-center gap-3 px-3 py-2 rounded-2 text-decoration-none w-100 border-0 bg-transparent text-white"
                  onClick={() => {
                    onAbrirCambioPassword();
                    onCerrarMobile();
                  }}
                >
                  <KeyRound size={20} className="flex-shrink-0" />
                  <span className="sidebar-item-label">Cambiar contraseña</span>
                </button>
              </li>
            </ul>
          )}
        </nav>

        {/* Pie de Barra Lateral: Botón Cerrar Sesión */}
      </aside>
    </>
  );
};
