<?php 
	require_once '../authenticate.php';
    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'vid-class.php';
	$conn = New Video($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
		require_once '../../sc-vendors/htmlpurifier/library/HTMLPurifier.auto.php';
		$html_config = HTMLPurifier_Config::createDefault();
		$html_config->set('HTML.SafeIframe', true);
		$html_config->set('URI.SafeIframeRegexp', '%^https://(www.youtube.com/embed/|player.vimeo.com/video/)%');		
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
				'titulo', 'Título', $_POST['titulo'], 1, 'string'
			), 
			array(
				'embed', 'Código de Incorporação', $_POST['embed'], 1, 'string'
			),
			array(
				'data_publicacao', 'Data de publicação', $core->convertDate($_POST['data_publicacao']) . " " . $_POST['hora_publicacao'] . ":" . $_POST['minuto_publicacao'], 1, 'string'
			),  
			array(
				'status', 'Status', $_POST['status'], 1, 'int'
			)
		);	

		$check_empty = $core->checkEmptyInput($conn_fields);

		if ($check_empty === true) {
			$codigo = $usuario = $categoria = $titulo = $embed = $data_publicacao = $status = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editVideo($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'vid-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'vid-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Esse vídeo não foi encontrado', 'vid-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'vid-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'vid-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'vid-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'vid-list.php');		
	}

?>