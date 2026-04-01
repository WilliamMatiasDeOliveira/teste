<?php

    require_once '../authenticate.php';
    $active_module = 5;
    $core->checkModulePermission($active_module, $user_id);
        
    require_once 'gal-class.php';
    
    $conn = New Galeria($connection);

    $galeria = $core->checkId($_GET["id"]); 
    if ($galeria === false) {
        $core->flashMessage('error', 'Galeria não encontrada', 'gal-list.php');
    } else { 
    	$caminho = SITE_GALLERY . $_GET["id"] . '/'; 
        $fotos = $conn->listPhoto($galeria);
        if ($fotos != false) {
            echo "<div class='container flex flex-wrap'>";    
            foreach ($fotos as $foto) {
                echo "<div class='item' style='
                    background-image: url(". $caminho . $foto["arquivo"].");
                    background-positon: center;
                    background-size: cover
                '>";
                    echo "<div class='foto-legenda'><a href=\"javascript:openModal('gal-img-caption.php?f=".$foto["id"]."&g=".$foto["galeria"]."','imageCaptionModal');\" class='btn open-modal'><i class='fa fa-font'></i></a></div>";
                    echo "<div class='foto-excluir'>
                        <a href=\"javascript:delGalleryPhoto('gal-img-del.php', '".$foto["id"]."', '".$foto["galeria"]."', 'gal-img-list-reg.php', 'fotos');\" class='btn'>
                        <i class='fa fa-trash'></i></a>
                    </div>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            // echo "Erro ao listar fotos"; 
        }
    }
?>