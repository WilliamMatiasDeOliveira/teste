<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Nova convenção";
	$page_info 	= "Inclusão de convenção / acordo / termo aditivo";
	$page_css   = "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";
	// $page_load 	= " onload=\"resetForm('fconv');\"";

	require_once '../header.php';
	require_once 'conv-class.php';

	$form_type = "inclusao";
	require_once 'conv-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'conv-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script>
	loadCalendar('load-calendar');
	loadTags('load-tags');
</script>	

<?php require_once '../end-page.php'; ?>