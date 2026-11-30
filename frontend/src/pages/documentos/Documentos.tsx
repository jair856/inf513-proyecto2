import React from 'react';
import { FolderOpen } from 'lucide-react';

export const Documentos: React.FC = () => {
  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Repositorio Documental</h2>
          <p className="text-secondary small mb-0">Actas, resoluciones y balances institucionales.</p>
        </div>
      </div>

      <div className="card shadow-sm border-0 rounded-3 p-4 text-center text-secondary">
        <div className="d-flex justify-content-center mb-2">
          <FolderOpen size={40} className="text-info" />
        </div>
        <h5 className="fw-semibold">Documentación Institucional</h5>
        <p className="small mb-0">Archivos oficiales y normativa gremial.</p>
      </div>
    </div>
  );
};

export default Documentos;
