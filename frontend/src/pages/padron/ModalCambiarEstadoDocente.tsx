import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { UserX, UserCheck, AlertCircle, AlertTriangle } from 'lucide-react';
import { api } from '@/services/api';
import { DocenteItem } from '@/components/busquedas/BuscadorDocente';
import { useAviso } from '@/hooks/useAviso';

const cambiarEstadoSchema = z.object({
  nuevo_estado: z.enum(['activo', 'inactivo'], {
    message: 'Seleccione un estado válido',
  }),
  motivo: z.string().max(255, 'Máximo 255 caracteres').optional().or(z.literal('')),
});

type CambiarEstadoFormValues = z.infer<typeof cambiarEstadoSchema>;

interface ModalCambiarEstadoProps {
  abierto: boolean;
  docente: DocenteItem | null;
  onCerrar: () => void;
  onActualizado: () => void;
}

export const ModalCambiarEstadoDocente: React.FC<ModalCambiarEstadoProps> = ({
  abierto,
  docente,
  onCerrar,
  onActualizado,
}) => {
  const { avisar } = useAviso();
  const [errorServidor, setErrorServidor] = useState<string | null>(null);
  const [guardando, setGuardando] = useState<boolean>(false);

  const siguienteEstado = docente?.estado === 'activo' ? 'inactivo' : 'activo';

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<CambiarEstadoFormValues>({
    resolver: zodResolver(cambiarEstadoSchema),
    values: {
      nuevo_estado: siguienteEstado,
      motivo: '',
    },
  });

  if (!abierto || !docente) return null;

  const cerrar = () => {
    reset();
    setErrorServidor(null);
    onCerrar();
  };

  const onSubmit = async (data: CambiarEstadoFormValues) => {
    setErrorServidor(null);
    setGuardando(true);
    try {
      await api.post(`/docentes/${docente.id}/cambiar-estado`, {
        nuevo_estado: data.nuevo_estado,
        motivo: data.motivo ? data.motivo.trim() : null,
      });

      avisar(
        `Estado del docente actualizado a '${data.nuevo_estado}' con éxito.`,
        'success'
      );
      onActualizado();
      cerrar();
    } catch (err: any) {
      if (err.response?.data?.message) {
        setErrorServidor(err.response.data.message);
      } else {
        setErrorServidor('Error al cambiar el estado del docente.');
      }
    } finally {
      setGuardando(false);
    }
  };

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
          cerrar();
        }
      }}
    >
      <div
        className="modal-dialog modal-dialog-centered modal-dialog-custom"
        style={{ maxWidth: '480px' }}
      >
        <div className="modal-content shadow-lg border-0 rounded-3">
          <div className="modal-header border-0 pb-0 pt-3 px-4">
            <div className="d-flex align-items-center gap-2">
              <div
                className={`rounded-circle d-flex align-items-center justify-content-center ${
                  docente.estado === 'activo'
                    ? 'bg-danger-subtle text-danger'
                    : 'bg-success-subtle text-success'
                }`}
                style={{ width: '38px', height: '38px' }}
              >
                {docente.estado === 'activo' ? <UserX size={20} /> : <UserCheck size={20} />}
              </div>
              <h5 className="modal-title fw-bold fs-5 mb-0">Cambiar Estado de Afiliación</h5>
            </div>
            <button
              type="button"
              className="btn-close"
              aria-label="Cerrar modal"
              onClick={cerrar}
            />
          </div>

          <form onSubmit={handleSubmit(onSubmit)} className="px-4 py-3" noValidate>
            <div className="modal-body p-0">
              <div className="mb-3 p-3 rounded-2 bg-body-tertiary border">
                <div className="fw-semibold text-body">
                  {docente.nombres} {docente.apellidos}
                </div>
                <div className="small text-secondary font-monospace">
                  Código: {docente.codigo_docente} | CI: {docente.ci || 'Sin CI'}
                </div>
                <div className="mt-1">
                  Estado actual:{' '}
                  <span
                    className={`badge ${
                      docente.estado === 'activo' ? 'bg-success' : 'bg-secondary'
                    }`}
                  >
                    {docente.estado.toUpperCase()}
                  </span>
                </div>
              </div>

              {docente.estado === 'activo' && (
                <div className="alert alert-warning d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                  <AlertTriangle size={18} className="text-warning flex-shrink-0" />
                  <span>
                    Al pasar a <strong>inactivo</strong>, la cuenta de acceso del docente quedará inhabilitada y sus sesiones activas se revocarán.
                  </span>
                </div>
              )}

              <div className="mb-3">
                <label htmlFor="docente-nuevo-estado" className="form-label fw-medium mb-1">
                  Nuevo Estado 
                </label>
                <select id="docente-nuevo-estado" className="form-select" {...register('nuevo_estado')}>
                  <option value="activo">Activo</option>
                  <option value="inactivo">Inactivo</option>
                </select>
                {errors.nuevo_estado && (
                  <div className="invalid-feedback d-block mt-1">
                    {errors.nuevo_estado.message}
                  </div>
                )}
              </div>

              <div className="mb-3">
                <label htmlFor="docente-motivo-estado" className="form-label fw-medium mb-1">Motivo del Cambio</label>
                <textarea
                  id="docente-motivo-estado"
                  className={`form-control ${errors.motivo ? 'is-invalid' : ''}`}
                  rows={3}
                  placeholder="Ej. Año sabático, jubilación, renuncia gremial, reincorporación..."
                  {...register('motivo')}
                />
                {errors.motivo && (
                  <div className="invalid-feedback d-block mt-1">{errors.motivo.message}</div>
                )}
              </div>

              {/* Caja de error dentro del form encima de los botones */}
              {errorServidor && (
                <div
                  className="alert alert-danger d-flex align-items-center gap-2 mb-3 py-2 px-3"
                  role="alert"
                >
                  <AlertCircle size={18} className="flex-shrink-0 text-danger" aria-hidden="true" />
                  <span className="flex-grow-1">{errorServidor}</span>
                </div>
              )}
            </div>

            <div className="modal-footer border-0 p-0 pt-2 d-flex justify-content-end gap-2">
              <button
                type="button"
                className="btn btn-outline-secondary px-3"
                onClick={cerrar}
                disabled={guardando}
              >
                Cancelar
              </button>
              <button
                type="submit"
                className={`btn ${
                  docente.estado === 'activo' ? 'btn-danger' : 'btn-success'
                } px-3 d-inline-flex align-items-center gap-2`}
                disabled={guardando}
              >
                {guardando ? (
                  <>
                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true" />
                    <span>Guardando...</span>
                  </>
                ) : (
                  <span>Confirmar Cambio</span>
                )}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};
