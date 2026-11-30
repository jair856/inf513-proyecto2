import React, { useState, useEffect, useRef, useCallback } from 'react';
import { Search, X, Loader2, GraduationCap } from 'lucide-react';
import { api } from '@/services/api';

export interface DocenteItem {
  id: number;
  nombres: string;
  apellidos: string;
  ci?: string | null;
  codigo_docente: string;
  carrera?: string | null;
  celular?: string | null;
  direccion?: string | null;
  email?: string | null;
  estado: string;
  user?: {
    id: number;
    email?: string | null;
    is_active?: boolean;
    cargo?: string;
  } | null;
  [key: string]: any;
}

interface BuscadorDocenteProps {
  placeholder?: string;
  onSelect?: (docente: DocenteItem) => void;
  onClear?: () => void;
  onQueryChange?: (query: string) => void;
  inputId?: string;
  initialQuery?: string;
}

export const BuscadorDocente: React.FC<BuscadorDocenteProps> = ({
  placeholder = 'Buscar por nombre, apellido o código...',
  onSelect,
  onClear,
  onQueryChange,
  inputId,
  initialQuery = '',
}) => {
  const [query, setQuery] = useState<string>(initialQuery);
  const [resultados, setResultados] = useState<DocenteItem[]>([]);
  const [mostrarDropdown, setMostrarDropdown] = useState<boolean>(false);
  const [cargando, setCargando] = useState<boolean>(false);
  const [mensaje, setMensaje] = useState<'' | 'corto' | 'vacio' | 'error'>('');

  const containerRef = useRef<HTMLDivElement>(null);
  const debounceTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null);

  useEffect(() => {
    setQuery(initialQuery);
  }, [initialQuery]);

  // Cerrar dropdown al hacer clic fuera
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (containerRef.current && !containerRef.current.contains(e.target as Node)) {
        setMostrarDropdown(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, []);

  const buscarDocentes = useCallback(async (termino: string) => {
    const term = termino.trim();
    if (term.length < 2) {
      setResultados([]);
      setMostrarDropdown(false);
      setMensaje(term.length > 0 ? 'corto' : '');
      return;
    }

    setCargando(true);
    setMensaje('');
    try {
      const res = await api.get('/docentes/search', {
        params: { q: term },
      });
      const datos: DocenteItem[] = res.data;
      setResultados(datos);
      setMostrarDropdown(datos.length > 0);
      setMensaje(datos.length === 0 ? 'vacio' : '');
    } catch {
      setResultados([]);
      setMostrarDropdown(false);
      setMensaje('error');
    } finally {
      setCargando(false);
    }
  }, []);

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const val = e.target.value;
    setQuery(val);
    if (onQueryChange) {
      onQueryChange(val);
    }

    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current);
    }

    debounceTimerRef.current = setTimeout(() => {
      void buscarDocentes(val);
    }, 300);
  };

  const limpiar = () => {
    setQuery('');
    setResultados([]);
    setMostrarDropdown(false);
    setMensaje('');
    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current);
    }
    if (onQueryChange) {
      onQueryChange('');
    }
    if (onClear) {
      onClear();
    }
  };

  const seleccionar = (docente: DocenteItem) => {
    setQuery(`${docente.nombres} ${docente.apellidos}`);
    setMostrarDropdown(false);
    if (onSelect) {
      onSelect(docente);
    }
  };

  return (
    <div className="buscador-container position-relative" ref={containerRef}>
      <div className="input-group">
        <span className="input-group-text bg-body-tertiary">
          <Search size={18} className="text-secondary" />
        </span>
        <input
          id={inputId}
          type="text"
          className="form-control"
          placeholder={placeholder}
          value={query}
          onChange={handleChange}
          onFocus={() => {
            if (resultados.length > 0) setMostrarDropdown(true);
          }}
          aria-label="Buscar docente"
          autoComplete="off"
        />
        {query && (
          <button
            type="button"
            className="btn btn-outline-secondary"
            onClick={limpiar}
            title="Limpiar búsqueda"
            aria-label="Limpiar búsqueda"
          >
            <X size={16} />
          </button>
        )}
      </div>

      {/* Dropdown de sugerencias */}
      {mostrarDropdown && resultados.length > 0 && (
        <div
          className="dropdown-menu show w-100 shadow-lg p-0 mt-1 border position-absolute"
          style={{ zIndex: 1050, maxHeight: '320px', overflowY: 'auto' }}
        >
          {resultados.map((docente) => (
            <button
              key={docente.id}
              type="button"
              className="dropdown-item py-2 px-3 border-bottom text-start d-flex justify-content-between align-items-center"
              onClick={() => seleccionar(docente)}
            >
              <div>
                <div className="fw-semibold text-body">
                  {docente.nombres} {docente.apellidos}
                </div>
                {docente.carrera && (
                  <div className="small text-secondary d-flex align-items-center gap-1">
                    <GraduationCap size={14} />
                    <span>{docente.carrera}</span>
                  </div>
                )}
              </div>
              <div className="text-end ms-2">
                <span className="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                  Reg: {docente.codigo_docente}
                </span>
                {docente.ci && (
                  <div className="text-muted" style={{ fontSize: '0.75rem' }}>
                    CI: {docente.ci}
                  </div>
                )}
              </div>
            </button>
          ))}
        </div>
      )}

      {/* Estados de carga o mensajes */}
      {cargando && (
        <div className="text-muted small mt-1 d-flex align-items-center gap-1">
          <Loader2 size={14} className="spinner-border-sm" />
          <span>Buscando sugerencias...</span>
        </div>
      )}

      {mensaje === 'corto' && !cargando && (
        <div className="text-muted small mt-1">Escriba al menos 2 caracteres para sugerencias.</div>
      )}

      {mensaje === 'vacio' && !cargando && (
        <div className="text-muted small mt-1">No se encontraron docentes con ese criterio.</div>
      )}

      {mensaje === 'error' && !cargando && (
        <div className="text-danger small mt-1">Error al consultar el servidor.</div>
      )}
    </div>
  );
};
