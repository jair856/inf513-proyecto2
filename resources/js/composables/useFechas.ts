export const formatFecha = (valor?: string | null): string => {
    if (!valor) {
        return '';
    }

    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(valor);

    if (!match) {
        return valor;
    }

    const [, anio, mes, dia] = match;

    return `${dia}/${mes}/${anio}`;
};

export const hoyLocal = (): string => {
    const hoy = new Date();
    const anio = hoy.getFullYear();
    const mes = (hoy.getMonth() + 1).toString().padStart(2, '0');
    const dia = hoy.getDate().toString().padStart(2, '0');

    return `${anio}-${mes}-${dia}`;
};

export const FECHA_MINIMA = '2020-01-01';

export const abrirSelectorFecha = (event: MouseEvent): void => {
    try {
        (
            event.currentTarget as HTMLInputElement & { showPicker: () => void }
        ).showPicker();
    } catch {
        // El selector nativo puede no estar disponible en todos los navegadores.
    }
};
