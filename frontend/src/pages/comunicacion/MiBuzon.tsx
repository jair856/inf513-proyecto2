import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  Inbox,
  PlusCircle,
  RefreshCw,
  Clock,
  CheckCircle2,
  AlertCircle,
  MessageSquare,
  Send,
  AlertTriangle,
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
}

const esquemaNuevoMensaje = z.object({
  tipo: z.enum(['sugerencia', 'reclamo', 'felicitacion']),
  asunto: z.string().min(5, 'El asunto debe tener al menos 5 caracteres.'),
  mensaje: z.string().min(10, 'El mensaje debe contener al menos 10 caracteres.'),
});

type FormNuevoMensaje = z.infer<typeof esquemaNuevoMensaje>;

export const MiBuzon: React.FC = () => {
  const { avisar } = useAviso();

  const [mensajes, setMensajes] = useState<MensajeBuzonItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  const [modalAbierto, setModalAbierto] = useState<boolean>(false);
  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<FormNuevoMensaje>({
    resolver: zodResolver(esquemaNuevoMensaje),
    defaultValues: {
      tipo: 'sugerencia',
      asunto: '',
      mensaje: '',
    },
  });

  const cargarMensajes = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<{ mensajes: MensajeBuzonItem[] }>('/buzon/mios');
      setMensajes(res.data.mensajes || []);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener sus mensajes del buzón institucional.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarMensajes();
  }, [cargarMensajes]);

  const abrirModalNuevo = () => {
    reset({
      tipo: 'sugerencia',
      asunto: '',
      mensaje: '',
    });
    setErrorServidor(null);
    setModalAbierto(true);
  };

  const onSubmitMensaje = async (valores: FormNuevoMensaje) => {
    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post('/buzon', valores);
      avisar(
        res.data.message || 'Mensaje enviado exitosamente a la directiva institucional.',
        'success'
      );
      setModalAbierto(false);
      await cargarMensajes();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Ocurrió un error al enviar el mensaje al buzón.'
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
            <span>En Revisión</span>
          </span>
        );
      case 'pendiente':
      default:
        return (
          <span className="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-inline-flex align-items-center gap-1">
            <Clock size={12} />
            <span>Pendiente de Atención</span>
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
            <span>Buzón Docente (Sugerencias y Reclamos)</span>
          </h2>
          <p className="text-secondary small mb-0">
            Canal directo y confidencial para que los docentes afiliados envíen sugerencias, consultas o reclamos a la directiva.
          </p>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarMensajes}
            disabled={cargando}
            title="Refrescar mensajes"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          <button
            type="button"
            className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
            onClick={abrirModalNuevo}
          >
            <PlusCircle size={16} />
            <span>Nuevo Mensaje</span>
          </button>
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Lista de Mensajes Propios */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando sus mensajes del buzón...</div>
          </div>
        ) : mensajes.length === 0 ? (
          <EstadoVacio
            icono={<MessageSquare size={32} />}
            titulo="No has enviado mensajes al buzón"
            explicacion="Crea una sugerencia, reclamo o consulta para comunicarte con la directiva del sindicato."
          />
        ) : (
          <div className="p-3">
            <div className="row g-3">
              {mensajes.map((m) => (
                <div key={m.id} className="col-12">
                  <div className="card border rounded-3 p-3 bg-body shadow-sm">
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                      <div className="d-flex flex-wrap align-items-center gap-2">
                        {formatearBadgeTipo(m.tipo)}
                        <h5 className="fw-bold mb-0 text-body">{m.asunto}</h5>
                      </div>
                      <div className="d-flex flex-wrap align-items-center gap-2">
                        {formatearBadgeEstado(m.estado)}
                        <span className="small text-muted">
                          {new Date(m.created_at).toLocaleDateString('es-BO', {
                            dateStyle: 'medium',
                          })}
                        </span>
                      </div>
                    </div>

                    <p className="small text-body mb-3" style={{ whiteSpace: 'pre-line' }}>
                      {m.mensaje}
                    </p>

                    {/* Respuesta de la Directiva si existe */}
                    {m.respuesta ? (
                      <div className="p-3 rounded-3 bg-body-tertiary border border-start-4 border-start-primary">
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-1">
                          <strong className="small text-primary d-flex align-items-center gap-1">
                            <CheckCircle2 size={14} />
                            Respuesta de la Directiva Institucional:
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
                    ) : (
                      <div className="small text-muted fst-italic">
                        Pendiente de revisión y respuesta por parte de la directiva.
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>

      {/* Modal Nuevo Mensaje */}
      {modalAbierto && (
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
                  <Send size={20} className="text-primary" />
                  <span>Enviar Mensaje al Buzón</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit(onSubmitMensaje)}>
                <div className="modal-body px-4 py-3">
                  <div className="row g-3">
                    <div className="col-12 col-md-4">
                      <label htmlFor="mibuzon-tipo" className="form-label small fw-semibold">
                        Tipo de Mensaje 
                      </label>
                      <select id="mibuzon-tipo" className="form-select form-select-sm" {...register('tipo')}>
                        <option value="sugerencia">Sugerencia</option>
                        <option value="reclamo">Reclamo o Inquietud</option>
                        <option value="felicitacion">Felicitación</option>
                      </select>
                    </div>

                    <div className="col-12 col-md-8">
                      <label htmlFor="mibuzon-asunto" className="form-label small fw-semibold">
                        Asunto 
                      </label>
                      <input
                        id="mibuzon-asunto"
                        type="text"
                        className={`form-control form-control-sm ${errors.asunto ? 'is-invalid' : ''}`}
                        placeholder="Ej. Solicitud de información sobre aportes o asambleas"
                        {...register('asunto')}
                      />
                      {errors.asunto && <div className="invalid-feedback">{errors.asunto.message}</div>}
                    </div>

                    <div className="col-12">
                      <label htmlFor="mibuzon-mensaje" className="form-label small fw-semibold">
                        Mensaje Detallado 
                      </label>
                      <textarea
                        id="mibuzon-mensaje"
                        rows={5}
                        className={`form-control form-control-sm ${errors.mensaje ? 'is-invalid' : ''}`}
                        placeholder="Describa claramente su sugerencia, inquietud o mensaje..."
                        {...register('mensaje')}
                      />
                      {errors.mensaje && <div className="invalid-feedback">{errors.mensaje.message}</div>}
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
                    onClick={() => setModalAbierto(false)}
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
                    <span>Enviar a la Directiva</span>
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

export default MiBuzon;
