<?php
require_once(__DIR__ . '/../../../assets/properties/text_properties.php');
require_once(__DIR__ . '/../../../assets/properties/buttons_properties.php');
require_once(__DIR__ . '/../../../configs.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo SYS_NAME . " | " . $page_name; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="../../sc-assets/css/main.css?v=1.2">
	<link rel="stylesheet" href="../../sc-vendors/metismenu/metisMenu.min.css">
	<link rel="stylesheet" href="../../sc-vendors/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="../../sc-assets/css/estilo.css?v=1.5">
	<link rel="stylesheet" href="../../sc-assets/css/tags.css">
	<?php
	if (isset($page_css)) {
		echo $page_css;
	}
	?>

	<link rel="shortcut icon" href="<?= $base_assets_url ?>img/icons/favicon.ico" />
</head>

<?php
$load = (isset($page_load) ? $page_load : "");
echo "<body" . $load . ">";
?>

<div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">

	<?php require_once("user-menu.php"); ?>

	<div class="app-main">

		<?php require_once("navigation.php"); ?>

		<div class="app-main__outer">
			<div class="app-main__inner">

				<div class="app-page-title">
					<div class="page-title-wrapper">
						<div class="page-title-heading">
							<div class="page-title-icon">
								<i class="<?php echo $page_icon; ?> icon-gradient bg-happy-itmeo">
								</i>
							</div>
							<div><?php echo $page_name; ?>
								<div class="page-title-subheading"><?php echo $page_info; ?></div>
							</div>
						</div>
						<div class="page-title-actions">
							<div class="d-inline-block dropdown">
								<?php
								if (isset($page_btn) && $page_btn != "") {
								?>
									<a href="<?php echo $page_btn_link; ?>" class="btn-shadow btn btn-info">
										<span class="btn-icon-wrapper pr-2 opacity-7">
											<i class="fa fa-plus fa-w-20"></i>
										</span>
										<?php echo $page_btn; ?>
									</a>
									<?php
								} else {
									if (isset($page_btn_help) && $page_btn_help != "") {
									?>

										<button type="button" class="btn mr-2 mb-2 btn-primary" data-toggle="modal" data-target="<?php echo $page_btn_modal; ?>">
											<i class="fa fa-question-circle fa-w-20 mr-1"></i> <?php echo $page_btn_help; ?>
										</button>
								<?php
									}
								}
								?>
							</div>
						</div>
					</div>
				</div>