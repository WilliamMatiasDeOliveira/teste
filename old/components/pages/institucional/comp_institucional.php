<link rel="stylesheet" href="<?= $base_css ?>compInstitucional.css">

<?php
require_once $base_properties . 'news_properties.php';
require_once $base_properties . 'buttons_properties.php';

/* 
ID das categorias 
Se mudar, altere ordem em buttons_properties
*/
$cat_inst = [
    2, //historia
    3 //sede
];
foreach ($cat_inst as $index => $categoria_id):
    $news = $conn->listInst($categoria_id);

    if (!is_array($news) || !isset($news[0])) {
        continue;
    }

    $page_inst = $news[0];
    $capa = $page_inst['capa'] ?? 'capa_inst.jpg';


    if ($news !== 'error' && !empty($page_inst)):
        $news_delay = 100;

        /* Utiliza resto de divisão para criar a troca entre esqueda/direita */
        $imagem_direcional = ($index % 2 == 0) ? 'imagem-esquerda' : 'imagem-direita';

        /* usa o index para criar o link */
        $i = $index + 1;
?>
        <section>
            <div class="container containerResumo me-auto ms-auto">
                <div class="compResumo row <?= $imagem_direcional ?>">
                    <div class='col mb-4' style="text-align: center">
                        <div class='h-100' data-aos='fade-up' data-aos-delay='<?= $news_delay ?>'>
                            <div class='compResumo-capa'><img src='capas/<?= $capa ?>' class='img-fluid' alt="<?= $page_inst["titulo"] ?>">
                            </div>
                        </div>
                    </div>
                    <div class='col'>
                        <div class='compResumoCorpo'>
                            <!-- <h2 class='compResumo-titulo'><?= $page_inst["titulo"] ?></h2> -->
                            <?php
                            $texto = $page_inst["texto"];
                            // Remove tags img
                            $texto = preg_replace('/<img[^>]+>/', '', $texto);
                            // Remove tags vazias (p, div, span) que contenham apenas espaços ou &nbsp;
                            $texto = preg_replace('/<(p|div|span)[^>]*>(\s|&nbsp;)*<\/(p|div|span)>/', '', $texto);
                            ?>
                            <div class='compResumo-text'><?= $texto ?></div>
                            <div class='d-flex justify-content-center mt-3 botaoInstitucional'>
                                <?= criarButton($buttons['institucional']['link_' . $i], $buttons['institucional']['title']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php
        $news_delay = $news_delay + 100;
    endif;
endforeach;
