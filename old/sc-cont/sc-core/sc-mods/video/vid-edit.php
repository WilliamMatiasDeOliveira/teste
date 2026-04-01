<?php 
	
	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-list";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Editar vídeo";
	$page_info 	= "Alterar informações na publicação com vídeo";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";	

	require_once '../header.php';
	require_once 'vid-class.php';

	$form_type = "alteracao";
	require_once 'vid-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'vid-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script>
	loadCalendar('load-calendar');
	loadEditorEmbed('load-editor-embed', '<?php echo SITE_EDITOR_KEY; ?>');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	var form_fields = ["embed", "link"];
	checkEmptyFields('vpost', form_fields, 'Você deve preencher um dos campos: Código de Incorporação ou Link');	
</script>	

<?php require_once '../end-page.php'; ?>
