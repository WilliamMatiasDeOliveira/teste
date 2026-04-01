<?php
    require_once '../authenticate.php';
    $active_module = 5;
    $core->checkModulePermission($active_module, $user_id);

	require_once 'gal-class.php';
	$conn = New Galeria($connection);

	$foto = $core->checkId($_GET["f"]);
	$galeria = $core->checkId($_GET["g"]);

	if ($foto === false || $galeria === false) {
		echo "<script>alert('Imagem / Galeria não encontrada');</script>";
	} else {
		$info_imagem = $conn->viewPhotoCaption($foto, $galeria);

		echo "<form onsubmit='return false;'>";
			echo "<div class=foto-legenda-wraper>";
				echo "<div class='foto-legenda-img' style='
				    background-image: url(". SITE_GALLERY . $galeria . "/" . $info_imagem["0"]["arquivo"] .");
				    background-size: cover !important;
				    background-positon: center !important;
				'></div>";
			echo "</div>";
			echo "<input type=hidden name=foto id=foto value='".$foto."'>";
			echo "<input type=hidden name=galeria id=galeria value='".$galeria."'>";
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
	        sendValue(elem.val(), $('#foto').val(), $('#galeria').val());
	    });
	});
	function sendValue(legenda, foto, galeria) {
		$.ajax({
            type: 'post',
            url: 'gal-img-caption-edit.php',
            data: {
		    	legenda: legenda,
		    	foto: foto, 
		    	galeria: galeria
            },
            success: function (response) {
				          
            }
        });
	}	
</script>