<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

	$page_group = "";
	$page_menu  = "";
	$page_name 	= "Meus dados";
	$page_info	= "Informações do usuário e troca de senha";
	$page_icon	= "pe-7s-user";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/toastr/toastr.min.css>"; 

	require_once( "../header.php" );
?>

	<div class="row">
		<div class="col-lg-12">
			<div class="main-card mb-3 card">
				<div class="card-header-tab card-header-tab-animation card-header">
                    <div class="card-header-title">
						<?php echo $user_info["username"] ?>
                    </div>
                </div>

	            <div class="card-body">
					<form id="fuser" name="fuser" action="user-edit-add.php" method="post">

						<div class="form-row">
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label>Senha atual</label>
									<input type="password" class="form-control" name="pwd_atual" id="pwd_atual" maxlength="25" required>
								</div>
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label>Senha nova</label>
									<input type="password" class="form-control" name="pwd_nova" id="pwd_nova" maxlength="25" required>
								</div>
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label>Repetir a senha nova</label>
									<input type="password" class="form-control" name="pwd_nova_rep" id="pwd_nova_rep" maxlength="25" required>
								</div>
							</div>
						</div>

						<button type="submit" name="btn_env" class="btn btn-info">Atualizar informações</button>					
		        	</form>
		        </div>
	    	</div>		
		</div>
	</div>

<?php	
	require_once( "../footer.php" );
	require_once( '../scripts.php' );
?>

<script src="../../sc-vendors/toastr/toastr.min.js"></script>

<?php $core->showflashMessage(); ?>

<?php require_once( '../end-page.php' ); ?>