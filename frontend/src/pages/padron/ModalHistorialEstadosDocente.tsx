import React, { useState, useEffect, useCallback } from 'react';
import { History, ArrowRight, Loader2, Calendar } from 'lucide-react';
import { api } from '@/services/api';
import { DocenteItem } from '@/components/busquedas/BuscadorDocente';
import { useFechas } from '@/hooks/useFechas';

interface HistorialItem {
  id: number;
  docente_id: number;
  estado_anterior: string;
  estado_nuevo: string;
  fecha: string;
  responsable_id: number;
  motivo?: string | null;
  responsable?: {
    id: number;
    name: string;
    cargo?: string;
  } | null;
}

interface ModalHistorialEstadosProps {
  abierto: boolean;
  docente: DocenteItem | null;
  onCerrar: () => void;
}

export const ModalHistorialEstadosDocente: React.FC<ModalHistorialEstadosProps> = ({
  abierto,
  docente,
  onCerrar,
}) => {
  const { formatearFechaHora } = useFechas();
  const [historial, setHistorial] = useState<HistorialItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);

  const cargarHistorial = useCallback(async () => {
    if (!docente) return;
    setCargando(true);
    try {
      const res = await api.get(`/docentes/${docente.id}/historial-estados`);
      setHistorial(res.data);
    } catch {
      setHistorial([]);
    } finally {
      setCargando(false);
    }
  }, [docente]);

  useEffect(() => {
    if (abierto && docente) {
      void cargarHistorial();
    }
  }, [abierto, docente, cargarHistorial]);

  if (!abierto || !docente) return null;

  return (
    <div
      className="modal fade show d-block"
      tabIndex={-1}
      role="dialog"
      aria-modal="true"
      style={{ backgroundColor: 'rgba(0, 0, 0, 0.55)', zIndex: 10050 }}
      onClick={(e) => {
        if (
          e.target === e.currentTarget ||
          (e.target instanceof HTMLElement && e.target.classList.contains('modal-dialog'))
        ) {
          onCerrar();
        }
      }}
    >
      <div
        className="modal-dialog modal-dialog-centered modal-dialog-custom modal-lg"
        style={{ maxWidth: '640px' }}
      >
        <div className="modal-content shadow-lg border-0 rounded-3">
          <div className="modal-header border-0 pb-0 pt-3 px-4">
            <div className="d-flex align-items-center gap-2">
              <div
                className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary"
                style={{ width: '38px', height: '38px' }}
              >
                <History size={20} />
              </div>
              <div>
                <h5 className="modal-title fw-bold fs-5 mb-0">Historial de Estados</h5>
                <div className="text-secondary small">
                  {docente.nombres} {docente.apellidos} ({docente.codigo_docente})
                </div>
              </div>
            </div>
            <button
              type="button"
              className="btn-close"
              aria-label="Cerrar modal"
              onClick={onCerrar}
            />
          </div>

          <div className="modal-body px-4 py-3">
            {cargando ? (
              <div className="text-center py-4">
                <Loader2 className="spinner-border-sm text-primary mb-2" size={24} />
                <div className="small text-secondary">Cargando historial de cambios...</div>
              </div>
            ) : historial.length === 0 ? (
              <div className="text-center py-4 text-secondary">
                <Calendar size={32} className="mb-2 text-muted" />
                <p className="mb-0 small">No se registran cambios de estado previos para este docente.</p>
              </div>
            ) : (
              <div className="list-group list-group-flush">
                {historial.map((item) => (
                  <div key={item.id} className="list-group-item px-0 py-3 border-bottom">
                    <div className="d-flex justify-content-between align-items-center mb-1">
                      <div className="d-flex align-items-center gap-2">
                        <span
                          className={`badge ${
                            item.estado_anterior === 'activo' ? 'bg-success' : 'bg-secondary'
                          }`}
                        >
                          {item.estado_anterior.toUpperCase()}
                        </span>
                        <ArrowRight size={14} className="text-secondary" />
                        <span
                          className={`badge ${
                            item.estado_nuevo === 'activo' ? 'bg-success' : 'bg-secondary'
                          }`}
                        >
                          {item.estado_nuevo.toUpperCase()}
                        </span>
                      </div>
                      <span className="small text-muted">{formatearFechaHora(item.fecha)}</span>
                    </div>

                    <div className="small text-secondary mt-1">
                      <strong>Responsable:</strong> {item.responsable?.name || 'Administración'}
                    </div>

                    {item.motivo && (
                      <div className="small bg-body-tertiary p-2 rounded-2 mt-2 border">
                        <strong className="text-body">Motivo:</strong> {item.motivo}
                      </div>
                    )}
                  </div>
                ))}
              </div>
            )}
          </div>

          <div className="modal-footer border-0 px-4 pb-3 pt-0 d-flex justify-content-end">
            <button type="button" className="btn btn-outline-secondary px-3" onClick={onCerrar}>
              Cerrar
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
