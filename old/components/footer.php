<link rel="stylesheet" href="<?php echo $base_css . "footer.css"; ?>">
</main>
<footer class="site-footer py-5" style="color: var(--bs-white);">
    <div class="container">
        <div class="row">

            <!-- Links Rápidos -->
            <div class="col-lg-4 col-md-6 mb-4 mb-md-0 text-center text-md-start">
                <h5 class="mb-3"><?= $text_title['link'] ?></h5>
                <ul class="list-unstyled">
                    <?php
                    // Ordem desejada
                    $ordem = [
                        'História',
                        'Acordos e Convenções',
                        'Convênios',
                        'Associe-se',
                        'Contato'
                    ];

                    // Pré-processa todos os links em um array associativo
                    $todosLinks = [];
                    foreach ($moduleTitles as $module) {
                        for ($i = 1; isset($module['subtitle_' . $i]); $i++) {
                            if (isset($module['subtitle_' . $i]) && isset($module['link_' . $i])) {
                                $todosLinks[$module['subtitle_' . $i]] = $module['link_' . $i];
                            }
                        }
                    }

                    // Agora apenas exibe na ordem desejada
                    foreach ($ordem as $titulo) {
                        if (isset($todosLinks[$titulo])) {
                            echo '<li class="mb-2"><a class="list_a" href="' . $todosLinks[$titulo] . '">' . $titulo . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 mb-md-0 text-center text-md-start">
                <!-- Social Media -->
                <?php if (isset($social)) : ?>
                    <h5 class="mb-3"><?= $text_title['social'] ?></h5>
                    <div class="social-links">
                        <?php
                        foreach ($social['redes'] as $rede) :
                        ?>
                            <a class="social_a me-2" href="<?= $rede['link']; ?>" target="_blank"><i class="<?= $rede['icon']; ?>"></i></a>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>

                <!-- Horário de Funcionamento -->
                <?php if (isset($horario)) : ?>
                    <div class="operating-hours mt-3">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                            <span>
                                <h5 class="mb-0 text-white d-inline-block"><?= $horario['title'] ?></h5>
                            </span>
                        </div>
                        <div class="text-center text-md-start">
                            <?php
                            $horarios = [
                                'open' => $horario['open'],
                                'closed' => $horario['closed'],
                            ];
                            foreach ($horarios as $tipo => $lista) : ?>
                                <?php foreach ($lista as $item) : ?>
                                    <div class="d-flex justify-content-center justify-content-md-start">
                                        <span class="me-2"><?= $item['dia'] ?>:</span>
                                        <span><?= $item['horario'] ?></span>
                                    </div>
                                <?php endforeach ?>
                            <?php endforeach ?>
                        </div>
                    </div>
                <?php endif ?>
            </div>

            <!-- Info -->
            <div class="col-lg-4 mb-8 mb-lg-0">
                <h5 class="mb-3 text-center text-md-start"><?= $text_title['info']; ?></h5>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="<?= $icon['fone'] ?> me-2"></i>
                        <span><?= $empresa['fone'] ?></span>
                    </div>
                    <div class="contact-item">
                        <i class="<?= $icon['email'] ?> me-2"></i>
                        <span><?= $empresa['email'] ?></span>
                    </div>

                    <!-- Endereço -->
                    <div class="contact-item address-item">
                        <div class="address">
                            <i class="<?= $icon['geo'] ?> me-2"></i>
                            <strong><?= $text_title['address']; ?></strong>
                            <div class="address-line"><?= $empresa['rua'] ?></div>
                            <div class="address-line"><?= $empresa['cep'] . ' - ' . $empresa['bairro'] ?></div>
                            <div class="address-line"><?= $empresa['cidade'] . '/' . $empresa['estado'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="https://wa.me/55<?php echo $empresa['whats'] ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer">
        <i class="<?= $icon['whatsapp'] ?>"></i>
    </a>
    <?php include_once(__DIR__ . '/cookies.php') ?>
</footer>
<section class="developed py-2">
    <div class="container">
        <div class="row align-items-center">
            <!-- Nome centralizado -->
            <div class="col-md-11 text-center">
                <span class="fw-bold"><?= $icon['copyright']; ?> <?php echo date('Y'); ?> <?= $empresa['nome_completo'] ?></span>
            </div>

            <!-- Logo Cosir lado direito -->
            <div class="col-md-1 text-center text-md-end">
                <a href="<?= $consir ?>" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo $base_url ?>assets/img/icons/consir.png" alt="CONSIR Logo" style="height: 30px;">
                </a>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    // Cookie Consent Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const cookieConsent = document.getElementById('cookieConsent');
        const acceptBtn = document.getElementById('acceptCookies');
        const rejectBtn = document.getElementById('rejectCookies');

        // Verifica se o usuário já fez uma escolha
        if (!getCookie('cookie_consent')) {
            // Mostra o aviso após 1 segundo
            setTimeout(() => {
                cookieConsent.classList.add('show');
            }, 1000);
        }

        // Aceitar cookies
        acceptBtn.addEventListener('click', function() {
            setCookie('cookie_consent', 'accepted', 7); /* 7 dias */
            cookieConsent.classList.remove('show');
            // Inicializar cookies de tracking
            initializeTrackingCookies();
        });

        // Rejeitar cookies
        rejectBtn.addEventListener('click', function() {
            setCookie('cookie_consent', 'rejected', 7); /* 7 dias */
            cookieConsent.classList.remove('show');
            // Remove cookies de tracking
            removeTrackingCookies();
        });

        // Funções auxiliares para cookies
        function setCookie(name, value, days) {
            let expires = "";
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
        }

        function getCookie(name) {
            const nameEQ = name + "=";
            const ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        function initializeTrackingCookies() {
            // Inicialize aqui seus cookies de terceiros
            console.log('Cookies aceitos - inicializando tracking');

            // Exemplo para Google Analytics:
            // if (typeof gtag !== 'undefined') {
            //     gtag('consent', 'update', {
            //         'analytics_storage': 'granted'
            //     });
            // }
        }

        function removeTrackingCookies() {
            // Remova cookies de tracking aqui
            console.log('Cookies rejeitados - removendo tracking');

            // Exemplo de remoção de cookies específicos
            const cookiesToRemove = ['_ga', '_gid', '_gat', '_fbp', '_fbc'];
            cookiesToRemove.forEach(cookie => {
                document.cookie = cookie + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            });

            // Notificar serviços de terceiros
            // if (typeof gtag !== 'undefined') {
            //     gtag('consent', 'update', {
            //         'analytics_storage': 'denied'
            //     });
            // }
        }
    });
</script>
</body>

</html>