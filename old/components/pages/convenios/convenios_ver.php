<?php
ob_start("ob_gzhandler");
require_once("../../../content-data.php");
require_once $base_properties . "global_properties.php";
require_once $base_properties . "search_properties.php";


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Convênio inválido.");
}

$pagina = 'Convênios';
$html_title = $pagina;

// Consulta o convênio
$stmt = $connection->prepare("
    SELECT conv.*, cat.nome AS categoria
    FROM sc_convenios conv
    INNER JOIN sc_convenios_categorias cat ON conv.categoria = cat.id
    WHERE conv.id = :id
      AND conv.status = 1
      AND cat.status = 1
      AND conv.data_exclusao IS NULL
      AND conv.data_publicacao <= NOW()
    LIMIT 1
");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$convenio = $stmt->fetch(PDO::FETCH_ASSOC);

require_once $base_components . 'header.php';
?>
<link rel="stylesheet" href="<?= $base_css; ?>convenios.css">
<main class="margin-layout">
    <div class="convenios-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <?php if ($convenio['titulo']) : ?>
                        <div class="page-header d-block d-lg-flex align-items-center justify-content-between">
                            <h1 class="page-titulo"><?= htmlspecialchars($convenio['titulo']); ?></h1>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="secConvenios">
        <div class="container">
            <?php if ($convenio): ?>
                <div class="card noScale card-convenio mb-4">
                    <?php if (!empty($convenio["capa"])): ?>
                        <div class="img-container">
                            <img src="<?= $base_url . 'capas/' . htmlspecialchars($convenio["capa"]); ?>"
                                alt="<?= htmlspecialchars($convenio["titulo"]); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="card-content">
                        <div class="card-body">
                            <?php
                            $campos = [
                                "endereco" => "Endereço:",
                                "telefone" => "Telefone:",
                                "contato"  => "Contato:",
                            ];

                            foreach ($campos as $campo => $label):
                                if (!empty($convenio[$campo])): ?>
                                    <div class="card-text mb-2">
                                        <strong><?= $label ?></strong>
                                        <?= nl2br(htmlspecialchars($convenio[$campo])); ?>
                                    </div>
                            <?php endif;
                            endforeach;
                            ?>

                            <?php if (!empty($convenio["texto"])): ?>
                                <div class="conv-text mt-3">
                                    <?= nl2br($convenio["texto"]); ?>
                                </div>
                            <?php endif; ?>

                            <div class="conv-buttons d-block d-sm-flex text-white gap-4 fs-5 pt-4 justify-content-center">
                                <?php
                                $botoes = [
                                    "site" => [
                                        "span" => "Site",
                                        "icone" => $icon['globe']
                                    ],
                                    "map" => [
                                        "span" => "Como Chegar",
                                        "icone" => $icon['geo']
                                    ]
                                ];

                                foreach ($botoes as $campo => $config):
                                    if (!empty($convenio[$campo])): ?>
                                        <div class="buttons <?= $campo; ?> pt-2 pb-2 ps-4 pe-4 fs-4">
                                            <a href="<?= htmlspecialchars($convenio[$campo]); ?>" target="_blank" rel="noopener noreferrer">
                                                <i class="<?= $config['icone']; ?> pe-2"></i>
                                                <span><?= $config['span']; ?></span>
                                            </a>
                                        </div>
                                <?php endif;
                                endforeach;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="<?= $icon['search']; ?> display-1 text-muted mb-3"></i>
                    <h1 class="text-center text-muted mt-5"><?= $search_text['404']; ?></h1>
                    <h3 class="text-muted"><?= $search_text['title']; ?></h3>
                    <p class="text-muted"><?= $search_text['subtitle']; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once $base_components . 'footer.php'; ?>