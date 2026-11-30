import React from 'react';
import { Link } from 'react-router-dom';
import { LogIn, FileText, Megaphone, ShieldCheck, ArrowRight } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';

export const PortalPrincipal: React.FC = () => {
  const { isLoggedIn } = useAuth();

  return (
    <div className="portal-principal">
      {/* Hero Section */}
      <section className="py-5 bg-primary-subtle text-center border-bottom">
        <div className="container py-4">
          <div className="d-flex justify-content-center mb-3">
            <img
              src="/images/logo-emblema.png"
              alt="Emblema AUPFICH"
              style={{ maxHeight: '90px', maxWidth: '90px', objectFit: 'contain' }}
              onError={(e) => {
                const target = e.currentTarget;
                target.style.display = 'none';
              }}
            />
          </div>
          <h1 className="fw-bold display-6 text-primary mb-2">
            Asociación Universitaria de Profesores de la FICH
          </h1>
          <p className="lead text-secondary mx-auto mb-4" style={{ maxWidth: '680px' }}>
            Facultad Integral del Chaco — Universidad Autónoma Gabriel René Moreno (UAGRM).
            Compromiso gremial, transparencia institucional y servicio docente.
          </p>

          <div className="d-flex justify-content-center gap-3">
            {isLoggedIn ? (
              <Link to="/dashboard" className="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2">
                <span>Ir al Panel de Gestión</span>
                <ArrowRight size={18} />
              </Link>
            ) : (
              <Link to="/login" className="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2">
                <LogIn size={18} />
                <span>Ingresar al Sistema</span>
              </Link>
            )}
          </div>
        </div>
      </section>

      {/* Secciones Informativas */}
      <section className="py-5">
        <div className="container">
          <div className="row g-4">
            <div className="col-md-4">
              <div className="card h-100 border rounded-3 shadow-sm p-3">
                <div className="card-body">
                  <div
                    className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary mb-3"
                    style={{ width: '48px', height: '48px' }}
                  >
                    <ShieldCheck size={24} />
                  </div>
                  <h5 className="card-title fw-bold">Transparencia Gremial</h5>
                  <p className="card-text text-secondary small">
                    Consulte mes a mes la recaudación de aportes, egresos autorizados y saldos institucionales con respaldos auditables.
                  </p>
                </div>
              </div>
            </div>

            <div className="col-md-4">
              <div className="card h-100 border rounded-3 shadow-sm p-3">
                <div
                  className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary mb-3"
                  style={{ width: '48px', height: '48px' }}
                >
                  <FileText size={24} />
                </div>
                <h5 className="card-title fw-bold">Repositorio Documental</h5>
                <p className="card-text text-secondary small">
                  Acceso a actas, resoluciones de asamblea y balances institucionales aprobados por la directiva docente.
                </p>
              </div>
            </div>

            <div className="col-md-4">
              <div className="card h-100 border rounded-3 shadow-sm p-3">
                <div
                  className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary mb-3"
                  style={{ width: '48px', height: '48px' }}
                >
                  <Megaphone size={24} />
                </div>
                <h5 className="card-title fw-bold">Comunicación Directa</h5>
                <p className="card-text text-secondary small">
                  Avisos oficiales, calendario de asambleas y buzón institucional para consultas y sugerencias docentes.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
};
