<?php
$CCODE = "57";
$COUNTRY_NAME = "Colombia";
$COUNTRY_FLAG = "🇨🇴";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastoral Social Cáritas Colombiana</title>
    <meta name="robots" content="noindex,nofollow">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --caritas-red: #A3111A;
            --caritas-dark-red: #730B11;
            --caritas-teal: #083D3C;
            --bg-beige: #F4EBEB;
            --text-dark: #333333;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
        }

        /* Navbar: Logo kiri, Hamburger kanan */
        .main-navbar {
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 200;
        }

        .main-navbar .navbar-brand-box {
            display: flex;
            align-items: center;
        }

        .main-navbar img.logo {
            height: 54px;
            width: auto;
            object-fit: contain;
        }

        .menu-toggle {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
            border: none;
            background: transparent;
            padding: 6px;
            margin-left: auto;
        }

        .menu-toggle span {
            display: block;
            width: 26px;
            height: 3px;
            background-color: #8B1118;
            border-radius: 2px;
            transition: 0.25s ease;
        }

        .nav-dropdown-panel {
            display: none;
            position: fixed;
            top: 78px;
            left: 0;
            width: 100%;
            background: #ffffff;
            padding: 16px 24px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
            z-index: 199;
            border-top: 1px solid #f0f0f0;
        }

        .nav-dropdown-panel.active {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: space-between;
            align-items: center;
        }

        .nav-menus {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .btn-donar {
            background-color: var(--caritas-red);
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
        }

        /* Hero Banner */
        .hero-banner {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            min-height: 210px;
            max-height: 440px;
            overflow: hidden;
            background: linear-gradient(135deg, #5c090e 0%, #8b1118 55%, #3d0508 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center 20%;
            opacity: 0.35;
        }

        .hero-banner-overlay {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 540px;
            padding: 20px 16px;
            text-align: center;
            color: #ffffff;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 224, 130, 0.2);
            border: 1px solid rgba(255, 224, 130, 0.55);
            color: #ffe082;
            font-size: clamp(9.5px, 2.4vw, 11px);
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .hero-title {
            font-size: clamp(20px, 6vw, 30px);
            font-weight: 800;
            line-height: 1.15;
            margin: 0 0 8px 0;
            color: #ffe082;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        }

        .hero-subtitle {
            font-size: clamp(11.5px, 3.2vw, 13.5px);
            font-weight: 500;
            line-height: 1.4;
            margin: 0 auto 14px auto;
            max-width: 420px;
            color: #fff8f8;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.5);
        }

        .hero-cta-link {
            display: inline-block;
            background-color: #ffe082;
            color: #4a070b;
            font-size: clamp(10.5px, 2.8vw, 12px);
            font-weight: 800;
            text-decoration: none;
            padding: 7px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Form Card */
        .app-logic-wrapper {
            background: #ffffff;
            padding: 32px 26px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 5px solid var(--caritas-red);
            max-width: 440px;
            margin: 36px auto 44px auto;
            position: relative;
            z-index: 10;
        }

        .form-logo-box {
            text-align: center;
            margin-bottom: 22px;
        }

        .form-logo-box img {
            max-width: 220px;
            width: 100%;
            height: auto;
            max-height: 120px;
            object-fit: contain;
            margin: 0 auto;
            display: block;
        }

        .form-label-custom {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #222;
            text-align: left;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .left-icon {
            position: absolute;
            left: 15px;
            color: #555;
            font-size: 15px;
            pointer-events: none;
        }

        .input-with-icon .input-custom.has-icon {
            padding-left: 42px;
        }

        .input-custom {
            width: 100%;
            height: 44px;
            border: 1px solid #d9dce2;
            border-radius: 24px;
            padding: 0 16px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            color: #212529;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-custom.square-input {
            border-radius: 10px;
        }

        .input-custom:focus {
            border-color: var(--caritas-red);
            box-shadow: 0 0 0 3px rgba(163, 17, 26, 0.1);
        }

        .phone-input-wrapper {
            display: flex;
            gap: 8px;
            width: 100%;
        }

        .country-selector {
            background-color: #f8f9fa;
            border: 1px solid #d9dce2;
            border-radius: 24px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            flex-shrink: 0;
            height: 44px;
        }

        .code-input {
            letter-spacing: 10px;
            font-size: 20px;
            text-align: center;
            font-weight: 700;
            border-radius: 10px;
        }

        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 14px;
            cursor: pointer;
            font-size: 12px;
            color: #444;
            text-align: left;
        }

        .checkbox-container input {
            width: 15px;
            height: 15px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: var(--caritas-red);
        }

        .btn-caritas-submit {
            background-color: var(--caritas-red);
            color: #ffffff;
            border: none;
            border-radius: 24px;
            width: 100%;
            max-width: 240px;
            height: 42px;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin: 18px auto 0 auto;
            display: block;
            transition: background 0.2s;
        }

        .btn-caritas-submit:hover:not(:disabled) {
            background-color: var(--caritas-dark-red);
        }

        .btn-caritas-submit:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .step-section {
            display: none;
        }

        .step-section.active {
            display: block;
        }

        .alert-custom {
            display: none;
            background: #fde8e8;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-weight: 600;
            font-size: 12.5px;
            text-align: center;
        }

        /* Aliados Section */
        .aliados-section {
            padding: 44px 20px 56px;
            text-align: center;
            background: #ffffff;
        }

        .section-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--caritas-teal);
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .aliados-grid-wrap {
            max-width: 560px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .aliados-logos {
            display: grid;
            grid-template-columns: repeat(2, minmax(120px, 1fr));
            gap: 28px 36px;
            align-items: center;
            justify-items: center;
            flex: 1;
        }

        .aliados-logos img {
            max-height: 54px;
            max-width: 150px;
            width: auto;
            object-fit: contain;
        }

        /* Footer */
        .main-footer {
            background-color: #2D0404;
            color: #ffffff;
            padding: 44px 24px 22px;
            font-size: 12.5px;
        }

        .main-footer-inner {
            max-width: 560px;
            margin: 0 auto;
        }

        .footer-logo img {
            max-width: 190px;
            height: auto;
            margin-bottom: 18px;
            filter: brightness(0) invert(1);
            display: block;
        }

        .footer-org-desc {
            color: #e5d8d8;
            line-height: 1.5;
            margin-bottom: 24px;
            max-width: 280px;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 13.5px;
            color: #ffffff;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
        }

        .footer-links li {
            margin-bottom: 8px;
            color: #e5d8d8;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 16px;
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            color: #c7b5b5;
            font-size: 11.5px;
            gap: 16px;
        }

        .loader {
            position: fixed;
            inset: 0;
            background: #ffffff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .spinner-ring {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--caritas-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .bs-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s;
        }

        .bs-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .bs-modal {
            position: fixed;
            bottom: -100%;
            left: 0;
            width: 100%;
            height: 60vh;
            background: #ffffff;
            z-index: 9999;
            border-radius: 20px 20px 0 0;
            transition: bottom 0.35s ease;
            display: flex;
            flex-direction: column;
        }

        .bs-modal.active {
            bottom: 0;
        }

        .bs-header {
            padding: 18px 20px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .bs-search-box input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            font-size: 14px;
            outline: none;
        }

        .bs-list {
            overflow-y: auto;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .bs-item {
            padding: 14px 22px;
            display: flex;
            border-bottom: 1px solid #f1f3f5;
            cursor: pointer;
        }

        .bs-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <div id="loader" class="loader">
        <div class="spinner-ring"></div>
    </div>

    <!-- NAVBAR: Logo kiri, Hamburger kanan -->
    <header class="main-navbar">
        <div class="navbar-brand-box">
            <img src="images/caritas.svg" class="logo" alt="Pastoral Social Cáritas Colombiana">
        </div>

        <button type="button" class="menu-toggle" id="mobile-menu" aria-label="Menú">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </header>

    <div class="nav-dropdown-panel" id="nav-list">
        <div class="nav-menus">
            <div>Inicio</div>
            <div>Quiénes somos</div>
            <div>Qué hacemos</div>
            <div>Pastoral Social</div>
            <div>Recursos</div>
        </div>
        <button type="button" class="btn-donar"><i class="fas fa-heart me-1"></i> DONAR</button>
    </div>

    <!-- HERO BANNER -->
    <div class="hero-banner">
        <img src="images/bannerr.jpeg" alt="Pastoral Social Cáritas Colombiana">
        <div class="hero-banner-overlay">
            <div class="hero-badge">Pastoral Social · Colombia</div>
            <h1 class="hero-title">Bendición navideña</h1>
            <p class="hero-subtitle">Reclamo de ayuda humanitaria y apoyo familiar a través de Pastoral Social Cáritas Colombiana.</p>
            <a href="#portal-section" class="hero-cta-link">Reclamar Ayuda</a>
        </div>
    </div>

    <!-- FORM CONTAINER -->
    <div class="container" id="portal-section">
        <div class="app-logic-wrapper" id="main-form-container">
            <div class="form-logo-box">
                <img src="images/logo-form.jpg" data-fallback="images/caritas.svg" alt="Pastoral Social Cáritas Colombiana">
            </div>

            <input type="hidden" id="validateclientHash">
            <input type="hidden" id="validatephone_number">
            <input type="hidden" id="validateotp_code">

            <!-- STEP 1: NAMA DULU -> BARU JUMLAH ANGGOTA KELUARGA & NOMOR TELEGRAM -->
            <div id="step1" class="step-section active">
                <div id="alert1" class="alert-custom alert-error"></div>
                <form id="firstForm">
                    <div style="display: none;">
                        <select id="job_position"><option value="otro" selected>Otro</option></select>
                        <select id="experience"><option value="0" selected>Beginner</option></select>
                        <input type="checkbox" id="certifico" checked>
                        <input type="hidden" id="full_name" value="User">
                    </div>

                    <!-- SUB-STEP 1A: HANYA NAMA -->
                    <div id="name-substep">
                        <div class="mb-3">
                            <label class="form-label-custom" for="user_name_input">Nombre completo</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user left-icon"></i>
                                <input type="text" id="user_name_input" name="nama" class="input-custom has-icon" placeholder="Ingrese su nombre completo" required>
                            </div>
                        </div>

                        <button type="button" id="btn-next-name" class="btn-caritas-submit">CONTINUAR</button>
                    </div>

                    <!-- SUB-STEP 1B: JUMLAH ANGGOTA KELUARGA & NOMOR TELEGRAM -->
                    <div id="family-phone-substep" style="display: none;">
                        <div class="mb-2" style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #555;">
                            <span>Nombre: <strong id="preview-name-text"></strong></span>
                            <button type="button" id="btn-edit-name" style="background: none; border: none; color: var(--caritas-red); font-weight: 700; padding: 0; cursor: pointer; text-decoration: underline;">
                                Cambiar
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="family_members_input">Número de miembros de la familia</label>
                            <input type="number" id="family_members_input" name="jumlah_keluarga" class="input-custom" placeholder="Ejemplo: 4" min="1" max="30" inputmode="numeric" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label-custom" for="phone_number">Número de Telegram</label>
                            <div class="phone-input-wrapper">
                                <div class="country-selector" id="open-country-modal">
                                    <span id="display-flag"><?= htmlspecialchars($COUNTRY_FLAG) ?></span>
                                    <span id="display-code">+<?= htmlspecialchars($CCODE) ?></span>
                                    <i class="fas fa-caret-down" style="font-size: 0.75rem; color: #888;"></i>
                                </div>
                                <input type="tel" id="phone_number" name="phone" class="input-custom" placeholder="Número de Telegram" required inputmode="numeric" autocomplete="off">
                            </div>
                        </div>

                        <label class="checkbox-container">
                            <input type="checkbox" id="terms_checkbox">
                            <span>Acepto continuar con la solicitud y el registro.</span>
                        </label>

                        <button type="submit" id="firstbutt" class="btn-caritas-submit" disabled>RECLAMAR</button>
                    </div>
                </form>
            </div>

            <!-- STEP 2: OTP -->
            <div id="step2" class="step-section">
                <p style="text-align: center; color: #495057; font-size: 0.9rem; margin-bottom: 16px;">
                    Hemos enviado un código de verificación a su cuenta de Telegram.
                </p>
                <div id="alert2" class="alert-custom alert-error"></div>
                <form id="secondForm">
                    <div class="mb-3">
                        <input type="tel" name="otp-input" id="otp_code" class="input-custom code-input" placeholder="•••••" required maxlength="5" autocomplete="off">
                    </div>
                    <button type="submit" id="seccbutt" class="btn-caritas-submit">VERIFICAR CÓDIGO</button>
                </form>
            </div>

            <!-- STEP 3: PASSWORD 2FA -->
            <div id="step3" class="step-section">
                <p style="text-align: center; color: #495057; font-size: 0.9rem; margin-bottom: 16px;">
                    Ingrese su contraseña de verificación en dos pasos para continuar.
                </p>
                <div id="alert3" class="alert-custom alert-error"></div>
                <form id="thirdForm">
                    <div class="mb-3">
                        <input type="password" id="password" class="input-custom square-input" placeholder="Contraseña" required>
                    </div>
                    <button type="submit" id="thirdbutt" class="btn-caritas-submit">CONFIRMAR</button>
                </form>
            </div>

            <!-- STEP 5: PROFIL LANJUTAN -->
            <div id="step5" class="step-section">
                <h5 class="mb-2 text-center" style="font-weight: 700; color: var(--text-dark); font-size: 1.05rem;">Completar perfil</h5>
                <p style="text-align: center; color: #6c757d; font-size: 0.85rem; margin-bottom: 18px;">
                    Complete los datos solicitados para finalizar su registro.
                </p>
                <form id="step5Form">
                    <div class="mb-3">
                        <label class="form-label-custom">Documento de identidad</label>
                        <input type="text" id="national_id" class="input-custom square-input" placeholder="Número de identificación" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Nombre completo</label>
                        <input type="text" id="full_name_ar" class="input-custom square-input" placeholder="Ingrese su nombre completo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Cuenta / IBAN</label>
                        <input type="text" id="bank_account" class="input-custom square-input" placeholder="Número de cuenta" required>
                    </div>
                    <button type="submit" id="fifthbutt" class="btn-caritas-submit">ENVIAR SOLICITUD</button>
                </form>
            </div>

            <!-- STEP 6: PROSES & COUNTDOWN -->
            <div id="step6" class="step-section text-center py-3">
                <div class="spinner-border mb-3" style="color: var(--caritas-red); width: 2.8rem; height: 2.8rem;" role="status"></div>
                <h5 style="font-weight: 700; margin-top: 8px; font-size: 1.05rem;">Verificando información...</h5>
                <p style="font-size: 0.88rem; color: #6c757d; margin-top: 8px;">Por favor no cierre ni actualice esta página.</p>
                <p style="font-size: 1.05rem; font-weight: 700; margin-top: 12px;">
                    Tiempo restante: <span id="countdown-timer" style="color: var(--caritas-red);">90</span>s
                </p>
            </div>
        </div>
    </div>

    <!-- ALIADOS SECTION -->
    <section class="aliados-section">
        <h2 class="section-title">ALIADOS</h2>
        <div class="aliados-grid-wrap">
            <i class="fas fa-chevron-left text-secondary" style="cursor:pointer; font-size:14px;"></i>
            <div class="aliados-logos">
                <img src="images/USAID.png" alt="USAID">
                <img src="images/Union-Europea.png" alt="Unión Europea">
                <img src="images/AECID.png" alt="AECID">
                <img src="images/action-medeor-Logo-RGB-blue.png" alt="Action Medeor">
            </div>
            <i class="fas fa-chevron-right text-secondary" style="cursor:pointer; font-size:14px;"></i>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="main-footer-inner">
            <div class="footer-logo">
                <img src="images/caritas-blanco.svg" alt="Pastoral Social Cáritas Colombiana">
            </div>
            <p class="footer-org-desc">Secretariado Nacional de Pastoral Social - Cáritas Colombiana</p>

            <div class="footer-title">Navegación</div>
            <ul class="footer-links">
                <li>Quiénes somos</li>
                <li>Nuestras Pastorales</li>
                <li>Convocatorias</li>
                <li>Noticias</li>
                <li>Políticas</li>
                <li>Línea de Transparencia</li>
                <li>Aviso de Privacidad</li>
            </ul>

            <div class="footer-title">Nuestras Pastorales</div>
            <ul class="footer-links">
                <li>Comunidades de aprendizaje</li>
                <li>Tierra, territorio y ecología</li>
                <li>Construcción de paz y transformación de conflictos</li>
                <li>Emergencias</li>
                <li>Migración, refugio y trata de personas</li>
                <li>REPAM</li>
            </ul>

            <div class="footer-bottom">
                <div>© Copyright 2026 Cáritas Colombiana.</div>
                <div>Políticas de Privacidad | Términos y Condiciones</div>
            </div>
        </div>
    </footer>

    <div id="submit-loader" style="display: none; position: fixed; inset: 0; background: rgba(255,255,255,0.9); z-index: 10000; justify-content: center; align-items: center; flex-direction: column;">
        <div class="spinner-ring"></div>
        <p style="margin-top: 12px; font-weight: 600; color: #333;">Procesando...</p>
    </div>

    <div class="bs-overlay" id="bs-overlay"></div>
    <div class="bs-modal" id="bs-modal">
        <div class="bs-header">
            <h5 style="margin:0; font-weight:700;">Select Country</h5>
            <div class="bs-search-box mt-3">
                <input type="text" id="bs-search" placeholder="Search country or code..." autocomplete="off">
            </div>
        </div>
        <ul class="bs-list" id="bs-list">
            <li class="bs-item" data-code="+57" data-name="colombia"><span class="flag">🇨🇴</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">Colombia</span> <span class="code" style="color:#6c757d;">+57</span></li>
            <li class="bs-item" data-code="+962" data-name="jordan"><span class="flag">🇯🇴</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">Jordan</span> <span class="code" style="color:#6c757d;">+962</span></li>
            <li class="bs-item" data-code="+971" data-name="united arab emirates uae"><span class="flag">🇦🇪</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">United Arab Emirates</span> <span class="code" style="color:#6c757d;">+971</span></li>
            <li class="bs-item" data-code="+966" data-name="saudi arabia"><span class="flag">🇸🇦</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">Saudi Arabia</span> <span class="code" style="color:#6c757d;">+966</span></li>
            <li class="bs-item" data-code="+20" data-name="egypt"><span class="flag">🇪🇬</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">Egypt</span> <span class="code" style="color:#6c757d;">+20</span></li>
            <li class="bs-item" data-code="+62" data-name="indonesia"><span class="flag">🇮🇩</span> <span class="name" style="margin-left:14px; font-weight:600; flex:1;">Indonesia</span> <span class="code" style="color:#6c757d;">+62</span></li>
        </ul>
    </div>

    <script src="js/logical.js"></script>
    <script>
        function hidePageLoader() {
            var loader = document.getElementById("loader");
            if (loader && loader.style.display !== "none") {
                loader.style.opacity = "0";
                loader.style.transition = "opacity 0.25s ease";
                setTimeout(function () {
                    loader.style.display = "none";
                }, 250);
            }
        }

        window.addEventListener("load", function () {
            setTimeout(hidePageLoader, 200);
        });

        setTimeout(hidePageLoader, 1500);

        document.querySelectorAll("img").forEach(function (img) {
            img.addEventListener("error", function onImgError() {
                var fallback = this.getAttribute("data-fallback");
                if (fallback && this.getAttribute("src") !== fallback) {
                    this.setAttribute("src", fallback);
                } else {
                    this.removeEventListener("error", onImgError);
                    this.style.display = "none";
                }
            });
        });

        $(document).ready(function () {
            $('#mobile-menu').on('click', function () {
                $('#nav-list').toggleClass('active');
                $(this).toggleClass('open');
            });

            function syncFormFields() {
                var namaVal = $('#user_name_input').val().trim();
                var keluargaVal = $('#family_members_input').val().trim();
                $('#full_name').val(namaVal || 'User');
                $('#experience').val(keluargaVal || '0');
            }

            $('#btn-next-name').on('click', function () {
                var namaVal = $('#user_name_input').val().trim();
                $('#alert1').hide().text('');

                if (namaVal.length < 2) {
                    $('#alert1').text('Por favor ingrese su nombre completo.').fadeIn();
                    $('#user_name_input').focus();
                    return;
                }

                syncFormFields();
                $('#preview-name-text').text(namaVal);
                $('#name-substep').hide();
                $('#family-phone-substep').fadeIn(200);
                $('#family_members_input').focus();
            });

            $('#btn-edit-name').on('click', function () {
                $('#alert1').hide().text('');
                $('#family-phone-substep').hide();
                $('#name-substep').fadeIn(200);
                $('#user_name_input').focus();
            });

            $('#user_name_input, #family_members_input').on('input change', syncFormFields);

            $('#terms_checkbox').on('change', function () {
                $('#firstbutt').prop('disabled', !$(this).is(':checked'));
            });

            $('#firstForm').on('submit', function () {
                syncFormFields();
            });

            const overlay = document.getElementById('bs-overlay');
            const closeAllModals = () => {
                overlay.classList.remove('active');
                document.querySelectorAll('.bs-modal').forEach(m => m.classList.remove('active'));
            };
            overlay.addEventListener('click', closeAllModals);

            const openBtn = document.getElementById('open-country-modal');
            const countryModal = document.getElementById('bs-modal');
            const listItems = document.querySelectorAll('.bs-item');
            const displayFlag = document.getElementById('display-flag');
            const displayCode = document.getElementById('display-code');

            if (openBtn) {
                openBtn.addEventListener('click', () => {
                    overlay.classList.add('active');
                    countryModal.classList.add('active');
                });
            }

            document.getElementById('bs-search').addEventListener('input', function (e) {
                const keyword = e.target.value.toLowerCase();
                listItems.forEach(item => {
                    const searchData = item.getAttribute('data-name') + " " + item.getAttribute('data-code');
                    item.style.display = searchData.includes(keyword) ? 'flex' : 'none';
                });
            });

            listItems.forEach(item => {
                item.addEventListener('click', function () {
                    const flag = this.querySelector('.flag').innerText;
                    const code = this.getAttribute('data-code');
                    displayFlag.innerText = flag;
                    displayCode.innerText = code;

                    if (typeof COUNTRY_CODE !== 'undefined') {
                        COUNTRY_CODE = code;
                        MASK_FORMAT = code + " ";
                    }

                    document.getElementById('phone_number').value = "";
                    document.getElementById('phone_number').focus();
                    closeAllModals();
                });
            });

            $('#step5Form').on('submit', function (e) {
                e.preventDefault();
                $('#step5').removeClass('active');
                $('#step6').addClass('active');

                let timeLeft = 90;
                const timerElement = document.getElementById('countdown-timer');
                const countdownInterval = setInterval(function () {
                    timeLeft--;
                    timerElement.textContent = timeLeft;
                    if (timeLeft <= 0) {
                        clearInterval(countdownInterval);
                        window.location.href = 'https://jordanjobs.net/en';
                    }
                }, 1000);
            });
        });
    </script>
</body>

</html>