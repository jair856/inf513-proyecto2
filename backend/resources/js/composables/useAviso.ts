import { readonly, ref } from 'vue';

export type TipoAviso = 'exito' | 'error' | 'info';
export interface Aviso {
    id: number;
    mensaje: string;
    tipo: TipoAviso;
}

const avisos = ref<Aviso[]>([]);
const temporizadores = new Map<number, number>();
let siguienteId = 0;

export function cerrarAviso(id: number) {
    window.clearTimeout(temporizadores.get(id));
    temporizadores.delete(id);
    avisos.value = avisos.value.filter((aviso) => aviso.id !== id);
}

export function avisar(
    mensaje: string,
    tipo: TipoAviso = 'exito',
    persistente = false,
) {
    if (avisos.value.length === 3) {
        cerrarAviso(avisos.value[0].id);
    }

    const id = ++siguienteId;
    avisos.value.push({ id, mensaje, tipo });

    if (tipo !== 'error' && !persistente) {
        temporizadores.set(
            id,
            window.setTimeout(() => cerrarAviso(id), 10000),
        );
    }
}

export function useAviso() {
    return { avisos: readonly(avisos), avisar, cerrarAviso };
}
