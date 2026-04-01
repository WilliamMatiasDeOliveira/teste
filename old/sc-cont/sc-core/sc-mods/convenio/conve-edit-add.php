<?php 
	require_once '../authenticate.php';
    $active_module = 6;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'conve-class.php';
	$conn = New Convenio($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
		require_once '../../sc-vendors/htmlpurifier/library/HTMLPurifier.auto.php';
		$html_config = HTMLPurifier_Config::createDefault();
		$purifier 	 = new HTMLPurifier($html_config);

		$usuario = $core->userId();

		// post_fields -> obrigatório = 1 / opcional = 0
		// variavel, nome, valor, tipo, tipo_desc
		$conn_fields = array(
			array(
				'usuario', 'Usuário', $usuario, 1, 'int' 
			),
			array(
				'codigo', 'Código', $_POST['codigo'], 1, 'int'
			), 
			array(
				'categoria', 'Categoria', $_POST['categoria'], 1, 'int'
			), 
			array(
				'url', 'Url', $core->slugfyString($_POST['titulo']), 1, 'string'
			),  
			array(
				'titulo', 'Título', $_POST['titulo'], 1, 'string'
			),  
			array(
				'texto', 'Texto', $_POST['texto'], 1, 'string'
			), 
			array(
				'data_publicacao', 'Data de publicação', $core->convertDate($_POST['data_publicacao']) . " " . $_POST['hora_publicacao'] . ":" . $_POST['minuto_publicacao'], 1, 'string'
			),  
			array(
				'status', 'Status', $_POST['status'], 1, 'int'
			), 
			array(
				'capa', 'Capa', $_POST['imagebase64'], 0, 'string'
			), 
			array(
				'sem_capa', 'Capa', $_POST['sem_capa'], 0, 'string'
			), 
			array(
				'tags', 'Tags', $_POST['tags'], 0, 'string'
			) 
		);	

		$check_empty = $core->checkEmptyInput($conn_fields);

		if ($check_empty === true) {
			$codigo = $usuario = $categoria = $titulo = $chamada = $link = $texto = $data_publicacao = $status = $capa = $sem_capa = $tags = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editConvenio($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'conve-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'conve-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Esse convênio não foi encontrado', 'conve-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'conve-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'conve-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'conve-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'conve-list.php');		
	}

?>