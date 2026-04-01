<link rel="stylesheet" href="<?= $base_css ?>news.css">
<style>
    @media (max-width: 600px) {
        .noticias-categoria {
            font-size: 0.6rem;
        }
    }

    .card img.compNoticia {
        max-height: 160px;
        width: 100%;
    }
</style>
<?php
require_once $base_properties . 'news_properties.php';
require_once $base_properties . 'buttons_properties.php';
?>
<section class="margin-layout noticias">
    <div class="col-md-12">
        <h1 class="page-titulo"><?= $html_title; ?></h1>
    </div>
    <div class="container">
        <div class="news row">
            <?php
            $news = $conn->buscarPostsHome(
                [   // array de ids
                    'subcategorias' => []             // se quiser filtrar tags
                ],
                0,
                4
            );

            if (!empty($news)) {
                $news_delay = 100;
                foreach ($news as $news_row) {
                    if (!in_array($news_row["id"], $news_id ?? [])) {

                        $capa = $news_row["capa"] ?: "sem_capa_news.png";

                        $slug = criarSlug($news_row["titulo"]);

                        $link = $news_row["link"]
                            ? "<a href='{$news_row["link"]}' target='_blank'>"
                            : "<a href='{$pag_noticias}/{$news_row["id"]}-{$slug}'>";
            ?>
                        <div class='col-12 col-sm-12 col-md-12 col-lg-6 mb-4'>
                            <div class='card shadow-sm h-100' data-aos='fade-up' data-aos-delay='<?= $news_delay ?>'>
                                <?= $link; ?>
                                <div class='noticias-capa'>
                                    <img src='capas/<?= $capa; ?>' class='img-fluid compNoticia'>
                                </div>
                                <div class='noticias-categoria'>
                                    <?= htmlspecialchars($news_row['categoria_nome']); ?>
                                </div>
                                <div class='noticias-data'>
                                    <?= convertDate($news_row["data_publicacao"]); ?>
                                </div>
                                <div class='newsCorpo'>
                                    <h4 class='noticias-titulo'>
                                        <?= htmlspecialchars($news_row["titulo"]); ?>
                                    </h4>
                                    <?php $textoLimpo = sanitizeTexto($news_row["texto"]); ?>
                                    <div class='noticias-text'>
                                        <?= $textoLimpo ?>
                                    </div>
                                    <?php
                                    if (!empty($news_row['tags_array'])) :
                                    ?>
                                    <?php endif; ?>
                                </div>
                                </a>
                            </div>
                        </div>
            <?php
                        $news_delay += 100;
                    }
                }
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= criarButtonFade($buttons['news']['link'], $buttons['news']['title']); ?>
            </div>
        </div>
    </div>
</section>