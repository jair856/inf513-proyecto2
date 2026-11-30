import React from 'react';
import { FileClock } from 'lucide-react';

export const Bitacora: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Bitácora de Auditoría</h2>
          <p className="text-secondary small mb-0">Registro inmutable de accesos y acciones críticas del sistema.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <FileClock size={40} className="text-secondary" />
        </div>
        <h5 className="fw-semibold">Bitácora de Acceso y Operaciones</h5>
        <p className="small mb-0">Consulta de registros de auditoría y seguridad.</p>
      </div>
    </div>
  );
};

export default Bitacora;
