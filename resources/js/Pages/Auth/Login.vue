<template>
  <div class="landing-page" id="inicio">
    <!-- BARRA SUPERIOR INSTITUCIONAL (TOPBAR) -->
    <div class="topbar-institutional text-white py-1 d-none d-md-block">
      <div class="container d-flex justify-content-between align-items-center text-xs">
        <div class="d-flex align-items-center gap-3">
          <span><i class="bi bi-geo-alt-fill text-gold me-1"></i>Campus FICH - Camiri, Santa Cruz, Bolivia</span>
          <span><i class="bi bi-envelope-fill text-gold me-1"></i>contacto@aupfich.org</span>
          <span><i class="bi bi-telephone-fill text-gold me-1"></i>+591 70891234</span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <span class="badge bg-gold text-navy fw-bold px-2 py-1">UAGRM</span>
        </div>
      </div>
    </div>

    <!-- NAVEGACIÓN PRINCIPAL (NAVBAR STICKY) -->
    <header class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm py-2">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#inicio">
          <div class="brand-logo-shield">
            <i class="bi bi-mortarboard-fill text-gold fs-4"></i>
          </div>
          <div>
            <div class="fw-bold tracking-wider brand-name" style="letter-spacing: 2px; font-size: 1.35rem;">AUPFICH</div>
            <div class="brand-subtitle text-gold-light" style="font-size: 0.68rem; line-height: 1;">
              Asociación Universitaria de Profesores — FICH
            </div>
          </div>
        </a>

        <!-- Botón Toggle Móvil -->
        <button
          class="navbar-toggler border-0"
          type="button"
          @click="menuAbierto = !menuAbierto"
          aria-label="Abrir menú"
        >
          <i class="bi" :class="menuAbierto ? 'bi-x-lg' : 'bi-list'" style="font-size: 1.5rem;"></i>
        </button>

        <!-- Enlaces de Navegación -->
        <div class="collapse navbar-collapse" :class="{ show: menuAbierto }">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#inicio" @click="menuAbierto = false">Inicio</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#presidencia" @click="menuAbierto = false">Presidencia</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#mision-vision" @click="menuAbierto = false">Misión y Visión</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#noticias" @click="menuAbierto = false">Noticias y Avisos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#actividades" @click="menuAbierto = false">Actividades</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75" href="#contacto" @click="menuAbierto = false">Contacto</a>
            </li>
            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <a class="btn btn-gold btn-sm fw-bold px-3 py-2 text-navy shadow-sm d-flex align-items-center gap-1" href="#acceso" @click="menuAbierto = false">
                <i class="bi bi-box-arrow-in-right"></i> Acceso al Sistema
              </a>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <!-- SECCIÓN HERO: PRESENTACIÓN INSTITUCIONAL + LOGIN (ACCESO) -->
    <section class="hero-section py-5 position-relative overflow-hidden">
      <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4 g-lg-5">
          <!-- Columna Izquierda: Mensaje y Presentación -->
          <div class="col-lg-7 text-white">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill badge-hero mb-3">
              <i class="bi bi-patch-check-fill text-gold fs-6"></i>
              <span class="text-xs fw-bold text-gold">Portal Oficial Institucional & Gremial</span>
            </div>

            <h1 class="display-5 fw-bold mb-3 text-white hero-title" style="line-height: 1.2;">
              Asociación Universitaria de Profesores de la <span class="text-gold-highlight">Facultad Integral del Chaco</span>
            </h1>

            <p class="lead hero-lead mb-4">
              Plataforma gremial digital para docentes afiliados y mesa directiva. Garantizando el control transparente de aportes DAF, la gestión documental, el buzón de sugerencias y reclamos, y la defensa de los derechos académicos de nuestros profesores.
            </p>

            <!-- 2 Puntos Clave de la Asociación -->
            <div class="row g-3 mb-4">
              <div class="col-sm-6">
                <div class="p-3 rounded-3 hero-feature-box h-100">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-shield-check text-gold fs-5"></i>
                    <h6 class="fw-bold mb-0 text-white">Transparencia DAF</h6>
                  </div>
                  <p class="small hero-feature-desc mb-0">
                    Conciliación mensual de planillas de aportes y estado de cuenta al día.
                  </p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="p-3 rounded-3 hero-feature-box h-100">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-chat-left-text text-gold fs-5"></i>
                    <h6 class="fw-bold mb-0 text-white">Buzón de Mensajes</h6>
                  </div>
                  <p class="small hero-feature-desc mb-0">
                    Envía sugerencias, reclamos o felicitaciones y recibe respuesta de la directiva.
                  </p>
                </div>
              </div>
            </div>

            <!-- Botones de Acción Rápida -->
            <div class="d-flex flex-wrap gap-2">
              <a href="#acceso" class="btn btn-gold fw-bold px-4 py-2 text-navy shadow">
                <i class="bi bi-person-fill-lock me-1"></i> Iniciar Sesión
              </a>
              <a href="#mision-vision" class="btn btn-outline-light px-3 py-2 fw-semibold">
                <i class="bi bi-info-circle me-1"></i> Conoce AUPFICH
              </a>
            </div>
          </div>

          <!-- Columna Derecha: Tarjeta de Login (Acceso al Sistema) -->
          <div class="col-lg-5" id="acceso">
            <div class="card shadow-2xl border-0 login-card mx-auto">
              <!-- Encabezado de la Tarjeta Centrado -->
              <div class="card-header bg-navy text-white text-center py-4 px-3 border-0">
                <div class="d-inline-flex p-2 rounded-circle bg-white-10 mb-2">
                  <i class="bi bi-shield-lock-fill text-gold fs-3"></i>
                </div>
                <h3 class="fw-bold text-white mb-1" style="letter-spacing: 2px;">AUPFICH</h3>
                <div class="text-gold-light px-2" style="font-size: 0.78rem; line-height: 1.3; font-weight: 500;">
                  (Facultad Integral del Chaco - UAGRM)
                </div>
              </div>

              <!-- Formulario de Inicio de Sesión -->
              <div class="card-body p-4 p-md-4">
                <h5 class="fw-bold text-center text-dark mb-3">Acceso al Sistema</h5>

                <!-- Selector de Perfil: Docente Afiliado vs Mesa Directiva -->
                <div class="p-1 bg-light rounded-pill mb-4 border d-flex">
                  <button
                    type="button"
                    class="btn flex-fill py-2 text-center rounded-pill fw-semibold text-xs transition-all"
                    :class="modoAcceso === 'docente' ? 'btn-navy shadow-sm' : 'text-secondary border-0 bg-transparent'"
                    @click="modoAcceso = 'docente'; error = ''"
                  >
                    <i class="bi bi-mortarboard me-1"></i> Docente Afiliado
                  </button>
                  <button
                    type="button"
                    class="btn flex-fill py-2 text-center rounded-pill fw-semibold text-xs transition-all"
                    :class="modoAcceso === 'directiva' ? 'btn-navy shadow-sm' : 'text-secondary border-0 bg-transparent'"
                    @click="modoAcceso = 'directiva'; error = ''"
                  >
                    <i class="bi bi-shield-shaded me-1"></i> Mesa Directiva
                  </button>
                </div>

                <!-- Mensaje de Error en caso de credenciales inválidas -->
                <div v-if="error" class="alert alert-danger py-2 small mb-3 d-flex align-items-center">
                  <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                  <div>{{ error }}</div>
                </div>

                <form @submit.prevent="handleLogin">
                  <!-- CASO 1: DOCENTE AFILIADO (Número de Registro) -->
                  <div v-if="modoAcceso === 'docente'" class="mb-3">
                    <label for="login-registro" class="form-label small fw-semibold text-secondary">
                      Número de Registro (5 dígitos numéricos):
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="bi bi-person-badge text-muted"></i></span>
                      <input
                        id="login-registro"
                        type="text"
                        class="form-control font-monospace"
                        v-model="numeroRegistro"
                        @input="numeroRegistro = (numeroRegistro || '').replace(/\D/g, '').slice(0, 5)"
                        maxlength="5"
                        pattern="\d{5}"
                        inputmode="numeric"
                        required
                        autofocus
                        placeholder="Ej: 10024"
                        :disabled="loading"
                      />
                    </div>
                    <div class="form-text text-xs text-muted">
                      Ingresa tu número de registro docente de 5 dígitos numéricos.
                    </div>
                  </div>

                  <!-- CASO 2: MESA DIRECTIVA (Selección de Cargo por Botón) -->
                  <div v-else class="mb-3">
                    <label class="form-label small fw-semibold text-secondary d-block mb-2">
                      Selecciona tu Cargo Directivo:
                    </label>
                    <div class="d-flex flex-column gap-2 mb-2">
                      <!-- Presidente -->
                      <button
                        type="button"
                        class="btn text-start p-2 rounded-3 border d-flex align-items-center justify-content-between transition-all"
                        :class="cargoDirectiva === 'presidente' ? 'role-btn-active' : 'role-btn-inactive'"
                        @click="cargoDirectiva = 'presidente'"
                      >
                        <div class="d-flex align-items-center gap-2">
                          <div class="role-icon-box bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-award-fill"></i>
                          </div>
                          <span class="fw-bold small">Presidente</span>
                        </div>
                        <i v-if="cargoDirectiva === 'presidente'" class="bi bi-check-circle-fill text-primary fs-5"></i>
                      </button>

                      <!-- Secretario/a General -->
                      <button
                        type="button"
                        class="btn text-start p-2 rounded-3 border d-flex align-items-center justify-content-between transition-all"
                        :class="cargoDirectiva === 'secretario_general' ? 'role-btn-active' : 'role-btn-inactive'"
                        @click="cargoDirectiva = 'secretario_general'"
                      >
                        <div class="d-flex align-items-center gap-2">
                          <div class="role-icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-person-lines-fill"></i>
                          </div>
                          <span class="fw-bold small">Secretario/a General</span>
                        </div>
                        <i v-if="cargoDirectiva === 'secretario_general'" class="bi bi-check-circle-fill text-primary fs-5"></i>
                      </button>

                      <!-- Secretario/a de Hacienda -->
                      <button
                        type="button"
                        class="btn text-start p-2 rounded-3 border d-flex align-items-center justify-content-between transition-all"
                        :class="cargoDirectiva === 'secretario_hacienda' ? 'role-btn-active' : 'role-btn-inactive'"
                        @click="cargoDirectiva = 'secretario_hacienda'"
                      >
                        <div class="d-flex align-items-center gap-2">
                          <div class="role-icon-box bg-success-subtle text-success">
                            <i class="bi bi-wallet2"></i>
                          </div>
                          <span class="fw-bold small">Secretario/a de Hacienda</span>
                        </div>
                        <i v-if="cargoDirectiva === 'secretario_hacienda'" class="bi bi-check-circle-fill text-primary fs-5"></i>
                      </button>
                    </div>
                  </div>

                  <!-- Campo Contraseña -->
                  <div class="mb-4">
                    <label for="login-password" class="form-label small fw-semibold text-secondary">Contraseña (CI):</label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
                      <input
                        id="login-password"
                        :type="showPassword ? 'text' : 'password'"
                        class="form-control"
                        v-model="password"
                        required
                        placeholder="Ingresa tu CI"
                        :disabled="loading"
                      />
                      <button
                        type="button"
                        class="btn btn-outline-secondary"
                        @click="showPassword = !showPassword"
                        tabindex="-1"
                        title="Mostrar u ocultar contraseña"
                      >
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                      </button>
                    </div>
                    <div class="form-text text-xs text-muted">
                      Tu contraseña de acceso institucional es tu Cédula de Identidad (CI).
                    </div>
                  </div>

                  <!-- Botón de Ingreso -->
                  <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold shadow-sm" :disabled="loading">
                    <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                    <span v-if="modoAcceso === 'directiva'">Ingresar como {{ nombreCargoDirectiva }}</span>
                    <span v-else>Ingresar al Sistema</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: MENSAJE DE LA PRESIDENCIA -->
    <section class="py-5 bg-white border-bottom" id="presidencia">
      <div class="container py-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-light border-start border-4 border-primary">
          <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
              <div class="col-md-3 text-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-navy text-gold rounded-circle shadow mb-3" style="width: 100px; height: 100px;">
                  <i class="bi bi-award-fill fs-1 text-gold"></i>
                </div>
                <h5 class="fw-bold text-navy mb-0">Mesa Directiva</h5>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 text-xs mt-1">
                  Presidencia AUPFICH
                </span>
                <p class="small text-muted mt-2 mb-0">Gestión 2024 - 2026</p>
              </div>
              <div class="col-md-9">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <i class="bi bi-chat-quote-fill text-gold fs-3"></i>
                  <h4 class="fw-bold text-navy mb-0">Mensaje de la Presidencia</h4>
                </div>
                <blockquote class="text-secondary fst-italic mb-3" style="font-size: 1.05rem; line-height: 1.7;">
                  "Estimados colegas docentes de la Facultad Integral del Chaco: Nuestra asociación asume con firme convicción el compromiso de la modernización, la transparencia gremial y la rendición de cuentas. Ponemos a disposición de todo el profesorado esta plataforma para garantizar el seguimiento oportuno de aportes DAF, la agilización de trámites y la atención integral a nuestras demandas docentes. Sigamos consolidando la unidad y la dignidad docente en nuestra querida facultad."
                </blockquote>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                  <span class="fw-semibold text-navy small">Arq. Carlos Mendoza / Presidencia AUPFICH</span>
                  <span class="text-muted text-xs"><i class="bi bi-shield-check text-success me-1"></i>Compromiso Institucional y Gremial</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: MISIÓN, VISIÓN Y OBJETIVOS -->
    <section class="py-5 bg-light" id="mision-vision">
      <div class="container py-3">
        <div class="text-center mb-5">
          <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill text-xs fw-semibold mb-2">
            Identidad Institucional
          </span>
          <h2 class="fw-bold text-navy">Misión, Visión y Objetivos</h2>
          <p class="text-muted small mx-auto" style="max-width: 650px;">
            Fundamentos y propósitos que guían el accionar de la Asociación Universitaria de Profesores de la Facultad Integral del Chaco.
          </p>
        </div>

        <div class="row g-4">
          <!-- Misión -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
              <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-bullseye fs-3"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Nuestra Misión</h4>
              <p class="text-secondary small mb-0" style="line-height: 1.65;">
                Representar, defender y promover el bienestar integral, los derechos laborales, gremiales y académicos de los profesores de la Facultad Integral del Chaco (UAGRM), velando por condiciones laborales dignas, excelencia pedagógica y solidaridad gremial permanente.
              </p>
            </div>
          </div>

          <!-- Visión -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
              <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning-emphasis rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-eye-fill fs-3 text-warning"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Nuestra Visión</h4>
              <p class="text-secondary small mb-0" style="line-height: 1.65;">
                Consolidarse como una asociación gremial referente, transparente y participativa en el sistema universitario nacional, reconocida por su solvencia ética, el liderazgo gremial de vanguardia y la modernización tecnológica al servicio del docente universitario.
              </p>
            </div>
          </div>

          <!-- Objetivos -->
          <div class="col-lg-4 col-md-12">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
              <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-check2-circle fs-3"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Objetivos Estratégicos</h4>
              <ul class="text-secondary small ps-3 mb-0" style="line-height: 1.65;">
                <li class="mb-1">Garantizar la conciliación mensual de aportes retenidos por la DAF con total transparencia.</li>
                <li class="mb-1">Promover la digitalización y el acceso ágil a la documentación gremial institucional.</li>
                <li class="mb-1">Atender con agilidad las sugerencias, reclamos y felicitaciones del claustro docente mediante el Buzón de Mensajes.</li>
                <li>Defender la estabilidad laboral y la autonomía universitaria.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: NOTICIAS, COMUNICADOS Y AVISOS IMPORTANTES -->
    <section class="py-5 bg-white border-top" id="noticias">
      <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
          <div>
            <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill text-xs fw-semibold mb-2">
              Comunicación Institucional
            </span>
            <h2 class="fw-bold text-navy mb-0">Noticias y Avisos Importantes</h2>
          </div>
          <a href="#contacto" class="text-primary small fw-semibold text-decoration-none">
            Ver canales de difusión oficial <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-4">
          <!-- Noticia 1: Convocatoria -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden border-top border-4 border-danger">
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-danger text-white text-xs">Aviso Urgente</span>
                  <span class="text-muted text-xs"><i class="bi bi-calendar3 me-1"></i>18 Nov 2026</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Convocatoria a Asamblea General Ordinaria</h5>
                <p class="text-muted small flex-grow-1 mb-3">
                  Se convoca a todos los docentes afiliados a la Asamblea General Ordinaria para la presentación y aprobación de balances financieros y proyectos de bienestar docente.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-xs text-secondary">
                  <span><i class="bi bi-geo-alt me-1"></i>Salón de Actos FICH</span>
                  <span class="fw-semibold">18:30 hrs</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Noticia 2: Planilla DAF -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden border-top border-4 border-success">
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-success text-white text-xs">Finanzas DAF</span>
                  <span class="text-muted text-xs"><i class="bi bi-calendar3 me-1"></i>10 Nov 2026</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Conciliación y Cierre de Planillas de Aportes</h5>
                <p class="text-muted small flex-grow-1 mb-3">
                  La Secretaría de Hacienda comunica que se ha completado la conciliación del último periodo con la DAF. Los docentes al día pueden consultar su estado en el portal.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-xs text-secondary">
                  <span><i class="bi bi-cash-stack me-1"></i>100 Bs / mes</span>
                  <span class="fw-semibold text-success">Conciliado</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Noticia 3: Repositorio Digital -->
          <div class="col-lg-4 col-md-12">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden border-top border-4 border-primary">
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-primary text-white text-xs">Gestión Documental</span>
                  <span class="text-muted text-xs"><i class="bi bi-calendar3 me-1"></i>02 Nov 2026</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Repositorio Digital y Resoluciones</h5>
                <p class="text-muted small flex-grow-1 mb-3">
                  Los docentes afiliados pueden consultar las resoluciones gremiales, actas de asambleas, reglamentos y comunicados oficiales directamente en el portal.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-xs text-secondary">
                  <span><i class="bi bi-folder2-open me-1"></i>Acceso Transparente</span>
                  <a href="#acceso" class="text-primary fw-semibold text-decoration-none">
                    Consultar en Portal
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: PRÓXIMAS ACTIVIDADES Y AGENDA -->
    <section class="py-5 bg-light" id="actividades">
      <div class="container py-3">
        <div class="text-center mb-5">
          <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-1 rounded-pill text-xs fw-semibold mb-2">
            Agenda Institucional
          </span>
          <h2 class="fw-bold text-navy">Próximas Actividades</h2>
          <p class="text-muted small mx-auto" style="max-width: 600px;">
            Cronograma de reuniones, asambleas y eventos académicos de la Asociación Universitaria de Profesores.
          </p>
        </div>

        <div class="row g-3 justify-content-center">
          <div class="col-lg-8">
            <!-- Actividad 1 -->
            <div class="card border-0 shadow-sm rounded-3 mb-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-gold" style="line-height: 1;">18</span>
                  <span class="text-xs text-uppercase">NOV</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Asamblea General Extraordinaria de Docentes</h6>
                  <p class="text-muted small mb-0">Presentación del balance financiero y de las resoluciones de la directiva.</p>
                </div>
                <div class="text-end text-muted small d-none d-sm-block">
                  <i class="bi bi-clock me-1"></i>18:30 hrs<br>
                  <span class="badge bg-light text-secondary border">Presencial</span>
                </div>
              </div>
            </div>

            <!-- Actividad 2 -->
            <div class="card border-0 shadow-sm rounded-3 mb-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-gold" style="line-height: 1;">25</span>
                  <span class="text-xs text-uppercase">NOV</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Cierre de Planilla Mensual de Aportes</h6>
                  <p class="text-muted small mb-0">Plazo para el cierre del mes y la validación de la planilla de aportes DAF.</p>
                </div>
                <div class="text-end text-muted small d-none d-sm-block">
                  <i class="bi bi-clock me-1"></i>16:00 hrs<br>
                  <span class="badge bg-light text-secondary border">Secretaría</span>
                </div>
              </div>
            </div>

            <!-- Actividad 3 -->
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-gold" style="line-height: 1;">05</span>
                  <span class="text-xs text-uppercase">DIC</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Jornada de Confraternización del Claustro Docente FICH</h6>
                  <p class="text-muted small mb-0">Actividad de integración anual en conmemoración del aniversario de nuestra facultad.</p>
                </div>
                <div class="text-end text-muted small d-none d-sm-block">
                  <i class="bi bi-clock me-1"></i>12:00 hrs<br>
                  <span class="badge bg-light text-secondary border">Social</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER: DATOS DE CONTACTO E IDENTIDAD INSTITUCIONAL -->
    <footer class="bg-navy text-white pt-5 pb-3 border-top" id="contacto">
      <div class="container pb-4">
        <div class="row g-4">
          <!-- Columna 1: Marca y Propósito -->
          <div class="col-lg-4 col-md-6">
            <div class="d-flex align-items-center gap-2 mb-3">
              <div class="brand-logo-shield">
                <i class="bi bi-mortarboard-fill text-gold fs-4"></i>
              </div>
              <h4 class="fw-bold mb-0 text-white" style="letter-spacing: 1.5px;">AUPFICH</h4>
            </div>
            <p class="text-white-75 small mb-3" style="line-height: 1.6;">
              Asociación Universitaria de Profesores de la Facultad Integral del Chaco, afiliada a la UAGRM. Defensa gremial, transparencia financiera y servicio ético para el claustro docente.
            </p>
            <div class="d-flex gap-2">
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle p-2" style="width: 36px; height: 36px;" title="Facebook"><i class="bi bi-facebook"></i></a>
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle p-2" style="width: 36px; height: 36px;" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle p-2" style="width: 36px; height: 36px;" title="Correo"><i class="bi bi-envelope"></i></a>
            </div>
          </div>

          <!-- Columna 2: Enlaces Rápidos -->
          <div class="col-lg-2 col-md-6">
            <h6 class="fw-bold text-gold text-uppercase mb-3" style="font-size: 0.85rem;">Navegación</h6>
            <ul class="list-unstyled text-white-75 small mb-0" style="line-height: 2;">
              <li><a href="#inicio" class="text-white-75 text-decoration-none hover-white">Inicio</a></li>
              <li><a href="#presidencia" class="text-white-75 text-decoration-none hover-white">Mensaje Presidencia</a></li>
              <li><a href="#mision-vision" class="text-white-75 text-decoration-none hover-white">Misión y Visión</a></li>
              <li><a href="#noticias" class="text-white-75 text-decoration-none hover-white">Noticias y Avisos</a></li>
              <li><a href="#actividades" class="text-white-75 text-decoration-none hover-white">Actividades</a></li>
              <li><a href="#contacto" class="text-white-75 text-decoration-none hover-white">Contacto</a></li>
            </ul>
          </div>

          <!-- Columna 3: Datos de Contacto -->
          <div class="col-lg-3 col-md-6">
            <h6 class="fw-bold text-gold text-uppercase mb-3" style="font-size: 0.85rem;">Datos de Contacto</h6>
            <ul class="list-unstyled text-white-75 small mb-0" style="line-height: 1.8;">
              <li class="mb-2">
                <i class="bi bi-geo-alt-fill text-gold me-2"></i>
                Campus Universitario FICH, Av. Petrolera s/n, Camiri - Santa Cruz, Bolivia.
              </li>
              <li class="mb-2">
                <i class="bi bi-telephone-fill text-gold me-2"></i>
                +591 (3) 952-2045 / +591 70891234
              </li>
              <li class="mb-2">
                <i class="bi bi-envelope-fill text-gold me-2"></i>
                contacto@aupfich.org
              </li>
              <li>
                <i class="bi bi-clock-fill text-gold me-2"></i>
                Lun - Vie: 08:00 - 12:00 | 14:00 - 18:00
              </li>
            </ul>
          </div>

          <!-- Columna 4: Acceso Directo -->
          <div class="col-lg-3 col-md-6">
            <h6 class="fw-bold text-gold text-uppercase mb-3" style="font-size: 0.85rem;">Acceso al Portal</h6>
            <p class="text-white-75 small mb-3">
              ¿Eres docente afiliado o miembro de la mesa directiva? Ingresa con tu CI institucional.
            </p>
            <a href="#acceso" class="btn btn-gold btn-sm w-100 fw-bold py-2 text-navy shadow-sm">
              <i class="bi bi-box-arrow-in-right me-1"></i> Ir al Formulario de Ingreso
            </a>
          </div>
        </div>

        <div class="border-top border-white-15 pt-3 mt-4 text-center text-white-50 text-xs">
          © 2026 AUPFICH — Asociación Universitaria de Profesores de la Facultad Integral del Chaco (UAGRM). Todos los derechos reservados.
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const menuAbierto = ref(false);
const modoAcceso = ref<'docente' | 'directiva'>('docente');
const cargoDirectiva = ref('presidente');
const numeroRegistro = ref('');
const password = ref('');
const showPassword = ref(false);
const error = ref('');
const loading = ref(false);

const nombreCargoDirectiva = computed(() => {
  switch (cargoDirectiva.value) {
    case 'presidente':
      return 'Presidente';
    case 'secretario_general':
      return 'Secretario/a General';
    case 'secretario_hacienda':
      return 'Secretario/a de Hacienda';
    default:
      return 'Directivo';
  }
});

const handleLogin = async () => {
  error.value = '';

  if (modoAcceso.value === 'docente') {
    const cleanReg = numeroRegistro.value.trim();
    if (!cleanReg || !password.value) {
      error.value = 'Por favor ingresa tu número de registro y contraseña.';
      return;
    }
  } else {
    if (!password.value) {
      error.value = 'Por favor ingresa tu contraseña.';
      return;
    }
  }

  loading.value = true;
  try {
    let payload: any = {
      password: password.value,
      modo_acceso: modoAcceso.value,
    };
    if (modoAcceso.value === 'directiva') {
      payload.cargo = cargoDirectiva.value;
    } else {
      payload.numero_registro = numeroRegistro.value.trim();
    }

    const data = await auth.login(payload);

    // Redirigir al panel correspondiente según el rol
    const cargo = data.user.cargo;
    if (cargo === 'docente_afiliado') {
      await router.push('/mis-aportes');
    } else if (cargo === 'secretario_hacienda') {
      await router.push('/finanzas/planilla-daf');
    } else if (cargo === 'secretario_general') {
      await router.push('/padron');
    } else {
      await router.push('/usuarios');
    }
  } catch (err: any) {
    console.error('Error de login:', err);
    error.value = err.response?.data?.message || 'Credenciales incorrectas o cuenta inactiva.';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.landing-page {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  color: #1e293b;
  scroll-behavior: smooth;
  background-color: #ffffff;
}

.topbar-institutional {
  background: #060d17 !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.12);
}

.navbar {
  background-color: #0c1a2e !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.navbar-nav .nav-link {
  color: #ffffff !important;
  font-weight: 600 !important;
  font-size: 0.9rem;
  padding: 0.5rem 0.85rem !important;
  opacity: 0.92;
}

.navbar-nav .nav-link:hover {
  color: #fbbf24 !important;
  opacity: 1;
}

.bg-navy {
  background-color: #0c1a2e !important;
}

.text-navy {
  color: #0c1a2e !important;
}

.bg-gold {
  background-color: #f59e0b !important;
}

.text-gold {
  color: #fbbf24 !important;
}

.text-gold-light {
  color: #fde68a !important;
}

.text-gold-highlight {
  color: #fbbf24 !important;
  font-weight: 800 !important;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
}

.btn-gold {
  background-color: #f59e0b;
  color: #0c1a2e;
  border: none;
  font-weight: 700;
  transition: all 0.2s ease;
}

.btn-gold:hover {
  background-color: #d97706;
  color: #ffffff;
  transform: translateY(-1px);
}

.hero-section {
  background-color: #0c1a2e !important;
  background: #0c1a2e radial-gradient(rgba(251, 191, 36, 0.14) 1px, transparent 1px), linear-gradient(135deg, #060d17 0%, #0c1a2e 50%, #152744 100%) !important;
  background-size: 24px 24px, 100% 100% !important;
  color: #ffffff !important;
  position: relative;
}

.hero-title {
  color: #ffffff !important;
  font-weight: 800 !important;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
}

.hero-lead {
  color: #f1f5f9 !important;
  font-size: 1.1rem !important;
  line-height: 1.65 !important;
  font-weight: 400 !important;
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}

.badge-hero {
  background-color: rgba(6, 13, 23, 0.9) !important;
  border: 1px solid rgba(251, 191, 36, 0.6) !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.hero-feature-box {
  background-color: rgba(12, 26, 46, 0.88) !important;
  border: 1px solid rgba(255, 255, 255, 0.22) !important;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35) !important;
  backdrop-filter: blur(6px);
}

.hero-feature-desc {
  color: #e2e8f0 !important;
  font-size: 0.84rem !important;
  line-height: 1.45 !important;
}

.brand-logo-shield {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(251, 191, 36, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.login-card {
  width: 100%;
  max-width: 440px;
  border-radius: 14px;
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.55) !important;
  background-color: #ffffff;
  overflow: hidden;
}

.btn-navy {
  background-color: #0c1a2e;
  color: #fff;
  border: none;
  transition: all 0.2s ease;
}

.btn-navy:hover:not(:disabled) {
  background-color: #172c4c;
  color: #fff;
}

.role-btn-active {
  background-color: #eff6ff !important;
  border-color: #3b82f6 !important;
  color: #0c1a2e;
  box-shadow: 0 2px 6px rgba(59, 130, 246, 0.15);
}

.role-btn-inactive {
  background-color: #ffffff;
  border-color: #e2e8f0;
  color: #334155;
}

.role-btn-inactive:hover {
  background-color: #f8fafc;
  border-color: #cbd5e1;
}

.role-icon-box {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  flex-shrink: 0;
}

.hover-lift {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
}

.hover-white:hover {
  color: #ffffff !important;
}

.text-xs {
  font-size: 0.75rem;
}

.form-control {
  cursor: text !important;
  pointer-events: auto !important;
}

.form-control:focus {
  border-color: #0c1a2e;
  box-shadow: 0 0 0 0.2rem rgba(12, 26, 46, 0.18);
}
</style>
