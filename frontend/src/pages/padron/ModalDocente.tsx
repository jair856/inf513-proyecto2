import React, { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { UserPlus, UserCheck, AlertCircle } from 'lucide-react';
import { api } from '@/services/api';
import { DocenteItem } from '@/components/busquedas/BuscadorDocente';
import { useAviso } from '@/hooks/useAviso';

const docenteSchema = z.object({
  nombres: z
    .string()
    .min(1, 'El nombre es obligatorio')
    .max(100, 'Máximo 100 caracteres')
    .regex(/^[\p{L}'’-]+(\s+[\p{L}'’-]+)*$/u, 'Debe contener solo letras con palabras válidas'),
  apellidos: z
    .string()
    .min(1, 'El apellido es obligatorio')
    .max(100, 'Máximo 100 caracteres')
    .regex(/^[\p{L}'’-]+(\s+[\p{L}'’-]+)*$/u, 'Debe contener solo letras con palabras válidas'),
  codigo_docente: z
    .string()
    .min(1, 'El código de registro es obligatorio')
    .regex(/^\d{3,4}$/, 'Debe tener entre 3 y 4 dígitos numéricos (ej. 8590)'),
  ci: z
    .string()
    .max(25, 'Máximo 25 caracteres')
    .optional()
    .or(z.literal('')),
  carrera: z
    .string()
    .max(150, 'Máximo 150 caracteres')
    .optional()
    .or(z.literal('')),
  email: z
    .string()
    .email('Escribe un correo electrónico válido')
    .max(150, 'Máximo 150 caracteres')
    .optional()
    .or(z.literal('')),
  celular: z
    .string()
    .regex(/^\d{8,15}$/, 'El celular debe tener entre 8 y 15 dígitos numéricos')
    .optional()
    .or(z.literal('')),
  direccion: z
    .string()
    .max(255, 'Máximo 255 caracteres')
    .optional()
    .or(z.literal('')),
});

type DocenteFormValues = z.infer<typeof docenteSchema>;

interface ModalDocenteProps {
  abierto: boolean;
  docenteAEditar: DocenteItem | null;
  onCerrar: () => void;
  onGuardado: (data: any) => void;
}

export const ModalDocente: React.FC<ModalDocenteProps> = ({
  abierto,
  docenteAEditar,
  onCerrar,
  onGuardado,
}) => {
  const { avisar } = useAviso();
  const [errorServidor, setErrorServidor] = useState<string | null>(null);
  const [guardando, setGuardando] = useState<boolean>(false);

  const esEdicion = !!docenteAEditar;

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<DocenteFormValues>({
    resolver: zodResolver(docenteSchema),
    defaultValues: {
      nombres: '',
      apellidos: '',
      codigo_docente: '',
      ci: '',
      carrera: '',
      email: '',
      celular: '',
      direccion: '',
    },
  });

  useEffect(() => {
    if (docenteAEditar) {
      reset({
        nombres: docenteAEditar.nombres || '',
        apellidos: docenteAEditar.apellidos || '',
        codigo_docente: docenteAEditar.codigo_docente || '',
        ci: docenteAEditar.ci || '',
        carrera: docenteAEditar.carrera || '',
        email: docenteAEditar.email || '',
        celular: docenteAEditar.celular || '',
        direccion: docenteAEditar.direccion || '',
      });
    } else {
      reset({
        nombres: '',
        apellidos: '',
        codigo_docente: '',
        ci: '',
        carrera: '',
        email: '',
        celular: '',
        direccion: '',
      });
    }
    setErrorServidor(null);
  }, [docenteAEditar, abierto, reset]);

  if (!abierto) return null;

  const cerrar = () => {
    reset();
    setErrorServidor(null);
    onCerrar();
  };

  const onSubmit = async (data: DocenteFormValues) => {
    setErrorServidor(null);
    setGuardando(true);

    const payload = {
      nombres: data.nombres.trim(),
      apellidos: data.apellidos.trim(),
      codigo_docente: data.codigo_docente.trim(),
      ci: data.ci ? data.ci.trim() : null,
      carrera: data.carrera ? data.carrera.trim() : null,
      email: data.email ? data.email.trim() : null,
      celular: data.celular ? data.celular.trim() : null,
      direccion: data.direccion ? data.direccion.trim() : null,
    };

    try {
      if (esEdicion && docenteAEditar) {
        const res = await api.put(`/docentes/${docenteAEditar.id}`, payload);
        avisar('Docente actualizado con éxito.', 'success');
        onGuardado(res.data);
      } else {
        const res = await api.post('/docentes', payload);
        avisar('Docente registrado exitosamente.', 'success');
        onGuardado(res.data);
      }
      cerrar();
    } catch (err: any) {
      if (err.response?.data?.errors) {
        const primerosErrores = Object.values(err.response.data.errors)
          .flat()
          .join('. ');
        setErrorServidor(primerosErrores);
      } else if (err.response?.data?.message) {
        setErrorServidor(err.response.data.message);
      } else {
        setErrorServidor('Ocurrió un error al guardar los datos del docente.');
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
        className="modal-dialog modal-dialog-centered modal-dialog-custom modal-lg"
        style={{ maxWidth: '680px' }}
      >
        <div className="modal-content shadow-lg border-0 rounded-3">
          <div className="modal-header border-0 pb-0 pt-3 px-4">
            <div className="d-flex align-items-center gap-2">
              <div
                className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary"
                style={{ width: '38px', height: '38px' }}
              >
                {esEdicion ? <UserCheck size={20} /> : <UserPlus size={20} />}
              </div>
              <h5 className="modal-title fw-bold fs-5 mb-0">
                {esEdicion ? 'Editar Datos del Docente' : 'Registrar Nuevo Docente'}
              </h5>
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
              <p className="text-secondary mb-3" style={{ fontSize: '0.92rem' }}>
                {esEdicion
                  ? 'Modifique los datos correspondientes. Si actualiza el CI, se sincronizará con la cuenta de acceso.'
                  : 'Complete la información para afiliar al docente. Se creará una cuenta de acceso con el CI como contraseña inicial.'}
              </p>

              <div className="row g-3">
                <div className="col-md-6">
                  <label htmlFor="docente-nombres" className="form-label fw-medium mb-1">
                    Nombres 
                  </label>
                  <input
                    id="docente-nombres"
                    type="text"
                    className={`form-control ${errors.nombres ? 'is-invalid' : ''}`}
                    placeholder="Ej. Juan Carlos"
                    {...register('nombres')}
                  />
                  {errors.nombres && (
                    <div className="invalid-feedback d-block mt-1">{errors.nombres.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-apellidos" className="form-label fw-medium mb-1">
                    Apellidos 
                  </label>
                  <input
                    id="docente-apellidos"
                    type="text"
                    className={`form-control ${errors.apellidos ? 'is-invalid' : ''}`}
                    placeholder="Ej. Perez Prado"
                    {...register('apellidos')}
                  />
                  {errors.apellidos && (
                    <div className="invalid-feedback d-block mt-1">{errors.apellidos.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-codigo" className="form-label fw-medium mb-1">
                    Número de Registro (Código) 
                  </label>
                  <input
                    id="docente-codigo"
                    type="text"
                    className={`form-control font-monospace ${errors.codigo_docente ? 'is-invalid' : ''}`}
                    placeholder="3 o 4 dígitos (ej. 8590)"
                    {...register('codigo_docente')}
                  />
                  {errors.codigo_docente && (
                    <div className="invalid-feedback d-block mt-1">
                      {errors.codigo_docente.message}
                    </div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-ci" className="form-label fw-medium mb-1">
                    Cédula de Identidad (CI)
                  </label>
                  <input
                    id="docente-ci"
                    type="text"
                    className={`form-control ${errors.ci ? 'is-invalid' : ''}`}
                    placeholder="Ej. 6543210 (contraseña inicial)"
                    {...register('ci')}
                  />
                  {errors.ci && (
                    <div className="invalid-feedback d-block mt-1">{errors.ci.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-carrera" className="form-label fw-medium mb-1">Carrera / Departamento</label>
                  <input
                    id="docente-carrera"
                    type="text"
                    className={`form-control ${errors.carrera ? 'is-invalid' : ''}`}
                    placeholder="Ej. Ingeniería Informática"
                    {...register('carrera')}
                  />
                  {errors.carrera && (
                    <div className="invalid-feedback d-block mt-1">{errors.carrera.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-celular" className="form-label fw-medium mb-1">Celular de Contacto</label>
                  <input
                    id="docente-celular"
                    type="text"
                    className={`form-control ${errors.celular ? 'is-invalid' : ''}`}
                    placeholder="Ej. 70012345"
                    {...register('celular')}
                  />
                  {errors.celular && (
                    <div className="invalid-feedback d-block mt-1">{errors.celular.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-email" className="form-label fw-medium mb-1">Correo Electrónico</label>
                  <input
                    id="docente-email"
                    type="email"
                    className={`form-control ${errors.email ? 'is-invalid' : ''}`}
                    placeholder="nombre@uagrm.edu.bo"
                    {...register('email')}
                  />
                  {errors.email && (
                    <div className="invalid-feedback d-block mt-1">{errors.email.message}</div>
                  )}
                </div>

                <div className="col-md-6">
                  <label htmlFor="docente-direccion" className="form-label fw-medium mb-1">Dirección / Domicilio</label>
                  <input
                    id="docente-direccion"
                    type="text"
                    className={`form-control ${errors.direccion ? 'is-invalid' : ''}`}
                    placeholder="Ej. Av. Busch #123"
                    {...register('direccion')}
                  />
                  {errors.direccion && (
                    <div className="invalid-feedback d-block mt-1">{errors.direccion.message}</div>
                  )}
                </div>
              </div>

              {/* Caja de error dentro del form encima de los botones */}
              {errorServidor && (
                <div
                  className="alert alert-danger d-flex align-items-center gap-2 mt-3 mb-0 py-2 px-3"
                  role="alert"
                >
                  <AlertCircle size={18} className="flex-shrink-0 text-danger" aria-hidden="true" />
                  <span className="flex-grow-1">{errorServidor}</span>
                </div>
              )}
            </div>

            <div className="modal-footer border-0 p-0 pt-3 d-flex justify-content-end gap-2 mt-3">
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
                {guardando ? (
                  <>
                    <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true" />
                    <span>Guardando...</span>
                  </>
                ) : (
                  <span>{esEdicion ? 'Actualizar Docente' : 'Registrar Docente'}</span>
                )}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};
