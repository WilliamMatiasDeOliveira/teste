<?php
    require_once '../authenticate.php';
    $active_module = 1;
    $core->checkModulePermission($active_module, $user_id);

	require_once 'post-class.php';
	$conn = New Post($connection);

	$foto = $core->checkId($_GET["f"]);
	$post_id = $core->checkId($_GET["p"]);

	if ($foto === false || $post_id === false) {
		echo "<script>alert('Imagem / Post não encontrado');</script>";
	} else {
		$info_imagem = $conn->viewPhotoCaption($foto, $post_id);

		echo "<form onsubmit='return false;'>";
			echo "<div class=foto-legenda-wraper>";
				echo "<div class='foto-legenda-img' style='
				    background-image: url(". POST_GALLERY . $post_id . "/" . $info_imagem["0"]["arquivo"] .");
				    background-size: cover !important;
				    background-positon: center !important;
				'></div>";
			echo "</div>";
			echo "<input type=hidden name=foto id=foto value='".$foto."'>";
			echo "<input type=hidden name=post_id id=post_id value='".$post_id."'>";
			echo "<div class='position-relative form-group'>";
				echo "<input type=text class='form-control foto-legenda-texto' name=legenda id=legenda maxlength=250 value='".$info_imagem["0"]["legenda"]."'>";
			echo "</div>";	
		echo "</form>";		
	}

 ?>
<script>
	$(function(){
	    $('input[type=text]').change(function(){
	        var elem = $(this);
	        sendValue(elem.val(), $('#foto').val(), $('#post_id').val());
	    });
	});
	function sendValue(legenda, foto, post_id) {
		console.log(legenda + ' | ' + foto + ' | ' + post_id);
		$.ajax({
            type: 'post',
            url: 'post-img-caption-edit.php',
            data: {
		    	legenda: legenda,
		    	foto: foto, 
		    	post_id: post_id
            },
            success: function (response) {
				          
            }
        });
	}	
</script>