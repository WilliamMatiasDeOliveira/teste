<?php
	require_once '../classes.php';

	class User {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function editUser($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "nome") { 
					$nome = $value[1];
				}
				if ($value[0] == "senha_atual") { 
					$senha_atual = $value[1];
				}
				if ($value[0] == "senha_nova") { 
					$senha_nova = $value[1];
				}
				if ($value[0] == "senha_nova_rep") {
					$senha_nova_rep = $value[1];
				}
				if ($value[0] == "usuario_id") {
					$usuario_id = $value[1];
				}
				if ($value[0] == "usuario_email") {
					$usuario_email = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_auth_users 
				WHERE id = :usuario_id
				AND email = :usuario_email
			");
			$check->bindParam('usuario_id', $usuario_id, PDO::PARAM_INT);
			$check->bindParam('usuario_email', $usuario_email, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $usuario_id) {
				$core_class = New Core($this->conn);

				try {
					$change_info = $core_class->userEdit($usuario_id, $senha_atual, $senha_nova, $senha_nova_rep);
					if ($change_info["error"] == "") {
						return true;
					} else {
						$core_class->flashMessage('error', $change_info["message"], 'user-edit.php');
					}				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'notfound';
			}
		}	
	}

?>