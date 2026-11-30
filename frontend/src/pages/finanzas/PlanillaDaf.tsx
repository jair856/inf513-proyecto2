import React from 'react';
import { Wallet } from 'lucide-react';

export const PlanillaDaf: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Planilla DAF y Cierre de Mes</h2>
          <p className="text-secondary small mb-0">Gestión de aportes institucionales y consolidación de saldos.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Wallet size={40} className="text-success" />
        </div>
        <h5 className="fw-semibold">Planilla DAF</h5>
        <p className="small mb-0">Módulo financiero de Secretaría de Hacienda.</p>
      </div>
    </div>
  );
};

export default PlanillaDaf;
