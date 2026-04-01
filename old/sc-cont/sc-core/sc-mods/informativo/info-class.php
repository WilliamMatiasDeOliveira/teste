<?php

	class Informativo extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function addInformativo($fields) {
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
				if ($value[0] == "capa") {
					$capa = ($value[1] == '' ? NULL : $value[1]);
				}
				if ($value[0] == "tags") {
					$tags = ($value[1] == '' ? NULL : $value[1]);
				}							
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_informativos 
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
					if ($capa !== NULL) {
						list($type, $capa) = explode(';', $capa);
						list(, $capa)      = explode(',', $capa);
						$capa_64 = base64_decode($capa);
						$capa = time().".jpg";
						file_put_contents(SITE_MAIN_IMG . $capa, $capa_64);							
					}

					$insert = $this->conn->prepare("
						INSERT INTO sc_informativos SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						url = :url,
						link = :link, 
						status = :status,
						capa = :capa,
						tags = :tags 
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
					$insert->bindParam('titulo', $titulo, PDO::PARAM_STR);
					$insert->bindParam('url', $url, PDO::PARAM_STR);
					$insert->bindParam('link', $link, PDO::PARAM_STR);
					$insert->bindParam('status', $status, PDO::PARAM_INT);
					$insert->bindParam('capa', $capa, PDO::PARAM_STR);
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

		public function editInformativo($fields) {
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
				if ($value[0] == "capa") {
					$capa = ($value[1] == '' ? NULL : $value[1]);
				}
				if ($value[0] == "sem_capa") {
					$sem_capa = ($value[1] == '' ? "" : $value[1]);
				}				
				if ($value[0] == "tags") {
					$tags = ($value[1] == '' ? NULL : $value[1]);
				}							
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_informativos 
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

					if ($capa !== NULL) {
						list($type, $capa) = explode(';', $capa);
						list(, $capa)      = explode(',', $capa);
						$capa_64 = base64_decode($capa);
						$capa = time().".jpg";
						file_put_contents(SITE_MAIN_IMG . $capa, $capa_64);							
						$sql_capa = "capa = :capa, ";
					} else {
						if ($sem_capa == "S") {
							$sql_capa = "capa = :capa, ";	
						} else {
							$sql_capa = "";
						}
					}

					$update = $this->conn->prepare("
						UPDATE sc_informativos SET 
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						url = :url,
						link = :link, 
						status = :status,
						" . $sql_capa . "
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
					if ($sql_capa) {
						$update->bindParam('capa', $capa, PDO::PARAM_STR);
					}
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

		public function listInformativoId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_informativos 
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
						capa,
						tags
						FROM sc_informativos 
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

		public function delInformativo($id, $user) {
			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_informativos 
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
					UPDATE sc_informativos SET 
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

		public function listInformativos() {
		    $columns = array( 
		        0  => 'capa',
		        1  => 'titulo',
		        2  => 'user',
		        3  => 'categoria',
		        4  => 'link', 
		        5  => 'status', 
		        6  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_informativos.id AS codigo,
				sc_auth_users.username AS user,
				sc_informativos.capa AS capa,  
				sc_informativos.titulo AS titulo,
				sc_informativos.data_publicacao AS publicacao,
				sc_informativos_categorias.nome AS categoria,
				sc_informativos.link AS link,
				sc_informativos_status.nome AS status
				FROM sc_informativos
				INNER JOIN sc_auth_users ON sc_informativos.usuario = sc_auth_users.id
				INNER JOIN sc_informativos_categorias ON sc_informativos.categoria = sc_informativos_categorias.id
				INNER JOIN sc_informativos_status ON sc_informativos.status = sc_informativos_status.id
				WHERE sc_informativos.usuario_exclusao IS NULL 
				AND sc_informativos.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_informativos.titulo LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_informativos.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_informativos_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_informativos_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_informativos.data_publicacao DESC ';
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
		        if ($row["capa"] != "") {
		        	$sub_array[] = "<i class='fas fa-images' title='Informativo com capa'></i>";
		        } else {
		        	$sub_array[] = "";
		        }
		        $sub_array[] = "<a href=info-edit.php?id=".$row["codigo"].">".$row["titulo"]."</a>";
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

		public function listInformativoStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_informativos_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function listInformativoCategory() {
			$categorias = "";
			$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_informativos_categorias
				where status = 1
				ORDER BY data_cadastro DESC
			")->fetchAll();
			return $categorias;	
		}

		/* -------------------------------------- */

		public function addInformativoCat($fields) {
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
				FROM sc_informativos_categorias 
				WHERE UPPER(nome) = :nome_check
			");
			$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_informativos_categorias SET 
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

		public function listInformativosCat() {
		    $columns = array( 
		        0  => 'nome',
		        1  => 'user',
		        2  => 'status', 
		        3  => 'cadastro'
		    );			

			$query = "
				SELECT
				sc_informativos_categorias.id AS codigo,
				sc_auth_users.username AS user,
				sc_informativos_categorias.nome AS nome,
				sc_informativos_categorias.data_cadastro AS cadastro,
				sc_informativos_categorias_status.nome AS status
				FROM sc_informativos_categorias
				INNER JOIN sc_auth_users ON sc_informativos_categorias.usuario = sc_auth_users.id
				INNER JOIN sc_informativos_categorias_status ON sc_informativos_categorias.status = sc_informativos_categorias_status.id
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_informativos_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_informativos_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_informativos_categorias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_informativos_categorias.data_cadastro DESC ';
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
		        $sub_array[] = "<a href=info-cat-edit.php?id=".$row["codigo"].">".$row["nome"]."</a>";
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

		public function editInformativoCat($fields) {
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
				FROM sc_informativos_categorias 
				WHERE id = :codigo
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				
				$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_informativos_categorias 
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
							UPDATE sc_informativos_categorias SET 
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

		public function listInformativoCatId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_informativos_categorias 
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
						FROM sc_informativos_categorias 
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

		public function listInformativoCatStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_informativos_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}				

	}

?>