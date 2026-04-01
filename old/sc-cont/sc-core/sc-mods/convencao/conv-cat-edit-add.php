<?php 
	require_once '../authenticate.php';
    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'conv-class.php';
	$conn = New Convencao($connection);	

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
				'nome', 'Título', $_POST['nome'], 1, 'string'
			),  
			array(
				'status', 'Status', $_POST['status'], 1, 'int'
			) 
		);	

		$check_empty = $core->checkEmptyInput($conn_fields);

		if ($check_empty === true) {
			$codigo = $usuario = $nome = $status = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$edit = $conn->editConvencaoCat($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Informações editadas com sucesso', 'conv-cat-list.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'conv-cat-list.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Essa categoria não foi encontrada', 'conv-cat-list.php');		
					} elseif ($edit == "exists") {
						$core->flashMessage('error', 'Já existe uma categoria com esse nome', 'conv-cat-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'conv-cat-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'conv-cat-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'conv-cat-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'conv-cat-list.php');		
	}

?>