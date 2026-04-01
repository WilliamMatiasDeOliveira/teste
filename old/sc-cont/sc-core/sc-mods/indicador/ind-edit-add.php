<?php 
	require_once '../authenticate.php';
    $active_module = 11;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'ind-class.php';
	$conn = New Indicador($connection);	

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
				'indicador', 'Indicador', $_POST['indicador'], 1, 'int'
			),
			array(
				'legenda_grafico', 'Legenda do Gráfico', $_POST['legenda_grafico'], 1, 'string'
			),
			array(
				'legenda_valor', 'Legenda do Valor', $_POST['legenda_valor'], 1, 'string'
			),
			array(
				'valor', 'Valor', $_POST['valor'], 1, 'string'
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
			$codigo = $usuario = $indicador = $legenda_grafico = $legenda_valor = $valor = $data_publicacao = $status = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editIndice($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'ind-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'ind-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Esse índice não foi encontrado', 'ind-list.php');		
					} elseif ($edit == "exists") {
						$core->flashMessage('error', 'Já existe um índice com essas informações', 'ind-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'ind-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'ind-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'ind-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'ind-list.php');	
	}

?>