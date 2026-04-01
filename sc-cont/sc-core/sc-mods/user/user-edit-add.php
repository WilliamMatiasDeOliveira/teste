<?php 
	require_once '../authenticate.php';
	require_once 'user-class.php';
	$user = New User($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
		$usuario_id 	= $core->userId();
		$usuario_info 	= $core->userInfo();
		$usuario_mail	= $usuario_info["email"];

		// post_fields -> obrigatório = 1 / opcional = 0
		// variavel, nome, valor, tipo, tipo_desc
		$post_fields = array(
			array(
				'senha_atual', 'Senha Atual', $_POST['pwd_atual'], 1, 'string'
			), 
			array(
				'senha_nova', 'Senha Nova', $_POST['pwd_nova'], 1, 'string'
			), 
			array(
				'senha_nova_rep', 'Confirmação da Senha Nova', $_POST['pwd_nova_rep'], 1, 'string'
			),
			array(
				'usuario_id', 'Id do Usuário', $usuario_id, 1, 'string' 
			),
			array(
				'usuario_email', 'E-mail do Usuário', $usuario_mail, 1, 'string' 
			)
		);	

		$check_empty = $core->checkEmptyInput($post_fields);

		if ($check_empty === true) {
			$clean_input = $core->cleanInputUser($post_fields);

			if (is_array($clean_input)) {

				$edit = $user->editUser($clean_input);

				if ($edit === true) {
					$core->flashMessage('success', 'Senha alterada com sucesso', 'user-edit.php');		
				} else {
					if ($edit == "error") {
						$core->flashMessage('error', 'Erro ao editar informações', 'user-edit.php');		
					} elseif ($edit == "notfound") {
						$core->flashMessage('error', 'Usuário não encontrado', 'user-edit.php');		
					} else {
						$core->flashMessage('error', 'Ocorreu algum erro', 'user-edit.php');		
					}
				}

			} else {
				$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'user-edit.php');		
			}
		} else {
			$core->flashMessage('error', 'O campo ' . $check_empty . ' não foi preenchido', 'user-edit.php');		
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'user-edit.php');		
	}

?>