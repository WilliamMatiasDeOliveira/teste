<?php

	class Convencao extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function addConvencao($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "data_publicacao") { 
					$data_publicacao = $value[1];
				}
				if ($value[0] == "categoria") {
					$categoria = $value[1];
				}
				if ($value[0] == "titulo") {
					$titulo = $value[1];
				}
				if ($value[0] == "url") {
					$url = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "link") {
					$link = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}
				if ($value[0] == "tags") {
					$tags = ($value[1] == '' ? NULL : $value[1]);
				}							
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_convencoes 
				WHERE categoria = :categoria
				AND titulo = :titulo
				AND link = :link
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
			$check->bindParam('titulo', $titulo, PDO::PARAM_STR);
			$check->bindParam('link', $link, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_convencoes SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						url = :url,
						link = :link, 
						status = :status,
						tags = :tags 
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
					$insert->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$insert->bindParam('url', $url, PDO::PARAM_STR);
					$insert->bindParam('link', $link, PDO::PARAM_STR);
					$insert->bindParam('status', $status, PDO::PARAM_INT);
					$insert->bindParam('tags', $tags, PDO::PARAM_STR);
					$insert->execute();
					
					return true;
				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'exists';
			}
		}		

		public function editConvencao($fields) {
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
				if ($value[0] == "categoria") {
					$categoria = $value[1];
				}
				if ($value[0] == "titulo") {
					$titulo = $value[1];
				}
				if ($value[0] == "url") {
					$url = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "link") {
					$link = ($value[1] == '' ? NULL : $value[1]);
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}
				if ($value[0] == "tags") {
					$tags = ($value[1] == '' ? NULL : $value[1]);
				}							
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_convencoes 
				WHERE id = :codigo
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				try {
					$update = $this->conn->prepare("
						UPDATE sc_convencoes SET 
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						url = :url,
						link = :link, 
						status = :status,
						tags = :tags
						WHERE id = :codigo
						AND usuario_exclusao IS NULL 
						AND data_exclusao IS NULL
					");
					$update->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$update->bindParam('categoria', $categoria, PDO::PARAM_INT);
					$update->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$update->bindParam('url', $url, PDO::PARAM_STR);
					$update->bindParam('link', $link, PDO::PARAM_STR);
					$update->bindParam('status', $status, PDO::PARAM_INT);
					$update->bindParam('tags', $tags, PDO::PARAM_STR);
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

		public function listConvencaoId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_convencoes 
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
						categoria, 
						titulo, 
						url, 
						link, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						status,
						tags
						FROM sc_convencoes 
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

		public function delConvencao($id, $user) {
			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_convencoes 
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
					UPDATE sc_convencoes SET 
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

		public function listConvencao() {
		    $columns = array( 
		        0  => 'titulo',
		        1  => 'user',
		        2  => 'categoria',
		        3  => 'link', 
		        4  => 'status', 
		        5  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_convencoes.id AS codigo,
				sc_auth_users.username AS user,
				sc_convencoes.titulo AS titulo,
				sc_convencoes.data_publicacao AS publicacao,
				sc_convencoes_categorias.nome AS categoria,
				sc_convencoes.link AS link,
				sc_convencoes_status.nome AS status
				FROM sc_convencoes
				INNER JOIN sc_auth_users ON sc_convencoes.usuario = sc_auth_users.id
				INNER JOIN sc_convencoes_categorias ON sc_convencoes.categoria = sc_convencoes_categorias.id
				INNER JOIN sc_convencoes_status ON sc_convencoes.status = sc_convencoes_status.id
				WHERE sc_convencoes.usuario_exclusao IS NULL 
				AND sc_convencoes.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_convencoes.titulo LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_convencoes.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_convencoes_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_convencoes_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_convencoes.data_publicacao DESC ';
		    }

		    $query_limit = '';
		    if (isset($_POST["length"]) && $_POST["length"] != -1) {
		        $query_limit = ' LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		    }

			// echo $query;
			// echo $_POST["search"]['value'];

			$list = $this->conn->prepare($query);
			$list->execute();
			$number_filter_row = $list->rowCount();
		    
		    $list_limit = $this->conn->prepare($query . $query_limit);
		    $list_limit->execute();
		    $result = $list_limit->fetchAll();

		    $data = array();

		    foreach ($result as $row) {
		        $sub_array = array();
		        $sub_array[] = "<a href=conv-edit.php?id=".$row["codigo"].">".$row["titulo"]."</a>";
		        $sub_array[] = $row["user"];
		        $sub_array[] = $row["categoria"];
		        $sub_array[] = "<a href='".$row["link"]."' target=_blank><i class='fas fa-share-square mr-1'></i> Abrir</a>";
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

		public function listConvencaoStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_convencoes_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function listConvencaoCategory() {
			$categorias = "";
			$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_convencoes_categorias
				ORDER BY nome ASC
			")->fetchAll();
			return $categorias;	
		}

		/* -------------------------------------- */

		public function addConvencaoCat($fields) {
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "nome") { 
					$nome = $value[1];
					$nome_check = strtoupper($nome);
				}
				if ($value[0] == "status") {
					$status = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_convencoes_categorias 
				WHERE UPPER(nome) = :nome_check
			");
			$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_convencoes_categorias SET 
						usuario = :usuario,
						nome = :nome, 
						status = :status
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('nome', $nome, PDO::PARAM_STR);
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

		public function listConvencaoCat() {
		    $columns = array( 
		        0  => 'nome',
		        1  => 'user',
		        2  => 'status', 
		        3  => 'cadastro'
		    );			

			$query = "
				SELECT
				sc_convencoes_categorias.id AS codigo,
				sc_auth_users.username AS user,
				sc_convencoes_categorias.nome AS nome,
				sc_convencoes_categorias.data_cadastro AS cadastro,
				sc_convencoes_categorias_status.nome AS status
				FROM sc_convencoes_categorias
				INNER JOIN sc_auth_users ON sc_convencoes_categorias.usuario = sc_auth_users.id
				INNER JOIN sc_convencoes_categorias_status ON sc_convencoes_categorias.status = sc_convencoes_categorias_status.id
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_convencoes_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_convencoes_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_convencoes_categorias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_convencoes_categorias.data_cadastro DESC ';
		    }

		    $query_limit = '';
		    if (isset($_POST["length"]) && $_POST["length"] != -1) {
		        $query_limit = ' LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		    }

			// echo $query;
			// echo $_POST["search"]['value'];

			$list = $this->conn->prepare($query);
			$list->execute();
			$number_filter_row = $list->rowCount();
		    
		    $list_limit = $this->conn->prepare($query . $query_limit);
		    $list_limit->execute();
		    $result = $list_limit->fetchAll();

		    $data = array();

		    foreach ($result as $row) {
		        $sub_array = array();
		        $sub_array[] = "<a href=conv-cat-edit.php?id=".$row["codigo"].">".$row["nome"]."</a>";
		        $sub_array[] = $row["user"];
		        $sub_array[] = $row["status"];
		        $sub_array[] = Core::convertFullDate($row["cadastro"]);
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

		public function editConvencaoCat($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "codigo") { 
					$codigo = $value[1];
				}
				if ($value[0] == "nome") {
					$nome = $value[1];
					$nome_check = strtoupper($nome);
				}
				if ($value[0] == "status") {
					$status = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_convencoes_categorias 
				WHERE id = :codigo
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				
				$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_convencoes_categorias 
					WHERE UPPER(nome) = :nome_check 
					AND id != :codigo
				");
				$check_same->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
				$check_same->bindParam('codigo', $codigo, PDO::PARAM_INT);
				$check_same->execute();
				$check_same_result = $check_same->fetch();

				if ($check_same_result['total'] == 0) {
					try {
						$update = $this->conn->prepare("
							UPDATE sc_convencoes_categorias SET 
							usuario_alteracao = :usuario,
							nome = :nome, 
							status = :status
							WHERE id = :codigo
						");
						$update->bindParam('usuario', $usuario, PDO::PARAM_INT);
						$update->bindParam('nome', $nome, PDO::PARAM_STR);
						$update->bindParam('status', $status, PDO::PARAM_INT);
						$update->bindParam('codigo', $codigo, PDO::PARAM_INT);
						$update->execute();
						
						return true;
					
					} catch (\PDOException $e) {
						return 'error';
					}
				} else {
					return 'exists';
				}
			} else {
				return 'notfound';
			}
		}	

		public function listConvencaoCatId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_convencoes_categorias 
				WHERE id = :id
			");
			$check->bindParam('id', $id, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 1) {
				try {
					$list = $this->conn->prepare("
						SELECT
						id AS codigo, 
						nome, 
						status
						FROM sc_convencoes_categorias 
						WHERE id = :id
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

		public function listConvencaoCatStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_convencoes_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}				

	}

?>