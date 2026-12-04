import React, { createContext, useContext, useState, useRef, useCallback } from 'react';
import { AlertTriangle, HelpCircle } from 'lucide-react';

export interface ConfirmOptions {
  titulo?: string;
  mensaje: string;
  textoConfirmar?: string;
  textoCancelar?: string;
  peligro?: boolean;
}

interface ConfirmContextType {
  confirmar: (opciones: ConfirmOptions | string) => Promise<boolean>;
}

const ConfirmContext = createContext<ConfirmContextType | null>(null);

export const ConfirmProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [estado, setEstado] = useState<{
    visible: boolean;
    opciones: ConfirmOptions;
  }>({
    visible: false,
    opciones: { mensaje: '' },
  });

  const resolverRef = useRef<((valor: boolean) => void) | null>(null);

  const confirmar = useCallback((opciones: ConfirmOptions | string): Promise<boolean> => {
    const opts: ConfirmOptions =
      typeof opciones === 'string'
        ? { mensaje: opciones, titulo: 'Confirmación' }
        : { titulo: 'Confirmación', textoConfirmar: 'Confirmar', textoCancelar: 'Cancelar', ...opciones };

    return new Promise<boolean>((resolve) => {
      resolverRef.current = resolve;
      setEstado({
        visible: true,
        opciones: opts,
      });
    });
  }, []);

  const responder = useCallback((valor: boolean) => {
    setEstado((prev) => ({ ...prev, visible: false }));
    if (resolverRef.current) {
      resolverRef.current(valor);
      resolverRef.current = null;
    }
  }, []);

  return (
    <ConfirmContext.Provider value={{ confirmar }}>
      {children}
      {estado.visible && (
        <div
          className="modal fade show d-block"
          tabIndex={-1}
          role="dialog"
          style={{ backgroundColor: 'rgba(0, 0, 0, 0.55)', zIndex: 10050 }}
          onClick={(e) => {
            if (
              e.target === e.currentTarget ||
              (e.target instanceof HTMLElement && e.target.classList.contains('modal-dialog'))
            ) {
              responder(false);
            }
          }}
        >
          <div
            className="modal-dialog modal-dialog-centered modal-dialog-custom"
            style={{ maxWidth: '440px' }}
          >
            <div className="modal-content shadow-lg border-0 rounded-3">
              <div className="modal-header border-0 pb-0 pt-3 px-4">
                <div className="d-flex align-items-center gap-2">
                  {estado.opciones.peligro ? (
                    <div
                      className="rounded-circle d-flex align-items-center justify-content-center bg-danger-subtle text-danger"
                      style={{ width: '36px', height: '36px' }}
                    >
                      <AlertTriangle size={20} />
                    </div>
                  ) : (
                    <div
                      className="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary"
                      style={{ width: '36px', height: '36px' }}
                    >
                      <HelpCircle size={20} />
                    </div>
                  )}
                  <h5 className="modal-title fw-semibold fs-5 mb-0">
                    {estado.opciones.titulo || 'Confirmación'}
                  </h5>
                </div>
                <button
                  type="button"
                  className="btn-close"
                  aria-label="Cerrar modal"
                  onClick={() => responder(false)}
                />
              </div>

              <div className="modal-body px-4 py-3">
                <p className="text-secondary mb-0" style={{ fontSize: '1rem', lineHeight: '1.5' }}>
                  {estado.opciones.mensaje}
                </p>
              </div>

              <div className="modal-footer border-0 px-4 pb-3 pt-0 d-flex flex-wrap justify-content-end gap-2">
                <button
                  type="button"
                  className="btn btn-outline-secondary px-3"
                  onClick={() => responder(false)}
                >
                  {estado.opciones.textoCancelar || 'Cancelar'}
                </button>
                <button
                  type="button"
                  className={`btn ${estado.opciones.peligro ? 'btn-danger' : 'btn-primary'} px-3`}
                  onClick={() => responder(true)}
                  autoFocus
                >
                  {estado.opciones.textoConfirmar || 'Confirmar'}
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </ConfirmContext.Provider>
  );
};

export const useConfirm = () => {
  const context = useContext(ConfirmContext);
  if (!context) {
    throw new Error('useConfirm debe usarse dentro de un ConfirmProvider');
  }
  return context;
};
