<?php
require_once $base_components . 'popup/popup_config.php';
?>

<link rel="stylesheet" href="<?= $base_css;  ?>popup.css">


<div class="custom-popup-overlay" id="customPopupOverlay">
    <div class="custom-popup-container" id="customPopupContainer">
        <button class="custom-popup-close fs-1" id="customPopupClose">&times;</button>
        <div class="custom-popup-content">
            <h1 class="text-center fw-bolder"><?= $popup_info["titulo"]; ?></h1>
        </div>
        <div class="custom-popup-image text-white text-center mt-5">
            <?= $popup_info["texto"]; ?>
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popupOverlay = document.getElementById('customPopupOverlay');
        const popupClose = document.getElementById('customPopupClose');

        // Verifica se deve mostrar o popup
        function shouldShowPopup() {
            <?php if ($popup_config['mostrar_once']): ?>
                const popupData = localStorage.getItem('customPopupClosed');

                // Se não existe, mostra
                if (!popupData) return true;

                // Se existe, verifica se expirou
                const dados = JSON.parse(popupData);
                const dataFechamento = new Date(dados.data);
                const agora = new Date();
                const diferencaMs = agora - dataFechamento; // Converte para a unidade de tempo configurada

                <?php if ($popup_config['unidade_tempo'] === 'horas'): ?>
                    /* milisegundos em 1min* minutos em 1h * 1hora */
                    const horasPassadas = diferencaMs / (1000 * 60 * 60);
                    return horasPassadas >= <?= $popup_config['expirar_apos'] ?>;
                <?php elseif ($popup_config['unidade_tempo'] === 'minutos'): ?>
                    const minutosPassados = diferencaMs / (1000 * 60);
                    return minutosPassados >= <?= $popup_config['expirar_apos'] ?>;
                <?php else: ?>
                    // Padrão: dias
                    const diasPassados = diferencaMs / (1000 * 60 * 60 * 24);
                    return diasPassados >= <?= $popup_config['expirar_apos'] ?>;
                <?php endif; ?>

            <?php else: ?>
                return true;
            <?php endif; ?>
        }

        // Mostra o popup
        function showPopup() {
            if (shouldShowPopup()) {
                popupOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        // Esconde o popup
        function hidePopup() {
            popupOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';

            <?php if ($popup_config['mostrar_once']): ?>
                // Salva a DATA em que foi fechado
                const fechamentoData = {
                    data: new Date().toISOString(),
                    config: {
                        expirar_apos: <?= $popup_config['expirar_apos'] ?>,
                        unidade: '<?= $popup_config['unidade_tempo'] ?>'
                    }
                };
                localStorage.setItem('customPopupClosed', JSON.stringify(fechamentoData));
            <?php endif; ?>
        }

        // Event listeners
        popupClose.addEventListener('click', hidePopup);
        popupOverlay.addEventListener('click', function(e) {
            if (e.target === popupOverlay) {
                hidePopup();
            }
        });

        // Mostra o popup após o delay
        setTimeout(showPopup, <?= $popup_config['delay'] ?>);

        // Fechar com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && popupOverlay.classList.contains('active')) {
                hidePopup();
            }
        });
    });
</script>