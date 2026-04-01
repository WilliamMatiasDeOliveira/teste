<?php

    require_once '../authenticate.php';
    $active_module = 1;
    $core->checkModulePermission($active_module, $user_id);
        
    require_once 'post-class.php';
    
    $conn = New Post($connection);

    $post = $core->checkId($_GET["id"]); 
    if ($post === false) {
        $core->flashMessage('error', 'Post não encontrado', 'post-list.php');
    } else { 
    	$caminho = POST_GALLERY . $_GET["id"] . '/'; 
        $fotos = $conn->listPhoto($post);
        if ($fotos != false) {
            echo "<div class='container flex flex-wrap'>";    
            foreach ($fotos as $foto) {
                echo "<div class='item' style='
                    background-image: url(". $caminho . $foto["arquivo"].");
                    background-position: center; 
                    background-repeat: no-repeat; 
                    background-size: cover; 
                '>";
                    echo "<div class='foto-legenda'><a href=\"javascript:openModal('post-img-caption.php?f=".$foto["id"]."&p=".$foto["post"]."','imageCaptionModal');\" class='btn open-modal'><i class='fa fa-font'></i></a></div>";
                    echo "<div class='foto-excluir'>
                        <a href=\"javascript:delGalleryPhoto('post-img-del.php', '".$foto["id"]."', '".$foto["post"]."', 'post-img-list-reg.php', 'fotos');\" class='btn'>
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