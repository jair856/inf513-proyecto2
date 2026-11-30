import React from 'react';
import { Calendar as CalendarIcon } from 'lucide-react';

export const Calendario: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Calendario Institucional</h2>
          <p className="text-secondary small mb-0">Eventos, asambleas y fechas cívicas de la asociación.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <CalendarIcon size={40} className="text-primary" />
        </div>
        <h5 className="fw-semibold">Calendario Institucional</h5>
        <p className="small mb-0">Agenda de actividades y asambleas docentes.</p>
      </div>
    </div>
  );
};

export default Calendario;
