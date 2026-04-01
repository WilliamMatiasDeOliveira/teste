<?php 
	require_once '../authenticate.php';
    $active_module = 2;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'pop-class.php';
	$conn = New Popup($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
		require_once '../../sc-vendors/htmlpurifier/library/HTMLPurifier.auto.php';
		$html_config = HTMLPurifier_Config::createDefault();
		$purifier 	 = new HTMLPurifier($html_config);

		$usuario = $core->userId();

		// post_fields -> obrigatório = 1 / opcional = 0
		// variavel, nome, valor, tipo, tipo_desc
		$post_fields = array(
			array(
				'usuario', 'Usuário', $usuario, 1, 'int' 
			),
			array(
				'codigo', 'Código', $_POST['codigo'], 1, 'int'
			), 
			array(
				'data_inicio', 'Data inicial', $core->convertDate($_POST['data_inicio']) . " " . $_POST['hora_inicio'] . ":" . $_POST['minuto_inicio'], 1, 'string'
			), 
			array(
				'data_fim', 'Data final', $core->convertDate($_POST['data_fim']) . " " . $_POST['hora_fim'] . ":" . $_POST['minuto_fim'], 1, 'string'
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
			)
		);	

		$check_empty = $core->checkEmptyInput($post_fields);

		if ($check_empty === true) {
			$codigo = $usuario = $data_inicio = $data_fim = $titulo = $texto = $data_publicacao = $status = "";

			$clean_input = $core->cleanInput($post_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editPopup($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'pop-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'pop-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Esse popup não foi encontrado', 'pop-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'pop-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'pop-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'pop-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'pop-list.php');		
	}

?>