<?php

	class Indicador extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function delIndicador($id, $user) {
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

		public function listIndicador() {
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

		public function listIndicadorStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_indicadores_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}

		public function listIndicadorCategory() {
			$categorias = "";
			$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_indicadores_categorias
				ORDER BY nome ASC
			")->fetchAll();
			return $categorias;	
		}

		public function addIndicadorCat($fields) {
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
				if ($value[0] == "grafico") {
					$grafico = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_indicadores_categorias 
				WHERE UPPER(nome) = :nome_check
			");
			$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_indicadores_categorias SET 
						usuario = :usuario,
						nome = :nome, 
						status = :status,
						grafico = :grafico
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('nome', $nome, PDO::PARAM_STR);
					$insert->bindParam('status', $status, PDO::PARAM_INT);
					$insert->bindParam('grafico', $grafico, PDO::PARAM_INT);
					$insert->execute();
					
					return true;
				
				} catch (\PDOException $e) {
					return 'error';
				}
			} else {
				return 'exists';
			}
		}	

		public function listIndicadorCat() {
		    $columns = array( 
		        0  => 'nome',
		        1  => 'grafico',
		        2  => 'user',
		        3  => 'status', 
		        4  => 'cadastro'
		    );			

			$query = "
				SELECT
				sc_indicadores_categorias.id AS codigo,
				sc_auth_users.username AS user,
				sc_indicadores_categorias.nome AS nome,
				sc_indicadores_categorias.data_cadastro AS cadastro,
				sc_indicadores_categorias_status.nome AS status,
				sc_indicadores_grafico.nome AS grafico
				FROM sc_indicadores_categorias
				INNER JOIN sc_auth_users ON sc_indicadores_categorias.usuario = sc_auth_users.id
				INNER JOIN sc_indicadores_categorias_status ON sc_indicadores_categorias.status = sc_indicadores_categorias_status.id
				INNER JOIN sc_indicadores_grafico ON sc_indicadores_categorias.grafico = sc_indicadores_grafico.id
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_indicadores_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_indicadores_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores_categorias_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores_grafico.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%')
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_indicadores_categorias.data_cadastro DESC ';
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
		        $sub_array[] = "<a href=ind-cat-edit.php?id=".$row["codigo"].">".$row["nome"]."</a>";
		        $sub_array[] = $row["grafico"];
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

		public function editIndicadorCat($fields) {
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
				if ($value[0] == "grafico") {
					$grafico = $value[1];
				}				
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_indicadores_categorias 
				WHERE id = :codigo
			");
			$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
				
				$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_indicadores_categorias 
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
							UPDATE sc_indicadores_categorias SET 
							usuario_alteracao = :usuario,
							nome = :nome, 
							status = :status,
							grafico = :grafico
							WHERE id = :codigo
						");
						$update->bindParam('usuario', $usuario, PDO::PARAM_INT);
						$update->bindParam('nome', $nome, PDO::PARAM_STR);
						$update->bindParam('status', $status, PDO::PARAM_INT);
						$update->bindParam('grafico', $grafico, PDO::PARAM_INT);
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

		public function listIndicadorCatId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_indicadores_categorias 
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
						status,
						grafico
						FROM sc_indicadores_categorias 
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

		public function listIndicadorCatStatus() {
			$status = "";
			$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_indicadores_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
			return $status;	
		}				

		public function listIndicadorGrafico() {
			$grafico = "";
			$grafico = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_indicadores_grafico
				ORDER BY nome ASC
			")->fetchAll();
			return $grafico;	
		}

		public function listIndicadorInfo($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_indicadores_categorias 
				WHERE id = :id
				AND status = 1
			");
			$check->bindParam('id', $id, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 1) {
				try {
					$list = $this->conn->prepare("
						select 
						sic.nome,
						sig.param as grafico 
						from 
						sc_indicadores_categorias sic
						inner join sc_indicadores_grafico sig on sic.grafico = sig.id 
						where sic.id = :id
						and status = 1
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

		public function listIndiceInfo($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_indicadores 
				WHERE id = :id
				AND status = 1
			");
			$check->bindParam('id', $id, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 1) {
				try {
					$list = $this->conn->prepare("
						select 
						legenda_grafico,
						legenda_valor,
						valor
						from 
						sc_indicadores
						where indicador = :id
						and status = 1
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

		/* -------------------------------------- */

		public function addIndice($fields) {
			// echo "<script>console.log('".print_r($fields)."');</script>";
			foreach($fields as $value) {
				if ($value[0] == "usuario") { 
					$usuario = $value[1];
				}
				if ($value[0] == "data_publicacao") { 
					$data_publicacao = $value[1];
				}
				if ($value[0] == "indicador") {
					$indicador = $value[1];
				}
				if ($value[0] == "legenda_grafico") {
					$legenda_grafico = $value[1];
				}
				if ($value[0] == "legenda_valor") {
					$legenda_valor = $value[1];
				}								
				if ($value[0] == "valor") {
					$valor = $value[1];
				}								
				if ($value[0] == "status") {
					$status = $value[1];
				}		
			}

			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_indicadores 
				WHERE indicador = :indicador
				AND legenda_grafico = :legenda_grafico
				AND legenda_valor = :legenda_valor
				AND valor = :valor
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
			$check->bindParam('indicador', $indicador, PDO::PARAM_INT);
			$check->bindParam('legenda_grafico', $legenda_grafico, PDO::PARAM_STR);
			$check->bindParam('legenda_valor', $legenda_valor, PDO::PARAM_STR);
			$check->bindParam('valor', $valor, PDO::PARAM_STR);
			$check->execute();
			$check_result = $check->fetch();

			if ($check_result['total'] == 0) {
				try {
					$insert = $this->conn->prepare("
						INSERT INTO sc_indicadores SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						indicador = :indicador, 
						legenda_grafico = :legenda_grafico,
						legenda_valor = :legenda_valor,
						valor = :valor, 
						status = :status
					");
					$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$insert->bindParam('indicador', $indicador, PDO::PARAM_INT);
					$insert->bindParam('legenda_grafico', $legenda_grafico, PDO::PARAM_STR);
					$insert->bindParam('legenda_valor', $legenda_valor, PDO::PARAM_STR);
					$insert->bindParam('valor', $valor, PDO::PARAM_STR);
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

		public function editIndice($fields) {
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
				if ($value[0] == "indicador") {
					$indicador = $value[1];
				}
				if ($value[0] == "legenda_grafico") {
					$legenda_grafico = $value[1];
				}
				if ($value[0] == "legenda_valor") {
					$legenda_valor = $value[1];
				}
				if ($value[0] == "valor") {
					$valor = $value[1];
				}
				if ($value[0] == "status") {
					$status = $value[1];
				}
			}

			$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_indicadores 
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
						UPDATE sc_indicadores SET 
						data_publicacao = :data_publicacao, 
						indicador = :indicador, 
						legenda_grafico = :legenda_grafico,
						legenda_valor = :legenda_valor,
						valor = :valor, 
						status = :status
						WHERE id = :codigo
						AND usuario_exclusao IS NULL 
						AND data_exclusao IS NULL
					");
					$update->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
					$update->bindParam('indicador', $indicador, PDO::PARAM_INT);
					$update->bindParam('legenda_grafico', $legenda_grafico, PDO::PARAM_STR);
					$update->bindParam('legenda_valor', $legenda_valor, PDO::PARAM_STR);
					$update->bindParam('valor', $valor, PDO::PARAM_STR);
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

		public function listIndice() {
		    $columns = array( 
		        0  => 'codigo',
		        1  => 'indicador',
		        2  => 'legenda_grafico',
		        3  => 'legenda_valor',
		        4  => 'valor', 
		        5  => 'user', 
		        6  => 'status', 
		        7  => 'publicacao'
		    );			

			$query = "
				SELECT
				sc_indicadores.id AS codigo,
				sc_auth_users.username AS user,
				sc_indicadores.indicador AS indicador_id, 
				sc_indicadores_categorias.nome AS indicador, 
				sc_indicadores.legenda_grafico AS legenda_grafico,
				sc_indicadores.legenda_valor AS legenda_valor,
				sc_indicadores.valor as valor,
				sc_indicadores.data_publicacao AS publicacao,				
				sc_indicadores_status.nome AS status
				FROM sc_indicadores
				INNER JOIN sc_auth_users ON sc_indicadores.usuario = sc_auth_users.id
				INNER JOIN sc_indicadores_categorias ON sc_indicadores.indicador = sc_indicadores_categorias.id 
				INNER JOIN sc_indicadores_status ON sc_indicadores.status = sc_indicadores_status.id
				WHERE sc_indicadores.usuario_exclusao IS NULL 
				AND sc_indicadores.data_exclusao IS NULL 
			";
         
		    if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
		        $query .= " AND (
		            sc_indicadores_categorias.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            DATE_FORMAT(CAST(sc_indicadores.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores.legenda_grafico LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores.legenda_valor LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores.valor LIKE CONCAT('%', '".$_POST['search']['value']."', '%') OR 
		            sc_indicadores_status.nome LIKE CONCAT('%', '".$_POST['search']['value']."', '%') 
		            )
		        ";
		    }

		    if (isset($_POST["order"])) {
		        $query .= ' ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'';
		    } else {
		        $query .= ' ORDER BY sc_indicadores.data_publicacao DESC ';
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
		        $sub_array[] = "<a href=javascript:void(0); data-href='ind-graph.php?id=".$row["indicador_id"]."' class='openPopup'><i class='fas fa-chart-bar mr-1'></i></a>";
		        $sub_array[] = "<a href=ind-edit.php?id=".$row["codigo"].">".$row["indicador"]."</a>";
		        $sub_array[] = $row["legenda_grafico"];
		        $sub_array[] = $row["legenda_valor"];
		        $sub_array[] = $row["valor"];
		        $sub_array[] = $row["user"];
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

		public function listIndiceId($id) {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_indicadores 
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
						indicador, 
						legenda_grafico, 
						legenda_valor, 
						valor, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						status
						FROM sc_indicadores
						WHERE id = :id
						AND usuario_exclusao IS NULL
						AND data_exclusao IS null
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


	}

?>