<?php

	class Video extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function addVideo($fields) {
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
				if ($value[0] == "embed") {
					$embed = $value[1];
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}					
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_videos 
				WHERE categoria = :categoria
				AND titulo = :titulo
				AND embed = :embed
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
			$check->bindParam('titulo', $titulo, PDO::PARAM_STR);
			$check->bindParam('embed', $embed, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_videos SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						embed = :embed,
						status = :status
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
					$insert->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$insert->bindParam('embed', $embed, PDO::PARAM_STR);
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

		public function editVideo($fields) {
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
				if ($value[0] == "embed") {
					$embed = $value[1];
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}				
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_videos 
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
						UPDATE sc_videos SET 
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						embed = :embed,
						status = :status
						WHERE id = :codigo
						AND usuario_exclusao IS NULL 
						AND data_exclusao IS NULL
					");
					$update->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$update->bindParam('categoria', $categoria, PDO::PARAM_INT);
					$update->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$update->bindParam('embed', $embed, PDO::PARAM_STR);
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

		public function listVideoId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_videos 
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
						embed, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						status
						FROM sc_videos 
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

		public function delVideo($id, $user) {
			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_videos 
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
					UPDATE sc_videos SET 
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

		public function listVideos($user) {
		    $columns = array( 
		        0  => 'titulo',
		        1  => 'user',
		        2  => 'categoria',
		        3  => 'status', 
		        4  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_videos.id AS codigo,
				sc_auth_users.username AS user,
				sc_videos.titulo AS titulo,
				sc_videos.data_publicacao AS publicacao,
				sc_videos_categorias.nome AS categoria,
				sc_videos_status.nome AS status
				FROM sc_videos
				INNER JOIN sc_auth_users ON sc_videos.usuario = sc_auth_users.id
				INNER JOIN sc_videos_categorias ON sc_videos.categoria = sc_videos_categorias.id
				INNER JOIN sc_videos_status ON sc_videos.status = sc_videos_status.id 
				WHERE sc_videos.usuario_exclusao IS NULL 
				AND sc_videos.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_videos.titulo LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_videos.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_videos_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_videos_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_videos.data_publicacao DESC ';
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
		        $sub_array[] = "<a href=vid-edit.php?id=".$row["codigo"].">".$row["titulo"]."</a>";
		        $sub_array[] = $row["user"];
		        $sub_array[] = $row["categoria"];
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

		public function listVideoStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_videos_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function listVideoCategory() {
			$categorias = "";
			$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_videos_categorias
				ORDER BY nome ASC
			")->fetchAll();
			return $categorias;	
		}

		public function listVideoCat() {
		    $columns = array( 
		        0  => 'nome',
		        1  => 'user',
		        2  => 'status', 
		        3  => 'cadastro'
		    );			

			$query = "
				SELECT
				sc_videos_categorias.id AS codigo,
				sc_auth_users.username AS user,
				sc_videos_categorias.nome AS nome,
				sc_videos_categorias.data_cadastro AS cadastro,
				sc_videos_categorias_status.nome AS status
				FROM sc_videos_categorias
				INNER JOIN sc_auth_users ON sc_videos_categorias.usuario = sc_auth_users.id
				INNER JOIN sc_videos_categorias_status ON sc_videos_categorias.status = sc_videos_categorias_status.id
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_videos_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_videos_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_videos_categorias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_videos_categorias.data_cadastro DESC ';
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
		        $sub_array[] = "<a href=vid-cat-edit.php?id=".$row["codigo"].">".$row["nome"]."</a>";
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

		public function listVideoCatId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_videos_categorias 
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
						FROM sc_videos_categorias 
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

		public function listVideoCatStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_videos_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function addVideoCat($fields) {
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
				FROM sc_videos_categorias 
				WHERE UPPER(nome) = :nome_check
			");
			$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_videos_categorias SET 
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

		public function editVideoCat($fields) {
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
				FROM sc_videos_categorias 
				WHERE id = :codigo
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				
				$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_videos_categorias 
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
							UPDATE sc_videos_categorias SET 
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

	}

?>