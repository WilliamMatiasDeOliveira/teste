<?php

require_once '../authenticate.php';
include_once '../no-cache.php';

$active_module = 15;
$core->checkModulePermission($active_module, $user_id);

$modulo_info = $core->getModuleInfo($active_module);
foreach ($modulo_info as $row) {
	$page_group = $row["base_nome"];
	$page_menu  = $row["base_nome"] . "-inc";
	$page_icon  = $row["icone"];
}

$page_name 	= "Visualizar Denúncia";

$page_css  .= "<link rel=stylesheet href=../../sc-vendors/tags/jquery.tagsinput.min.css>";
$page_css  .= "<link rel=stylesheet href=../../sc-vendors/calendar/css/pignose.calendar.min.css>";
$page_css  .= "<link rel=stylesheet href=../../sc-vendors/dropzone/basic.min.css>";
$page_css  .= "<link rel=stylesheet href=../../sc-vendors/dropzone/dropzone.min.css>";

require_once '../header.php';
require_once 'denu-class.php';

$modulo_info = $core->getModuleInfo(15);
foreach ($modulo_info as $row) {
	$page_group = $row["base_nome"];
	$page_menu  = $row["base_nome"] . "-list";
}

$form_type = "Visualização de Denúncia";
require_once 'denu-form.php';

?>

<?php require_once '../footer.php'; ?>
<?php require_once '../scripts.php'; ?>

<script src="../../sc-vendors/tinymce/tinymce.min.js"></script>
<script src="../../sc-vendors/dropzone/dropzone.min.js"></script>

<?php require_once '../end-page.php'; ?>