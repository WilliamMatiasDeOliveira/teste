	<div id="cropImageModal" class="modal fade show" tabindex="-1" role="dialog">
	    <div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
				    <h5 class="modal-title" id="cropImageModal">Cortar imagem</h5>
				    <button type="button" class="close close-modal" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
				    <div id="cropImageDiv" class="center-block"></div>
				</div>
				<div class="modal-footer">
					<button type="button" id="cropImageBtn" class="btn btn-primary">Salvar</button>		
					<button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Fechar</button>
				</div>
			</div>
		</div>
	</div>

	<div id="fileModal" class="modal fade show" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 90vw; margin-left:auto; margin-right:auto; height: 80vh !important; max-height: 80vh !important">
		  	<div class="modal-content" style="height: 80vh !important; max-height: 80vh !important">
		    	<div class="modal-header">
				    <h5 class="modal-title" id="fileModal">Gerenciador de Mídias</h5>
				    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
		    	</div>
		    	<div class="modal-body">
		      		<iframe width="100%" height="100%" src="../../sc-vendors/filemanager/dialog.php?akey=<?php echo SITE_EDITOR_KEY; ?>&type=2&field_id=link&language=pt_BR'" frameborder="0" style="overflow: scroll; overflow-x: hidden; overflow-y: scroll; "></iframe>
		    	</div>
		  	</div>
		</div>
	</div>			

	<div id="imgModal" class="modal fade show" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 90vw; margin-left:auto; margin-right:auto; height: 80vh !important; max-height: 80vh !important">
		  	<div class="modal-content" style="height: 80vh !important; max-height: 80vh !important">
		    	<div class="modal-header">
				    <h5 class="modal-title" id="imgModal">Gerenciador de Mídias</h5>
				    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
		    	</div>
		    	<div class="modal-body">
		      		<iframe width="100%" height="100%" src="../../sc-vendors/filemanager/dialog.php?akey=<?php echo SITE_EDITOR_KEY; ?>&type=2&field_id=file_photo&language=pt_BR'" frameborder="0" style="overflow: scroll; overflow-x: hidden; overflow-y: scroll; "></iframe>
		    	</div>
		  	</div>
		</div>
	</div>					

	<div id="imageCaptionModal" class="modal fade show" tabindex="-1" role="dialog">
	    <div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
				    <h5 class="modal-title" id="imageCaptionModal">Legenda</h5>
				    <button type="button" class="close close-modal" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
				    
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-info close-modal" data-dismiss="modal">Atualizar</button>
				</div>
			</div>
		</div>
	</div>