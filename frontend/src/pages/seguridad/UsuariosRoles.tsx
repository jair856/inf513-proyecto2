import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  Shield,
  UserPlus,
  RefreshCw,
  Power,
  ArrowLeftRight,
  AlertTriangle,
  UserCheck,
  UserX,
  X,
  KeyRound,
  GraduationCap,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';
import { useConfirm } from '@/hooks/useConfirm';
import { EstadoVacio } from '@/components/common/EstadoVacio';
import { TablaTarjetas } from '@/components/tablas/TablaTarjetas';
import { BuscadorDocente, DocenteItem } from '@/components/busquedas/BuscadorDocente';

interface UsuarioItem {
  id: number;
  name: string;
  email: string;
  cargo: string;
  codigo_acceso: string | null;
  is_active: boolean;
  must_change_password: boolean;
  docente_id: number | null;
  created_at: string;
  docente?: {
    id: number;
    nombres: string;
    apellidos: string;
    ci?: string;
    codigo_docente: string;
    carrera?: string;
  } | null;
}

const CARGOS_OPCIONES = [
  { valor: 'presidente', etiqueta: 'Presidente' },
  { valor: 'secretario_general', etiqueta: 'Secretario/a General' },
  { valor: 'secretario_hacienda', etiqueta: 'Secretario/a de Hacienda' },
  { valor: 'docente_afiliado', etiqueta: 'Docente Afiliado' },
];

const esquemaCrearUsuario = z
  .object({
    name: z.string().min(3, 'El nombre debe tener al menos 3 caracteres.'),
    email: z.string().email('Ingrese un correo electrónico válido.'),
    cargo: z.enum(['presidente', 'secretario_general', 'secretario_hacienda', 'docente_afiliado']),
    ci: z.string().optional(),
    codigo_acceso: z.string().optional(),
    docente_id: z.number().nullable().optional(),
  })
  .refine(
    (data) => {
      if (!data.docente_id && (!data.ci || data.ci.trim() === '')) {
        return false;
      }
      return true;
    },
    {
      message: 'Debe ingresar el CI si la cuenta no está vinculada a un docente del padrón.',
      path: ['ci'],
    }
  );

type FormCrearUsuario = z.infer<typeof esquemaCrearUsuario>;

export const UsuariosRoles: React.FC = () => {
  const [usuarios, setUsuarios] = useState<UsuarioItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  // Modales
  const [modalCrearAbierto, setModalCrearAbierto] = useState<boolean>(false);
  const [modalCargoAbierto, setModalCargoAbierto] = useState<boolean>(false);
  const [usuarioSeleccionado, setUsuarioSeleccionado] = useState<UsuarioItem | null>(null);
  const [nuevoCargo, setNuevoCargo] = useState<string>('docente_afiliado');

  const [docenteVinculado, setDocenteVinculado] = useState<DocenteItem | null>(null);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);
  const [guardando, setGuardando] = useState<boolean>(false);

  const { avisar } = useAviso();
  const { confirmar } = useConfirm();

  const {
    register,
    handleSubmit,
    reset,
    setValue,
    watch,
    formState: { errors },
  } = useForm<FormCrearUsuario>({
    resolver: zodResolver(esquemaCrearUsuario),
    defaultValues: {
      name: '',
      email: '',
      cargo: 'secretario_general',
      ci: '',
      codigo_acceso: '',
      docente_id: null,
    },
  });

  const cargoSeleccionadoEnForm = watch('cargo');

  const cargarUsuarios = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<UsuarioItem[]>('/usuarios');
      setUsuarios(res.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener la lista de usuarios institucionales.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarUsuarios();
  }, [cargarUsuarios]);

  const handleSeleccionarDocente = (docente: DocenteItem) => {
    setDocenteVinculado(docente);
    setValue('docente_id', docente.id);
    setValue('name', `${docente.nombres} ${docente.apellidos}`);
    if (docente.email) {
      setValue('email', docente.email);
    }
    if (docente.ci) {
      setValue('ci', docente.ci);
    }
  };

  const handleDesvincularDocente = () => {
    setDocenteVinculado(null);
    setValue('docente_id', null);
  };

  const abrirModalCrear = () => {
    reset({
      name: '',
      email: '',
      cargo: 'secretario_general',
      ci: '',
      codigo_acceso: '',
      docente_id: null,
    });
    setDocenteVinculado(null);
    setErrorServidor(null);
    setModalCrearAbierto(true);
  };

  const onSubmitCrear = async (valores: FormCrearUsuario) => {
    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post('/usuarios', valores);
      avisar(res.data.message || 'Cuenta de usuario creada exitosamente.', 'success');
      setModalCrearAbierto(false);
      await cargarUsuarios();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Ocurrió un error al crear la cuenta de usuario.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const abrirModalReasignarCargo = (u: UsuarioItem) => {
    setUsuarioSeleccionado(u);
    setNuevoCargo(u.cargo);
    setErrorServidor(null);
    setModalCargoAbierto(true);
  };

  const handleConfirmarReasignacion = async () => {
    if (!usuarioSeleccionado) return;
    if (nuevoCargo === usuarioSeleccionado.cargo) {
      avisar('El usuario ya cuenta con ese cargo.', 'warning');
      return;
    }

    const confirmado = await confirmar({
      titulo: '¿Reasignar cargo directivo?',
      mensaje: `Al asignar ${nuevoCargo.replace(/_/g, ' ')} a ${usuarioSeleccionado.name}, se revocarán todas sus sesiones activas para aplicar los nuevos permisos institucionales.`,
      textoConfirmar: 'Reasignar Cargo',
      peligro: true,
    });

    if (!confirmado) return;

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.put(`/usuarios/${usuarioSeleccionado.id}/cargo`, {
        cargo: nuevoCargo,
      });
      avisar(res.data.message || 'Cargo reasignado con éxito.', 'success');
      setModalCargoAbierto(false);
      await cargarUsuarios();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'No se pudo reasignar el cargo al usuario.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const handleToggleActivo = async (u: UsuarioItem) => {
    const accion = u.is_active ? 'desactivar' : 'activar';
    const confirmado = await confirmar({
      titulo: `¿${accion.charAt(0).toUpperCase() + accion.slice(1)} cuenta?`,
      mensaje: u.is_active
        ? `Al desactivar a ${u.name}, se revocarán todos sus accesos al sistema.`
        : `La cuenta de ${u.name} volverá a estar habilitada para iniciar sesión.`,
      textoConfirmar: u.is_active ? 'Desactivar Cuenta' : 'Activar Cuenta',
      peligro: u.is_active,
    });

    if (!confirmado) return;

    try {
      const res = await api.post(`/usuarios/${u.id}/toggle-activo`);
      avisar(res.data.message || 'Estado de la cuenta actualizado con éxito.', 'success');
      await cargarUsuarios();
    } catch (err: any) {
      avisar(
        err?.response?.data?.message || 'Error al modificar el estado de la cuenta.',
        'danger'
      );
    }
  };

  const formatearBadgeCargo = (cargo: string) => {
    switch (cargo) {
      case 'presidente':
        return <span className="badge bg-primary text-white">Presidente</span>;
      case 'secretario_general':
        return <span className="badge bg-info-subtle text-info-emphasis border border-info-subtle">Secretario/a General</span>;
      case 'secretario_hacienda':
        return <span className="badge bg-success-subtle text-success-emphasis border border-success-subtle">Secretario/a de Hacienda</span>;
      case 'docente_afiliado':
        return <span className="badge bg-secondary-subtle text-secondary border">Docente Afiliado</span>;
      default:
        return <span className="badge bg-light text-dark">{cargo}</span>;
    }
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Shield className="text-primary" size={28} />
            <span>Usuarios y Roles Directivos</span>
          </h2>
          <p className="text-secondary small mb-0">
            Administración de cuentas directivas, asignación de cargos RBAC y control de acceso.
          </p>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarUsuarios}
            disabled={cargando}
            title="Refrescar usuarios"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          <button
            type="button"
            className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
            onClick={abrirModalCrear}
          >
            <UserPlus size={16} />
            <span>Crear Cuenta Directiva</span>
          </button>
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Tabla de Usuarios */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando cuentas de usuario...</div>
          </div>
        ) : usuarios.length === 0 ? (
          <EstadoVacio
            icono={<Shield size={32} />}
            titulo="No hay usuarios registrados"
            explicacion="Actualmente no existen cuentas de usuario adicionales en el sistema."
          />
        ) : (
          <TablaTarjetas className="table-hover">
            <thead className="table-light text-secondary small text-uppercase">
              <tr>
                <th>Usuario</th>
                <th>Cargo Institucional</th>
                <th>Credencial de Acceso</th>
                <th>Docente Vinculado</th>
                <th>Estado</th>
                <th className="text-end pe-3">Acciones</th>
              </tr>
            </thead>
            <tbody className="small">
              {usuarios.map((u) => (
                <tr key={u.id}>
                  <td data-label="Usuario">
                    <div className="min-w-0">
                      <div className="fw-semibold text-body text-break">{u.name}</div>
                      <div className="text-muted text-break" style={{ fontSize: '0.75rem' }}>
                        {u.email}
                      </div>
                    </div>
                  </td>
                  <td data-label="Cargo">{formatearBadgeCargo(u.cargo)}</td>
                  <td data-label="Credencial">
                    {u.codigo_acceso ? (
                      <span className="badge bg-dark-subtle text-dark border font-monospace">
                        {u.codigo_acceso}
                      </span>
                    ) : u.docente?.codigo_docente ? (
                      <span className="badge bg-secondary-subtle text-secondary font-monospace">
                        Cód: {u.docente.codigo_docente}
                      </span>
                    ) : (
                      <span className="text-muted fst-italic">CI Inicial</span>
                    )}
                  </td>
                  <td data-label="Docente">
                    {u.docente ? (
                      <div className="d-flex align-items-center gap-1 min-w-0">
                        <GraduationCap size={14} className="text-primary flex-shrink-0" />
                        <span className="text-break">
                          {u.docente.nombres} {u.docente.apellidos}
                        </span>
                      </div>
                    ) : (
                      <span className="text-muted fst-italic">Sin vincular</span>
                    )}
                  </td>
                  <td data-label="Estado">
                    {u.is_active ? (
                      <span className="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                        <UserCheck size={12} />
                        <span>Activa</span>
                      </span>
                    ) : (
                      <span className="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                        <UserX size={12} />
                        <span>Inactiva</span>
                      </span>
                    )}
                  </td>
                  <td data-label="Acciones" className="text-end pe-3 celda-acciones">
                    <div className="btn-group btn-group-sm">
                      <button
                        type="button"
                        className="btn btn-outline-secondary d-inline-flex align-items-center gap-1"
                        onClick={() => abrirModalReasignarCargo(u)}
                        title="Reasignar cargo directivo"
                      >
                        <ArrowLeftRight size={14} />
                        <span>Cargo</span>
                      </button>
                      <button
                        type="button"
                        className={`btn d-inline-flex align-items-center gap-1 ${
                          u.is_active ? 'btn-outline-danger' : 'btn-outline-success'
                        }`}
                        onClick={() => handleToggleActivo(u)}
                        title={u.is_active ? 'Desactivar cuenta' : 'Activar cuenta'}
                        aria-label={u.is_active ? 'Desactivar cuenta' : 'Activar cuenta'}
                      >
                        <Power size={14} />
                        <span className="d-sm-none">{u.is_active ? 'Desactivar' : 'Activar'}</span>
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </TablaTarjetas>
        )}
      </div>

      {/* Modal Crear Usuario Directivo */}
      {modalCrearAbierto && (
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
                  <UserPlus size={20} className="text-primary" />
                  <span>Crear Cuenta Directiva</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalCrearAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit(onSubmitCrear)}>
                <div className="modal-body px-4 py-3">
                  {/* Selector rápido por vinculación docente */}
                  <div className="mb-3 p-3 bg-body-tertiary rounded-3 border">
                    <label className="form-label small fw-semibold text-secondary d-flex align-items-center gap-1 mb-1">
                      <GraduationCap size={15} />
                      <span>Vincular a Docente del Padrón (Opcional)</span>
                    </label>
                    <p className="text-muted" style={{ fontSize: '0.75rem' }}>
                      Si el titular es docente afiliado, búscalo para autocompletar su CI, nombre y correo institucional.
                    </p>

                    {docenteVinculado ? (
                      <div className="d-flex align-items-center justify-content-between p-2 bg-body border rounded-2">
                        <div>
                          <strong>{docenteVinculado.nombres} {docenteVinculado.apellidos}</strong>
                          <span className="text-secondary small ms-2">
                            (Cód: {docenteVinculado.codigo_docente} | CI: {docenteVinculado.ci})
                          </span>
                        </div>
                        <button
                          type="button"
                          className="btn btn-sm btn-outline-danger p-1"
                          onClick={handleDesvincularDocente}
                          title="Desvincular docente"
                        >
                          <X size={14} />
                        </button>
                      </div>
                    ) : (
                      <BuscadorDocente
                        placeholder="Buscar docente por nombre, apellido o código..."
                        onSelect={handleSeleccionarDocente}
                      />
                    )}
                  </div>

                  <div className="row g-3">
                    <div className="col-12 col-md-6">
                      <label htmlFor="usuario-name" className="form-label small fw-semibold">
                        Nombre Completo 
                      </label>
                      <input
                        id="usuario-name"
                        type="text"
                        className={`form-control form-control-sm ${errors.name ? 'is-invalid' : ''}`}
                        placeholder="Ej. Juan Pérez López"
                        {...register('name')}
                      />
                      {errors.name && (
                        <div className="invalid-feedback">{errors.name.message}</div>
                      )}
                    </div>

                    <div className="col-12 col-md-6">
                      <label htmlFor="usuario-email" className="form-label small fw-semibold">
                        Correo Electrónico 
                      </label>
                      <input
                        id="usuario-email"
                        type="email"
                        className={`form-control form-control-sm ${errors.email ? 'is-invalid' : ''}`}
                        placeholder="juan.perez@uagrm.edu.bo"
                        {...register('email')}
                      />
                      {errors.email && (
                        <div className="invalid-feedback">{errors.email.message}</div>
                      )}
                    </div>

                    <div className="col-12 col-md-6">
                      <label htmlFor="usuario-cargo" className="form-label small fw-semibold">
                        Cargo Directivo 
                      </label>
                      <select
                        id="usuario-cargo"
                        className={`form-select form-select-sm ${errors.cargo ? 'is-invalid' : ''}`}
                        {...register('cargo')}
                      >
                        {CARGOS_OPCIONES.map((c) => (
                          <option key={c.valor} value={c.valor}>
                            {c.etiqueta}
                          </option>
                        ))}
                      </select>
                      {errors.cargo && (
                        <div className="invalid-feedback">{errors.cargo.message}</div>
                      )}
                    </div>

                    <div className="col-12 col-md-6">
                      <label htmlFor="usuario-ci" className="form-label small fw-semibold">
                        Cédula de Identidad (CI)
                      </label>
                      <input
                        id="usuario-ci"
                        type="text"
                        className={`form-control form-control-sm ${errors.ci ? 'is-invalid' : ''}`}
                        placeholder="Número de CI del titular"
                        disabled={!!docenteVinculado}
                        {...register('ci')}
                      />
                      {errors.ci && (
                        <div className="invalid-feedback">{errors.ci.message}</div>
                      )}
                    </div>

                    {cargoSeleccionadoEnForm !== 'docente_afiliado' && !docenteVinculado && (
                      <div className="col-12 col-md-6">
                        <label htmlFor="usuario-codigo-acceso" className="form-label small fw-semibold">
                          Código de Acceso Directivo 
                        </label>
                        <input
                          id="usuario-codigo-acceso"
                          type="text"
                          className={`form-control form-control-sm ${
                            errors.codigo_acceso ? 'is-invalid' : ''
                          }`}
                          placeholder="Ej. DIR-PRES-01"
                          {...register('codigo_acceso')}
                        />
                        <div className="form-text" style={{ fontSize: '0.72rem' }}>
                          Requerido para directivos no docentes para iniciar sesión en el portal.
                        </div>
                        {errors.codigo_acceso && (
                          <div className="invalid-feedback">
                            {errors.codigo_acceso.message}
                          </div>
                        )}
                      </div>
                    )}
                  </div>

                  {/* Aviso informativo de contraseña */}
                  <div className="alert alert-info py-2 px-3 mt-3 d-flex align-items-center gap-2" style={{ fontSize: '0.8rem' }}>
                    <KeyRound size={16} className="text-info flex-shrink-0" />
                    <div>
                      Por seguridad institucional, el <strong>CI del titular</strong> será registrado como su contraseña inicial. La persona verá un aviso para cambiarla voluntariamente tras su primer ingreso.
                    </div>
                  </div>

                  {/* Caja de error 422 dentro del form */}
                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mt-3 d-flex align-items-center gap-2" role="alert">
                      <AlertTriangle size={18} className="flex-shrink-0" />
                      <div>{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalCrearAbierto(false)}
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
                    <span>Crear Cuenta</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}

      {/* Modal Reasignar Cargo */}
      {modalCargoAbierto && usuarioSeleccionado && (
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
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2">
                  <ArrowLeftRight size={20} className="text-primary" />
                  <span>Reasignar Cargo Directivo</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalCargoAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <div className="modal-body px-4 py-3">
                <p className="small text-secondary mb-3">
                  Seleccione el nuevo cargo institucional para <strong>{usuarioSeleccionado.name}</strong> ({usuarioSeleccionado.email}).
                </p>

                <div className="mb-3">
                  <label htmlFor="usuario-nuevo-cargo" className="form-label small fw-semibold">Nuevo Cargo</label>
                  <select
                    id="usuario-nuevo-cargo"
                    className="form-select form-select-sm"
                    value={nuevoCargo}
                    onChange={(e) => setNuevoCargo(e.target.value)}
                  >
                    {CARGOS_OPCIONES.map((c) => (
                      <option key={c.valor} value={c.valor}>
                        {c.etiqueta}
                      </option>
                    ))}
                  </select>
                </div>

                {errorServidor && (
                  <div className="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                    <AlertTriangle size={18} className="flex-shrink-0" />
                    <div>{errorServidor}</div>
                  </div>
                )}
              </div>

              <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                <button
                  type="button"
                  className="btn btn-sm btn-outline-secondary"
                  onClick={() => setModalCargoAbierto(false)}
                  disabled={guardando}
                >
                  Cancelar
                </button>
                <button
                  type="button"
                  className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                  onClick={handleConfirmarReasignacion}
                  disabled={guardando}
                >
                  {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                  <span>Aplicar Cambio</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default UsuariosRoles;
