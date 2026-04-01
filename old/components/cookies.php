<?php
$cookies_content = $conn->getCookiesContent();

// Verifica se a função retorna um array
$cookie_text = '';
if ($cookies_content && is_array($cookies_content)) {
    // A função getCookiesContent retorna um único array (não array de arrays)
    if (isset($cookies_content['texto'])) {
        $cookie_text = $cookies_content['texto'];
    }
}
?>

<style>
    /* Cookie Consent LGPD */
    .cookie-consent {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to right, var(--bs-blue) 0%, var(--bs-blue-dark) 100%);
        color: var(--bs-white);
        padding: 1rem 0;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        z-index: 999;
        transform: translateY(100%);
        transition: transform 0.4s ease-in-out;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .cookie-consent.show {
        transform: translateY(0);
    }

    .cookie-consent .container {
        max-width: 1200px;
    }

    .cookie-consent p {
        font-size: 0.875rem;
        line-height: 1.4;
        margin: 0;
    }

    .cookie-link {
        color: var(--bs-warning);
        text-decoration: none;
        font-weight: 500;
        margin-left: 5px;
        transition: all 0.3s;
    }

    .cookie-link:hover {
        color: var(--bs-white);
        text-decoration: underline;
    }

    .cookie-consent .btn {
        padding: 0.375rem 1rem;
        font-size: 0.875rem;
        border-radius: 4px;
        transition: all 0.3s;
    }

    .cookie-consent .btn-primary {
        background-color: var(--bs-white);
        color: var(--cor-primaria);
        border: 1px solid var(--bs-white);
    }

    .cookie-consent .btn-primary:hover {
        background-color: var(--cor-secundaria);
        color: var(--bs-white);
        transform: translateY(-2px);
    }

    .cookie-consent .btn-outline-light {
        border-color: var(--bs-white);
        color: var(--bs-white);
    }

    .cookie-consent .btn-outline-light:hover {
        background-color: var(--bs-white);
        color: var(--cor-primaria);
    }

    /* Ajuste para os botões flutuantes quando o cookie estiver visível */
    .cookie-consent.show~.whatsapp-float,
    .cookie-consent.show~.app-float {
        bottom: calc(1rem + 70px);
    }

    /* Responsividade */
    @media (max-width: 767.98px) {
        .cookie-consent {
            padding: 0.75rem 0;
        }

        .cookie-consent p {
            font-size: 0.8rem;
            text-align: center;
        }

        .cookie-consent .btn {
            padding: 0.25rem 0.75rem;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        .cookie-consent.show~.whatsapp-float,
        .cookie-consent.show~.app-float {
            bottom: calc(1rem + 100px);
        }
    }

    @media (max-width: 576px) {

        .cookie-consent.show~.whatsapp-float,
        .cookie-consent.show~.app-float {
            bottom: calc(1rem + 120px);
        }
    }
</style>
<!-- Aviso de Cookies LGPD -->
<div id="cookieConsent" class="cookie-consent">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9 col-md-8 mb-3 mb-md-0">
                <p class="mb-0">
                    <?php if (!empty($cookie_text)): ?>
                        <?= htmlspecialchars_decode($cookie_text) ?>
                    <?php else: ?>
                        <?= $cookie['fallback'] ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-lg-3 col-md-4 text-center text-md-end">
                <button id="acceptCookies" class="btn btn-sm btn-primary me-2">
                    <?= $cookie['accept'] ?>
                </button>
                <button id="rejectCookies" class="btn btn-sm btn-outline-light">
                    <?= $cookie['reject'] ?>
                </button>
            </div>
        </div>
    </div>
</div>