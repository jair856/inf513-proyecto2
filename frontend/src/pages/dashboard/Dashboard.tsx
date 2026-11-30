import React from 'react';
import { Users, Receipt, Wallet, FileText } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';

export const Dashboard: React.FC = () => {
  const { user, cargoActivo } = useAuth();

  return (
    <div className="container-fluid">
      <div className="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 className="fw-bold mb-1">Dashboard Principal</h2>
          <p className="text-secondary small mb-0">
            Bienvenido al sistema institucional, <strong>{user?.name}</strong>.
          </p>
        </div>
        <span className="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
          Rol activo: {cargoActivo}
        </span>
      </div>

      <div className="row g-3 mb-4">
        <div className="col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 p-3">
            <div className="d-flex align-items-center gap-3">
              <div className="rounded-circle p-3 bg-primary-subtle text-primary">
                <Users size={24} />
              </div>
              <div>
                <div className="text-secondary small">Padrón Docente</div>
                <h4 className="fw-bold mb-0">Docentes</h4>
              </div>
            </div>
          </div>
        </div>

        <div className="col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 p-3">
            <div className="d-flex align-items-center gap-3">
              <div className="rounded-circle p-3 bg-success-subtle text-success">
                <Wallet size={24} />
              </div>
              <div>
                <div className="text-secondary small">Aportes DAF</div>
                <h4 className="fw-bold mb-0">Planilla</h4>
              </div>
            </div>
          </div>
        </div>

        <div className="col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 p-3">
            <div className="d-flex align-items-center gap-3">
              <div className="rounded-circle p-3 bg-warning-subtle text-warning">
                <Receipt size={24} />
              </div>
              <div>
                <div className="text-secondary small">Egresos</div>
                <h4 className="fw-bold mb-0">Finanzas</h4>
              </div>
            </div>
          </div>
        </div>

        <div className="col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 p-3">
            <div className="d-flex align-items-center gap-3">
              <div className="rounded-circle p-3 bg-info-subtle text-info">
                <FileText size={24} />
              </div>
              <div>
                <div className="text-secondary small">Documentos</div>
                <h4 className="fw-bold mb-0">Repositorio</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;
