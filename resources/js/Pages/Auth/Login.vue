<template>
  <div class="landing-page" id="inicio">
    <!-- NAVEGACIÓN PRINCIPAL (NAVBAR STICKY) -->
    <header class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm py-1">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 me-lg-3 text-nowrap" href="#inicio">
          <img
            :src="logoEmblemaUrl"
            alt="Logo AUP"
            class="rounded bg-white p-1 shadow-sm flex-shrink-0"
            style="height: 38px; width: 38px; object-fit: contain;"
          />
          <div class="fw-bold tracking-wider brand-name" style="letter-spacing: 1.5px; font-size: 1.25rem; line-height: 1;">
            <span class="text-aup-blue">A</span><span class="text-aup-red">U</span><span class="text-aup-blue">P</span><span class="text-white">FICH</span>
          </div>
        </a>

        <!-- Botón Toggle Móvil -->
        <button
          class="navbar-toggler border-0 py-1 px-2"
          type="button"
          @click="menuAbierto = !menuAbierto"
          aria-label="Abrir menú"
        >
          <i class="bi" :class="menuAbierto ? 'bi-x-lg' : 'bi-list'" style="font-size: 1.4rem;" aria-hidden="true"></i>
        </button>

        <!-- Enlaces de Navegación -->
        <div class="collapse navbar-collapse" :class="{ show: menuAbierto }">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1 ps-lg-3">
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#inicio" @click="menuAbierto = false">Inicio</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#presidencia" @click="menuAbierto = false">Presidencia</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#mision-vision" @click="menuAbierto = false">Misión y Visión</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#noticias" @click="menuAbierto = false">Noticias y Avisos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#actividades" @click="menuAbierto = false">Actividades</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white-75 text-nowrap" href="#contacto" @click="menuAbierto = false">Contacto</a>
            </li>
          </ul>

          <div class="d-flex align-items-center mt-2 mt-lg-0">
            <a
              class="btn btn-aup-primary btn-sm fw-bold px-3 py-2 text-white shadow-sm d-inline-flex align-items-center justify-content-center text-nowrap"
              href="#acceso"
              @click="menuAbierto = false"
              style="min-height: 38px; font-size: 0.9rem;"
            >
              <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>
              <span>Acceso al Sistema</span>
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- SECCIÓN HERO: PRESENTACIÓN INSTITUCIONAL + LOGIN (ACCESO) -->
    <section class="hero-section py-5 position-relative overflow-hidden">
      <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="row align-items-start g-4 g-lg-5">
          <!-- Columna Izquierda: Mensaje y Presentación -->
          <div class="col-lg-7 text-white">
            <h1 class="display-5 fw-bold mb-3 hero-title" style="line-height: 1.15;">
              <span class="d-block text-title-white">Asociación Universitaria</span>
              <span class="d-block text-title-white">de Profesores</span>
              <span class="d-block text-title-blue">Facultad Integral del</span>
              <span class="d-block text-title-blue">Chaco — UAGRM</span>
            </h1>

            <p class="lead hero-lead mb-4">
              Plataforma gremial digital oficial para <strong class="text-white">docentes afiliados</strong> y <strong class="text-white">mesa directiva</strong>. Garantizando el <span class="text-highlight-inline">control transparente de aportes DAF</span>, la gestión documental institucional, el buzón docente de consultas y la defensa activa de los derechos académicos en la FICH.
            </p>

            <!-- 2 Puntos Clave de la Asociación -->
            <div class="row g-3 mb-4">
              <div class="col-sm-6">
                <div class="p-3 rounded-3 hero-feature-box h-100 border-start border-4 border-success">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-shield-check text-aup-green fs-5" aria-hidden="true"></i>
                    <h6 class="fw-bold mb-0 text-white">Transparencia DAF</h6>
                  </div>
                  <p class="hero-feature-desc mb-0">
                    Conciliación mensual de planillas de aportes y estado de cuenta docente al día.
                  </p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="p-3 rounded-3 hero-feature-box h-100 border-start border-4 border-primary">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-chat-left-text text-aup-blue fs-5" aria-hidden="true"></i>
                    <h6 class="fw-bold mb-0 text-white">Buzón Docente</h6>
                  </div>
                  <p class="hero-feature-desc mb-0">
                    Envía sugerencias, reclamos o felicitaciones y recibe respuesta de la directiva.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Columna Derecha: Tarjeta de Login (Acceso al Sistema) -->
          <div class="col-lg-5" id="acceso">
            <div class="card border-0 login-card mx-auto position-relative">
              <!-- Watermark sutil de la llama en el fondo del card -->
              <div class="login-card-watermark" aria-hidden="true">
                <img :src="logoAntorchaUrl" alt="" />
              </div>

              <!-- Formulario de Inicio de Sesión -->
              <div class="card-body pt-3 pt-sm-3 px-4 px-sm-5 pb-4 pb-sm-5 position-relative" style="z-index: 1;">
                <!-- Logo Horizontal AUP en la Cabecera del Card -->
                <div class="text-center mb-3">
                  <img
                    :src="logoHorizontalUrl"
                    alt="Logo AUP"
                    style="max-width: 255px; width: 100%; height: auto; object-fit: contain;"
                  />
                </div>

                <!-- Título con Subrayado Curvo -->
                <div class="text-center mb-4">
                  <h3 class="fw-bold text-navy mb-1" style="font-size: 1.65rem; letter-spacing: -0.5px;">
                    Acceso al Sistema
                  </h3>
                  <div class="login-title-divider mx-auto"></div>
                </div>

                <!-- Aviso de sesión expirada por inactividad -->
                <div v-if="avisoSesion" class="alert alert-info py-2 small mb-3 d-flex align-items-center" role="alert">
                  <i class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0" aria-hidden="true"></i>
                  <div>{{ avisoSesion }}</div>
                </div>

                <form @submit.prevent="handleLogin" novalidate>
                  <!-- Campo Código -->
                  <div class="mb-3">
                    <label for="login-codigo" class="form-label fw-bold text-navy mb-1" style="font-size: 0.95rem;">
                      Código:
                    </label>
                    <div class="input-group login-input-group" :class="{ 'has-error': !!errorCodigo }">
                      <span class="input-group-text bg-white border-end-0 pe-2 text-navy" :class="{ 'border-danger': !!errorCodigo }">
                        <i class="bi bi-person-badge fs-5" aria-hidden="true" :class="{ 'text-danger': !!errorCodigo }"></i>
                      </span>
                      <input
                        id="login-codigo"
                        type="text"
                        class="form-control font-monospace border-start-0 ps-1"
                        :class="{ 'border-danger': !!errorCodigo }"
                        v-model="codigo"
                        autocomplete="username"
                        inputmode="numeric"
                        maxlength="5"
                        @input="onInputCodigo"
                        required
                        placeholder="Ej: 10001"
                        :disabled="loading"
                        style="min-height: 48px; font-size: 1rem;"
                      />
                    </div>
                    <div v-if="errorCodigo" class="field-error-msg mt-1 d-flex align-items-center gap-1" role="alert">
                      <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
                      <span>{{ errorCodigo }}</span>
                    </div>
                  </div>

                  <!-- Campo Contraseña -->
                  <div class="mb-4 pb-2">
                    <label for="login-password" class="form-label fw-bold text-navy mb-1" style="font-size: 0.95rem;">
                      Contraseña (CI):
                    </label>
                    <div class="input-group login-input-group" :class="{ 'has-error': !!errorPassword }">
                      <span class="input-group-text bg-white border-end-0 pe-2 text-navy" :class="{ 'border-danger': !!errorPassword }">
                        <i class="bi bi-lock-fill fs-5" aria-hidden="true" :class="{ 'text-danger': !!errorPassword }"></i>
                      </span>
                      <input
                        id="login-password"
                        :type="showPassword ? 'text' : 'password'"
                        class="form-control border-start-0 border-end-0 ps-1"
                        :class="{ 'border-danger': !!errorPassword }"
                        v-model="password"
                        autocomplete="current-password"
                        inputmode="numeric"
                        maxlength="7"
                        @input="onInputPassword"
                        required
                        placeholder="Ingresa tu número de CI"
                        :disabled="loading"
                        style="min-height: 48px; font-size: 1rem;"
                      />
                      <button
                        type="button"
                        class="btn bg-white border-start-0 text-secondary d-flex align-items-center justify-content-center"
                        :class="{ 'border-danger text-danger': !!errorPassword }"
                        @click="showPassword = !showPassword"
                        tabindex="-1"
                        aria-label="Mostrar u ocultar contraseña"
                        style="min-height: 48px; min-width: 46px;"
                      >
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'" class="fs-5" aria-hidden="true"></i>
                      </button>
                    </div>
                    <div v-if="errorPassword" class="field-error-msg mt-1 d-flex align-items-center gap-1" role="alert">
                      <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
                      <span>{{ errorPassword }}</span>
                    </div>
                  </div>

                  <!-- Botón de Ingreso -->
                  <button
                    type="submit"
                    class="btn btn-aup-primary w-100 py-2 fw-bold shadow d-flex align-items-center justify-content-center gap-2 mt-2"
                    :disabled="loading"
                    style="min-height: 52px; font-size: 1.1rem; border-radius: 14px;"
                  >
                    <span v-if="loading" class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                    <i v-else class="bi bi-box-arrow-in-right fs-5" aria-hidden="true"></i>
                    <span>{{ loading ? 'Verificando...' : 'Ingresar al Sistema' }}</span>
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
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-light">
          <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
              <div class="col-md-3 text-center">
                <div class="mb-3 text-center">
                  <img
                    :src="logoUrl"
                    alt="Logo AUP"
                    style="max-width: 185px; width: 100%; height: auto; object-fit: contain; display: inline-block;"
                  />
                </div>
                <h5 class="fw-bold text-navy mb-0">Mesa Directiva</h5>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 mt-1" style="font-size: 0.8rem;">
                  Presidencia AUPFICH
                </span>
                <p class="text-muted mt-2 mb-0" style="font-size: 0.88rem;">Gestión 2024 - 2026</p>
              </div>
              <div class="col-md-9">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <i class="bi bi-chat-quote-fill text-aup-blue fs-3" aria-hidden="true"></i>
                  <h4 class="fw-bold text-navy mb-0">Mensaje de la Presidencia</h4>
                </div>
                <blockquote class="text-secondary fst-italic mb-3" style="font-size: 1.05rem; line-height: 1.7;">
                  "Estimados colegas docentes de la Facultad Integral del Chaco: Nuestra asociación asume con firme convicción el compromiso de la modernización, la transparencia gremial y la rendición de cuentas. Ponemos a disposición de todo el profesorado esta plataforma para garantizar el seguimiento oportuno de aportes DAF, la gestión documental institucional y la atención integral a nuestras demandas docentes. Sigamos consolidando la unidad y la dignidad docente en nuestra querida facultad."
                </blockquote>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                  <span class="fw-semibold text-navy" style="font-size: 0.95rem;">Arq. Carlos Mendoza / Presidencia AUPFICH</span>
                  <span class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-shield-check text-success me-1" aria-hidden="true"></i>Compromiso Institucional y Gremial</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: MISIÓN, VISIÓN Y OBJETIVOS (Inspirada en los 3 colores del logo: Azul, Rojo y Verde) -->
    <section class="py-5 bg-light" id="mision-vision">
      <div class="container py-3">
        <div class="text-center mb-5">
          <h2 class="fw-bold text-navy">Misión, Visión y Objetivos</h2>
          <p class="text-muted mx-auto" style="max-width: 650px; font-size: 0.95rem;">
            Fundamentos y propósitos que guían el accionar de la Asociación Universitaria de Profesores de la Facultad Integral del Chaco.
          </p>
        </div>

        <div class="row g-4">
          <!-- Misión (Azul AUP: Representación y Dignidad) -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift border-top border-4 border-aup-blue">
              <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-bullseye fs-3" aria-hidden="true"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Nuestra Misión</h4>
              <p class="text-secondary mb-0" style="font-size: 0.92rem; line-height: 1.65;">
                Representar, defender y promover el bienestar integral, los derechos laborales, gremiales y académicos de los profesores de la Facultad Integral del Chaco (UAGRM), velando por condiciones laborales dignas, excelencia pedagógica y solidaridad permanente.
              </p>
            </div>
          </div>

          <!-- Visión (Rojo AUP: Liderazgo y Vanguardia) -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift border-top border-4 border-aup-red">
              <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-eye-fill fs-3" aria-hidden="true"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Nuestra Visión</h4>
              <p class="text-secondary mb-0" style="font-size: 0.92rem; line-height: 1.65;">
                Consolidarse como una asociación gremial referente, transparente y participativa en el sistema universitario nacional, reconocida por su solvencia ética, el liderazgo gremial de vanguardia y la modernización tecnológica al servicio del profesorado.
              </p>
            </div>
          </div>

          <!-- Objetivos (Verde AUP: Transparencia y Bienestar) -->
          <div class="col-lg-4 col-md-12">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift border-top border-4 border-aup-green">
              <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-3 p-3 mb-3" style="width: 54px; height: 54px;">
                <i class="bi bi-check2-circle fs-3" aria-hidden="true"></i>
              </div>
              <h4 class="fw-bold text-navy mb-2">Objetivos Estratégicos</h4>
              <ul class="text-secondary ps-3 mb-0" style="font-size: 0.92rem; line-height: 1.65;">
                <li class="mb-1">Garantizar la conciliación mensual de aportes retenidos por la DAF con total transparencia.</li>
                <li class="mb-1">Promover la digitalización y el acceso ágil a la documentación gremial institucional.</li>
                <li class="mb-1">Atender con agilidad las sugerencias y demandas del claustro mediante el Buzón de Mensajes.</li>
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
            <h2 class="fw-bold text-navy mb-0">Noticias y Avisos Importantes</h2>
          </div>
          <a href="#contacto" class="text-primary fw-semibold text-decoration-none" style="font-size: 0.95rem;">
            Ver canales de difusión oficial <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-4">
          <!-- Noticia 1: Convocatoria -->
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden border-top border-4 border-danger">
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-danger text-white">Aviso Gremial</span>
                  <span class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Noviembre 2026</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Convocatoria a Asamblea General Ordinaria</h5>
                <p class="text-muted flex-grow-1 mb-3" style="font-size: 0.92rem;">
                  Se convoca a todos los docentes afiliados a la Asamblea General Ordinaria para la presentación y aprobación de balances financieros y proyectos de bienestar docente.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-secondary" style="font-size: 0.85rem;">
                  <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Salón de Actos FICH</span>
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
                  <span class="badge bg-success text-white">Finanzas DAF</span>
                  <span class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Gestión Mensual</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Conciliación y Cierre de Planillas de Aportes</h5>
                <p class="text-muted flex-grow-1 mb-3" style="font-size: 0.92rem;">
                  La Secretaría de Hacienda comunica la conciliación del periodo con la DAF. Los docentes al día pueden consultar su estado directamente en el portal.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-secondary" style="font-size: 0.85rem;">
                  <span><i class="bi bi-cash-stack me-1" aria-hidden="true"></i>100 Bs / mes</span>
                  <span class="fw-semibold text-success">Al Día</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Noticia 3: Repositorio Digital -->
          <div class="col-lg-4 col-md-12">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden border-top border-4 border-primary">
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-primary text-white">Gestión Documental</span>
                  <span class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Institucional</span>
                </div>
                <h5 class="fw-bold text-navy mb-2">Repositorio Digital y Resoluciones</h5>
                <p class="text-muted flex-grow-1 mb-3" style="font-size: 0.92rem;">
                  Los docentes afiliados pueden consultar las resoluciones gremiales, actas de asambleas, reglamentos y comunicados oficiales en el sistema.
                </p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center text-secondary" style="font-size: 0.85rem;">
                  <span><i class="bi bi-folder2-open me-1" aria-hidden="true"></i>Acceso Transparente</span>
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
          <h2 class="fw-bold text-navy">Próximas Actividades</h2>
          <p class="text-muted mx-auto" style="max-width: 600px; font-size: 0.95rem;">
            Cronograma de reuniones, asambleas y eventos gremiales de la Asociación Universitaria de Profesores.
          </p>
        </div>

        <div class="row g-3 justify-content-center">
          <div class="col-lg-8">
            <!-- Actividad 1 -->
            <div class="card border-0 shadow-sm rounded-3 mb-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-aup-blue" style="line-height: 1;">1</span>
                  <span class="text-uppercase" style="font-size: 0.75rem;">Gremial</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Asamblea General Extraordinaria de Docentes</h6>
                  <p class="text-muted mb-0" style="font-size: 0.88rem;">Presentación del balance financiero y resoluciones de la directiva.</p>
                </div>
                <div class="text-end text-muted d-none d-sm-block" style="font-size: 0.88rem;">
                  <i class="bi bi-clock me-1" aria-hidden="true"></i>18:30 hrs<br>
                  <span class="badge bg-light text-secondary border">Presencial</span>
                </div>
              </div>
            </div>

            <!-- Actividad 2 -->
            <div class="card border-0 shadow-sm rounded-3 mb-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-aup-green" style="line-height: 1;">2</span>
                  <span class="text-uppercase" style="font-size: 0.75rem;">Finanzas</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Cierre de Planilla Mensual de Aportes</h6>
                  <p class="text-muted mb-0" style="font-size: 0.88rem;">Plazo para la validación y conciliación de la planilla mensual de aportes DAF.</p>
                </div>
                <div class="text-end text-muted d-none d-sm-block" style="font-size: 0.88rem;">
                  <i class="bi bi-clock me-1" aria-hidden="true"></i>16:00 hrs<br>
                  <span class="badge bg-light text-secondary border">Hacienda</span>
                </div>
              </div>
            </div>

            <!-- Actividad 3 -->
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
              <div class="d-flex align-items-center gap-3">
                <div class="date-box bg-navy text-white text-center rounded-3 p-2 flex-shrink-0" style="min-width: 65px;">
                  <span class="d-block fw-bold fs-4 text-aup-red" style="line-height: 1;">3</span>
                  <span class="text-uppercase" style="font-size: 0.75rem;">Social</span>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold text-navy mb-1">Jornada de Confraternización del Claustro Docente FICH</h6>
                  <p class="text-muted mb-0" style="font-size: 0.88rem;">Actividad de integración anual en conmemoración del aniversario de nuestra facultad.</p>
                </div>
                <div class="text-end text-muted d-none d-sm-block" style="font-size: 0.88rem;">
                  <i class="bi bi-clock me-1" aria-hidden="true"></i>12:00 hrs<br>
                  <span class="badge bg-light text-secondary border">Claustro</span>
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
              <img
                :src="logoEmblemaUrl"
                alt="Logo AUP"
                class="rounded bg-white p-1 shadow-sm"
                style="height: 48px; width: auto; object-fit: contain;"
              />
              <div>
                <h4 class="fw-bold mb-0 text-white" style="letter-spacing: 1.5px;">
                  <span class="text-aup-blue">A</span><span class="text-aup-red">U</span><span class="text-aup-blue">P</span><span class="text-white">FICH</span>
                </h4>
                <div class="text-white-50" style="font-size: 0.75rem;">FICH - UAGRM</div>
              </div>
            </div>
            <p class="text-white-75 mb-3" style="font-size: 0.9rem; line-height: 1.6;">
              Asociación Universitaria de Profesores de la Facultad Integral del Chaco, afiliada a la UAGRM. Defensa gremial, transparencia financiera y servicio ético para el claustro docente.
            </p>
          </div>

          <!-- Columna 2: Enlaces Rápidos -->
          <div class="col-lg-2 col-md-6">
            <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 1px;">Navegación</h6>
            <ul class="list-unstyled text-white-75 mb-0" style="font-size: 0.9rem; line-height: 2;">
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
            <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 1px;">Datos de Contacto</h6>
            <ul class="list-unstyled text-white-75 mb-0" style="font-size: 0.9rem; line-height: 1.8;">
              <li class="mb-2">
                <i class="bi bi-geo-alt-fill text-aup-red me-2" aria-hidden="true"></i>
                Campus Universitario FICH, Av. Petrolera s/n, Camiri - Santa Cruz, Bolivia.
              </li>
              <li class="mb-2">
                <i class="bi bi-telephone-fill text-aup-green me-2" aria-hidden="true"></i>
                +591 (3) 952-2045 / +591 70891234
              </li>
              <li class="mb-2">
                <i class="bi bi-envelope-fill text-aup-blue me-2" aria-hidden="true"></i>
                contacto@aupfich.org
              </li>
              <li>
                <i class="bi bi-clock-fill text-white-50 me-2" aria-hidden="true"></i>
                Lun - Vie: 08:00 - 12:00 | 14:00 - 18:00
              </li>
            </ul>
          </div>

          <!-- Columna 4: Acceso Directo -->
          <div class="col-lg-3 col-md-6">
            <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 1px;">Acceso al Portal</h6>
            <p class="text-white-75 mb-3" style="font-size: 0.9rem;">
              ¿Eres docente afiliado o miembro de la mesa directiva? Ingresa con tu CI institucional.
            </p>
            <a href="#acceso" class="btn btn-aup-primary w-100 fw-bold py-2 text-white shadow-sm" style="min-height: 44px;">
              <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Ir al Formulario de Ingreso
            </a>
          </div>
        </div>

        <div class="border-top border-white-15 pt-3 mt-4 text-center text-white-50" style="font-size: 0.85rem;">
          &copy; 2026 AUPFICH — Asociación Universitaria de Profesores de la Facultad Integral del Chaco (UAGRM). Todos los derechos reservados.
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const logoUrl = computed(() => {
  const cfg = (window as any).APP_CONFIG;
  const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';
  return base + '/images/logo-aup.png';
});

const logoHorizontalUrl = computed(() => {
  const cfg = (window as any).APP_CONFIG;
  const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';
  return base + '/images/logo-horizontal.png';
});

const logoAntorchaUrl = computed(() => {
  const cfg = (window as any).APP_CONFIG;
  const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';
  return base + '/images/logo-antorcha.png';
});

const logoEmblemaUrl = computed(() => {
  const cfg = (window as any).APP_CONFIG;
  const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';
  return base + '/images/logo-antorcha.png';
});

const menuAbierto = ref(false);
const codigo = ref('');
const password = ref('');
const showPassword = ref(false);
const errorCodigo = ref('');
const errorPassword = ref('');
const avisoSesion = ref('');
const loading = ref(false);

const onInputCodigo = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const raw = target.value || '';
  if (/\D/.test(raw)) {
    errorCodigo.value = 'El código solo debe contener números.';
  } else {
    errorCodigo.value = '';
  }
  codigo.value = raw.replace(/\D/g, '').slice(0, 5);
};

const onInputPassword = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const raw = target.value || '';
  if (/\D/.test(raw)) {
    errorPassword.value = 'El CI solo debe contener números.';
  } else {
    errorPassword.value = '';
  }
  password.value = raw.replace(/\D/g, '').slice(0, 7);
};

onMounted(() => {
  try {
    const aviso = sessionStorage.getItem('aupfich_aviso_sesion');
    if (aviso) {
      avisoSesion.value = aviso;
      sessionStorage.removeItem('aupfich_aviso_sesion');
    }
  } catch {}
});

const handleLogin = async () => {
  errorCodigo.value = '';
  errorPassword.value = '';
  avisoSesion.value = '';

  const cleanCodigo = (codigo.value || '').replace(/\D/g, '').slice(0, 5);
  const cleanPassword = (password.value || '').replace(/\D/g, '').slice(0, 7);

  let hasError = false;

  if (!cleanCodigo) {
    errorCodigo.value = 'Por favor ingresa tu código.';
    hasError = true;
  } else if (cleanCodigo.length < 3) {
    errorCodigo.value = 'El código debe tener entre 3 y 5 dígitos (ej: 10001).';
    hasError = true;
  }

  if (!cleanPassword) {
    errorPassword.value = 'Por favor ingresa tu CI (solo números).';
    hasError = true;
  } else if (cleanPassword.length < 4) {
    errorPassword.value = 'El CI debe contener solo números (hasta 7 dígitos).';
    hasError = true;
  }

  if (hasError) {
    return;
  }

  loading.value = true;
  try {
    const data = await auth.login({
      codigo: cleanCodigo,
      password: cleanPassword,
    });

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
    const errorData = err.response?.data;
    const errorField = errorData?.error_field;
    const errors = errorData?.errors;

    if (errorField === 'codigo' || errors?.codigo) {
      errorCodigo.value = errors?.codigo?.[0] || 'Código no encontrado o incorrecto.';
    } else if (errorField === 'password' || errors?.password) {
      errorPassword.value = errors?.password?.[0] || 'Contraseña o CI incorrecto (solo números).';
    } else {
      // Si fue error general de credenciales, marcar ambos campos
      errorCodigo.value = 'Código no reconocido o incorrecto.';
      errorPassword.value = 'Contraseña o CI incorrecto (solo números).';
    }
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

/* Colores basados en el logotipo oficial de AUP */
.text-aup-blue {
  color: #0044EE !important;
}

.bg-aup-blue {
  background-color: #0044EE !important;
}

.text-aup-red {
  color: #DC2626 !important;
}

.bg-aup-red {
  background-color: #DC2626 !important;
}

.text-aup-green {
  color: #16A34A !important;
}

.bg-aup-green {
  background-color: #16A34A !important;
}

.border-aup-blue {
  border-color: #0044EE !important;
}

.border-aup-red {
  border-color: #DC2626 !important;
}

.border-aup-green {
  border-color: #16A34A !important;
}

.btn-aup-primary {
  background: linear-gradient(135deg, #0044EE 0%, #002BB8 100%);
  border: 1px solid #002BB8;
  color: #ffffff !important;
  font-weight: 700;
  transition: all 0.2s ease;
}

.btn-aup-primary:hover:not(:disabled) {
  background: linear-gradient(135deg, #002BB8 0%, #001F85 100%);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 68, 238, 0.35);
}

.topbar-institutional {
  background: #061124 !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.navbar {
  background-color: #0a1b38 !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  padding-top: 0.35rem !important;
  padding-bottom: 0.35rem !important;
}

.navbar-nav .nav-link {
  color: #ffffff !important;
  font-weight: 600 !important;
  font-size: 0.88rem;
  padding: 0.35rem 0.55rem !important;
  opacity: 0.9;
  white-space: nowrap !important;
}

.navbar-nav .nav-link:hover {
  color: #60a5fa !important;
  opacity: 1;
}

.bg-navy {
  background-color: #0a1b38 !important;
}

.text-navy {
  color: #0a1b38 !important;
}

.text-title-white {
  color: #ffffff !important;
  font-weight: 800 !important;
  text-shadow: 0 3px 8px rgba(0, 0, 0, 0.85), 0 1px 2px rgba(0, 0, 0, 0.95);
}

.text-title-blue,
.text-highlight-chaco {
  color: #5fa5fa !important;
  font-weight: 800 !important;
  text-shadow: 0 3px 8px rgba(0, 0, 0, 0.85), 0 1px 2px rgba(0, 0, 0, 0.95);
}

.hero-section {
  background: #08162d radial-gradient(rgba(0, 68, 238, 0.15) 1px, transparent 1px), linear-gradient(135deg, #061022 0%, #0a1b38 60%, #0c2552 100%) !important;
  background-size: 24px 24px, 100% 100% !important;
  color: #ffffff !important;
  position: relative;
}

.hero-title {
  color: #ffffff !important;
  font-weight: 800 !important;
  letter-spacing: -0.5px;
  text-shadow: 0 3px 8px rgba(0, 0, 0, 0.8), 0 1px 2px rgba(0, 0, 0, 0.9);
}

.hero-lead {
  color: #f1f5f9 !important;
  font-size: 1.1rem !important;
  line-height: 1.65 !important;
  font-weight: 400 !important;
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}

.text-highlight-inline {
  color: #93c5fd;
  font-weight: 600;
}

.hero-feature-box {
  background-color: rgba(10, 27, 56, 0.88) !important;
  border: 1px solid rgba(255, 255, 255, 0.15) !important;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35) !important;
  backdrop-filter: blur(6px);
}

.hero-feature-desc {
  color: #e2e8f0 !important;
  font-size: 0.88rem !important;
  line-height: 1.45 !important;
}

.brand-logo-img {
  height: 48px;
  width: auto;
  object-fit: contain;
}

.login-card {
  width: 100%;
  max-width: 460px;
  border-radius: 26px !important;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.15) !important;
  background-color: #ffffff;
  overflow: hidden;
  position: relative;
}

@media (min-width: 992px) {
  .login-card {
    margin-top: -36px;
  }
}

.login-card-watermark {
  position: absolute;
  right: -55px;
  bottom: 25px;
  width: 310px;
  height: 310px;
  opacity: 0.10;
  pointer-events: none;
  z-index: 0;
  user-select: none;
}

.login-card-watermark img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.login-title-divider {
  width: 58px;
  height: 3.5px;
  background: linear-gradient(90deg, transparent, #0044EE, transparent);
  border-radius: 3px;
  margin-top: 6px;
}

.login-input-group .input-group-text,
.login-input-group .form-control,
.login-input-group .btn {
  border-color: #cbd5e1;
}

.login-input-group .input-group-text {
  border-top-left-radius: 12px;
  border-bottom-left-radius: 12px;
}

.login-input-group .btn:last-child {
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
}

.login-input-group .form-control:last-child {
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
}

.login-input-group .form-control {
  background-image: none !important;
}

.login-input-group:focus-within .input-group-text,
.login-input-group:focus-within .form-control,
.login-input-group:focus-within .btn {
  border-color: #0044EE;
}

.login-input-group.has-error .input-group-text,
.login-input-group.has-error .form-control,
.login-input-group.has-error .btn {
  border-color: #dc2626 !important;
}

.login-input-group.has-error:focus-within .input-group-text,
.login-input-group.has-error:focus-within .form-control,
.login-input-group.has-error:focus-within .btn {
  border-color: #dc2626 !important;
  box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.2) !important;
}

.field-error-msg {
  color: #dc2626;
  font-size: 0.82rem;
  font-weight: 500;
  line-height: 1.35;
}

.login-card-header {
  background: linear-gradient(135deg, #061124 0%, #0a1b38 50%, #0d2859 100%) !important;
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

.form-control {
  cursor: text !important;
  pointer-events: auto !important;
}

.form-control:focus {
  border-color: #0044EE;
  box-shadow: 0 0 0 0.2rem rgba(0, 68, 238, 0.2);
}
</style>
