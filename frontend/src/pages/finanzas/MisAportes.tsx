import React from 'react';
import { ShieldCheck } from 'lucide-react';

export const MisAportes: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Transparencia Institucional</h2>
          <p className="text-secondary small mb-0">Consulta mensual de ingresos, egresos y saldos gremiales.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <ShieldCheck size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Portal de Transparencia</h5>
        <p className="small mb-0">Información consolidada de la gestión de fondos para docentes.</p>
      </div>
    </div>
  );
};

export default MisAportes;
