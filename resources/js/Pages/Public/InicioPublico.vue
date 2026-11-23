<template>
  <div class="inicio-publico min-vh-100 d-flex flex-column bg-light">
    <!-- Barra superior institucional -->
    <header class="navbar navbar-dark bg-navy py-3 shadow-sm border-bottom">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
          <div class="brand-shield d-flex align-items-center justify-content-center text-gold">
            <i class="bi bi-mortarboard-fill fs-3" aria-hidden="true"></i>
          </div>
          <div>
            <h1 class="h4 mb-0 fw-bold text-white tracking-wide" style="letter-spacing: 1px;">AUPFICH</h1>
            <p class="mb-0 text-gold-light small" style="line-height: 1.2;">
              Asociación Universitaria de Profesores — Facultad Integral del Chaco (UAGRM)
            </p>
          </div>
        </div>
        <router-link
          to="/ingresar"
          class="btn btn-outline-light btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
          style="min-height: 44px;"
        >
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
          <span>Ingresar</span>
        </router-link>
      </div>
    </header>

    <!-- Contenido principal / Presentación estática -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10 text-center">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary-subtle text-primary fw-semibold mb-3">
              <i class="bi bi-shield-check" aria-hidden="true"></i>
              <span>Portal Institucional Oficial</span>
            </div>

            <h2 class="display-6 fw-bold text-navy mb-4" style="line-height: 1.3;">
              Asociación Universitaria de Profesores de la Facultad Integral del Chaco
            </h2>

            <!-- 2 líneas institucionales claras y concisas -->
            <p class="lead text-secondary mb-3" style="font-size: 1.2rem; line-height: 1.6;">
              Plataforma gremial digital al servicio de los docentes afiliados y la mesa directiva de la Facultad Integral del Chaco (UAGRM).
            </p>
            <p class="text-muted mb-5" style="font-size: 1.05rem; line-height: 1.6;">
              Garantizando la transparencia y control de aportes DAF, la gestión de actas y resoluciones gremiales, y un canal directo de atención docente.
            </p>

            <!-- Botón destacado de acción -->
            <div class="d-flex justify-content-center gap-3">
              <router-link
                to="/ingresar"
                class="btn btn-navy px-5 py-3 fw-bold shadow d-inline-flex align-items-center justify-content-center gap-2"
                style="min-height: 48px; font-size: 1.125rem;"
              >
                <i class="bi bi-box-arrow-in-right fs-5" aria-hidden="true"></i>
                <span>Ingresar al Sistema</span>
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Pie de página institucional sobrio -->
    <footer class="bg-navy text-white py-3 border-top mt-auto">
      <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <div class="text-white-75">
          Campus Universitario FICH, Camiri — Santa Cruz, Bolivia &bull; UAGRM
        </div>
        <div class="text-white-50">
          contacto@aupfich.org &bull; &copy; 2026 AUPFICH
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
// Vista pública estática mínima de bienvenida institucional
</script>

<style scoped>
.inicio-publico {
  font-family: var(--font-ui, "Inter", system-ui, sans-serif);
}

.bg-navy {
  background-color: #0c1a2e !important;
}

.text-navy {
  color: #0c1a2e !important;
}

.text-gold {
  color: #fbbf24 !important;
}

.text-gold-light {
  color: #fde68a !important;
}

.brand-shield {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(251, 191, 36, 0.5);
  flex-shrink: 0;
}

.btn-navy {
  background-color: #1E40AF;
  color: #ffffff;
  border: none;
  transition: all 0.2s ease;
}

.btn-navy:hover {
  background-color: #172554;
  color: #ffffff;
}
</style>
