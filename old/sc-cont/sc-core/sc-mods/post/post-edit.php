<?php 
	
	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-list";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Editar post";
	$page_info 	= "Alterar informações no post";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";	

	require_once '../header.php';
	require_once 'post-class.php';

	$form_type = "alteracao";
	require_once 'post-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'post-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script>
	loadCalendar('load-calendar');
	loadTags('load-tags');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	loadMainImage('<?php echo SITE_MAIN_IMG_WIDTH; ?>', '<?php echo SITE_MAIN_IMG_HEIGHT; ?>', '<?php echo SITE_MAIN_IMG_QUALITY; ?>', 'cropImageModal' ,'cropImageDiv', '<?php echo $form_capa; ?>');
	var form_fields = ["texto", "link"];
	checkEmptyFields('fpost', form_fields, 'Você deve preencher um dos campos: Texto ou Link');	
</script>	

<?php require_once '../end-page.php'; ?>