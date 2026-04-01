<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");

if (isset($_GET["n"]) && $_GET["n"] != 0 && $_GET["n"] != "") {
    $post   = checkNumber($_GET["n"]);
    $pagina = 'pagina-ver';

    $get_info = $conn->checkPost($post);

    if ($get_info !== 'error') {
        foreach ($get_info as $info) {
            $info_titulo     = $info["titulo"];
            $info_categoria  = $info["categoria_nome"];
            $info_data       = $info["data_publicacao"];
            $info_chamada    = $info["chamada"];
            $info_capa       = $info["capa"];
            $info_texto      = $info["texto"];
            $info_galeria    = $info["galeria"];
        }
        $html_title = $info_titulo;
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
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header-title">
                    <?php echo $info_categoria; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="page-titulo"><?php echo $info_titulo; ?></h2>
                <div class="page-data"><?php echo convertDate($info_data); ?></div>
                <div class="page-texto">
                    <?php
                        if ($info_chamada != "") {
                            echo "<p>" . $info_chamada . "</p>";
                        }
                        // echo $info_texto;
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

                            foreach ($arr as $part) {
                                if (strpos($part, "galeria-id-") !== false) {
                                    $id = explode("-", $part);
                                    echo "<div id='" . $part . "' class='gallery'>";
                                    $list_photos = $conn->listGalleryPhotos($id[2]);
                                    if ($list_photos !== 'error') {
                                        foreach ($list_photos as $photo) {
                                            if ($photo["legenda"] == "") {
                                                $legenda = $info_titulo;
                                            } else {
                                                $legenda = $photo["legenda"];
                                            }
                                            echo "<a href=galerias/" . $id[2] . "/" . $photo["arquivo"] . " title=" . $legenda . ">";
                                            echo "<div class=gallery-item>";
                                            echo "<img src=galerias/" . $id[2] . "/" . $photo["arquivo"] . " />";
                                            echo "</div>";
                                            echo "</a>";
                                        }
                                    }
                                    echo "</div>";
                                } else {
                                    echo $part;
                                }
                            }
                        } else {
                            echo $info_texto;
                        }
                    ?>
                </div>
                <!-- <div id="share"></div> -->
            </div>
        </div>
    </div>
</div>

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