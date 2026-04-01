<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

    $active_module = 2;
	$core->checkModulePermission($active_module, $user_id);

	$modulo_info = $core->getModuleInfo($active_module); 
	foreach ($modulo_info as $row) {
		$page_group = $row["base_nome"];
		$page_menu  = $row["base_nome"] . "-list";
		$page_icon  = $row["icone"];
	}

	$page_name 	= "Editar popup";
	$page_info 	= "Alterar informações no popup";
	$page_icon  = "pe-7s-browser";
	$page_css   = "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";	

	require_once '../header.php';
	require_once 'pop-class.php';

	$form_type = "alteracao";
	require_once 'pop-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script>
	loadCalendar('load-calendar');
	loadEditor('load-editor', '<?php echo ABSPATH_VENDORS; ?>', '<?php echo SITE_EDITOR_KEY; ?>');
	var form_fields = ["texto"];
	checkEmptyFields('fpop', form_fields, 'Você deve preencher o Texto');
</script>	

<?php require_once '../end-page.php'; ?>
