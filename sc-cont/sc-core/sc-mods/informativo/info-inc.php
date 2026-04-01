<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 3;
	$core->checkModulePermission($active_module, $user_id);

    $modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Novo informativo";
	$page_info 	= "Inclusão de informativo / jornal / publicação";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>"; 
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";
	// $page_load 	= " onload=\"resetForm('finfo');\"";

	require_once '../header.php';
	require_once 'info-class.php';

	$form_type = "inclusao";
	require_once 'info-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'info-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script>
	loadCalendar('load-calendar');
	loadTags('load-tags');
	loadMainImage('294', '416', '0.9', 'cropImageModal' ,'cropImageDiv', '');
</script>	

<?php require_once '../end-page.php'; ?>