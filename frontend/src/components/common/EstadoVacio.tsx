import React from 'react';
import { Inbox } from 'lucide-react';

interface EstadoVacioProps {
  icono?: React.ReactNode;
  titulo: string;
  explicacion?: string;
  textoBoton?: string;
  onAccion?: () => void;
}

export const EstadoVacio: React.FC<EstadoVacioProps> = ({
  icono,
  titulo,
  explicacion,
  textoBoton,
  onAccion,
}) => {
  return (
    <div className="text-center py-5 px-3">
      <div
        className="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary mb-3 p-3"
        style={{ width: '64px', height: '64px' }}
      >
        {icono || <Inbox size={32} />}
      </div>
      <h5 className="fw-semibold text-secondary mb-2">{titulo}</h5>
      {explicacion && (
        <p className="text-muted mx-auto mb-3" style={{ maxWidth: '420px', fontSize: '0.95rem' }}>
          {explicacion}
        </p>
      )}
      {textoBoton && onAccion && (
        <button type="button" className="btn btn-primary btn-sm px-3" onClick={onAccion}>
          {textoBoton}
        </button>
      )}
    </div>
  );
};
