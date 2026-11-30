import React from 'react';
import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from '@/hooks/useAuth';

interface ProtectedRouteProps {
  children: React.ReactNode;
  permisoRequerido?: string;
}

export const ProtectedRoute: React.FC<ProtectedRouteProps> = ({
  children,
  permisoRequerido,
}) => {
  const { isLoggedIn, isLoading, puede } = useAuth();
  const location = useLocation();

  if (isLoading) {
    return (
      <div className="d-flex align-items-center justify-content-center min-vh-50 py-5">
        <div className="text-center">
          <div className="spinner-border text-primary mb-2" role="status">
            <span className="visually-hidden">Cargando...</span>
          </div>
          <div className="text-secondary small">Verificando credenciales...</div>
        </div>
      </div>
    );
  }

  if (!isLoggedIn) {
    return <Navigate to="/login" state={{ from: location }} replace />;
  }

  if (permisoRequerido && !puede(permisoRequerido)) {
    // Si no tiene el permiso requerido por la ruta, redirigir a dashboard o mis-aportes
    return <Navigate to="/dashboard" replace />;
  }

  return <>{children}</>;
};
