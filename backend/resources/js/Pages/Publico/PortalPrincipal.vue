<template>
    <div class="landing-page" id="inicio">
        <!-- NAVEGACIÓN PRINCIPAL (NAVBAR STICKY) -->
        <header
            class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm py-1"
        >
            <div class="container">
                <a
                    class="navbar-brand d-flex align-items-center gap-2 me-lg-3 text-nowrap"
                    href="#inicio"
                >
                    <img
                        :src="logoEmblemaUrl"
                        alt="Logo AUP"
                        class="rounded bg-white p-1 shadow-sm flex-shrink-0"
                        style="height: 38px; width: 38px; object-fit: contain"
                    />
                    <div
                        class="fw-bold tracking-wider brand-name"
                        style="
                            letter-spacing: 1.5px;
                            font-size: 1.25rem;
                            line-height: 1;
                        "
                    >
                        <span class="text-aup-blue">A</span
                        ><span class="text-aup-red">U</span
                        ><span class="text-aup-blue">P</span
                        ><span class="text-white">FICH</span>
                    </div>
                </a>

                <!-- Botón Toggle Móvil -->
                <button
                    class="navbar-toggler py-1 px-2 border-0"
                    type="button"
                    @click="menuAbierto = !menuAbierto"
                    aria-label="Abrir menú"
                >
                    <i
                        class="bi"
                        :class="menuAbierto ? 'bi-x-lg' : 'bi-list'"
                        style="font-size: 1.4rem"
                        aria-hidden="true"
                    ></i>
                </button>

                <!-- Enlaces de Navegación -->
                <div
                    class="navbar-collapse collapse"
                    :class="{ show: menuAbierto }"
                >
                    <ul
                        class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-1 ps-lg-3 me-auto"
                    >
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#inicio"
                                @click="menuAbierto = false"
                                >Inicio</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#acceso"
                                @click="menuAbierto = false"
                                >Acceso</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#presidencia"
                                @click="menuAbierto = false"
                                >Presidencia</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#mision-vision"
                                @click="menuAbierto = false"
                                >Misión y Visión</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#noticias"
                                @click="menuAbierto = false"
                                >Noticias y Avisos</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link text-white-75 text-nowrap"
                                href="#actividades"
                                @click="menuAbierto = false"
                                >Actividades</a
                            >
                        </li>
                    </ul>

                    <div
                        v-if="auth.isLoggedIn"
                        class="d-flex align-items-center mt-2 mt-lg-0"
                    >
                        <router-link
                            :to="panelUrl"
                            class="btn btn-success btn-sm fw-bold px-3 py-2 text-white shadow-sm d-inline-flex align-items-center justify-content-center text-nowrap"
                            @click="menuAbierto = false"
                            style="min-height: 38px; font-size: 0.9rem"
                        >
                            <i
                                class="bi bi-speedometer2 me-1"
                                aria-hidden="true"
                            ></i>
                            <span>Mi Panel</span>
                        </router-link>
                    </div>
                </div>
            </div>
        </header>

        <!-- SECCIÓN HERO: PRESENTACIÓN INSTITUCIONAL -->
        <section class="hero-section py-5 position-relative overflow-hidden">
            <div class="py-lg-4 position-relative container" style="z-index: 2">
                <div class="row align-items-center g-4 g-lg-5">
                    <!-- Columna Izquierda: Mensaje y Presentación -->
                    <div class="col-lg-7 text-white">
                        <h1
                            class="display-5 fw-bold mb-3 hero-title"
                            style="line-height: 1.15"
                        >
                            <span class="d-block text-title-white"
                                >Asociación Universitaria</span
                            >
                            <span class="d-block text-title-white"
                                >de Profesores</span
                            >
                            <span class="d-block text-title-blue"
                                >Facultad Integral del</span
                            >
                            <span class="d-block text-title-blue"
                                >Chaco — UAGRM</span
                            >
                        </h1>

                        <p class="lead hero-lead mb-4">
                            Plataforma gremial digital oficial para
                            <strong class="text-white"
                                >docentes afiliados</strong
                            >
                            y
                            <strong class="text-white">mesa directiva</strong>.
                            Garantizando la
                            <span class="text-highlight-inline"
                                >transparencia institucional y rendición de cuentas</span
                            >, la gestión documental institucional, el buzón
                            docente de consultas y la defensa activa de los
                            derechos académicos en la FICH.
                        </p>

                        <!-- 2 Puntos Clave de la Asociación -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div
                                    class="p-3 rounded-3 hero-feature-box h-100 border-start border-success border-4"
                                >
                                    <div
                                        class="d-flex align-items-center gap-2 mb-1"
                                    >
                                        <i
                                            class="bi bi-shield-check text-aup-green fs-5"
                                            aria-hidden="true"
                                        ></i>
                                        <h6 class="fw-bold mb-0 text-white">
                                            Transparencia Institucional
                                        </h6>
                                    </div>
                                    <p class="hero-feature-desc mb-0">
                                        Rendición pública mensual de ingresos,
                                        egresos ejecutados con comprobantes y saldos.
                                    </p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="p-3 rounded-3 hero-feature-box h-100 border-start border-primary border-4"
                                >
                                    <div
                                        class="d-flex align-items-center gap-2 mb-1"
                                    >
                                        <i
                                            class="bi bi-chat-left-text text-aup-blue fs-5"
                                            aria-hidden="true"
                                        ></i>
                                        <h6 class="fw-bold mb-0 text-white">
                                            Buzón Docente
                                        </h6>
                                    </div>
                                    <p class="hero-feature-desc mb-0">
                                        Envía sugerencias o reclamos y recibe
                                        respuesta de la directiva.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Tarjeta de Presentación Institucional -->
                    <div class="col-lg-5" id="servicios">
                        <div
                            class="card hero-presentation-card position-relative text-white mx-auto border-0"
                        >
                            <div
                                class="card-body p-4 p-sm-5 position-relative"
                                style="z-index: 1"
                            >
                                <!-- Logo Horizontal AUP en la Cabecera del Card -->
                                <div class="mb-3 text-center">
                                    <img
                                        :src="logoHorizontalUrl"
                                        alt="Logo AUP"
                                        class="rounded-3"
                                        style="
                                            max-width: 310px;
                                            width: 100%;
                                            height: auto;
                                            object-fit: contain;
                                        "
                                    />
                                </div>

                                <div class="mb-3 text-center">
                                    <p class="text-white-75 small mb-0">
                                        Servicios digitales para el profesorado
                                        de la FICH - UAGRM
                                    </p>
                                </div>

                                <div class="d-flex flex-column gap-2">
                                    <div
                                        class="hero-service-item item-success d-flex align-items-center gap-3 rounded-3"
                                    >
                                        <div
                                            class="hero-service-icon icon-success"
                                        >
                                            <i
                                                class="bi bi-shield-check"
                                                aria-hidden="true"
                                            ></i>
                                        </div>
                                        <span
                                            class="small fw-semibold text-white"
                                            >Transparencia institucional y control financiero</span
                                        >
                                    </div>

                                    <div
                                        class="hero-service-item item-primary d-flex align-items-center gap-3 rounded-3"
                                    >
                                        <div
                                            class="hero-service-icon icon-primary"
                                        >
                                            <i
                                                class="bi bi-folder2-open"
                                                aria-hidden="true"
                                            ></i>
                                        </div>
                                        <span
                                            class="small fw-semibold text-white"
                                            >Repositorio institucional de actas
                                            y resoluciones</span
                                        >
                                    </div>

                                    <div
                                        class="hero-service-item item-info d-flex align-items-center gap-3 rounded-3"
                                    >
                                        <div
                                            class="hero-service-icon icon-info"
                                        >
                                            <i
                                                class="bi bi-chat-left-dots-fill"
                                                aria-hidden="true"
                                            ></i>
                                        </div>
                                        <span
                                            class="small fw-semibold text-white"
                                            >Buzón de sugerencias, consultas y
                                            reclamos</span
                                        >
                                    </div>

                                    <div
                                        class="hero-service-item item-danger d-flex align-items-center gap-3 rounded-3"
                                    >
                                        <div
                                            class="hero-service-icon icon-danger"
                                        >
                                            <i
                                                class="bi bi-calendar-event"
                                                aria-hidden="true"
                                            ></i>
                                        </div>
                                        <span
                                            class="small fw-semibold text-white"
                                            >Avisos oficiales y asambleas
                                            ordinarias</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: ACCESO AL SISTEMA (FONDO BLANCO CON TONOS DEL LOGOTIPO: VERDE, AZUL Y ROJO) -->
        <section class="py-5 acceso-section position-relative" id="acceso">
            <!-- Línea tricolor institucional en la cabecera -->
            <div
                style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                    background: linear-gradient(
                        90deg,
                        #16a34a 0%,
                        #0044ee 50%,
                        #dc2626 100%
                    );
                "
            ></div>

            <div class="py-4 position-relative container">
                <div class="mb-4 text-center">
                    <h2
                        class="fw-bold text-navy mb-2"
                        style="font-size: 2.1rem; letter-spacing: -0.5px"
                    >
                        Portal de Acceso Institucional
                    </h2>
                    <p
                        class="mb-0 text-muted mx-auto"
                        style="max-width: 620px; font-size: 0.98rem"
                    >
                        Ingreso oficial para docentes afiliados y miembros de la
                        directiva de la AUPFICH.
                    </p>
                </div>

                <div class="row justify-content-center">
                    <!-- Columna Central: Tarjeta de Login -->
                    <div class="col-lg-5 col-md-8">
                        <div
                            class="card login-card login-card-elevated position-relative mx-auto border-0"
                        >
                            <!-- Franja tricolor de la AUP en el tope de la tarjeta -->
                            <div class="login-card-accent-line"></div>

                            <!-- Watermark sutil de la llama en el fondo del card -->
                            <div
                                class="login-card-watermark"
                                aria-hidden="true"
                            >
                                <img :src="logoAntorchaUrl" alt="" />
                            </div>

                            <div
                                class="card-body p-4 p-sm-5 position-relative"
                                style="z-index: 1"
                            >
                                <!-- Logo Horizontal AUP en la Cabecera del Card -->
                                <div class="mb-3 text-center">
                                    <img
                                        :src="logoHorizontalUrl"
                                        alt="Logo AUP"
                                        style="
                                            max-width: 250px;
                                            width: 100%;
                                            height: auto;
                                            object-fit: contain;
                                        "
                                    />
                                </div>

                                <!-- Título con Subrayado Curvo -->
                                <div class="mb-4 text-center">
                                    <h3
                                        class="fw-bold text-navy mb-1"
                                        style="
                                            font-size: 1.55rem;
                                            letter-spacing: -0.5px;
                                        "
                                    >
                                        Acceso al Sistema
                                    </h3>
                                    <div
                                        class="login-title-divider mx-auto"
                                    ></div>
                                </div>

                                <!-- Aviso de sesión expirada por inactividad -->
                                <div
                                    v-if="avisoSesion"
                                    class="alert alert-info py-2 small mb-3 d-flex align-items-center"
                                    role="alert"
                                >
                                    <i
                                        class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0"
                                        aria-hidden="true"
                                    ></i>
                                    <div>{{ avisoSesion }}</div>
                                </div>

                                <!-- Si ya inició sesión -->
                                <div
                                    v-if="auth.isLoggedIn"
                                    class="py-3 text-center"
                                >
                                    <div
                                        class="alert alert-success d-flex align-items-center gap-2 mb-3"
                                    >
                                        <i
                                            class="bi bi-check-circle-fill fs-4 flex-shrink-0"
                                        ></i>
                                        <div class="small text-start">
                                            Sesión activa:
                                            <strong>{{
                                                auth.user?.name
                                            }}</strong>
                                            ({{ auth.user?.cargo }})
                                        </div>
                                    </div>
                                    <router-link
                                        :to="panelUrl"
                                        class="btn btn-success w-100 py-2.5 fw-bold shadow d-flex align-items-center justify-content-center gap-2"
                                    >
                                        <i class="bi bi-speedometer2 fs-5"></i>
                                        <span>Ir a mi Panel de Trabajo</span>
                                    </router-link>
                                </div>

                                <!-- Formulario de Inicio de Sesión -->
                                <form
                                    v-else
                                    @submit.prevent="handleLogin"
                                    novalidate
                                >
                                    <!-- Campo Código de usuario -->
                                    <div class="mb-3">
                                        <label
                                            for="portal-codigo"
                                            class="form-label fw-bold text-navy mb-1"
                                            style="font-size: 0.95rem"
                                        >
                                            Código de usuario
                                        </label>
                                        <div
                                            class="input-group login-input-group"
                                            :class="{
                                                'has-error': !!errorCodigo,
                                            }"
                                        >
                                            <span
                                                class="input-group-text bg-white border-end-0 pe-2 text-navy"
                                                :class="{
                                                    'border-danger':
                                                        !!errorCodigo,
                                                }"
                                            >
                                                <i
                                                    class="bi bi-person-badge fs-5"
                                                    aria-hidden="true"
                                                    :class="{
                                                        'text-danger':
                                                            !!errorCodigo,
                                                    }"
                                                ></i>
                                            </span>
                                            <input
                                                id="portal-codigo"
                                                type="text"
                                                class="form-control border-start-0 ps-1"
                                                :class="{
                                                    'border-danger':
                                                        !!errorCodigo,
                                                }"
                                                v-model="codigo"
                                                autocomplete="username"
                                                @input="errorCodigo = ''"
                                                required
                                                placeholder="Ingresa tu código"
                                                :disabled="loading"
                                                style="
                                                    min-height: 48px;
                                                    font-size: 1rem;
                                                "
                                            />
                                        </div>
                                        <div
                                            v-if="errorCodigo"
                                            class="field-error-msg mt-1 d-flex align-items-center gap-1"
                                            role="alert"
                                        >
                                            <i
                                                class="bi bi-exclamation-circle-fill flex-shrink-0"
                                                aria-hidden="true"
                                            ></i>
                                            <span>{{ errorCodigo }}</span>
                                        </div>
                                    </div>

                                    <!-- Campo Contraseña -->
                                    <div class="mb-3 pb-1">
                                        <label
                                            for="portal-password"
                                            class="form-label fw-bold text-navy mb-1"
                                            style="font-size: 0.95rem"
                                        >
                                            Contraseña
                                        </label>
                                        <div
                                            class="input-group login-input-group"
                                            :class="{
                                                'has-error': !!errorPassword,
                                            }"
                                        >
                                            <span
                                                class="input-group-text bg-white border-end-0 pe-2 text-navy"
                                                :class="{
                                                    'border-danger':
                                                        !!errorPassword,
                                                }"
                                            >
                                                <i
                                                    class="bi bi-lock-fill fs-5"
                                                    aria-hidden="true"
                                                    :class="{
                                                        'text-danger':
                                                            !!errorPassword,
                                                    }"
                                                ></i>
                                            </span>
                                            <input
                                                id="portal-password"
                                                :type="
                                                    showPassword
                                                        ? 'text'
                                                        : 'password'
                                                "
                                                class="form-control border-start-0 border-end-0 ps-1"
                                                :class="{
                                                    'border-danger':
                                                        !!errorPassword,
                                                }"
                                                v-model="password"
                                                autocomplete="current-password"
                                                @input="errorPassword = ''"
                                                required
                                                placeholder="Ingresa tu contraseña"
                                                :disabled="loading"
                                                style="
                                                    min-height: 48px;
                                                    font-size: 1rem;
                                                "
                                            />
                                            <button
                                                type="button"
                                                class="btn bg-white border-start-0 text-secondary d-flex align-items-center justify-content-center"
                                                :class="{
                                                    'border-danger text-danger':
                                                        !!errorPassword,
                                                }"
                                                @click="
                                                    showPassword = !showPassword
                                                "
                                                tabindex="-1"
                                                aria-label="Mostrar u ocultar contraseña"
                                                style="
                                                    min-height: 48px;
                                                    min-width: 46px;
                                                "
                                            >
                                                <i
                                                    :class="
                                                        showPassword
                                                            ? 'bi bi-eye-slash'
                                                            : 'bi bi-eye'
                                                    "
                                                    class="fs-5"
                                                    aria-hidden="true"
                                                ></i>
                                            </button>
                                        </div>
                                        <div
                                            v-if="errorPassword"
                                            class="field-error-msg mt-1 d-flex align-items-center gap-1"
                                            role="alert"
                                        >
                                            <i
                                                class="bi bi-exclamation-circle-fill flex-shrink-0"
                                                aria-hidden="true"
                                            ></i>
                                            <span>{{ errorPassword }}</span>
                                        </div>
                                    </div>

                                    <!-- Botón de Iniciar sesión -->
                                    <button
                                        type="submit"
                                        class="btn btn-aup-primary w-100 py-2 fw-bold shadow d-flex align-items-center justify-content-center gap-2 mt-2"
                                        :disabled="loading"
                                        style="
                                            min-height: 52px;
                                            font-size: 1.1rem;
                                            border-radius: 14px;
                                        "
                                    >
                                        <span
                                            v-if="loading"
                                            class="spinner-border spinner-border-sm me-1"
                                            aria-hidden="true"
                                        ></span>
                                        <i
                                            v-else
                                            class="bi bi-box-arrow-in-right fs-5"
                                            aria-hidden="true"
                                        ></i>
                                        <span>{{
                                            loading
                                                ? 'Iniciando sesión...'
                                                : 'Iniciar sesión'
                                        }}</span>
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
            <div class="py-3 container">
                <div
                    class="card shadow-sm rounded-4 bg-light overflow-hidden border-0"
                >
                    <div class="card-body p-4 p-md-5">
                        <div class="row align-items-center g-4">
                            <div class="col-md-3 text-center">
                                <div class="mb-3 text-center">
                                    <img
                                        :src="logoUrl"
                                        alt="Logo AUP"
                                        style="
                                            max-width: 185px;
                                            width: 100%;
                                            height: auto;
                                            object-fit: contain;
                                            display: inline-block;
                                        "
                                    />
                                </div>
                                <h5 class="fw-bold text-navy mb-0">
                                    Mesa Directiva
                                </h5>
                                <span
                                    class="badge bg-primary-subtle text-primary border-primary-subtle px-2 py-1 mt-1 border"
                                    style="font-size: 0.8rem"
                                >
                                    Presidencia AUPFICH
                                </span>
                                <p
                                    class="text-muted mt-2 mb-0"
                                    style="font-size: 0.88rem"
                                >
                                    Gestión 2024 - 2026
                                </p>
                            </div>
                            <div class="col-md-9">
                                <div
                                    class="d-flex align-items-center gap-2 mb-2"
                                >
                                    <i
                                        class="bi bi-chat-quote-fill text-aup-blue fs-3"
                                        aria-hidden="true"
                                    ></i>
                                    <h4 class="fw-bold text-navy mb-0">
                                        Mensaje de la Presidencia
                                    </h4>
                                </div>
                                <blockquote
                                    class="text-secondary fst-italic mb-3"
                                    style="font-size: 1.05rem; line-height: 1.7"
                                >
                                    "Estimados colegas docentes de la Facultad
                                    Integral del Chaco: Nuestra asociación asume
                                    con firme convicción el compromiso de la
                                    modernización, la transparencia gremial y la
                                    rendición de cuentas. Ponemos a disposición
                                    de todo el profesorado esta plataforma para
                                    garantizar la transparencia institucional,
                                    la gestión documental institucional y la atención
                                    integral a nuestras demandas docentes. Sigamos
                                    consolidando la unidad y la dignidad docente
                                    en nuestra querida facultad."
                                </blockquote>
                                <div
                                    class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top flex-wrap"
                                >
                                    <span
                                        class="fw-semibold text-navy"
                                        style="font-size: 0.95rem"
                                        >Arq. Carlos Mendoza / Presidencia
                                        AUPFICH</span
                                    >
                                    <span
                                        class="text-muted"
                                        style="font-size: 0.85rem"
                                        ><i
                                            class="bi bi-shield-check text-success me-1"
                                            aria-hidden="true"
                                        ></i
                                        >Compromiso Institucional y
                                        Gremial</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: MISIÓN, VISIÓN Y OBJETIVOS -->
        <section class="py-5 bg-light" id="mision-vision">
            <div class="py-3 container">
                <div class="mb-5 text-center">
                    <h2 class="fw-bold text-navy">
                        Misión, Visión y Objetivos
                    </h2>
                    <p
                        class="text-muted mx-auto"
                        style="max-width: 650px; font-size: 0.95rem"
                    >
                        Fundamentos y propósitos que guían el accionar de la
                        Asociación Universitaria de Profesores de la Facultad
                        Integral del Chaco.
                    </p>
                </div>

                <div class="row g-4">
                    <!-- Misión -->
                    <div class="col-lg-4 col-md-6">
                        <div
                            class="card h-100 shadow-sm rounded-4 p-4 hover-lift border-top border-aup-blue border-0 border-4"
                        >
                            <div
                                class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3 mb-3"
                                style="width: 54px; height: 54px"
                            >
                                <i
                                    class="bi bi-bullseye fs-3"
                                    aria-hidden="true"
                                ></i>
                            </div>
                            <h4 class="fw-bold text-navy mb-2">
                                Nuestra Misión
                            </h4>
                            <p
                                class="text-secondary mb-0"
                                style="font-size: 0.92rem; line-height: 1.65"
                            >
                                Representar, defender y promover el bienestar
                                integral, los derechos laborales, gremiales y
                                académicos de los profesores de la Facultad
                                Integral del Chaco (UAGRM), velando por
                                condiciones laborales dignas, excelencia
                                pedagógica y solidaridad permanente.
                            </p>
                        </div>
                    </div>

                    <!-- Visión -->
                    <div class="col-lg-4 col-md-6">
                        <div
                            class="card h-100 shadow-sm rounded-4 p-4 hover-lift border-top border-aup-red border-0 border-4"
                        >
                            <div
                                class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-3 p-3 mb-3"
                                style="width: 54px; height: 54px"
                            >
                                <i
                                    class="bi bi-eye-fill fs-3"
                                    aria-hidden="true"
                                ></i>
                            </div>
                            <h4 class="fw-bold text-navy mb-2">
                                Nuestra Visión
                            </h4>
                            <p
                                class="text-secondary mb-0"
                                style="font-size: 0.92rem; line-height: 1.65"
                            >
                                Consolidarse como una asociación gremial
                                referente, transparente y participativa en el
                                sistema universitario nacional, reconocida por
                                su solvencia ética, el liderazgo gremial de
                                vanguardia y la modernización tecnológica al
                                servicio del profesorado.
                            </p>
                        </div>
                    </div>

                    <!-- Objetivos -->
                    <div class="col-lg-4 col-md-12">
                        <div
                            class="card h-100 shadow-sm rounded-4 p-4 hover-lift border-top border-aup-green border-0 border-4"
                        >
                            <div
                                class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-3 p-3 mb-3"
                                style="width: 54px; height: 54px"
                            >
                                <i
                                    class="bi bi-check2-circle fs-3"
                                    aria-hidden="true"
                                ></i>
                            </div>
                            <h4 class="fw-bold text-navy mb-2">
                                Objetivos Estratégicos
                            </h4>
                            <ul
                                class="text-secondary ps-3 mb-0"
                                style="font-size: 0.92rem; line-height: 1.65"
                            >
                                <li class="mb-1">
                                    Garantizar la transparencia institucional
                                    mediante la rendición pública mensual de
                                    ingresos, egresos y saldos disponibles.
                                </li>
                                <li class="mb-1">
                                    Promover la defensa gremial ante situaciones
                                    contractuales y escalafón docente.
                                </li>
                                <li class="mb-1">
                                    Facilitar la gestión de documentos
                                    institucionales de forma oportuna y digital.
                                </li>
                                <li>
                                    Mantener canales de comunicación
                                    bidireccional y rendición de cuentas
                                    continua.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: NOTICIAS Y AVISOS -->
        <section class="py-5 bg-white border-bottom" id="noticias">
            <div class="py-3 container">
                <div
                    class="d-flex align-items-center justify-content-between mb-4 gap-2 flex-wrap"
                >
                    <div>
                        <h2 class="fw-bold text-navy mb-1">
                            Noticias y Avisos Institucionales
                        </h2>
                        <p class="text-muted mb-0" style="font-size: 0.95rem">
                            Comunicados oficiales aprobados por la mesa
                            directiva de AUPFICH.
                        </p>
                    </div>
                    <span
                        class="badge bg-primary text-white px-3 py-2 rounded-pill fw-semibold"
                        style="font-size: 0.85rem"
                    >
                        <i class="bi bi-broadcast me-1"></i>Avisos Oficiales
                    </span>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div
                            class="card h-100 shadow-sm rounded-4 hover-lift overflow-hidden border border-0"
                        >
                            <div class="card-body p-4">
                                <div
                                    class="d-flex align-items-center justify-content-between mb-2"
                                >
                                    <span
                                        class="badge bg-danger text-white px-2 py-1"
                                        style="font-size: 0.78rem"
                                        >Urgente</span
                                    >
                                    <small class="text-muted"
                                        ><i class="bi bi-calendar3 me-1"></i>24
                                        Nov 2026</small
                                    >
                                </div>
                                <h5 class="fw-bold text-navy mb-2">
                                    Convocatoria a Asamblea General
                                    Extraordinaria
                                </h5>
                                <p
                                    class="text-secondary small mb-3"
                                    style="line-height: 1.6"
                                >
                                    Se convoca a todos los docentes afiliados a
                                    la Asamblea General para tratar el informe
                                    de transparencia institucional y los avances en la
                                    homologación salarial.
                                </p>
                                <div
                                    class="d-flex align-items-center gap-2 pt-2 border-top text-muted small"
                                >
                                    <i
                                        class="bi bi-person-circle text-primary"
                                    ></i>
                                    <span>Secretaría General</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div
                            class="card h-100 shadow-sm rounded-4 hover-lift overflow-hidden border border-0"
                        >
                            <div class="card-body p-4">
                                <div
                                    class="d-flex align-items-center justify-content-between mb-2"
                                >
                                    <span
                                        class="badge bg-success text-white px-2 py-1"
                                        style="font-size: 0.78rem"
                                        >Finanzas</span
                                    >
                                    <small class="text-muted"
                                        ><i class="bi bi-calendar3 me-1"></i>20
                                        Nov 2026</small
                                    >
                                </div>
                                <h5 class="fw-bold text-navy mb-2">
                                    Transparencia Institucional y Balance Mensual
                                </h5>
                                <p
                                    class="text-secondary small mb-3"
                                    style="line-height: 1.6"
                                >
                                    Secretaría de Hacienda informa que el estado
                                    financiero mensual ha sido consolidado. Consulta los
                                    ingresos, egresos ejecutados y comprobantes en el
                                    Portal de Transparencia Institucional.
                                </p>
                                <div
                                    class="d-flex align-items-center gap-2 pt-2 border-top text-muted small"
                                >
                                    <i
                                        class="bi bi-person-circle text-success"
                                    ></i>
                                    <span>Secretaría de Hacienda</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div
                            class="card h-100 shadow-sm rounded-4 hover-lift overflow-hidden border border-0"
                        >
                            <div class="card-body p-4">
                                <div
                                    class="d-flex align-items-center justify-content-between mb-2"
                                >
                                    <span
                                        class="badge bg-primary text-white px-2 py-1"
                                        style="font-size: 0.78rem"
                                        >Institucional</span
                                    >
                                    <small class="text-muted"
                                        ><i class="bi bi-calendar3 me-1"></i>15
                                        Nov 2026</small
                                    >
                                </div>
                                <h5 class="fw-bold text-navy mb-2">
                                    Publicación del Repositorio Digital de Actas
                                </h5>
                                <p
                                    class="text-secondary small mb-3"
                                    style="line-height: 1.6"
                                >
                                    Ya se encuentran digitalizadas las
                                    resoluciones y actas de las asambleas
                                    correspondientes a la gestión actual para
                                    consulta de los afiliados.
                                </p>
                                <div
                                    class="d-flex align-items-center gap-2 pt-2 border-top text-muted small"
                                >
                                    <i
                                        class="bi bi-person-circle text-info"
                                    ></i>
                                    <span>Mesa Directiva</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN: ACTIVIDADES Y EVENTOS -->
        <section class="py-5 bg-light" id="actividades">
            <div class="py-3 container">
                <div class="mb-5 text-center">
                    <h2 class="fw-bold text-navy">
                        Calendario y Actividades Gremiales
                    </h2>
                    <p
                        class="text-muted mx-auto"
                        style="max-width: 650px; font-size: 0.95rem"
                    >
                        Cronograma de reuniones, asambleas y fechas importantes
                        de la asociación.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <div
                            class="d-flex gap-3 p-3 bg-white rounded-4 shadow-sm h-100 hover-lift border"
                        >
                            <div
                                class="bg-primary text-white rounded-3 p-2 d-flex flex-column justify-content-center flex-shrink-0 text-center"
                                style="width: 58px; height: 58px"
                            >
                                <span
                                    class="fw-bold fs-5"
                                    style="line-height: 1"
                                    >28</span
                                >
                                <span
                                    class="small text-uppercase"
                                    style="font-size: 0.65rem"
                                    >Nov</span
                                >
                            </div>
                            <div>
                                <h6 class="fw-bold text-navy mb-1">
                                    Reunión de Mesa Directiva
                                </h6>
                                <p class="text-muted small mb-1">
                                    Evaluación de solicitudes de egreso y
                                    expedientes gremiales.
                                </p>
                                <small class="text-primary fw-semibold"
                                    ><i class="bi bi-clock me-1"></i>15:00 -
                                    Sala de Reuniones FICH</small
                                >
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div
                            class="d-flex gap-3 p-3 bg-white rounded-4 shadow-sm h-100 hover-lift border"
                        >
                            <div
                                class="bg-danger text-white rounded-3 p-2 d-flex flex-column justify-content-center flex-shrink-0 text-center"
                                style="width: 58px; height: 58px"
                            >
                                <span
                                    class="fw-bold fs-5"
                                    style="line-height: 1"
                                    >02</span
                                >
                                <span
                                    class="small text-uppercase"
                                    style="font-size: 0.65rem"
                                    >Dic</span
                                >
                            </div>
                            <div>
                                <h6 class="fw-bold text-navy mb-1">
                                    Asamblea General Ordinaria
                                </h6>
                                <p class="text-muted small mb-1">
                                    Presentación del balance financiero del
                                    período 2026.
                                </p>
                                <small class="text-danger fw-semibold"
                                    ><i class="bi bi-clock me-1"></i>09:30 -
                                    Paraninfo Universitario</small
                                >
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div
                            class="d-flex gap-3 p-3 bg-white rounded-4 shadow-sm h-100 hover-lift border"
                        >
                            <div
                                class="bg-success text-white rounded-3 p-2 d-flex flex-column justify-content-center flex-shrink-0 text-center"
                                style="width: 58px; height: 58px"
                            >
                                <span
                                    class="fw-bold fs-5"
                                    style="line-height: 1"
                                    >10</span
                                >
                                <span
                                    class="small text-uppercase"
                                    style="font-size: 0.65rem"
                                    >Dic</span
                                >
                            </div>
                            <div>
                                <h6 class="fw-bold text-navy mb-1">
                                    Jornada de Homologación Escalafón
                                </h6>
                                <p class="text-muted small mb-1">
                                    Recepción de documentación para
                                    actualización de escalafón docente.
                                </p>
                                <small class="text-success fw-semibold"
                                    ><i class="bi bi-clock me-1"></i>Todo el día
                                    - Secretaría</small
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER INSTITUCIONAL -->
        <footer class="bg-navy text-white pt-5 pb-3 border-top border-white-15">
            <div class="container">
                <div class="row g-4 pb-4">
                    <!-- Columna 1: Identidad -->
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <img
                                :src="logoEmblemaUrl"
                                alt="Logo AUP"
                                class="rounded bg-white p-1"
                                style="
                                    height: 42px;
                                    width: 42px;
                                    object-fit: contain;
                                "
                            />
                            <span
                                class="fw-bold fs-5 tracking-wider"
                                style="letter-spacing: 1.5px"
                                >AUPFICH</span
                            >
                        </div>
                        <p
                            class="text-white-75 mb-0"
                            style="font-size: 0.9rem; line-height: 1.65"
                        >
                            Asociación Universitaria de Profesores de la
                            Facultad Integral del Chaco, afiliada a la UAGRM.
                            Defensa gremial, transparencia financiera y servicio
                            ético para el claustro docente.
                        </p>
                    </div>

                    <!-- Columna 2: Enlaces Rápidos -->
                    <div class="col-lg-2 col-md-6">
                        <h6
                            class="fw-bold text-white text-uppercase mb-3"
                            style="font-size: 0.85rem; letter-spacing: 1px"
                        >
                            Navegación
                        </h6>
                        <ul
                            class="list-unstyled text-white-75 mb-0"
                            style="font-size: 0.9rem; line-height: 2"
                        >
                            <li>
                                <a
                                    href="#inicio"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Inicio</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#acceso"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Acceso al Sistema</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#presidencia"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Mensaje Presidencia</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#mision-vision"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Misión y Visión</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#noticias"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Noticias y Avisos</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#actividades"
                                    class="text-white-75 text-decoration-none hover-white"
                                    >Actividades</a
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Columna 3: Datos de Contacto -->
                    <div class="col-lg-3 col-md-6">
                        <h6
                            class="fw-bold text-white text-uppercase mb-3"
                            style="font-size: 0.85rem; letter-spacing: 1px"
                        >
                            Datos de Contacto
                        </h6>
                        <ul
                            class="list-unstyled text-white-75 mb-0"
                            style="font-size: 0.9rem; line-height: 1.8"
                        >
                            <li class="mb-2">
                                <i
                                    class="bi bi-geo-alt-fill text-aup-red me-2"
                                    aria-hidden="true"
                                ></i>
                                Campus Universitario FICH, Av. Petrolera s/n,
                                Camiri - Santa Cruz, Bolivia.
                            </li>
                            <li class="mb-2">
                                <i
                                    class="bi bi-telephone-fill text-aup-green me-2"
                                    aria-hidden="true"
                                ></i>
                                +591 (3) 952-2045 / +591 70891234
                            </li>
                            <li class="mb-2">
                                <i
                                    class="bi bi-envelope-fill text-aup-blue me-2"
                                    aria-hidden="true"
                                ></i>
                                contacto@aupfich.org
                            </li>
                            <li>
                                <i
                                    class="bi bi-clock-fill text-white-50 me-2"
                                    aria-hidden="true"
                                ></i>
                                Lun - Vie: 08:00 - 12:00 | 14:00 - 18:00
                            </li>
                        </ul>
                    </div>

                    <!-- Columna 4: Acceso Directo -->
                    <div class="col-lg-3 col-md-6">
                        <h6
                            class="fw-bold text-white text-uppercase mb-3"
                            style="font-size: 0.85rem; letter-spacing: 1px"
                        >
                            Acceso al Portal
                        </h6>
                        <p class="text-white-75 mb-3" style="font-size: 0.9rem">
                            ¿Eres docente afiliado o miembro de la mesa
                            directiva? Ingresa con tu CI institucional.
                        </p>
                        <a
                            href="#acceso"
                            class="btn btn-aup-primary w-100 fw-bold py-2 text-white shadow-sm"
                            style="min-height: 44px"
                        >
                            <i
                                class="bi bi-box-arrow-in-right me-1"
                                aria-hidden="true"
                            ></i>
                            Ir al Formulario de Ingreso
                        </a>
                    </div>
                </div>

                <div
                    class="border-top border-white-15 pt-3 mt-4 text-white-50 text-center"
                    style="font-size: 0.85rem"
                >
                    &copy; 2026 AUPFICH — Asociación Universitaria de Profesores
                    de la Facultad Integral del Chaco (UAGRM). Todos los
                    derechos reservados.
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

const panelUrl = computed(() => {
    if (auth.isDocenteAfiliado) {
        return '/mis-aportes';
    }

    if (auth.isSecretarioHacienda) {
        return '/finanzas/planilla-daf';
    }

    if (auth.isSecretarioGeneral) {
        return '/padron';
    }

    return '/usuarios';
});

const menuAbierto = ref(false);

const codigo = ref('');
const password = ref('');
const showPassword = ref(false);
const errorCodigo = ref('');
const errorPassword = ref('');
const avisoSesion = ref('');
const loading = ref(false);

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

    const cleanCodigo = (codigo.value || '').trim();
    const cleanPassword = password.value || '';

    let hasError = false;

    if (!cleanCodigo) {
        errorCodigo.value = 'Por favor ingresa tu código de usuario.';
        hasError = true;
    }

    if (!cleanPassword) {
        errorPassword.value = 'Por favor ingresa tu contraseña.';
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

        let redirectAfterLogin = '';

        try {
            const saved = sessionStorage.getItem(
                'aupfich_redirect_after_login',
            );

            if (saved && saved.startsWith('/') && !saved.startsWith('//')) {
                redirectAfterLogin = saved;
            }

            sessionStorage.removeItem('aupfich_redirect_after_login');
        } catch {}

        if (redirectAfterLogin) {
            await router.push(redirectAfterLogin);

            return;
        }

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
            errorCodigo.value =
                errors?.codigo?.[0] || 'Código de usuario incorrecto.';
        } else if (errorField === 'password' || errors?.password) {
            errorPassword.value =
                errors?.password?.[0] || 'Contraseña incorrecta.';
        } else {
            errorCodigo.value = 'Código de usuario incorrecto.';
            errorPassword.value = 'Contraseña incorrecta.';
        }
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.landing-page {
    font-family:
        -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue',
        Arial, sans-serif;
    color: #1e293b;
    scroll-behavior: smooth;
    background-color: #ffffff;
}

.text-aup-blue {
    color: #0044ee !important;
}

.bg-aup-blue {
    background-color: #0044ee !important;
}

.text-aup-red {
    color: #dc2626 !important;
}

.bg-aup-red {
    background-color: #dc2626 !important;
}

.text-aup-green {
    color: #16a34a !important;
}

.bg-aup-green {
    background-color: #16a34a !important;
}

.border-aup-blue {
    border-color: #0044ee !important;
}

.border-aup-red {
    border-color: #dc2626 !important;
}

.border-aup-green {
    border-color: #16a34a !important;
}

.btn-aup-primary {
    background: linear-gradient(135deg, #0044ee 0%, #002bb8 100%);
    border: 1px solid #002bb8;
    color: #ffffff !important;
    font-weight: 700;
    transition: all 0.2s ease;
}

.btn-aup-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #002bb8 0%, #001f85 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 68, 238, 0.35);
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
    text-shadow:
        0 3px 8px rgba(0, 0, 0, 0.85),
        0 1px 2px rgba(0, 0, 0, 0.95);
}

.text-title-blue,
.text-highlight-chaco {
    color: #5fa5fa !important;
    font-weight: 800 !important;
    text-shadow:
        0 3px 8px rgba(0, 0, 0, 0.85),
        0 1px 2px rgba(0, 0, 0, 0.95);
}

.hero-section {
    background:
        #08162d radial-gradient(rgba(0, 68, 238, 0.15) 1px, transparent 1px),
        linear-gradient(
            135deg,
            #061022 0%,
            #0a1b38 60%,
            #0c2552 100%
        ) !important;
    background-size:
        24px 24px,
        100% 100% !important;
    color: #ffffff !important;
    position: relative;
}

.hero-title {
    color: #ffffff !important;
    font-weight: 800 !important;
    letter-spacing: -0.5px;
    text-shadow:
        0 3px 8px rgba(0, 0, 0, 0.8),
        0 1px 2px rgba(0, 0, 0, 0.9);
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

.hero-presentation-card {
    width: 100%;
    max-width: 460px;
    border-radius: 26px !important;
    background-color: rgba(10, 27, 56, 0.88);
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45) !important;
    backdrop-filter: blur(10px);
    overflow: hidden;
    position: relative;
}

.hero-service-item {
    padding: 11px 14px;
    background-color: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-left: 4px solid transparent;
    backdrop-filter: blur(6px);
    transition: all 0.2s ease;
}

.hero-service-item:hover {
    background-color: rgba(255, 255, 255, 0.12);
    transform: translateX(3px);
}

.hero-service-item.item-success {
    border-left-color: #22c55e;
}

.hero-service-item.item-primary {
    border-left-color: #3b82f6;
}

.hero-service-item.item-info {
    border-left-color: #06b6d4;
}

.hero-service-item.item-danger {
    border-left-color: #ef4444;
}

.hero-service-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}

.hero-service-icon.icon-success {
    background-color: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.hero-service-icon.icon-primary {
    background-color: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.hero-service-icon.icon-info {
    background-color: rgba(6, 182, 212, 0.2);
    color: #38bdf8;
}

.hero-service-icon.icon-danger {
    background-color: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

/* SECCIÓN ACCESO - FONDO BLANCO LUMINOSO CON TONOS DEL LOGOTIPO (VERDE, AZUL, ROJO) */
.acceso-section {
    position: relative;
    background-color: #ffffff;
    background-image:
        radial-gradient(
            circle at 10% 25%,
            rgba(22, 163, 74, 0.16) 0%,
            transparent 48%
        ),
        radial-gradient(
            circle at 90% 25%,
            rgba(220, 38, 38, 0.16) 0%,
            transparent 48%
        ),
        radial-gradient(
            circle at 50% 90%,
            rgba(0, 68, 238, 0.14) 0%,
            transparent 52%
        ),
        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 1px solid #e2e8f0;
}

.login-card-elevated {
    box-shadow:
        0 15px 35px rgba(10, 27, 56, 0.08),
        0 2px 8px rgba(0, 0, 0, 0.04) !important;
    border: 1px solid #e2e8f0 !important;
}

.login-card-accent-line {
    height: 4px;
    width: 100%;
    background: linear-gradient(90deg, #16a34a 0%, #0044ee 50%, #dc2626 100%);
}

.login-card {
    width: 100%;
    max-width: 460px;
    border-radius: 26px !important;
    box-shadow:
        0 25px 60px rgba(0, 0, 0, 0.5),
        0 0 0 1px rgba(255, 255, 255, 0.15) !important;
    background-color: #ffffff;
    overflow: hidden;
    position: relative;
}

.login-card-watermark {
    position: absolute;
    right: -55px;
    bottom: 25px;
    width: 310px;
    height: 310px;
    opacity: 0.08;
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
    background: linear-gradient(90deg, transparent, #0044ee, transparent);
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
    border-color: #0044ee;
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

.hover-lift {
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
}

.hover-white:hover {
    color: #ffffff !important;
}
</style>
