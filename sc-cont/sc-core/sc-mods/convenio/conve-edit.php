<?php 
	
	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 6;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Editar convênio";
	$page_info 	= "Alterar informações no convênio";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";	

	require_once '../header.php';
	require_once 'conve-class.php';

	$modulo_info = $core->getModuleInfo(6); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-list";
	}

	$form_type = "alteracao";
	require_once 'conve-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'conve-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script>
	loadCalendar('load-calendar');
	loadTags('load-tags');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	loadMainImage('620', '400', '0.9', 'cropImageModal' ,'cropImageDiv', '<?php echo $form_capa; ?>');
	var form_fields = ["texto"];
	checkEmptyFields('fconve', form_fields, 'Você deve preencher o Texto');		
</script>	

<?php require_once '../end-page.php'; ?>
