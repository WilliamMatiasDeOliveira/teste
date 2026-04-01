<?php 
	
	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 5;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Editar galeria";
	$page_info 	= "Alterar informações na galeria";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";	
    $page_css  .= "<link rel=stylesheet href=../../sc-vendors/dropzone/basic.min.css>";
    $page_css  .= "<link rel=stylesheet href=../../sc-vendors/dropzone/dropzone.min.css>";

	require_once '../header.php';
	require_once 'gal-class.php';

	$form_type = "alteracao";
	require_once 'gal-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'gal-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script src="../../sc-vendors/dropzone/dropzone.min.js"></script>
<script>
	listImageGallery('gal-img-list-reg.php', '<?php echo $get_id; ?>', 'fotos');
	loadCalendar('load-calendar');
	loadTags('load-tags');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	loadMainImage('620', '400', '0.9', 'cropImageModal' ,'cropImageDiv', '<?php echo $form_capa; ?>');
    dropImages('gal-img-add.php', '<?php echo $get_id; ?>', 800, 500, 'gal-img-list-reg.php', 'fotos');
</script>	

<?php require_once '../end-page.php'; ?>