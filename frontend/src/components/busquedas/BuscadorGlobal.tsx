import React, { useState, useEffect, useRef, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { Search, X, Loader2, Users, FolderOpen, Megaphone, Receipt, Shield, ArrowUpRight } from 'lucide-react';
import { api } from '@/services/api';

export interface ResultadoBusquedaItem {
  id: number;
  titulo: string;
  subtitulo: string;
  tipo: 'docente' | 'documento' | 'aviso' | 'egreso' | 'usuario';
  url?: string;
  estado?: string;
}

export interface RespuestaBusquedaGlobal {
  query: string;
  docentes?: ResultadoBusquedaItem[];
  documentos?: ResultadoBusquedaItem[];
  avisos?: ResultadoBusquedaItem[];
  egresos?: ResultadoBusquedaItem[];
  usuarios?: ResultadoBusquedaItem[];
}

interface BuscadorGlobalProps {
  esPublico?: boolean;
  placeholder?: string;
  className?: string;
  anchoMaximo?: string;
}

export const BuscadorGlobal: React.FC<BuscadorGlobalProps> = ({
  esPublico = false,
  placeholder = esPublico ? 'Buscar en avisos y documentos...' : 'Buscar docentes, documentos, egresos...',
  className = '',
  anchoMaximo = '450px',
}) => {
  const [query, setQuery] = useState<string>('');
  const [resultados, setResultados] = useState<RespuestaBusquedaGlobal | null>(null);
  const [cargando, setCargando] = useState<boolean>(false);
  const [mostrarDropdown, setMostrarDropdown] = useState<boolean>(false);
  const [itemIndexActivo, setItemIndexActivo] = useState<number>(-1);

  const containerRef = useRef<HTMLDivElement>(null);
  const inputRef = useRef<HTMLInputElement>(null);
  const debounceTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const abortControllerRef = useRef<AbortController | null>(null);
  const navigate = useNavigate();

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

  const realizarBusqueda = useCallback(
    async (termino: string) => {
      const q = termino.trim();
      if (q.length < 2) {
        setResultados(null);
        setCargando(false);
        return;
      }

      if (abortControllerRef.current) {
        abortControllerRef.current.abort();
      }
      abortControllerRef.current = new AbortController();

      setCargando(true);
      try {
        const endpoint = esPublico ? '/publico/buscar' : '/buscar';
        const res = await api.get<RespuestaBusquedaGlobal>(endpoint, {
          params: { q },
          signal: abortControllerRef.current.signal,
        });
        setResultados(res.data);
        setMostrarDropdown(true);
        setItemIndexActivo(-1);
      } catch (err: any) {
        if (err?.name !== 'CanceledError') {
          setResultados(null);
        }
      } finally {
        setCargando(false);
      }
    },
    [esPublico]
  );

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const valor = e.target.value;
    setQuery(valor);

    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current);
    }

    if (valor.trim().length < 2) {
      setResultados(null);
      setCargando(false);
      return;
    }

    setCargando(true);
    debounceTimerRef.current = setTimeout(() => {
      void realizarBusqueda(valor);
    }, 300);
  };

  const handleLimpiar = () => {
    setQuery('');
    setResultados(null);
    setMostrarDropdown(false);
    setItemIndexActivo(-1);
    if (abortControllerRef.current) {
      abortControllerRef.current.abort();
    }
    inputRef.current?.focus();
  };

  // Lista aplanada de todos los ítems para navegación con teclado
  const itemsAplanados: ResultadoBusquedaItem[] = React.useMemo(() => {
    if (!resultados) return [];
    return [
      ...(resultados.docentes || []),
      ...(resultados.documentos || []),
      ...(resultados.avisos || []),
      ...(resultados.egresos || []),
      ...(resultados.usuarios || []),
    ];
  }, [resultados]);

  const totalResultados = itemsAplanados.length;

  const seleccionarItem = (item: ResultadoBusquedaItem) => {
    setMostrarDropdown(false);
    if (item.url && item.url !== '/') {
      void navigate(item.url);
    }
  };

  const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === 'Escape') {
      setMostrarDropdown(false);
      return;
    }

    if (!mostrarDropdown || totalResultados === 0) return;

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      setItemIndexActivo((prev) => (prev < totalResultados - 1 ? prev + 1 : 0));
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      setItemIndexActivo((prev) => (prev > 0 ? prev - 1 : totalResultados - 1));
    } else if (e.key === 'Enter') {
      e.preventDefault();
      if (itemIndexActivo >= 0 && itemIndexActivo < totalResultados) {
        seleccionarItem(itemsAplanados[itemIndexActivo]);
      }
    }
  };

  return (
    <div
      ref={containerRef}
      className={`position-relative w-100 ${className}`}
      style={{ maxWidth: anchoMaximo }}
    >
      <div className="input-group input-group-sm">
        <span className="input-group-text bg-body border-end-0 text-secondary">
          {cargando ? (
            <Loader2 size={16} className="text-primary animate-spin" />
          ) : (
            <Search size={16} />
          )}
        </span>
        <input
          ref={inputRef}
          type="search"
          className="form-control border-start-0 border-end-0 bg-body shadow-none"
          placeholder={placeholder}
          value={query}
          onChange={handleInputChange}
          onFocus={() => {
            if (resultados && query.trim().length >= 2) {
              setMostrarDropdown(true);
            }
          }}
          onKeyDown={handleKeyDown}
          aria-label={placeholder}
          aria-expanded={mostrarDropdown}
          role="combobox"
          aria-autocomplete="list"
        />
        {query && (
          <button
            type="button"
            className="btn btn-outline-secondary border-start-0 bg-body text-secondary"
            onClick={handleLimpiar}
            title="Limpiar búsqueda"
            aria-label="Limpiar búsqueda"
          >
            <X size={14} />
          </button>
        )}
      </div>

      {/* Dropdown de resultados categorizados */}
      {mostrarDropdown && (
        <div
          className="position-absolute start-0 end-0 mt-1 bg-body rounded-3 shadow-lg border overflow-hidden z-3"
          style={{ maxHeight: '420px', overflowY: 'auto' }}
        >
          {totalResultados === 0 ? (
            <div className="p-3 text-center text-muted small">
              {cargando ? (
                <span>Buscando resultados...</span>
              ) : (
                <span>No se encontraron coincidencias para &quot;<strong>{query}</strong>&quot;</span>
              )}
            </div>
          ) : (
            <div className="py-2">
              {(
                [
                  {
                    key: 'doc',
                    items: resultados?.docentes,
                    titulo: 'Docentes',
                    icono: <Users size={13} className="text-primary me-2" />,
                    ultimo: false,
                  },
                  {
                    key: 'docu',
                    items: resultados?.documentos,
                    titulo: 'Documentos',
                    icono: <FolderOpen size={13} className="text-info me-2" />,
                    ultimo: false,
                  },
                  {
                    key: 'aviso',
                    items: resultados?.avisos,
                    titulo: 'Avisos y Convocatorias',
                    icono: <Megaphone size={13} className="text-warning me-2" />,
                    ultimo: false,
                  },
                  {
                    key: 'egreso',
                    items: resultados?.egresos,
                    titulo: 'Egresos Institucionales',
                    icono: <Receipt size={13} className="text-danger me-2" />,
                    ultimo: false,
                  },
                  {
                    key: 'usr',
                    items: resultados?.usuarios,
                    titulo: 'Usuarios',
                    icono: <Shield size={13} className="text-secondary me-2" />,
                    ultimo: true,
                  },
                ] as const
              ).map(
                (cat) =>
                  cat.items &&
                  cat.items.length > 0 && (
                    <div key={cat.key} className={cat.ultimo ? undefined : 'mb-2'}>
                      <div className="px-3 py-1 text-uppercase text-secondary fw-semibold small bg-body-tertiary d-flex align-items-center">
                        {cat.icono}
                        {cat.titulo} ({cat.items.length})
                      </div>
                      {cat.items.map((item) => {
                        const idx = itemsAplanados.indexOf(item);
                        const activo = idx === itemIndexActivo;
                        return (
                          <button
                            key={`${cat.key}-${item.id}`}
                            type="button"
                            className={`w-100 text-start border-0 border-bottom px-3 py-2 d-flex align-items-center justify-content-between ${
                              activo ? 'bg-primary-subtle' : 'bg-transparent hover-bg-light'
                            }`}
                            onClick={() => seleccionarItem(item)}
                          >
                            <div className="me-2 text-truncate">
                              <div className="fw-semibold text-body small text-truncate">
                                {item.titulo}
                              </div>
                              <div className="text-secondary" style={{ fontSize: '0.75rem' }}>
                                {item.subtitulo}
                              </div>
                            </div>
                            <ArrowUpRight size={14} className="text-muted flex-shrink-0" />
                          </button>
                        );
                      })}
                    </div>
                  )
              )}
            </div>
          )}
        </div>
      )}
    </div>
  );
};
