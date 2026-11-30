import React from 'react';
import { Receipt } from 'lucide-react';

export const Egresos: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Egresos y Comprobantes</h2>
          <p className="text-secondary small mb-0">Solicitudes, autorizaciones y ejecución de egresos.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Receipt size={40} className="text-warning" />
        </div>
        <h5 className="fw-semibold">Gestión de Egresos</h5>
        <p className="small mb-0">Módulo de control de egresos y ejecución presupuestaria.</p>
      </div>
    </div>
  );
};

export default Egresos;
