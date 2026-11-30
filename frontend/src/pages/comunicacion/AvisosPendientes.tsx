import React from 'react';
import { CheckCircle } from 'lucide-react';

export const AvisosPendientes: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Aprobación de Avisos</h2>
          <p className="text-secondary small mb-0">Revisión y publicación de comunicados por Presidencia.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <CheckCircle size={40} className="text-success" />
        </div>
        <h5 className="fw-semibold">Avisos Pendientes de Aprobación</h5>
        <p className="small mb-0">Bandeja de aprobación y devolución de comunicados.</p>
      </div>
    </div>
  );
};

export default AvisosPendientes;
