import React, { useState, useEffect, useCallback } from 'react';
import {
  Inbox,
  RefreshCw,
  CheckCircle2,
  Clock,
  MessageSquare,
  AlertTriangle,
  User,
  Filter,
  Send,
  AlertCircle,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface MensajeBuzonItem {
  id: number;
  tipo: 'sugerencia' | 'reclamo' | 'felicitacion';
  asunto: string;
  mensaje: string;
  estado: 'pendiente' | 'en_proceso' | 'resuelto';
  respuesta?: string | null;
  fecha_estimada?: string | null;
  fecha_respuesta?: string | null;
  created_at: string;
  autor?: { id: number; name: string } | null;
  respondedor?: { id: number; name: string } | null;
}

export const BandejaBuzon: React.FC = () => {
  const { avisar } = useAviso();

  const [mensajes, setMensajes] = useState<MensajeBuzonItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  // Filtros
  const [filtroEstado, setFiltroEstado] = useState<string>('todos');
  const [filtroTipo, setFiltroTipo] = useState<string>('todos');

  // Modal Atender
  const [modalAtenderAbierto, setModalAtenderAbierto] = useState<boolean>(false);
  const [mensajeSeleccionado, setMensajeSeleccionado] = useState<MensajeBuzonItem | null>(null);
  const [nuevoEstado, setNuevoEstado] = useState<'en_proceso' | 'resuelto'>('resuelto');
  const [textoRespuesta, setTextoRespuesta] = useState<string>('');
  const [fechaEstimada, setFechaEstimada] = useState<string>('');

  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const cargarMensajes = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<{ mensajes: MensajeBuzonItem[] }>('/buzon', {
        params: {
          estado: filtroEstado !== 'todos' ? filtroEstado : undefined,
          tipo: filtroTipo !== 'todos' ? filtroTipo : undefined,
        },
      });
      setMensajes(res.data.mensajes || []);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener la bandeja del buzón institucional.'
      );
    } finally {
      setCargando(false);
    }
  }, [filtroEstado, filtroTipo]);

  useEffect(() => {
    void cargarMensajes();
  }, [cargarMensajes]);

  const abrirModalAtender = (m: MensajeBuzonItem) => {
    setMensajeSeleccionado(m);
    setNuevoEstado(m.estado === 'pendiente' ? 'resuelto' : (m.estado as any));
    setTextoRespuesta(m.respuesta || '');
    setFechaEstimada(m.fecha_estimada ? m.fecha_estimada.split('T')[0] : '');
    setErrorServidor(null);
    setModalAtenderAbierto(true);
  };

  const handleConfirmarAtencion = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!mensajeSeleccionado) return;

    if (textoRespuesta.trim().length < 5) {
      setErrorServidor('Debe ingresar una respuesta con al menos 5 caracteres.');
      return;
    }

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post(`/buzon/${mensajeSeleccionado.id}/atender`, {
        estado: nuevoEstado,
        respuesta: textoRespuesta,
        fecha_estimada: fechaEstimada || undefined,
      });
      avisar(res.data.message || 'Mensaje del buzón atendido y respondido.', 'success');
      setModalAtenderAbierto(false);
      await cargarMensajes();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Error al registrar la respuesta al mensaje.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const formatearBadgeEstado = (estado: string) => {
    switch (estado) {
      case 'resuelto':
        return (
          <span className="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
            <CheckCircle2 size={12} />
            <span>Resuelto</span>
          </span>
        );
      case 'en_proceso':
        return (
          <span className="badge bg-info-subtle text-info-emphasis border border-info-subtle d-inline-flex align-items-center gap-1">
            <Clock size={12} />
            <span>En Proceso</span>
          </span>
        );
      case 'pendiente':
      default:
        return (
          <span className="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-inline-flex align-items-center gap-1">
            <Clock size={12} />
            <span>Pendiente</span>
          </span>
        );
    }
  };

  const formatearBadgeTipo = (tipo: string) => {
    switch (tipo) {
      case 'felicitacion':
        return <span className="badge bg-success-subtle text-success text-capitalize">{tipo}</span>;
      case 'reclamo':
        return <span className="badge bg-danger-subtle text-danger text-capitalize">{tipo}</span>;
      case 'sugerencia':
      default:
        return <span className="badge bg-primary-subtle text-primary text-capitalize">{tipo}</span>;
    }
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Inbox className="text-primary" size={28} />
            <span>Bandeja del Buzón Institucional</span>
          </h2>
          <p className="text-secondary small mb-0">
            Recepción, atención y respuesta directiva a sugerencias, consultas y reclamos de docentes.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarMensajes}
            disabled={cargando}
            title="Refrescar bandeja"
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

      {/* Barra de Filtros */}
      <div className="card shadow-sm border-0 rounded-3 mb-4 p-3 bg-body">
        <div className="d-flex flex-wrap align-items-center gap-3">
          <div className="d-flex flex-wrap align-items-center gap-2">
            <Filter size={15} className="text-secondary" />
            <span className="small text-secondary fw-semibold">Estado:</span>
            <div className="btn-group btn-group-sm btn-group-responsive">
              {['todos', 'pendiente', 'en_proceso', 'resuelto'].map((est) => (
                <button
                  key={est}
                  type="button"
                  className={`btn ${
                    filtroEstado === est ? 'btn-primary' : 'btn-outline-secondary'
                  } text-capitalize`}
                  onClick={() => setFiltroEstado(est)}
                >
                  {est.replace('_', ' ')}
                </button>
              ))}
            </div>
          </div>

          <div className="d-flex align-items-center gap-2 ms-md-auto w-100 w-md-auto">
            <span className="small text-secondary fw-semibold flex-shrink-0">Tipo:</span>
            <select
              className="form-select form-select-sm flex-grow-1 flex-md-grow-0"
              style={{ minWidth: '150px' }}
              value={filtroTipo}
              onChange={(e) => setFiltroTipo(e.target.value)}
            >
              <option value="todos">Todos los tipos</option>
              <option value="sugerencia">Sugerencias</option>
              <option value="reclamo">Reclamos</option>
              <option value="felicitacion">Felicitaciones</option>
            </select>
          </div>
        </div>
      </div>

      {/* Lista de Mensajes */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando mensajes del buzón...</div>
          </div>
        ) : mensajes.length === 0 ? (
          <EstadoVacio
            icono={<Inbox size={32} />}
            titulo="Bandeja sin mensajes"
            explicacion="No hay mensajes de docentes que coincidan con los filtros seleccionados."
          />
        ) : (
          <div className="p-3">
            <div className="row g-3">
              {mensajes.map((m) => (
                <div key={m.id} className="col-12">
                  <div className="card border rounded-3 p-3 bg-body shadow-sm">
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                      <div className="d-flex align-items-center gap-2">
                        {formatearBadgeTipo(m.tipo)}
                        <h5 className="fw-bold mb-0 text-body">{m.asunto}</h5>
                      </div>
                      <div className="d-flex align-items-center gap-2">
                        {formatearBadgeEstado(m.estado)}
                        <span className="small text-muted">
                          {new Date(m.created_at).toLocaleDateString('es-BO', {
                            dateStyle: 'medium',
                          })}
                        </span>
                      </div>
                    </div>

                    <p className="small text-body mb-2" style={{ whiteSpace: 'pre-line' }}>
                      {m.mensaje}
                    </p>

                    <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                      <div className="small text-muted d-flex align-items-center gap-1">
                        <User size={13} />
                        <span>Enviado por: {m.autor?.name || 'Docente Afiliado'}</span>
                      </div>

                      {m.estado !== 'resuelto' && !m.respuesta ? (
                        <button
                          type="button"
                          className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                          onClick={() => abrirModalAtender(m)}
                        >
                          <Send size={13} />
                          <span>Atender / Responder</span>
                        </button>
                      ) : (
                        <span className="small text-success fw-semibold d-inline-flex align-items-center gap-1">
                          <CheckCircle2 size={14} />
                          <span>{m.respuesta ? `Respondido por ${m.respondedor?.name || 'la directiva'}` : 'Mensaje ya resuelto'}</span>
                        </span>
                      )}
                    </div>

                    {m.respuesta && (
                      <div className="mt-3 p-3 rounded-3 bg-body-tertiary border">
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-1">
                          <strong className="small text-primary">
                            Respuesta institucional ({m.respondedor?.name || 'Directiva'}):
                          </strong>
                          {m.fecha_respuesta && (
                            <span className="text-muted" style={{ fontSize: '0.72rem' }}>
                              {new Date(m.fecha_respuesta).toLocaleDateString('es-BO', {
                                dateStyle: 'short',
                              })}
                            </span>
                          )}
                        </div>
                        <p className="small text-body mb-0" style={{ whiteSpace: 'pre-line' }}>
                          {m.respuesta}
                        </p>
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>

      {/* Modal Atender Mensaje */}
      {modalAtenderAbierto && mensajeSeleccionado && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom modal-lg">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2">
                  <MessageSquare size={20} className="text-primary" />
                  <span>Atender Mensaje del Buzón</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalAtenderAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleConfirmarAtencion}>
                <div className="modal-body px-4 py-3">
                  <div className="p-3 bg-body-tertiary rounded-3 border mb-3">
                    <div className="d-flex align-items-center gap-2 mb-1">
                      {formatearBadgeTipo(mensajeSeleccionado.tipo)}
                      <strong>{mensajeSeleccionado.asunto}</strong>
                    </div>
                    <p className="small text-body mb-1" style={{ whiteSpace: 'pre-line' }}>
                      {mensajeSeleccionado.mensaje}
                    </p>
                    <div className="small text-muted" style={{ fontSize: '0.75rem' }}>
                      Remitente: {mensajeSeleccionado.autor?.name || 'Docente'}
                    </div>
                  </div>

                  <div className="row g-3">
                    <div className="col-12 col-md-6">
                      <label htmlFor="buzon-nuevo-estado" className="form-label small fw-semibold">Nuevo Estado </label>
                      <select
                        id="buzon-nuevo-estado"
                        className="form-select form-select-sm"
                        value={nuevoEstado}
                        onChange={(e) => setNuevoEstado(e.target.value as any)}
                      >
                        <option value="resuelto">Resuelto (Finalizar y cerrar caso)</option>
                        <option value="en_proceso">En Proceso / En Revisión</option>
                      </select>
                    </div>

                    <div className="col-12 col-md-6">
                      <label htmlFor="buzon-fecha-estimada" className="form-label small fw-semibold">Fecha Estimada de Resolución (Opcional)</label>
                      <input
                        id="buzon-fecha-estimada"
                        type="date"
                        className="form-control form-control-sm"
                        value={fechaEstimada}
                        onChange={(e) => setFechaEstimada(e.target.value)}
                      />
                    </div>

                    <div className="col-12">
                      <label htmlFor="buzon-respuesta" className="form-label small fw-semibold">Respuesta Institucional al Docente </label>
                      <textarea
                        id="buzon-respuesta"
                        rows={4}
                        className="form-control form-control-sm"
                        placeholder="Escriba la respuesta oficial de la directiva..."
                        value={textoRespuesta}
                        onChange={(e) => setTextoRespuesta(e.target.value)}
                        required
                      />
                    </div>
                  </div>

                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mt-3 d-flex align-items-center gap-2" role="alert">
                      <AlertCircle size={18} className="flex-shrink-0" />
                      <div className="small">{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalAtenderAbierto(false)}
                    disabled={guardando}
                  >
                    Cancelar
                  </button>
                  <button
                    type="submit"
                    className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                    disabled={guardando}
                  >
                    {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                    <Send size={14} />
                    <span>Enviar Respuesta</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default BandejaBuzon;
