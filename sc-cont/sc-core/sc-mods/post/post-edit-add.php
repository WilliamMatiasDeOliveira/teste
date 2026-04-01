<?php 
	require_once '../authenticate.php';
    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'post-class.php';
	$conn = New Post($connection);	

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
				'galeria', 'Galeria', $_POST['galeria'], 0, 'int'
			),    
			array(
				'url', 'Url', $core->slugfyString($_POST['titulo']), 1, 'string'
			),  
			array(
				'titulo', 'Título', $_POST['titulo'], 1, 'string'
			),  
			array(
				'chamada', 'Chamada', $_POST['chamada'], 0, 'string'
			), 
			array(
				'link', 'Link', $_POST['link'], 0, 'string'
			), 
			array(
				'texto', 'Texto', $_POST['texto'], 0, 'string'
			), 
			array(
				'data_publicacao', 'Data de publicação', $core->convertDate($_POST['data_publicacao']) . " " . $_POST['hora_publicacao'] . ":" . $_POST['minuto_publicacao'], 1, 'string'
			),  
			array(
				'tipo', 'Tipo', $_POST['tipo'], 1, 'int'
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
			$codigo = $usuario = $categoria = $galeria = $titulo = $chamada = $link = $texto  = $data_publicacao = $tipo = $status = $capa = $sem_capa = $tags = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editPost($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'post-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'post-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Esse post não foi encontrado', 'post-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'post-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'post-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'post-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'post-list.php');		
	}

?>