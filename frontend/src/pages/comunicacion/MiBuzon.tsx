import React from 'react';
import { MessageSquare } from 'lucide-react';

export const MiBuzon: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Mi Buzón</h2>
          <p className="text-secondary small mb-0">Envío de consultas y seguimiento de respuestas de la directiva.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <MessageSquare size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Mi Buzón de Consultas</h5>
        <p className="small mb-0">Comuníquese con la mesa directiva de AUPFICH.</p>
      </div>
    </div>
  );
};

export default MiBuzon;
