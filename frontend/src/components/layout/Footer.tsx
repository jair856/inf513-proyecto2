import React from 'react';
import { Eye } from 'lucide-react';

interface FooterProps {
  contadorVisitas?: number | null;
}

export const Footer: React.FC<FooterProps> = ({ contadorVisitas = null }) => {
  const anioActual = new Date().getFullYear();

  return (
    <footer className="footer bg-body-tertiary border-top py-3 mt-auto">
      <div className="container-fluid px-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div className="text-secondary small">
          © {anioActual} <strong>AUPFICH</strong> — Asociación de Docentes FICCT - UAGRM. Todos los derechos reservados.
        </div>

        <div className="d-flex align-items-center gap-3">
          <div
            className="badge bg-secondary-subtle text-secondary border d-flex align-items-center gap-1 px-2 py-1"
            title="Total de visitas registradas a esta sección"
          >
            <Eye size={14} />
            <span>Visitas: <strong>{contadorVisitas !== null ? contadorVisitas : '--'}</strong></span>
          </div>
        </div>
      </div>
    </footer>
  );
};
