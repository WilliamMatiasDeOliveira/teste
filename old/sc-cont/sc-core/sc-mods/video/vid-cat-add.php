<?php 
	require_once '../authenticate.php';
    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'vid-class.php';
	$conn = New Video($connection);	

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
				'nome', 'Nome', $_POST['nome'], 1, 'string'
			),  
			array(
				'status', 'Status', $_POST['status'], 1, 'int'
			)
		);	

		$check_empty = $core->checkEmptyInput($conn_fields);

		if ($check_empty === true) {
			$usuario = $nome = $status = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);

			if (is_array($clean_input)) {

				$insert = $conn->addVideoCat($clean_input);
				
				if ($insert === true) {
					$core->flashMessage('success', 'Categoria cadastrada com sucesso', 'vid-cat-list.php');		
				} else {
					if ($insert == "error") {
						$core->flashMessage('error', 'Erro ao cadastrar categoria', 'vid-cat-list.php');		
					} elseif ($insert == "exists") {
						$core->flashMessage('error', 'Essa categoria já foi cadastrada', 'vid-cat-list.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'vid-cat-list.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'O campo ' . $clean_input . ' não validado', 'vid-cat-list.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'vid-cat-list.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'vid-cat-list.php');		
	}

?>