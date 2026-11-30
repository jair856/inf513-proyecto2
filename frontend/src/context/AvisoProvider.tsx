import React, { createContext, useContext, useState, useCallback } from 'react';
import { CheckCircle2, AlertCircle, AlertTriangle, Info } from 'lucide-react';

export type AvisoTipo = 'success' | 'danger' | 'warning' | 'info';

export interface AvisoItem {
  id: string;
  mensaje: string;
  tipo: AvisoTipo;
  persistente?: boolean;
}

interface AvisoContextType {
  avisar: (mensaje: string, tipo?: AvisoTipo, persistente?: boolean) => void;
  removerAviso: (id: string) => void;
}

const AvisoContext = createContext<AvisoContextType | null>(null);

export const AvisoProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [avisos, setAvisos] = useState<AvisoItem[]>([]);

  const removerAviso = useCallback((id: string) => {
    setAvisos((prev) => prev.filter((a) => a.id !== id));
  }, []);

  const avisar = useCallback(
    (mensaje: string, tipo: AvisoTipo = 'info', persistente: boolean = false) => {
      const id = `${Date.now()}-${Math.random().toString(36).substring(2, 9)}`;
      setAvisos((prev) => [...prev, { id, mensaje, tipo, persistente }]);

      if (!persistente) {
        setTimeout(() => {
          removerAviso(id);
        }, 5000);
      }
    },
    [removerAviso]
  );

  const getIcon = (tipo: AvisoTipo) => {
    switch (tipo) {
      case 'success':
        return <CheckCircle2 size={18} className="text-success flex-shrink-0" />;
      case 'danger':
        return <AlertCircle size={18} className="text-danger flex-shrink-0" />;
      case 'warning':
        return <AlertTriangle size={18} className="text-warning flex-shrink-0" />;
      default:
        return <Info size={18} className="text-primary flex-shrink-0" />;
    }
  };

  const getAlertClass = (tipo: AvisoTipo) => {
    switch (tipo) {
      case 'success':
        return 'alert-success border-success-subtle';
      case 'danger':
        return 'alert-danger border-danger-subtle';
      case 'warning':
        return 'alert-warning border-warning-subtle';
      default:
        return 'alert-primary border-primary-subtle';
    }
  };

  return (
    <AvisoContext.Provider value={{ avisar, removerAviso }}>
      {children}
      {avisos.length > 0 && (
        <div
          className="position-fixed top-0 end-0 p-3"
          style={{ zIndex: 9999, maxWidth: '420px', width: '100%' }}
        >
          {avisos.map((aviso) => (
            <div
              key={aviso.id}
              className={`alert ${getAlertClass(
                aviso.tipo
              )} alert-dismissible fade show shadow-sm d-flex align-items-center gap-2 mb-2 py-2 px-3`}
              role="alert"
            >
              {getIcon(aviso.tipo)}
              <div className="flex-grow-1 text-break" style={{ fontSize: '0.95rem' }}>
                {aviso.mensaje}
              </div>
              <button
                type="button"
                className="btn-close ms-auto"
                aria-label="Cerrar aviso"
                onClick={() => removerAviso(aviso.id)}
                style={{ padding: '0.75rem' }}
              />
            </div>
          ))}
        </div>
      )}
    </AvisoContext.Provider>
  );
};

export const useAviso = () => {
  const context = useContext(AvisoContext);
  if (!context) {
    throw new Error('useAviso debe utilizarse dentro de un AvisoProvider');
  }
  return context;
};
