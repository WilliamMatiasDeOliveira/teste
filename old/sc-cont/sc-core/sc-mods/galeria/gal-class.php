<?php

	class Galeria extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

	    public function createGaleria($usuario) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_galerias 
				WHERE usuario = :usuario
				AND status = 3
				AND data_publicacao IS NULL 
				AND titulo IS NULL
				AND categoria IS NULL 
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('usuario', $usuario, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] > 0) {
				$del = $this->conn->prepare("
					DELETE FROM sc_galerias
					WHERE usuario = :usuario
					AND status = 3
					AND data_publicacao IS NULL 
					AND titulo IS NULL
					AND categoria IS NULL 
					AND usuario_exclusao IS NULL
					AND data_exclusao IS NULL
				");
				$del->bindParam('usuario', $usuario, PDO::PARAM_INT);
				$del->execute();
			}
			try {
				$insert = $this->conn->prepare("
					INSERT INTO sc_galerias SET 
					usuario = :usuario,
					status = 3 
				");
				$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
				$insert->execute();
				$id = $this->conn->lastInsertId();

				return $id;

	    	} catch (\PDOException $e) {
				return false;
			}
	    }

		public function addGaleria($fields) {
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
				if ($value[0] == "texto") {
					$texto = ($value[1] == '' ? NULL : $value[1]);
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
				FROM sc_galerias 
				WHERE categoria = :categoria
				AND titulo = :titulo
				AND texto = :texto
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
			$check->bindParam('titulo', $titulo, PDO::PARAM_STR);
			$check->bindParam('texto', $texto, PDO::PARAM_STR);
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

					$get_last_user_gallery = $this->conn->prepare("
						SELECT 
						MAX(id) AS galeria_id
						FROM sc_galerias 
						WHERE usuario = :usuario
						AND status = 3
						AND data_publicacao IS NULL 
						AND titulo IS NULL
						AND categoria IS NULL 
						AND usuario_exclusao IS NULL
						AND data_exclusao IS NULL
					"); 
					$get_last_user_gallery->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$get_last_user_gallery->execute();
					$get_last_user_gallery_result = $get_last_user_gallery->fetch();

					if ($get_last_user_gallery_result['galeria_id'] > 0) {
						try {
							$insert = $this->conn->prepare("
								UPDATE sc_galerias SET 
								usuario = :usuario,
								data_publicacao = :data_publicacao, 
								categoria = :categoria, 
								titulo = :titulo,
								url = :url, 
								link = :link, 
								texto = :texto,
								status = :status,
								capa = :capa,
								tags = :tags 
								WHERE id = :galeria_id
							");
							$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
							$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
							$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
							$insert->bindParam('titulo', $titulo, PDO::PARAM_STR);
							$insert->bindParam('url', $url, PDO::PARAM_STR);
							$insert->bindParam('link', $link, PDO::PARAM_STR);
							$insert->bindParam('texto', $texto, PDO::PARAM_STR);
							$insert->bindParam('status', $status, PDO::PARAM_INT);
							$insert->bindParam('capa', $capa, PDO::PARAM_STR);
							$insert->bindParam('tags', $tags, PDO::PARAM_STR);
							$insert->bindParam('galeria_id', $get_last_user_gallery_result['galeria_id'], PDO::PARAM_INT);
							$insert->execute();
							
							return true;

						} catch (\PDOException $e) {
							return 'error';
						}
					}

				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'exists';
			}
		}		

		public function editGaleria($fields) {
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
				if ($value[0] == "texto") {
					$texto = ($value[1] == '' ? NULL : $value[1]);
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
				FROM sc_galerias 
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
						UPDATE sc_galerias SET 
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						titulo = :titulo,
						url = :url,
						link = :link, 
						texto = :texto,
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
					$update->bindParam('texto', $texto, PDO::PARAM_STR);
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

		public function listGaleriaId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_galerias 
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
						texto, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						status,
						capa,
						tags
						FROM sc_galerias 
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

		public function delGaleria($id, $user) {
			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_galerias 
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
					UPDATE sc_galerias SET 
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

		public function listGalerias() {
		    $columns = array( 
		        0  => 'capa',
		        1  => 'titulo',
		        2  => 'codigo',
		        3  => 'user',
		        4  => 'categoria',
		        5  => 'status', 
		        6  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_galerias.id AS codigo,
				sc_auth_users.username AS user,
				sc_galerias.capa AS capa,  
				sc_galerias.titulo AS titulo,
				sc_galerias.data_publicacao AS publicacao,
				sc_galerias_categorias.nome AS categoria,
				sc_galerias_status.nome AS status
				FROM sc_galerias
				INNER JOIN sc_auth_users ON sc_galerias.usuario = sc_auth_users.id
				INNER JOIN sc_galerias_categorias ON sc_galerias.categoria = sc_galerias_categorias.id
				INNER JOIN sc_galerias_status ON sc_galerias.status = sc_galerias_status.id
				WHERE sc_galerias.usuario_exclusao IS NULL 
				AND sc_galerias.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_galerias.titulo LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_galerias.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_galerias_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_galerias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_galerias.data_publicacao DESC ';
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
		        if ($row["capa"] != "") {
		        	$sub_array[] = "<i class='fas fa-images' title='Galeria com capa'></i>";
		        } else {
		        	$sub_array[] = "";
		        }
		        $sub_array[] = "<a href=gal-edit.php?id=".$row["codigo"].">".$row["titulo"]."</a>";
		        $sub_array[] = "<button class='btn btn-outline-secondary btn-sm' onclick=copyToClipboard('{galeria}" . $row["codigo"] . "{/galeria}')>Copiar</button>";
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

		public function listGaleriaStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_galerias_status
				ORDER BY id ASC
			")->fetchAll();
			return $status;	
		}

		public function listGaleriaCategory() {
			$categorias = "";
			$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_galerias_categorias
				ORDER BY nome ASC
			")->fetchAll();
			return $categorias;	
		}

		/* -------------------------------------- */

		public function addGaleriaCat($fields) {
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
				FROM sc_galerias_categorias 
				WHERE UPPER(nome) = :nome_check
			");
			$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_galerias_categorias SET 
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

		public function listGaleriasCat() {
		    $columns = array( 
		        0  => 'nome',
		        1  => 'user',
		        2  => 'status', 
		        3  => 'cadastro'
		    );			

			$query = "
				SELECT
				sc_galerias_categorias.id AS codigo,
				sc_auth_users.username AS user,
				sc_galerias_categorias.nome AS nome,
				sc_galerias_categorias.data_cadastro AS cadastro,
				sc_galerias_categorias_status.nome AS status
				FROM sc_galerias_categorias
				INNER JOIN sc_auth_users ON sc_galerias_categorias.usuario = sc_auth_users.id
				INNER JOIN sc_galerias_categorias_status ON sc_galerias_categorias.status = sc_galerias_categorias_status.id
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_galerias_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_galerias_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_galerias_categorias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_galerias_categorias.data_cadastro DESC ';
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
		        $sub_array[] = "<a href=gal-cat-edit.php?id=".$row["codigo"].">".$row["nome"]."</a>";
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

		public function editGaleriaCat($fields) {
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
				FROM sc_galerias_categorias 
				WHERE id = :codigo
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				
				$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_galerias_categorias 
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
							UPDATE sc_galerias_categorias SET 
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

		public function listGaleriaCatId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_galerias_categorias 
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
						FROM sc_galerias_categorias 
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

		public function listGaleriaCatStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_galerias_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function insertPhoto($usuario, $galeria, $arquivo) {
			$insert = "";
			$insert = $this->conn->prepare("
				INSERT INTO sc_galerias_fotos SET 
				usuario = :usuario,
				galeria = :galeria,
				arquivo = :arquivo
			");
			$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
			$insert->bindParam('galeria', $galeria, PDO::PARAM_INT);
			$insert->bindParam('arquivo', $arquivo, PDO::PARAM_STR);
			$insert->execute();
		}

		public function listPhoto($galeria) {
			$fotos = "";
			$fotos = $this->conn->prepare("
				SELECT
	            id, 
	            galeria, 
	            arquivo, 
	            legenda
				FROM sc_galerias_fotos 
				WHERE galeria = :galeria
			");
			$fotos->bindParam('galeria', $galeria, PDO::PARAM_INT);
			$fotos->execute();
			$fotos_result = $fotos->fetchAll();
			return $fotos_result;
		}

		public function delPhoto($foto, $galeria) {
			$check = $this->conn->prepare("
				SELECT 
				arquivo
				FROM sc_galerias_fotos 
				WHERE id = :foto 
				AND galeria = :galeria
			");
			$check->bindParam('foto', $foto, PDO::PARAM_INT);
			$check->bindParam('galeria', $galeria, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['arquivo'] != "") {
				$delete = $this->conn->prepare("
					DELETE FROM sc_galerias_fotos 
					WHERE id = :foto
					AND galeria = :galeria
				");
				$delete->bindParam('foto', $foto, PDO::PARAM_INT);
				$delete->bindParam('galeria', $galeria, PDO::PARAM_INT);
				$delete->execute();
				
				unlink(SITE_GALLERY . $galeria . '/' . $check_result['arquivo']);

				return true;

			} else {
				return 'notfound';
			}	
		}

		public function editPhotoCaption($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "foto") { 
					$foto = $value[1];
				}
				if ($value[0] == "galeria") { 
					$galeria = $value[1];
				}
				if ($value[0] == "legenda") { 
					$legenda = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_galerias_fotos 
				WHERE galeria = :galeria
				AND id = :foto
			");
			$check->bindParam('galeria', $galeria, PDO::PARAM_INT);
			$check->bindParam('foto', $foto, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 1) {
				try {
					$update = $this->conn->prepare("
						UPDATE sc_galerias_fotos SET 
						legenda = :legenda
						WHERE galeria = :galeria
						AND id = :foto 
					");
					$update->bindParam('legenda', $legenda, PDO::PARAM_STR);
					$update->bindParam('galeria', $galeria, PDO::PARAM_INT);
					$update->bindParam('foto', $foto, PDO::PARAM_STR);
					$update->execute();
					
					return true;
				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'notfound';
			}
		}

		public function viewPhotoCaption($foto, $galeria) {
			$check = $this->conn->prepare("
				SELECT 
				arquivo
				FROM sc_galerias_fotos 
				WHERE id = :foto 
				AND galeria = :galeria
			");
			$check->bindParam('foto', $foto, PDO::PARAM_INT);
			$check->bindParam('galeria', $galeria, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['arquivo'] != "") {
				$view = $this->conn->prepare("
					SELECT 
					arquivo, 
					legenda  
					FROM sc_galerias_fotos 
					WHERE id = :foto
					AND galeria = :galeria
				");
				$view->bindParam('foto', $foto, PDO::PARAM_INT);
				$view->bindParam('galeria', $galeria, PDO::PARAM_INT);
				$view->execute();
				$view_result = $view->fetchAll();
				
				return $view_result;				
			} else {
				return 'notfound';
			}	
		}
	}

?>