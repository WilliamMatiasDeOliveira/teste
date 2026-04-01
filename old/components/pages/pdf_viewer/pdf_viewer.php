<?php
ob_start("ob_gzhandler");
require_once("../../../content-data.php");
require_once $base_properties . 'pdf_properties.php';
require_once $base_properties . 'buttons_properties.php';
require_once $base_assets . 'scripts/scripts.php';

// Extrai o link do array
$pdf_link = $check_link[0]['link'];

if (!$check_link || !is_array($check_link) || empty($check_link[0]['link']) || !filter_var($pdf_link, FILTER_VALIDATE_URL)) {
    // Redireciona para home se não houver link válido
    header("Location: " . $base_url);
    exit;
}


require_once $base_components . 'header.php';
?>
<link rel="stylesheet" href="<?= $base_css ?>pdfviewer.css">

<!-- Conteúdo Principal -->
<div class="container">
    <div class="pdf-container">
        <div class="pdf-header">
            <div>
                <h1 class="pdf-title"><?php echo htmlspecialchars($page_titulo); ?></h1>
            </div>
            <div class="pdf-actions">
                <?= buttonDownload($pdf_link, $buttons["download"]["icon"] . ' ' . $buttons["download"]["title"], 'btn btn-download') ?>
            </div>
        </div>

        <div class="viewer-container" style="background-color: #282828;">
            <div class="loading-indicator" id="loading">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden"><?= $pdf['loading']; ?></span>
                </div>
                <p><?= $pdf['loading']; ?></p>
            </div>

            <iframe class="pdf-viewer" id="pdf-viewer"
                src="<?php echo htmlspecialchars($pdf_link); ?>#toolbar=1&navpanes=0&scrollbar=0"
                onload="document.getElementById('loading').style.display='none'"
                title="<?php echo htmlspecialchars($page_titulo); ?> - PDF Viewer">
            </iframe>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">
                <?= $pdf['problem']; ?>
                <a href="<?php echo htmlspecialchars($pdf_link); ?>" target="_blank" style="color:var(--cor-primaria); font-weight:bolder;" download>
                    <?= $pdf['link']; ?>
                </a>.
            </small>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pdfViewer = document.getElementById('pdf-viewer');
        const loadingElement = document.getElementById('loading');
        const timeoutDuration = 15000;

        const loadTimeout = setTimeout(function() {
            if (loadingElement && loadingElement.style.display !== 'none') {
                loadingElement.innerHTML = `
                    <div class="text-danger">
                        <i class="bi bi-exclamation-circle" style="font-size: 3rem;"></i>
                        <p>Não foi possível carregar o PDF.</p>
                        <a href="<?php echo htmlspecialchars($pdf_link); ?>" 
                           class="btn btn-danger mt-2" download>
                            <i class="bi bi-download"></i> Fazer Download
                        </a>
                    </div>
                `;
            }
        }, timeoutDuration);

        if (pdfViewer) {
            pdfViewer.addEventListener('load', function() {
                clearTimeout(loadTimeout);
            });

            pdfViewer.addEventListener('error', function() {
                clearTimeout(loadTimeout);
                if (loadingElement) {
                    loadingElement.innerHTML = `
                        <div class="text-danger">
                            <i class="bi bi-exclamation-circle" style="font-size: 3rem;"></i>
                            <p>Erro ao carregar o PDF.</p>
                            <a href="<?php echo htmlspecialchars($pdf_link); ?>" 
                               class="btn btn-danger mt-2" download>
                                <i class="bi bi-download"></i> Fazer Download
                            </a>
                        </div>
                    `;
                }
            });
        }
    });
</script>

<?php
require_once $base_components . 'footer.php';
?>