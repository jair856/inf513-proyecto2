import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  FolderOpen,
  PlusCircle,
  RefreshCw,
  Search,
  FileText,
  Eye,
  Lock,
  Unlock,
  AlertTriangle,
  Tag,
  Calendar,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAuth } from '@/hooks/useAuth';
import { useAviso } from '@/hooks/useAviso';
import { useConfirm } from '@/hooks/useConfirm';
import { useArchivo } from '@/hooks/useArchivo';
import { EstadoVacio } from '@/components/common/EstadoVacio';
import { TablaTarjetas } from '@/components/tablas/TablaTarjetas';

interface DocumentoItem {
  id: number;
  titulo: string;
  tipo: 'acta' | 'resolucion' | 'balance' | 'otro';
  fecha: string;
  gestion: number;
  etiquetas?: string | null;
  archivo_path?: string | null;
  publicado: boolean;
  es_reservado: boolean;
  cargos_habilitados?: string[] | null;
  subido_por?: number | null;
  autor?: { id: number; name: string } | null;
}

const TIPOS_DOCUMENTO = [
  { valor: 'acta', etiqueta: 'Acta de Asamblea / Reunión' },
  { valor: 'resolucion', etiqueta: 'Resolución Gremial' },
  { valor: 'balance', etiqueta: 'Reporte Financiero / Balance' },
  { valor: 'otro', etiqueta: 'Otro Documento Oficial' },
];

const esquemaSubirDoc = z.object({
  titulo: z.string().min(4, 'El título debe tener al menos 4 caracteres.'),
  tipo: z.enum(['acta', 'resolucion', 'balance', 'otro']),
  fecha: z.string().min(1, 'La fecha del documento es requerida.'),
  gestion: z.number().min(2020),
  etiquetas: z.string().optional(),
  es_reservado: z.boolean(),
  cargos_habilitados: z.array(z.string()).optional(),
});

type FormSubirDoc = z.infer<typeof esquemaSubirDoc>;

export const Documentos: React.FC = () => {
  const { user } = useAuth();
  const { avisar } = useAviso();
  const { confirmar } = useConfirm();
  const { abrirArchivo, descargando } = useArchivo();

  const [documentos, setDocumentos] = useState<DocumentoItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  // Filtros
  const [busqueda, setBusqueda] = useState<string>('');
  const [filtroTipo, setFiltroTipo] = useState<string>('');
  const [filtroGestion, setFiltroGestion] = useState<string>('');

  // Modales
  const [modalSubirAbierto, setModalSubirAbierto] = useState<boolean>(false);
  const [archivoSeleccionado, setArchivoSeleccionado] = useState<File | null>(null);
  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const puedeCrear = user?.permisos?.includes('documentos.crear');
  const puedeCambiarReservado = user?.permisos?.includes('documentos.cambiar-reservado');

  const {
    register,
    handleSubmit,
    reset,
    watch,
    setValue,
    formState: { errors },
  } = useForm<FormSubirDoc>({
    resolver: zodResolver(esquemaSubirDoc),
    defaultValues: {
      titulo: '',
      tipo: 'acta',
      fecha: new Date().toISOString().split('T')[0],
      gestion: new Date().getFullYear(),
      etiquetas: '',
      es_reservado: false,
      cargos_habilitados: ['presidente', 'secretario_general', 'secretario_hacienda'],
    },
  });

  const esReservadoWatch = watch('es_reservado');
  const cargosHabilitadosWatch = watch('cargos_habilitados') || [];

  const cargarDocumentos = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<DocumentoItem[]>('/documentos', {
        params: {
          q: busqueda || undefined,
          tipo: filtroTipo || undefined,
          gestion: filtroGestion || undefined,
        },
      });
      setDocumentos(res.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener los documentos institucionales.'
      );
    } finally {
      setCargando(false);
    }
  }, [busqueda, filtroTipo, filtroGestion]);

  useEffect(() => {
    void cargarDocumentos();
  }, [cargarDocumentos]);

  const abrirModalSubir = () => {
    reset({
      titulo: '',
      tipo: 'acta',
      fecha: new Date().toISOString().split('T')[0],
      gestion: new Date().getFullYear(),
      etiquetas: '',
      es_reservado: false,
      cargos_habilitados: ['presidente', 'secretario_general', 'secretario_hacienda'],
    });
    setArchivoSeleccionado(null);
    setErrorServidor(null);
    setModalSubirAbierto(true);
  };

  const onSubmitSubir = async (valores: FormSubirDoc) => {
    if (!archivoSeleccionado) {
      setErrorServidor('Debe seleccionar el archivo digital del documento (PDF, Word, Excel, etc.).');
      return;
    }

    const formData = new FormData();
    formData.append('titulo', valores.titulo);
    formData.append('tipo', valores.tipo);
    formData.append('fecha', valores.fecha);
    formData.append('gestion', valores.gestion.toString());
    if (valores.etiquetas) {
      formData.append('etiquetas', valores.etiquetas);
    }
    formData.append('archivo', archivoSeleccionado);
    formData.append('es_reservado', valores.es_reservado ? '1' : '0');

    if (valores.es_reservado && valores.cargos_habilitados) {
      valores.cargos_habilitados.forEach((cargo) => {
        formData.append('cargos_habilitados[]', cargo);
      });
    }

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post('/documentos', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      avisar(res.data.message || 'Documento institucional publicado exitosamente.', 'success');
      setModalSubirAbierto(false);
      await cargarDocumentos();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Ocurrió un error al subir el documento.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const handleToggleCargo = (cargo: string) => {
    const actuales = [...cargosHabilitadosWatch];
    const index = actuales.indexOf(cargo);
    if (index >= 0) {
      actuales.splice(index, 1);
    } else {
      actuales.push(cargo);
    }
    setValue('cargos_habilitados', actuales);
  };

  const handleToggleReservado = async (doc: DocumentoItem) => {
    const nuevoEstado = !doc.es_reservado;
    const accion = nuevoEstado ? 'Reservar para la Directiva' : 'Liberar para Docentes Afiliados';

    const confirmado = await confirmar({
      titulo: `¿${accion}?`,
      mensaje: nuevoEstado
        ? `Al reservar "${doc.titulo}", el documento solo será visible para los miembros de la directiva institucional habilitados.`
        : `Al liberar "${doc.titulo}", pasará a ser de consulta pública para todos los docentes afiliados.`,
      textoConfirmar: accion,
      peligro: nuevoEstado,
    });

    if (!confirmado) return;

    try {
      const res = await api.post(`/documentos/${doc.id}/toggle-reservado`, {
        es_reservado: nuevoEstado,
        cargos_habilitados: nuevoEstado
          ? ['presidente', 'secretario_general', 'secretario_hacienda']
          : [],
      });
      avisar(res.data.message || 'Condición de reservado actualizada correctamente.', 'success');
      await cargarDocumentos();
    } catch (err: any) {
      avisar(
        err?.response?.data?.message || 'Error al cambiar la condición de reservado.',
        'danger'
      );
    }
  };

  const formatearBadgeTipo = (tipo: string) => {
    switch (tipo) {
      case 'acta':
        return <span className="badge bg-primary-subtle text-primary border border-primary-subtle">Acta</span>;
      case 'resolucion':
        return <span className="badge bg-success-subtle text-success border border-success-subtle">Resolución</span>;
      case 'balance':
        return <span className="badge bg-info-subtle text-info-emphasis border border-info-subtle">Balance</span>;
      default:
        return <span className="badge bg-secondary-subtle text-secondary border">Otro</span>;
    }
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <FolderOpen className="text-primary" size={28} />
            <span>Gestión Documental Institucional</span>
          </h2>
          <p className="text-secondary small mb-0">
            Repositorio digital de actas, resoluciones, balances y documentos gremiales auditables.
          </p>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarDocumentos}
            disabled={cargando}
            title="Refrescar lista"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          {puedeCrear && (
            <button
              type="button"
              className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
              onClick={abrirModalSubir}
            >
              <PlusCircle size={16} />
              <span>Publicar Documento</span>
            </button>
          )}
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Barra de Búsqueda y Filtros */}
      <div className="card shadow-sm border-0 rounded-3 mb-4 p-3 bg-body">
        <div className="row g-2 align-items-center">
          <div className="col-12 col-md-5">
            <div className="input-group input-group-sm">
              <span className="input-group-text bg-body">
                <Search size={15} />
              </span>
              <input
                type="text"
                className="form-control"
                placeholder="Buscar por título, contenido o etiqueta..."
                value={busqueda}
                onChange={(e) => setBusqueda(e.target.value)}
              />
            </div>
          </div>
          <div className="col-12 col-sm-6 col-md-3">
            <select
              className="form-select form-select-sm"
              value={filtroTipo}
              onChange={(e) => setFiltroTipo(e.target.value)}
            >
              <option value="">-- Todos los tipos --</option>
              {TIPOS_DOCUMENTO.map((t) => (
                <option key={t.valor} value={t.valor}>
                  {t.etiqueta}
                </option>
              ))}
            </select>
          </div>
          <div className="col-12 col-sm-6 col-md-2">
            <select
              className="form-select form-select-sm"
              value={filtroGestion}
              onChange={(e) => setFiltroGestion(e.target.value)}
            >
              <option value="">-- Gestión --</option>
              {[2026, 2025, 2024, 2023, 2022].map((g) => (
                <option key={g} value={g}>
                  Gestión {g}
                </option>
              ))}
            </select>
          </div>
          <div className="col-12 col-md-2 text-md-end">
            {(busqueda || filtroTipo || filtroGestion) && (
              <button
                type="button"
                className="btn btn-sm btn-link text-secondary text-decoration-none p-0"
                onClick={() => {
                  setBusqueda('');
                  setFiltroTipo('');
                  setFiltroGestion('');
                }}
              >
                Limpiar filtros
              </button>
            )}
          </div>
        </div>
      </div>

      {/* Tabla de Documentos */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando documentos institucionales...</div>
          </div>
        ) : documentos.length === 0 ? (
          <EstadoVacio
            icono={<FolderOpen size={32} />}
            titulo="No se encontraron documentos"
            explicacion="No existen documentos que coincidan con los criterios de búsqueda especificados."
          />
        ) : (
          <TablaTarjetas className="table-hover">
            <thead className="table-light text-secondary small text-uppercase">
              <tr>
                <th>Documento y Etiquetas</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Gestión</th>
                <th>Acceso</th>
                <th className="text-end pe-4">Acciones</th>
              </tr>
            </thead>
            <tbody className="small">
              {documentos.map((doc) => (
                <tr key={doc.id}>
                  <td data-label="Documento">
                    <div className="min-w-0">
                      <div className="fw-semibold text-body d-flex align-items-center justify-content-end justify-content-sm-start gap-2">
                        <FileText size={16} className="text-primary flex-shrink-0" />
                        <span>{doc.titulo}</span>
                      </div>
                      {doc.etiquetas && (
                        <div className="text-muted d-flex align-items-center justify-content-end justify-content-sm-start gap-1 mt-1" style={{ fontSize: '0.75rem' }}>
                          <Tag size={12} className="flex-shrink-0" />
                          <span>{doc.etiquetas}</span>
                        </div>
                      )}
                    </div>
                  </td>
                  <td data-label="Tipo">{formatearBadgeTipo(doc.tipo)}</td>
                  <td data-label="Fecha" className="text-secondary">
                    <div className="d-flex align-items-center justify-content-end justify-content-sm-start gap-1">
                      <Calendar size={13} className="text-muted flex-shrink-0" />
                      <span>
                        {new Date(doc.fecha).toLocaleDateString('es-BO', { dateStyle: 'medium' })}
                      </span>
                    </div>
                  </td>
                  <td data-label="Gestión" className="fw-bold text-secondary">{doc.gestion}</td>
                  <td data-label="Acceso">
                    {doc.es_reservado ? (
                      <span className="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                        <Lock size={12} />
                        <span>Reservado Directiva</span>
                      </span>
                    ) : (
                      <span className="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                        <Unlock size={12} />
                        <span>Público Docentes</span>
                      </span>
                    )}
                  </td>
                  <td className="text-end pe-4 celda-acciones">
                    <div className="btn-group btn-group-sm">
                      {/* Ver archivo sin descargarlo */}
                      <button
                        type="button"
                        className="btn btn-primary d-inline-flex align-items-center gap-1"
                        disabled={descargando}
                        onClick={() => abrirArchivo(`/documentos/${doc.id}/archivo`)}
                        title="Ver documento"
                      >
                        <Eye size={14} />
                        <span>Ver</span>
                      </button>

                      {/* Cambiar reservado/público */}
                      {puedeCambiarReservado && (
                        <button
                          type="button"
                          className={`btn d-inline-flex align-items-center gap-1 ${
                            doc.es_reservado ? 'btn-outline-success' : 'btn-outline-warning'
                          }`}
                          onClick={() => handleToggleReservado(doc)}
                          title={
                            doc.es_reservado
                              ? 'Liberar documento para todos los docentes'
                              : 'Reservar documento solo para directiva'
                          }
                          aria-label={
                            doc.es_reservado
                              ? 'Liberar documento para todos los docentes'
                              : 'Reservar documento solo para directiva'
                          }
                        >
                          {doc.es_reservado ? <Unlock size={14} /> : <Lock size={14} />}
                          <span className="d-sm-none">{doc.es_reservado ? 'Liberar' : 'Reservar'}</span>
                        </button>
                      )}
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </TablaTarjetas>
        )}
      </div>

      {/* Modal Subir Documento */}
      {modalSubirAbierto && (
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
                  <PlusCircle size={20} className="text-primary" />
                  <span>Publicar Documento Institucional</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalSubirAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit(onSubmitSubir)}>
                <div className="modal-body px-4 py-3">
                  <div className="row g-3">
                    <div className="col-12">
                      <label htmlFor="doc-titulo" className="form-label small fw-semibold">
                        Título Oficial del Documento 
                      </label>
                      <input
                        id="doc-titulo"
                        type="text"
                        className={`form-control form-control-sm ${errors.titulo ? 'is-invalid' : ''}`}
                        placeholder="Ej. Acta de Asamblea General Extraordinaria N° 03/2026"
                        {...register('titulo')}
                      />
                      {errors.titulo && <div className="invalid-feedback">{errors.titulo.message}</div>}
                    </div>

                    <div className="col-12 col-md-6">
                      <label htmlFor="doc-tipo" className="form-label small fw-semibold">
                        Tipo de Documento 
                      </label>
                      <select
                        id="doc-tipo"
                        className={`form-select form-select-sm ${errors.tipo ? 'is-invalid' : ''}`}
                        {...register('tipo')}
                      >
                        {TIPOS_DOCUMENTO.map((t) => (
                          <option key={t.valor} value={t.valor}>
                            {t.etiqueta}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-12 col-md-3">
                      <label htmlFor="doc-fecha" className="form-label small fw-semibold">Fecha </label>
                      <input
                        id="doc-fecha"
                        type="date"
                        readOnly
                        aria-readonly="true"
                        className={`form-control form-control-sm ${errors.fecha ? 'is-invalid' : ''}`}
                        {...register('fecha')}
                      />
                    </div>

                    <div className="col-12 col-md-3">
                      <label htmlFor="doc-gestion" className="form-label small fw-semibold">Gestión </label>
                      <input
                        id="doc-gestion"
                        type="number"
                        readOnly
                        aria-readonly="true"
                        className={`form-control form-control-sm ${errors.gestion ? 'is-invalid' : ''}`}
                        {...register('gestion', { valueAsNumber: true })}
                      />
                    </div>

                    <div className="col-12">
                      <label htmlFor="doc-etiquetas" className="form-label small fw-semibold">Etiquetas Temáticas (Opcional)</label>
                      <input
                        id="doc-etiquetas"
                        type="text"
                        className="form-control form-control-sm"
                        placeholder="Ej. asamblea, sueldos, elecciones, estatutos"
                        {...register('etiquetas')}
                      />
                    </div>

                    <div className="col-12">
                      <label htmlFor="doc-archivo" className="form-label small fw-semibold">
                        Archivo Digital (Hasta 20 MB) 
                      </label>
                      <input
                        id="doc-archivo"
                        type="file"
                        className="form-control form-control-sm"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.odp,.txt,.csv,.rtf"
                        onChange={(e) => {
                          if (e.target.files && e.target.files[0]) {
                            setArchivoSeleccionado(e.target.files[0]);
                          }
                        }}
                        required
                      />
                      <div className="form-text" style={{ fontSize: '0.72rem' }}>
                        Admite formatos ofimáticos estándar: PDF, Word, Excel, PowerPoint, OpenDocument y texto plano.
                      </div>
                    </div>

                    <div className="col-12">
                      <div className="form-check form-switch p-2 bg-body-tertiary rounded-2 border">
                        <input
                          className="form-check-input ms-0 me-2"
                          type="checkbox"
                          role="switch"
                          id="checkReservado"
                          {...register('es_reservado')}
                        />
                        <label className="form-check-label fw-semibold small" htmlFor="checkReservado">
                          Reservar documento exclusivamente para la Directiva
                        </label>
                      </div>
                    </div>

                    {esReservadoWatch && (
                      <div className="col-12 p-3 bg-warning-subtle rounded-3 border border-warning-subtle">
                        <span className="small fw-semibold text-warning-emphasis d-block mb-2">
                          Cargos directivos autorizados a visualizar este documento:
                        </span>
                        <div className="d-flex flex-wrap gap-3">
                          {[
                            { cargo: 'presidente', nombre: 'Presidente' },
                            { cargo: 'secretario_general', nombre: 'Secretario/a General' },
                            { cargo: 'secretario_hacienda', nombre: 'Secretario/a de Hacienda' },
                          ].map((item) => (
                            <div key={item.cargo} className="form-check">
                              <input
                                className="form-check-input"
                                type="checkbox"
                                id={`cargo-${item.cargo}`}
                                checked={cargosHabilitadosWatch.includes(item.cargo)}
                                onChange={() => handleToggleCargo(item.cargo)}
                              />
                              <label className="form-check-label small" htmlFor={`cargo-${item.cargo}`}>
                                {item.nombre}
                              </label>
                            </div>
                          ))}
                        </div>
                      </div>
                    )}
                  </div>

                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mt-3 d-flex align-items-center gap-2" role="alert">
                      <AlertTriangle size={18} className="flex-shrink-0" />
                      <div className="small">{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalSubirAbierto(false)}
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
                    <span>Publicar Documento</span>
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

export default Documentos;
