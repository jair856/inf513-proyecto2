import React from 'react';
import { Inbox } from 'lucide-react';

export const BandejaBuzon: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Bandeja del Buzón</h2>
          <p className="text-secondary small mb-0">Mensajes y solicitudes enviadas por los docentes.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <Inbox size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Buzón de Mensajes Docentes</h5>
        <p className="small mb-0">Atención de mensajes recibidos de docentes afiliados.</p>
      </div>
    </div>
  );
};

export default BandejaBuzon;
