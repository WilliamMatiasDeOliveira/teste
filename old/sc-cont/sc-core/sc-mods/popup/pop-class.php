<?php

	class Popup extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function addPopup($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "data_publicacao") { 
					$data_publicacao = $value[1];
				}
				if ($value[0] == "titulo") {
					$titulo = $value[1];
				}
				if ($value[0] == "data_inicio") {
					$data_inicio = $value[1];
				}
				if ($value[0] == "data_fim") {
					$data_fim = $value[1];
				}
				if ($value[0] == "texto") {
					$texto = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_popups 
				WHERE data_inicio = :data_inicio
				AND data_fim = :data_fim
				AND titulo = :titulo
				AND texto = :texto
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('data_inicio', $data_inicio, PDO::PARAM_STR);
			$check->bindParam('data_fim', $data_fim, PDO::PARAM_STR);
			$check->bindParam('titulo', $titulo, PDO::PARAM_STR);
			$check->bindParam('texto', $texto, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_popups SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						data_inicio = :data_inicio, 
						data_fim = :data_fim,
						titulo = :titulo,
						texto = :texto,
						status = :status
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$insert->bindParam('data_inicio', $data_inicio, PDO::PARAM_STR);
					$insert->bindParam('data_fim', $data_fim, PDO::PARAM_STR);
					$insert->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$insert->bindParam('texto', $texto, PDO::PARAM_STR);
					$insert->bindParam('status', $status, PDO::PARAM_INT);
					$insert->execute();
					
					return true;
				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'exists';
			}
		}		

		public function editPopup($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "codigo") { 
					$codigo = $value[1];
				}
				if ($value[0] == "data_publicacao") { 
					$data_publicacao = $value[1];
				}
				if ($value[0] == "data_inicio") {
					$data_inicio = $value[1];
				}
				if ($value[0] == "data_fim") {
					$data_fim = $value[1];
				}
				if ($value[0] == "titulo") {
					$titulo = $value[1];
				}
				if ($value[0] == "texto") {
					$texto = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_popups 
				WHERE id = :codigo
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				try {
					// echo "<script>console.log('Capa: ".$capa."');</script>";

					$update = $this->conn->prepare("
						UPDATE sc_popups SET 
						data_publicacao = :data_publicacao, 
						data_inicio = :data_inicio, 
						data_fim = :data_fim,
						titulo = :titulo,
						texto = :texto,
						status = :status
						WHERE id = :codigo
						AND usuario_exclusao IS NULL 
						AND data_exclusao IS NULL
					");
					$update->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$update->bindParam('data_inicio', $data_inicio, PDO::PARAM_STR);
					$update->bindParam('data_fim', $data_fim, PDO::PARAM_STR);
					$update->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$update->bindParam('texto', $texto, PDO::PARAM_STR);
					$update->bindParam('status', $status, PDO::PARAM_INT);
					$update->bindParam('codigo', $codigo, PDO::PARAM_INT);
					$update->execute();
					
					return true;
				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'notfound';
			}
		}	

		public function listPopupId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_popups 
				WHERE id = :id
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('id', $id, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 1) {
				try {
					$list = $this->conn->prepare("
						SELECT
						id AS codigo,
						DATE_FORMAT(CAST(data_inicio AS DATE), '%d/%m/%Y') AS data_inicio, 
						TIME_FORMAT(CAST(data_inicio AS TIME), '%H') AS hora_inicio, 
						TIME_FORMAT(CAST(data_inicio AS TIME), '%i') AS minuto_inicio, 
						DATE_FORMAT(CAST(data_fim AS DATE), '%d/%m/%Y') AS data_fim, 
						TIME_FORMAT(CAST(data_fim AS TIME), '%H') AS hora_fim, 
						TIME_FORMAT(CAST(data_fim AS TIME), '%i') AS minuto_fim,
						titulo, 
						texto, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						status
						FROM sc_popups 
						WHERE id = :id
						AND usuario_exclusao IS NULL
						AND data_exclusao IS NULL
					");
					$list->bindParam('id', $id, PDO::PARAM_INT);
					$list->execute();
					$list_result = $list->fetchAll();
					return $list_result;
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'error';
 			}
		}

		public function delPopup($id, $user) {
			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_popups 
				WHERE id = :id
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('id', $id, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result['id'] == $id) {
				$data_exclusao = date('Y-m-d H:i:s');
				$update = $this->conn->prepare("
					UPDATE sc_popups SET 
					usuario_exclusao = :user, 
					data_exclusao = :data_exclusao
					WHERE id = :id
					AND usuario_exclusao IS NULL 
					AND data_exclusao IS NULL
				");
				$update->bindParam('user', $user, PDO::PARAM_INT);
				$update->bindParam('data_exclusao', $data_exclusao, PDO::PARAM_STR);
				$update->bindParam('id', $id, PDO::PARAM_INT);
				$update->execute();
				
				return true;

			} else {
				return 'notfound';
			}			
		}

		public function listPopups() {
		    $columns = array( 
		        0  => 'titulo',
		        1  => 'user',
		        2  => 'data_inicio',
		        3  => 'data_fim',
		        4  => 'status', 
		        5  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_popups.id AS codigo,
				sc_auth_users.username AS user,
				sc_popups.titulo AS titulo,
				sc_popups.data_publicacao AS publicacao,
				sc_popups.data_inicio AS data_inicio,
				sc_popups.data_fim AS data_fim,
				sc_popups_status.nome AS status
				FROM sc_popups
				INNER JOIN sc_auth_users ON sc_popups.usuario = sc_auth_users.id
				INNER JOIN sc_popups_status ON sc_popups.status = sc_popups_status.id
				WHERE sc_popups.usuario_exclusao IS NULL 
				AND sc_popups.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_popups.titulo LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_popups.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(sc_popups.data_inicio, '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(sc_popups.data_fim, '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_popups_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_popups.data_publicacao DESC ';
		    }

		    $query_limit = '';
		    if (isset($_POST["length"]) && $_POST["length"] != -1) {
		        $query_limit = ' LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		    }

			$list = $this->conn->prepare($query);
			$list->execute();
			$number_filter_row = $list->rowCount();
		    
		    $list_limit = $this->conn->prepare($query . $query_limit);
		    $list_limit->execute();
		    $result = $list_limit->fetchAll();

		    $data = array();

		    foreach ($result as $row) {
		        $sub_array = array();
		        $sub_array[] = "<a href=pop-edit.php?id=".$row["codigo"].">".$row["titulo"]."</a>";
		        $sub_array[] = $row["user"];
		        $sub_array[] = Core::convertFullDate($row["data_inicio"]);
		        $sub_array[] = Core::convertFullDate($row["data_fim"]);
		        $sub_array[] = $row["status"];
		        $sub_array[] = Core::convertFullDate($row["publicacao"]);
		        $data[] = $sub_array;
		    }

		    $output = array(
		        "draw"              => intval($_REQUEST["draw"]),
		        "recordsTotal"      => $number_filter_row,
		        "recordsFiltered"   => $number_filter_row,
		        "data"              => $data
		    );

		    return $output;
		}

		public function listPopupStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_popups_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}
	}

?>