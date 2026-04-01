<style>
    @import url('<?php echo $base_css . "slider.css"; ?>');
</style>
<section class="destaques">
    <div class="destaques-bg">
        <div id="destaques" class="owl-carousel owl-theme">
            <?php
            $news_id = array();
            $count_main_news = $conn->countPosts();

            //Define o tipo de notícia a ser exibido
            $news_type = ($count_main_news !== 'error' && $count_main_news > 0) ? 2 : 1;

            if ($news_type == 2) {
                $main_news = $conn->listPosts('data_publicacao DESC', 5);;

                if ($main_news !== 'error') {
                    foreach ($main_news as $main_news_row) {
                        if ($news_type == 1) {
                            $news_id[] = $main_news_row["id"];
                        }
                        $main_category = $conn->getPostaCategoryName($main_news_row["categoria"]);

                        $main_capa = $main_news_row["capa"] == "" ? "capa.png" : $main_news_row["capa"];

                        $slug = criarSlug($main_news_row["titulo"]);

                        $main_link = $main_news_row["link"] == ""
                            ? "<a href='{$pag_noticias}/" . $main_news_row["id"] . '-' . $slug . "'>"
                            : "<a href='" .
                            (filter_var($main_news_row["link"], FILTER_VALIDATE_URL) ? $main_news_row["link"] : 'http://' . $main_news_row["link"]) .
                            "' target='_blank'>";
            ?>
                        <div class='destaques-wrap'>
                            <?= $main_link; ?>
                            <div class='destaques-capa-container'>
                                <div class='destaques-categoria'><?= $main_category; ?></div>
                                <img src="capas/<?= $main_capa; ?>" class="img-fluid destaques-capa-img">
                                <div class="destaques-info-overlay">
                                    <div class='destaques-titulo'><?= $main_news_row["titulo"]; ?></div>
                                </div>
                            </div>
                            </a>
                        </div>
            <?php
                    }
                }
            }
            ?>
        </div>
        <!-- Barra de progresso -->
        <div class="slider-progress-container d-none">
            <div class="slider-progress-bar" id="sliderProgressBar"></div>
        </div>
    </div>
    <div class="clear"></div>
</section>