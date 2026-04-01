<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-cat-list";
		$page_icon  = $row["icone"];
	}	

	$page_name 	= "Editar categoria";
	$page_info 	= "Alteração das informações da categoria para convenção / acordo / termo aditivo";

	require_once '../header.php';
	require_once 'conv-class.php';

	$form_type = "alteracao";
	require_once 'conv-cat-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<?php require_once '../end-page.php'; ?>
