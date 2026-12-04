import React, { useState, useEffect, useCallback } from 'react';
import {
  CheckCircle,
  XCircle,
  RefreshCw,
  Calendar,
  MapPin,
  AlertTriangle,
  User,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';
import { useConfirm } from '@/hooks/useConfirm';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface AvisoPendienteItem {
  id: number;
  tipo: string;
  titulo: string;
  contenido: string;
  fecha_evento?: string | null;
  hora_evento?: string | null;
  lugar_evento?: string | null;
  orden_del_dia?: string | null;
  created_at: string;
  redactor?: { id: number; name: string } | null;
}

export const AvisosPendientes: React.FC = () => {
  const { avisar } = useAviso();
  const { confirmar } = useConfirm();

  const [pendientes, setPendientes] = useState<AvisoPendienteItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  // Modal Devolver
  const [modalDevolverAbierto, setModalDevolverAbierto] = useState<boolean>(false);
  const [avisoSeleccionado, setAvisoSeleccionado] = useState<AvisoPendienteItem | null>(null);
  const [observacion, setObservacion] = useState<string>('');
  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const cargarPendientes = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<AvisoPendienteItem[]>('/avisos/pendientes');
      setPendientes(res.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener los avisos pendientes de aprobación.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarPendientes();
  }, [cargarPendientes]);

  const handleAprobar = async (aviso: AvisoPendienteItem) => {
    const confirmado = await confirmar({
      titulo: '¿Aprobar y publicar aviso oficial?',
      mensaje: `Al aprobar "${aviso.titulo}", será publicado inmediatamente en el portal de docentes y en el calendario institucional.`,
      textoConfirmar: 'Aprobar y Publicar',
    });

    if (!confirmado) return;

    try {
      const res = await api.post(`/avisos/${aviso.id}/aprobar`);
      avisar(res.data.message || 'Aviso aprobado y publicado exitosamente.', 'success');
      await cargarPendientes();
    } catch (err: any) {
      avisar(err?.response?.data?.message || 'Error al aprobar el aviso.', 'danger');
    }
  };

  const abrirModalDevolver = (aviso: AvisoPendienteItem) => {
    setAvisoSeleccionado(aviso);
    setObservacion('');
    setErrorServidor(null);
    setModalDevolverAbierto(true);
  };

  const handleConfirmarDevolucion = async () => {
    if (!avisoSeleccionado) return;
    if (observacion.trim().length < 5) {
      setErrorServidor('Debe ingresar una observación detallada para devolver el texto a Secretaría General.');
      return;
    }

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post(`/avisos/${avisoSeleccionado.id}/devolver`, {
        observacion,
      });
      avisar(res.data.message || 'Aviso devuelto a Secretaría General.', 'success');
      setModalDevolverAbierto(false);
      await cargarPendientes();
    } catch (err: any) {
      setErrorServidor(err?.response?.data?.message || 'Error al devolver el aviso.');
    } finally {
      setGuardando(false);
    }
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <CheckCircle className="text-primary" size={28} />
            <span>Aprobación de Comunicados y Convocatorias</span>
          </h2>
          <p className="text-secondary small mb-0">
            Revisión por Presidencia de convocatorias a asamblea y comunicados institucionales antes de su publicación oficial.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarPendientes}
            disabled={cargando}
            title="Refrescar lista"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Lista de Pendientes */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando avisos pendientes de aprobación...</div>
          </div>
        ) : pendientes.length === 0 ? (
          <EstadoVacio
            icono={<CheckCircle size={32} />}
            titulo="Bandeja limpia"
            explicacion="No hay comunicados ni convocatorias pendientes de revisión por Presidencia."
          />
        ) : (
          <div className="p-3">
            <div className="row g-3">
              {pendientes.map((av) => (
                <div key={av.id} className="col-12 col-lg-6">
                  <div className="card border rounded-3 p-3 h-100 bg-body-tertiary shadow-sm">
                    <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                      <span className="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize">
                        {av.tipo}
                      </span>
                      <span className="small text-muted">
                        Redactado: {new Date(av.created_at).toLocaleDateString('es-BO', { dateStyle: 'short' })}
                      </span>
                    </div>

                    <h5 className="fw-bold mb-2 text-body">{av.titulo}</h5>

                    <p className="small text-secondary mb-3 flex-grow-1" style={{ whiteSpace: 'pre-line' }}>
                      {av.contenido}
                    </p>

                    {(av.fecha_evento || av.lugar_evento) && (
                      <div className="p-2 bg-body rounded-2 border small mb-3">
                        {av.fecha_evento && (
                          <div className="d-flex align-items-center gap-1 text-secondary mb-1">
                            <Calendar size={13} className="text-primary" />
                            <span>
                              <strong>Fecha:</strong> {new Date(av.fecha_evento).toLocaleDateString('es-BO', { dateStyle: 'medium' })}
                              {av.hora_evento && ` (${av.hora_evento})`}
                            </span>
                          </div>
                        )}
                        {av.lugar_evento && (
                          <div className="d-flex align-items-center gap-1 text-secondary">
                            <MapPin size={13} className="text-danger" />
                            <span><strong>Lugar:</strong> {av.lugar_evento}</span>
                          </div>
                        )}
                      </div>
                    )}

                    {av.orden_del_dia && (
                      <div className="p-2 bg-body rounded-2 border small mb-3">
                        <strong className="text-secondary d-block mb-1">Orden del Día:</strong>
                        <div className="text-muted" style={{ whiteSpace: 'pre-line' }}>
                          {av.orden_del_dia}
                        </div>
                      </div>
                    )}

                    <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top mt-auto">
                      <div className="small text-muted d-flex align-items-center gap-1 min-w-0">
                        <User size={13} className="flex-shrink-0" />
                        <span className="text-break">Por: {av.redactor?.name || 'Secretaría General'}</span>
                      </div>
                      <div className="d-flex flex-wrap gap-2">
                        <button
                          type="button"
                          className="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1"
                          onClick={() => abrirModalDevolver(av)}
                        >
                          <XCircle size={14} />
                          <span>Devolver</span>
                        </button>
                        <button
                          type="button"
                          className="btn btn-sm btn-success d-inline-flex align-items-center gap-1"
                          onClick={() => handleAprobar(av)}
                        >
                          <CheckCircle size={14} />
                          <span>Aprobar</span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>

      {/* Modal Devolver Aviso */}
      {modalDevolverAbierto && avisoSeleccionado && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2 text-danger">
                  <XCircle size={20} />
                  <span>Devolver Aviso con Observación</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalDevolverAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <div className="modal-body px-4 py-3">
                <p className="small text-secondary mb-3">
                  Se devolverá &quot;<strong>{avisoSeleccionado.titulo}</strong>&quot; a Secretaría General para que corrija el texto o fecha.
                </p>

                <div className="mb-3">
                  <label htmlFor="aviso-observacion" className="form-label small fw-semibold">
                    Observación de Corrección 
                  </label>
                  <textarea
                    id="aviso-observacion"
                    rows={3}
                    className="form-control form-control-sm"
                    placeholder="Escriba las observaciones o cambios solicitados..."
                    value={observacion}
                    onChange={(e) => setObservacion(e.target.value)}
                  />
                </div>

                {errorServidor && (
                  <div className="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                    <AlertTriangle size={18} className="flex-shrink-0" />
                    <div className="small">{errorServidor}</div>
                  </div>
                )}
              </div>

              <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                <button
                  type="button"
                  className="btn btn-sm btn-outline-secondary"
                  onClick={() => setModalDevolverAbierto(false)}
                  disabled={guardando}
                >
                  Cancelar
                </button>
                <button
                  type="button"
                  className="btn btn-sm btn-danger d-inline-flex align-items-center gap-1"
                  onClick={handleConfirmarDevolucion}
                  disabled={guardando}
                >
                  {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                  <span>Devolver a Secretaría</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default AvisosPendientes;
