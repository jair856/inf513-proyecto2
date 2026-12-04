import React, { useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Lock, AlertCircle, Eye, EyeOff } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';
import { useAviso } from '@/hooks/useAviso';

const cambioPasswordSchema = z
  .object({
    current_password: z.string().min(1, 'Debe ingresar su contraseña actual'),
    new_password: z.string().min(4, 'La nueva contraseña debe tener al menos 4 caracteres'),
    new_password_confirmation: z.string().min(1, 'Debe confirmar su nueva contraseña'),
  })
  .refine((data) => data.new_password === data.new_password_confirmation, {
    message: 'Las contraseñas no coinciden',
    path: ['new_password_confirmation'],
  });

type CambioPasswordFormValues = z.infer<typeof cambioPasswordSchema>;

interface ModalCambioPasswordProps {
  abierto: boolean;
  onCerrar: () => void;
}

export const ModalCambioPassword: React.FC<ModalCambioPasswordProps> = ({ abierto, onCerrar }) => {
  const { changePassword } = useAuth();
  const { avisar } = useAviso();
  const [errorServidor, setErrorServidor] = useState<string | null>(null);
  const [guardando, setGuardando] = useState<boolean>(false);
  const [verPasswordActual, setVerPasswordActual] = useState<boolean>(false);
  const [verNuevaPassword, setVerNuevaPassword] = useState<boolean>(false);

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<CambioPasswordFormValues>({
    resolver: zodResolver(cambioPasswordSchema),
    defaultValues: {
      current_password: '',
      new_password: '',
      new_password_confirmation: '',
    },
  });

  if (!abierto) return null;

  const cerrar = () => {
    reset();
    setErrorServidor(null);
    onCerrar();
  };

  const onSubmit = async (data: CambioPasswordFormValues) => {
    setErrorServidor(null);
    setGuardando(true);
    try {
      await changePassword(data);
      avisar('Contraseña actualizada con éxito.', 'success');
      cerrar();
    } catch (err: any) {
      if (err.response?.data?.message) {
        setErrorServidor(err.response.data.message);
      } else if (err.response?.data?.errors) {
        const primerosErrores = Object.values(err.response.data.errors)
          .flat()
          .join('. ');
        setErrorServidor(primerosErrores);
      } else {
        setErrorServidor('Error al cambiar la contraseña. Verifique los datos ingresados.');
      }
    } finally {
      setGuardando(false);
    }
  };

  return (
    <section className="container-fluid" aria-labelledby="cambiar-password-titulo">
      <div className="d-flex align-items-center gap-2 mb-1">
        <Lock className="text-primary" size={28} />
        <h2 id="cambiar-password-titulo" className="fw-bold mb-0">Cambiar contraseña</h2>
      </div>
      <p className="text-secondary mb-4">Actualice la contraseña de acceso a su cuenta.</p>
      <div className="card shadow-sm border-0">
        <div className="card-body p-4">
          <div className="d-none">
            <div className="d-flex align-items-center gap-2">
              <div
                className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary"
                style={{ width: '38px', height: '38px' }}
              >
                <Lock size={20} />
              </div>
              <h5 className="modal-title fw-bold fs-5 mb-0">Cambiar Contraseña</h5>
            </div>
            <button
              type="button"
              className="btn-close"
              aria-label="Cerrar modal"
              onClick={cerrar}
            />
          </div>

          <form onSubmit={handleSubmit(onSubmit)}>
            <div>
              <p className="text-secondary mb-3" style={{ fontSize: '0.92rem' }}>
                Ingrese su contraseña actual y defina una nueva contraseña segura.
              </p>

              <div className="mb-3">
                <label htmlFor="cambio-password-actual" className="form-label fw-medium mb-1">
                  Contraseña Actual 
                </label>
                <div className="input-group">
                  <input
                    id="cambio-password-actual"
                    type={verPasswordActual ? 'text' : 'password'}
                    className={`form-control ${errors.current_password ? 'is-invalid' : ''}`}
                    placeholder="Contraseña actual"
                    autoComplete="current-password"
                    {...register('current_password')}
                  />
                  <button
                    type="button"
                    className="btn btn-outline-secondary"
                    onClick={() => setVerPasswordActual(!verPasswordActual)}
                    aria-label="Alternar visibilidad"
                  >
                    {verPasswordActual ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
                {errors.current_password && (
                  <div className="invalid-feedback d-block mt-1">
                    {errors.current_password.message}
                  </div>
                )}
              </div>

              <div className="mb-3">
                <label htmlFor="cambio-password-nueva" className="form-label fw-medium mb-1">
                  Nueva Contraseña 
                </label>
                <div className="input-group">
                  <input
                    id="cambio-password-nueva"
                    type={verNuevaPassword ? 'text' : 'password'}
                    className={`form-control ${errors.new_password ? 'is-invalid' : ''}`}
                    placeholder="Al menos 4 caracteres"
                    autoComplete="new-password"
                    {...register('new_password')}
                  />
                  <button
                    type="button"
                    className="btn btn-outline-secondary"
                    onClick={() => setVerNuevaPassword(!verNuevaPassword)}
                    aria-label="Alternar visibilidad"
                  >
                    {verNuevaPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
                {errors.new_password && (
                  <div className="invalid-feedback d-block mt-1">
                    {errors.new_password.message}
                  </div>
                )}
              </div>

              <div className="mb-3">
                <label htmlFor="cambio-password-confirmar" className="form-label fw-medium mb-1">
                  Confirmar Nueva Contraseña 
                </label>
                <input
                  id="cambio-password-confirmar"
                  type={verNuevaPassword ? 'text' : 'password'}
                  className={`form-control ${errors.new_password_confirmation ? 'is-invalid' : ''}`}
                  placeholder="Repita la nueva contraseña"
                  autoComplete="new-password"
                  {...register('new_password_confirmation')}
                />
                {errors.new_password_confirmation && (
                  <div className="invalid-feedback d-block mt-1">
                    {errors.new_password_confirmation.message}
                  </div>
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

            <div className="d-flex flex-wrap justify-content-end gap-2 mt-4">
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
                className="btn btn-primary px-3 d-inline-flex align-items-center gap-2"
                disabled={guardando}
              >
                {guardando ? 'Guardando...' : 'Actualizar Contraseña'}
              </button>
            </div>
          </form>
      </div>
      </div>
    </section>
  );
};
