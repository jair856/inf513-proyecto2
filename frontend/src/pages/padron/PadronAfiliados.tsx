import React from 'react';
import { Users } from 'lucide-react';

export const PadronAfiliados: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Padrón de Afiliados</h2>
          <p className="text-secondary small mb-0">Gestión de docentes afiliados a la asociación.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Users size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Módulo de Padrón Docente</h5>
        <p className="small mb-0">Cargando registros del padrón...</p>
      </div>
    </div>
  );
};

export default PadronAfiliados;
