import React from 'react';
import { Megaphone } from 'lucide-react';

export const RedaccionAvisos: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Redacción de Avisos</h2>
          <p className="text-secondary small mb-0">Creación y edición de comunicados institucionales.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Megaphone size={40} className="text-warning" />
        </div>
        <h5 className="fw-semibold">Redacción de Avisos</h5>
        <p className="small mb-0">Gestión de comunicados oficiales para la asamblea docente.</p>
      </div>
    </div>
  );
};

export default RedaccionAvisos;
