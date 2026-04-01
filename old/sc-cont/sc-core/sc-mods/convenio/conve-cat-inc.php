<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 6;
	$core->checkModulePermission($active_module, $user_id);

    $modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-cat-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Nova categoria";
	$page_info 	= "Inclusão de categoria para convênios";
	$page_load 	= " onload=\"resetForm('fconvecat');\"";

	require_once '../header.php';
	require_once 'conve-class.php';

	$form_type = "inclusao";
	require_once 'conve-cat-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<?php require_once '../end-page.php'; ?>