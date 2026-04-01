<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-list";
		$page_icon  = $row["icone"];
	}

	$page_name 		= "Convenções";
	$page_info 		= "Listagem de convenção / acordo / termo aditivo";
	$page_btn		= "Incluir nova";
	$page_btn_link	= "conv-inc.php";
	$page_css  		= "<link rel=stylesheet href=../../sc-vendors/datatables/datatables.min.css>"; 
	$page_css  	   .= "<link rel=stylesheet href=../../sc-vendors/datatables/buttons.dataTables.min.css>"; 
	$page_css  	   .= "<link rel=stylesheet href=../../sc-vendors/toastr/toastr.min.css>"; 

	require_once '../header.php';
	require_once 'conv-class.php';

?>

	<div class="main-card mb-3 card">
        <div class="card-body">

			<button id="searchButton" type="button" class="btn btn-info"><i class="fas fa-search"></i></button>
			<table id="list" class="listagem display" style="width:100%">
			    <thead>
			        <tr>
			            <th>Título</th>
			            <th>Usuário</th>
			            <th>Categoria</th>
			            <th>Arquivo</th>
			            <th>Status</th>
			            <th>Publicação</th>
			        </tr>
			    </thead>
			    <tfoot>
			        <tr>
			            <th>Título</th>
			            <th>Usuário</th>
			            <th>Categoria</th>
			            <th>Arquivo</th>
			            <th>Status</th>
			            <th>Publicação</th>
			        </tr>
			    </tfoot>
			</table>

		</div>
	</div>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/datatables/datatables.min.js"></script>
<script src="../../sc-vendors/datatables/dataTables.buttons.min.js"></script>
<script src="../../sc-vendors/datatables/buttons.print.min.js"></script>
<script src="../../sc-vendors/toastr/toastr.min.js"></script>

<script>
	loadTableList('list', 'conv-list-reg.php', 5, 'desc', 10);
</script>	

<?php $core->showflashMessage(); ?>

<?php require_once '../end-page.php'; ?>