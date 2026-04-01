<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");

if (isset($_GET["p"]) && $_GET["p"] != 0 && $_GET["p"] != "") {
    $categoria      = checkNumber($_GET["p"]);
    $pagina         = 'pagina';
    $field_order    = "data_publicacao DESC";
    $offset         = "";
    $limit          = 10;
    $adjacents      = 2;

    $check_page = $conn->checkPage($categoria);

    if ($check_page !== 'error' && !empty($check_page)) {
        foreach ($check_page as $page_info) {
            $page_titulo         = $page_info["nome"];
            $page_classificacao  = $page_info["classificacao"];
            $page_status         = $page_info["status"];
            $info_capa          = $page_info["capa"];
        }
        $html_title = $page_titulo;
    } else {
        header("Location: {$base_components_url}messages/message.php?ms=997");
        die();
    }
    require_once $base_components . 'header.php';
    require_once $base_properties . 'buttons_properties.php';
} else {
    header("Location: {$base_components_url}messages/message.php?ms=997");
    die();
}

?>

<link rel="stylesheet" href="<?= $base_css; ?>paginas.css">

<div class="header">
    <?php

    if ($page_classificacao == 2) {
        $check_link = $conn->checkLink($categoria);

        if ($check_link !== 'error') {
            foreach ($check_link as $page_link) {
                if ($page_link["link"] != "") {
                    header("Location:" . $page_link["link"]);
                    die();
                }
            }
        }
    }

    ?>
</div>

<main class="margin-layout paginasContent">
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <?php echo '<h1 class="page-titulo">' . $page_titulo . '</h1>' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <?php
                    $list_page       = "";
                    $cont_page_posts = "";

                    if ($page_classificacao == 2 && $page_status == 1) {
                        $list_page = $conn->listPageContent($categoria);
                        if ($list_page !== 'error') {
                            foreach ($list_page as $page_info) {
                                $page_texto         = $page_info["texto"];
                                $info_galeria       = $page_info["galeria"];

                                $all_fotos = $conn->listGalleryPhotos($info_galeria, 9999, 0);
                            }
                            if ($page_texto == "") {
                                header("Location:{$base_url}");
                                die();
                            } else {
                                preg_match_all('~{galeria}([^{]*){/galeria}~i', $page_texto, $match);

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
                                    $replaced_text = str_replace($find_string, $replace_string, $page_texto);

                                    $arr =  preg_split("/(" . $regex . ")/", $replaced_text, -1, PREG_SPLIT_DELIM_CAPTURE);

                                    foreach ($arr as $part) {
                                        if (strpos($part, "galeria-id-") !== false) {
                                            $id = explode("-", $part);
                                            echo "<div id='" . $part . "' class='gallery tz-gallery'>";
                                            $list_photos = $conn->listGalleryPhotos($id[2]);
                                            if ($list_photos !== 'error') {
                                                foreach ($list_photos as $photo) {
                                                    if ($photo["legenda"] == "") {
                                                        $legenda = $info_titulo;
                                                    } else {
                                                        $legenda = $photo["legenda"];
                                                    }
                                                    echo "<a class=lightbox href=galerias/" . $id[2] . "/" . $photo["arquivo"] . " title=" . $legenda . ">";
                                                    echo "<div class=gallery-item>";
                                                    echo "<img src=galerias/" . $id[2] . "/" . $photo["arquivo"] . " />";
                                                    echo "</div>";
                                                    echo "</a>";
                                                    // }
                                                }
                                            }
                                            echo "</div>";
                                        } else {
                                            echo $part;
                                        }
                                    }
                                } else {
                                    echo $page_texto;
                                }

                                switch ($categoria) {
                                    case 4:  // Contato
                                        require_once $base_components . 'forms/contato/form_contato.php';
                                        include_once $base_components . 'map.php';
                                        break;
                                    case 5: // Associe
                                        require_once $base_components . 'forms/filiar/form_filiar.php';
                                        break;
                                    case 6: // Links
                    ?>
                                        <style>
                                            @import url("<?= $base_css ?>paginaLinks.css");
                                        </style>
                            <?php
                                        break;
                                    case 10: // Homologação
                                        require_once $base_components . 'pages/homologacao/homologacao.php';
                                        break;
                                    case 11: // Denúncia
                                        require_once $base_components . 'forms/denunciar/form_denunciar.php';
                                        break;
                                    case 16: // Homologação Agendada
                                        require_once $base_homolog  . 'homologa-cadastro.php';
                                        break;
                                }
                            }
                        }

                        if (!empty($info_galeria) && !empty($all_fotos) && ($info_galeria != 0)) {
                            ?>
                            <style>
                                @import url('<?php echo $base_css . "galeriaVer.css" ?>');
                            </style>
                            <?php

                            require $base_pages . 'galerias/modalPaginas/modalGalerias.php';
                        }
                    } elseif ($page_classificacao == 1) {
                        $cont_page_posts = $conn->countPagePosts($categoria);
                        if ($cont_page_posts !== 'error') {
                            foreach ($cont_page_posts as $cont_page_posts_info) {
                                $page_total_posts = $cont_page_posts_info["total"];
                            }
                            if ($page_total_posts > 0) {

                                $total_pages = ceil($page_total_posts / $limit);

                                /* ------------------------------------------ */

                                if (isset($_GET["page"])) {
                                    $page = checkNumber($_GET['page']);

                                    if ($page !== false) {
                                        $offset = $limit * ($page - 1);
                                    } else {
                                    }
                                } else {
                                    $page = 1;
                                    $offset = 0;
                                }

                                $list_posts = $conn->listPagePosts($categoria, $field_order, $offset, $limit);

                                echo "<ul class='page-post-list'>";
                                foreach ($list_posts as $list_posts_info) {
                                    if ($list_posts_info["link"] != "") {
                                        $link = "<a href='" . $list_posts_info["link"] . "' target=_blank>";
                                    } else {
                                        $link = "<a href={$base_pages_url}paginas/pagina-ver.php?n=" . $list_posts_info["id"] . ">";
                                    }

                                    if ($list_posts_info["capa"] != "") {
                                        $capa = $list_posts_info["capa"];
                                    } else {
                                        $capa = "capa.jpg";
                                    }

                                    echo "<li class='page-post-item clearfix'>";
                                    echo $link;
                                    echo "<div class=page-post-capa><img src='capas/" . $capa . "'></div>";
                                    echo "<div class=page-post-titulo>" . $list_posts_info["titulo"] . "</div>";
                                    echo "<div class=page-post-data>" . convertDate($list_posts_info["data_publicacao"]) . "</div>";
                                    echo "<div class=page-post-chamada>" . $list_posts_info["chamada"] . "</div>";
                                    echo "</a>";
                                    echo "</li>";
                                }
                                echo "</ul>";

                                if ($total_pages <= (1 + ($adjacents * 2))) {
                                    $start = 1;
                                    $end   = $total_pages;
                                } else {
                                    if (($page - $adjacents) > 1) {
                                        if (($page + $adjacents) < $total_pages) {
                                            $start = ($page - $adjacents);
                                            $end   = ($page + $adjacents);
                                        } else {
                                            $start = ($total_pages - (1 + ($adjacents * 2)));
                                            $end   = $total_pages;
                                        }
                                    } else {
                                        $start = 1;
                                        $end   = (1 + ($adjacents * 2));
                                    }
                                }

                            ?>
                                <ul class="pagination justify-content-center">
                                    <li class='page-item <?php ($page <= 1 ? print 'disabled' : '') ?>'>
                                        <a class='page-link' href='?p=<?php echo $categoria; ?>&page=1'><i class="fa fa-angle-double-left"></i></a>
                                    </li>
                                    <li class='page-item <?php ($page <= 1 ? print 'disabled' : '') ?>'>
                                        <a class='page-link' href='?p=<?php echo $categoria; ?>&page=<?php ($page > 1 ? print($page - 1) : print 1) ?>'><i class="fa fa-angle-left"></i></a>
                                    </li>
                                    <?php for ($i = $start; $i <= $end; $i++) { ?>
                                        <li class='page-item <?php ($i == $page ? print 'active' : '') ?>'>
                                            <a class='page-link' href='?p=<?php echo $categoria; ?>&page=<?php echo $i; ?>'><?php echo $i; ?></a>
                                        </li>
                                    <?php } ?>
                                    <li class='page-item <?php ($page >= $total_pages ? print 'disabled' : '') ?>'>
                                        <a class='page-link' href='?p=<?php echo $categoria; ?>&page=<?php ($page < $total_pages ? print($page + 1) : print $total_pages) ?>'><i class="fa fa-angle-right"></i></a>
                                    </li>
                                    <li class='page-item <?php ($page >= $total_pages ? print 'disabled' : '') ?>'>
                                        <a class='page-link' href='?p=<?php echo $categoria; ?>&page=<?php echo $total_pages; ?>'><i class="fa fa-angle-double-right"></i></a>
                                    </li>
                                </ul>
                                <?php
                                if (!empty($info_galeria) && !empty($all_fotos) && ($info_galeria != 0)) {
                                    require $base_pages . 'galerias/modalPaginas/modalGalerias.php';
                                }
                                ?>
                    <?php
                            }
                        } else {
                            header("Location:{$base_url}");
                            die();
                        }
                    } else {
                        header("Location:{$base_url}");
                        die();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once $base_assets . 'scripts/scripts.php'; ?>

<?php
if ($categoria == 11) {
    echo "<script src={$base_assets_url}scripts/mask/jquery.mask.min.js></script>";
?>
    <script>
        var SPMaskBehavior = function(val) {
                return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
            },
            spOptions = {
                onKeyPress: function(val, e, field, options) {
                    field.mask(SPMaskBehavior.apply({}, arguments), options);
                }
            };

        $('#telefone').mask(SPMaskBehavior, spOptions);
    </script>

<?php
}
?>

<?php
require_once $base_components . 'footer.php';
?>