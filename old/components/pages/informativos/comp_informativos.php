<link rel="stylesheet" href="<?= $base_css ?>informativos.css">

<?php
require_once $base_properties . 'buttons_properties.php';
require_once $base_properties . 'informativos_properties.php';
?>
<section class="margin-layout">
    <div class="col-md-12">
        <h1 class="page-titulo"><?php echo $html_title ?></h1>
    </div>
    <div class="container">
        <div class="info row">
            <?php
            $infos = $conn->listInformativos('', 1, 'data_publicacao DESC', 4);
            if ($infos !== 'error') {
                $infos_delay = 100;
                foreach ($infos as $infos_row) {
                    $infos_category = $conn->getInfoCategoryName($infos_row["categoria"]);
                    $capa = $infos_row["capa"] == "" ? "sem_capa_info.png" : $infos_row["capa"];
                    
                    $link = empty($infos_row["link"])
                        ? "<a href='pagina-ver.php?n=" . $infos_row["id"] . "'>"
                        : "<a href='" . $infos_row["link"] . "' target='_blank'>";

                    echo "<div class='col-6 col-md-4 col-lg-3 mb-4'>";
                    echo "<div class='card shadow-sm h-100' data-aos='fade-up' data-aos-delay='" . $infos_delay . "'>";
                    echo $link;
                    echo "<div class='info-capa'><img src='capas/" . $capa . "' class='img-fluid'></div>";
                    echo "<div class='infoCorpo'>";
                    echo "<h4 class='info info-titulo'>" . $infos_row["titulo"] . "</h4>";
                    echo "</div>";
                    echo "</a>";
                    echo "</div>";
                    echo "</div>";
                    $infos_delay += 100;
                }
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= criarButtonFade($buttons['info']['link'],$buttons['info']['title']); ?>
            </div>
        </div>
    </div>
</section>