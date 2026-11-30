import React from 'react';
import { Shield } from 'lucide-react';

export const UsuariosRoles: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Usuarios y Cargos</h2>
          <p className="text-secondary small mb-0">Gestión de cuentas institucionales y roles directivos.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Shield size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Administración de Usuarios</h5>
        <p className="small mb-0">Configuración de cuentas y asignación de cargos por Presidencia.</p>
      </div>
    </div>
  );
};

export default UsuariosRoles;
