import React from 'react';

interface TablaTarjetasProps {
  children: React.ReactNode;
  className?: string;
}

export const TablaTarjetas: React.FC<TablaTarjetasProps> = ({ children, className = '' }) => {
  return (
    <div className="table-responsive">
      <table className={`table tabla-tarjetas align-middle mb-0 ${className}`}>
        {children}
      </table>
    </div>
  );
};
