import { useState, useEffect, useCallback } from 'react';

export type ModoColor = 'light' | 'dark' | 'auto';
export type PerfilTema = 'ninos' | 'jovenes' | 'adultos';
export type EscalaFuente = 'sm' | 'md' | 'lg';

export const useTema = () => {
  const [modo, setModo] = useState<ModoColor>(() => {
    return (localStorage.getItem('aupfich_tema_modo') as ModoColor) || 'light';
  });

  const [perfil, setPerfil] = useState<PerfilTema>(() => {
    return (localStorage.getItem('aupfich_tema_perfil') as PerfilTema) || 'adultos';
  });

  const [fontSize, setFontSize] = useState<EscalaFuente>(() => {
    return (localStorage.getItem('aupfich_font_size') as EscalaFuente) || 'md';
  });

  const [altoContraste, setAltoContraste] = useState<boolean>(() => {
    return localStorage.getItem('aupfich_alto_contraste') === 'true';
  });

  const resolverModoEfectivo = useCallback((m: ModoColor): 'light' | 'dark' => {
    if (m === 'auto') {
      const hora = new Date().getHours();
      return hora >= 18 || hora < 6 ? 'dark' : 'light';
    }
    return m;
  }, []);

  const aplicarConfiguracion = useCallback(
    (m: ModoColor, p: PerfilTema, f: EscalaFuente, c: boolean) => {
      const modoEfectivo = resolverModoEfectivo(m);
      document.documentElement.setAttribute('data-bs-theme', modoEfectivo);
      document.documentElement.setAttribute('data-theme-profile', p);
      document.documentElement.setAttribute('data-font-size', f);
      document.documentElement.setAttribute('data-high-contrast', c ? 'true' : 'false');

      localStorage.setItem('aupfich_tema_modo', m);
      localStorage.setItem('aupfich_tema_perfil', p);
      localStorage.setItem('aupfich_font_size', f);
      localStorage.setItem('aupfich_alto_contraste', c ? 'true' : 'false');
    },
    [resolverModoEfectivo]
  );

  const cambiarModo = useCallback(
    (nuevoModo: ModoColor) => {
      setModo(nuevoModo);
      aplicarConfiguracion(nuevoModo, perfil, fontSize, altoContraste);
    },
    [perfil, fontSize, altoContraste, aplicarConfiguracion]
  );

  const toggleModo = useCallback(() => {
    const siguiente: ModoColor = modo === 'light' ? 'dark' : 'light';
    cambiarModo(siguiente);
  }, [modo, cambiarModo]);

  const cambiarPerfil = useCallback(
    (nuevoPerfil: PerfilTema) => {
      setPerfil(nuevoPerfil);
      aplicarConfiguracion(modo, nuevoPerfil, fontSize, altoContraste);
    },
    [modo, fontSize, altoContraste, aplicarConfiguracion]
  );

  const cambiarFontSize = useCallback(
    (nuevaEscala: EscalaFuente) => {
      setFontSize(nuevaEscala);
      aplicarConfiguracion(modo, perfil, nuevaEscala, altoContraste);
    },
    [modo, perfil, altoContraste, aplicarConfiguracion]
  );

  const toggleAltoContraste = useCallback(() => {
    const siguiente = !altoContraste;
    setAltoContraste(siguiente);
    aplicarConfiguracion(modo, perfil, fontSize, siguiente);
  }, [modo, perfil, fontSize, altoContraste, aplicarConfiguracion]);

  useEffect(() => {
    aplicarConfiguracion(modo, perfil, fontSize, altoContraste);
  }, [modo, perfil, fontSize, altoContraste, aplicarConfiguracion]);

  useEffect(() => {
    if (modo !== 'auto') return;
    const timer = window.setInterval(() => aplicarConfiguracion(modo, perfil, fontSize, altoContraste), 60000);
    return () => window.clearInterval(timer);
  }, [modo, perfil, fontSize, altoContraste, aplicarConfiguracion]);

  return {
    modo,
    perfil,
    fontSize,
    altoContraste,
    modoEfectivo: resolverModoEfectivo(modo),
    cambiarModo,
    toggleModo,
    cambiarPerfil,
    cambiarFontSize,
    toggleAltoContraste,
  };
};
