<?php
require_once '../authenticate.php';
$active_module = 7;
$core->checkModulePermission($active_module, $user_id);

require_once 'pag-class.php';
$conn = new Pagina($connection);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
	require_once '../../sc-vendors/htmlpurifier/library/HTMLPurifier.auto.php';
	$html_config = HTMLPurifier_Config::createDefault();
	$purifier 	 = new HTMLPurifier($html_config);

	$usuario = $core->userId();

	// post_fields -> obrigatório = 1 / opcional = 0
	// variavel, nome, valor, tipo, tipo_desc
	$conn_fields = array(
		array(
			'usuario',
			'Usuário',
			$usuario,
			1,
			'int'
		),
		array(
			'codigo',
			'Código',
			$_POST['codigo'],
			1,
			'int'
		),
		array(
			'galeria',
			'Galeria',
			$_POST['galeria'],
			0,
			'int'
		),
		array(
			'link',
			'Link',
			$_POST['link'],
			0,
			'string'
		),
		array(
			'texto',
			'Texto',
			$_POST['texto'],
			0,
			'string'
		),
		array(
			'status',
			'Status',
			$_POST['status'],
			1,
			'int'
		),
		array(
			'capa',
			'Capa',
			$_POST['imagebase64'],
			0,
			'string'
		),
		array(
			'sem_capa',
			'Capa',
			$_POST['sem_capa'],
			0,
			'string'
		)
	);

	$check_empty = $core->checkEmptyInput($conn_fields);

	if ($check_empty === true) {
		$codigo = $galeria = $usuario = $link = $texto = $status = $capa = $sem_capa = "";

		$clean_input = $core->cleanInput($conn_fields, $purifier);

		if (is_array($clean_input)) {
			$edit = $conn->editPagina($clean_input);
			if ($edit === true) {
				$core->flashMessage('success', 'Informações editadas com sucesso', 'pag-list.php');
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao editar informações', 'pag-list.php');
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Essa página não foi encontrada', 'pag-list.php');
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'pag-list.php');
				}
			}
		} else {
			$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'pag-list.php');
		}
	} else {
		$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'pag-list.php');
	}
} else {
	$core->flashMessage('error', 'Acesso inválido', 'pag-list.php');
}
