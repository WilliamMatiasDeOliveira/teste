<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");

if (isset($_GET["n"]) && $_GET["n"] != 0 && $_GET["n"] != "") {
    $post   = checkNumber($_GET["n"]);
    $pagina = 'noticia_ver';

    $get_info = $conn->checkPost($post);

    if ($get_info !== 'error') {
        foreach ($get_info as $info) {
            $info_titulo     = htmlspecialchars($info["titulo"]);
            $info_categoria  = htmlspecialchars($info["categoria_nome"]);
            $info_data       = htmlspecialchars($info["data_publicacao"]);
            $info_chamada    = htmlspecialchars($info["chamada"]);
            $info_capa       = htmlspecialchars($info["capa"]);
            $info_texto      = $info["texto"];
            $info_galeria    = $info["galeria"];
            $info_tags       =  $info["tags"];

            // Processar e ordenar as tags
            $tags_array = [];
            if (!empty($info["tags_nomes"])) {
                $tags_nomes = explode('||', $info["tags_nomes"]);
                $tags_ids = explode(',', $info["tags_ids"]);

                for ($i = 0; $i < count($tags_nomes); $i++) {
                    if (!empty($tags_nomes[$i])) {
                        $tags_array[] = [
                            'id' => $tags_ids[$i],
                            'nome' => htmlspecialchars($tags_nomes[$i])
                        ];
                    }
                }

                // Ordenar as tags por nome
                usort($tags_array, function ($a, $b) {
                    return strcmp($a['nome'], $b['nome']);
                });
            }
        }

        $html_title = $info_titulo;

        /* Garante que será exibido todas as fotos no "modo zoom" */
        $all_fotos = $conn->listGalleryPhotos($info_galeria, 9999, 0);
    } else {
        header("Location:{$base_url}");
        die();
    }
    require_once $base_components . 'header.php';
} else {
    header("Location:{$base_url}");
    die();
}
?>
<link rel="stylesheet" href="<?= $base_css; ?>newsVer.css">
<link rel="stylesheet" href="<?= $base_css; ?>galeriaVer.css">

<main class="margin-layout verNews">
    <div class="page-header headerTitulo">
        <div class="container container-header">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="page-titulo"><?php echo $info_titulo; ?></h1>
                    <div class="meta-wrapper">
                        <div class="page-cat"><?php echo $info_categoria; ?></div>
                        <div class="page-data"><?php echo convertDate($info_data); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-texto">
                        <?php
                        if ($info_capa != "") :
                        ?>
                            <img src="<?= $base_url ?>/capas/<?= $info_capa ?>" class="img-fluid mb-4 d-block mx-auto" style="max-height:700px">
                        <?php
                        endif;
                        if ($info_chamada != "") {
                            echo "<p>" . $info_chamada . "</p>";
                        }
                        // Processa o conteúdo do post + imagens anexadas no próprio post
                        preg_match_all('~{galeria}([^{]*){/galeria}~i', $info_texto, $match);

                        if (!empty($match[1])) {
                            $regex = "";
                            $find_string[] = "";
                            $replace_string[] = "";
                            foreach ($match[1] as $replaceable) {
                                $find_string[] = "{galeria}" . $replaceable . "{/galeria}";
                                $replace_string[] = "galeria-id-" . $replaceable . "";
                                if ($regex == "") {
                                    $regex = "galeria-id-" . $replaceable . "";
                                } else {
                                    $regex = $regex . "|galeria-id-" . $replaceable . "";
                                }
                            }
                            $replaced_text = str_replace($find_string, $replace_string, $info_texto);

                            $arr =  preg_split("/(" . $regex . ")/", $replaced_text, -1, PREG_SPLIT_DELIM_CAPTURE);
                        } else {
                            echo $info_texto;
                        }

                        if (!empty($tags_array)): ?>
                            <div class="noticias-tags d-flex gap-3">
                                <?php foreach ($tags_array as $tag): ?>
                                    <span class="badge tags-danger"><?php echo $tag['nome']; ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif;
                        ?>

                        <?php
                        if (!empty($info_galeria) && !empty($all_fotos) && ($info_galeria != 0)) {
                            require $base_pages . 'galerias/modalPaginas/modalGalerias.php';
                        }
                        ?>

                        <!-- <div id="share"></div> -->
                    </div>
                </div>
            </div>
        </div>
</main>


<?php require_once $base_assets . 'scripts/scripts.php'; ?>
<script src="<?= $base_assets_url ?>scripts/jssocials/jssocials.min.js"></script>
<script>
    $("#share").jsSocials({
        showLabel: false,
        showCount: false,
        shares: ["email", "twitter", "facebook", "whatsapp"]
    });
</script>

<?php
require_once $base_components . 'footer.php';
?>