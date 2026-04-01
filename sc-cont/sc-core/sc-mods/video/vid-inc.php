<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-inc";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Incluir novo vídeo";
	$page_info 	= "Inclusão de vídeo";
	$page_css  	= "<link rel=stylesheet href=../../sc-vendors/croppie/croppie.css>"; 
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
	$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";

	require_once '../header.php';
	require_once 'vid-class.php';

	$form_type = "inclusao";
	require_once 'vid-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once 'vid-modal.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/croppie/croppie.js"></script>
<script>
	loadCalendar('load-calendar');
	loadTags('load-tags');
	loadEditorEmbed('load-editor-embed', '<?php echo SITE_EDITOR_KEY; ?>');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	$(document).on('click', '.gallery-div > .item', function () {
	    $('.gallery-div > .item').removeClass('active');
	    $(this).addClass('active');
	    $('#image').val($(this).find('img').attr('src'));
	});
	
	loadMainImage('<?php echo SITE_MAIN_IMG_WIDTH; ?>', '<?php echo SITE_MAIN_IMG_HEIGHT; ?>', '<?php echo SITE_MAIN_IMG_QUALITY; ?>', 'cropImageModal' ,'cropImageDiv', '');
	var form_fields = ["link", "embed"];
	checkEmptyFields('vpost', form_fields, 'Você deve preencher um dos campos: Link ou Código de incorporação');
</script>	

<?php require_once '../end-page.php'; ?>