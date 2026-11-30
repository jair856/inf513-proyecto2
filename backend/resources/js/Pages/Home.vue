<template>
    <div class="welcome-container">
        <h1>Nuevo Sistema</h1>
        <p>
            El proyecto ha sido reiniciado. Todo listo para comenzar desde cero.
        </p>
    </div>
</template>

<script setup lang="ts">
// Componente inicial vacío
</script>

<style scoped>
.welcome-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 80vh;
    text-align: center;
    font-family:
        system-ui,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        Roboto,
        Oxygen,
        Ubuntu,
        Cantarell,
        sans-serif;
}
h1 {
    font-size: 2.2rem;
    color: #1f2937;
    margin-bottom: 0.75rem;
}
p {
    font-size: 1.1rem;
    color: #6b7280;
}
</style>
