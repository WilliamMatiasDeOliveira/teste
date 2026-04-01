<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 11;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Novo índice";
	$page_info 	= "Inclusão de índice de indicador de conjuntura";
	$page_css   = "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";
	// $page_load 	= " onload=\"resetForm('find');\"";

	require_once '../header.php';
	require_once 'ind-class.php';

	$form_type = "inclusao";
	require_once 'ind-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<script>
	loadCalendar('load-calendar');
</script>	

<?php require_once '../end-page.php'; ?>