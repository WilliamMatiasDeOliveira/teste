<?php

class Pagina extends Core
{
	private $conn;

	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}


	public function listGaleriasNome()
	{
		try {
			$list = $this->conn->prepare("
					SELECT 
					gal.id as id,
					gal.titulo as titulo
					FROM sc_galerias gal
					WHERE gal.data_exclusao IS NULL
					AND gal.status = 1 
					ORDER BY gal.data_publicacao DESC
				");
			$list->execute();
			return $list->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function addPagina($fields)
	{
		// echo "<script>console.log('".print_r($fields)."');</script>";
		foreach ($fields as $value) {
			if ($value[0] == "usuario") {
				$usuario = $value[1];
			}
			if ($value[0] == "data_publicacao") {
				$data_publicacao = $value[1];
			}
			if ($value[0] == "categoria") {
				$categoria = $value[1];
			}
			if ($value[0] == "galeria") {
				$galeria = ($value[1] === null || $value[1] === '' || (isset($_POST['remover_galeria']) && $_POST['remover_galeria'] == '1') ? NULL : $value[1]);
			}
			if ($value[0] == "titulo") {
				$titulo = $value[1];
			}
			if ($value[0] == "url") {
				$url = ($value[1] == '' ? NULL : $value[1]);
			}
			if ($value[0] == "chamada") {
				$chamada = ($value[1] == '' ? NULL : $value[1]);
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
		}

		$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total 
				FROM sc_posts
				INNER JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id 
				WHERE sc_posts.categoria = :categoria 
				AND sc_posts_categorias.classificacao = 2 
				AND sc_posts.titulo = :titulo
				AND sc_posts.texto = :texto
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL
			");
		$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
		$check->bindParam('titulo', $titulo, PDO::PARAM_LOB);
		$check->bindParam('texto', $texto, PDO::PARAM_LOB);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 0) {
			try {

				$insert = $this->conn->prepare("
						INSERT INTO sc_posts SET 
						usuario = :usuario,
						data_publicacao = :data_publicacao, 
						categoria = :categoria,
						galeria = :galeria, 
						titulo = :titulo,
						url = :url,
						chamada = :chamada,
						link = :link, 
						texto = :texto,
						tipo = 1, 
						status = :status
					");
				$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
				$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
				$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
				$insert->bindParam('galeria', $galeria, PDO::PARAM_INT);
				$insert->bindParam('titulo', $titulo, PDO::PARAM_LOB);
				$insert->bindParam('url', $url, PDO::PARAM_STR);
				$insert->bindParam('texto', $texto, PDO::PARAM_LOB);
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

	public function editPagina($fields)
	{
		foreach ($fields as $value) {
			if ($value[0] == "usuario") {
				$usuario = $value[1];
			}
			if ($value[0] == "codigo") {
				$codigo = $value[1];
			}
			if ($value[0] == "galeria") {
				$galeria = ($value[1] === null || $value[1] === '' || (isset($_POST['remover_galeria']) && $_POST['remover_galeria'] == '1') ? NULL : $value[1]);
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
		}

		$check = $this->conn->prepare("
            SELECT 
            id 
            FROM sc_posts 
            WHERE id = :codigo
            AND usuario_exclusao IS NULL
            AND data_exclusao IS NULL
        ");
		$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		echo "<pre>DEBUG check_result: ";
		print_r($check_result);
		echo "</pre>";

		if ($check_result['id'] != "" && $check_result["id"] == $codigo) {
			try {
				if ($capa !== NULL) {
					list($type, $capa) = explode(';', $capa);
					list(, $capa)      = explode(',', $capa);
					$capa_64 = base64_decode($capa);
					$capa = time() . ".jpg";
					file_put_contents(SITE_MAIN_IMG . $capa, $capa_64);
					$sql_capa = "capa = :capa";
				} else {
					if ($sem_capa == "S") {
						$sql_capa = "capa = NULL";
					} else {
						$sql_capa = "";
					}
				}

				// Montar o SQL manualmente para debug
				$sql_query = "
                    UPDATE sc_posts SET 
                    link = :link,
                    galeria = :galeria, 
                    texto = :texto,
                    status = :status";

				// Adicionar capa apenas se houver alteração
				if ($sql_capa != "") {
					$sql_query .= ",\n" . $sql_capa;
				}

				$sql_query .= "
                    WHERE id = :codigo
                    AND usuario_exclusao IS NULL 
                    AND data_exclusao IS NULL";

				echo "<pre>DEBUG SQL final:\n" . $sql_query . "</pre>";

				$update = $this->conn->prepare($sql_query);
				$update->bindParam('link', $link, PDO::PARAM_STR);
				$update->bindParam('galeria', $galeria, PDO::PARAM_STR);
				$update->bindParam('texto', $texto, PDO::PARAM_LOB);
				$update->bindParam('status', $status, PDO::PARAM_INT);
				$update->bindParam('codigo', $codigo, PDO::PARAM_INT);

				// Só faz bind da capa se for uma nova imagem
				if ($sql_capa == "capa = :capa") {
					$update->bindParam('capa', $capa, PDO::PARAM_STR);
				}

				$result = $update->execute();

				return $result;
			} catch (\PDOException $e) {
				return 'error';
			}
		} else {
			echo "<pre>Página não encontrada no banco</pre>";
			return 'notfound';
		}
	}

	public function listPaginaId($id)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_posts 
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
						galeria,  
						titulo,
						link, 
						texto, 
						status,
						capa
						FROM sc_posts 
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

	public function listPaginas($user)
	{
		$columns = array(
			0  => 'capa',
			1  => 'titulo',
			2  => 'user',
			3  => 'status'
		);

		$query = "
				SELECT
				sc_posts.id AS codigo,
				sc_auth_users.username AS user,
				sc_posts.titulo AS titulo,
				sc_posts.capa AS capa,
				sc_paginas_status.nome AS status
				FROM sc_posts
				INNER JOIN sc_auth_users ON sc_posts.usuario = sc_auth_users.id
				INNER JOIN sc_paginas_status ON sc_posts.status = sc_paginas_status.id
				INNER JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				INNER JOIN sc_posts_categorias_permissoes ON sc_posts.categoria = sc_posts_categorias_permissoes.categoria
				WHERE sc_posts_categorias.classificacao = 2 
				AND sc_posts_categorias_permissoes.permissao = 1 
				AND sc_posts_categorias_permissoes.usuario = " . $user . "
				AND sc_posts.usuario_exclusao IS NULL 
				AND sc_posts.data_exclusao IS NULL 
				GROUP BY sc_posts.id
			";

		if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
			$query .= " AND (
		            sc_posts.titulo LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_paginas_status.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') 
		            )
		        ";
		}

		if (isset($_POST["order"])) {
			$query .= ' ORDER BY ' . $columns[$_POST['order']['0']['column']] . ' ' . $_POST['order']['0']['dir'] . '';
		} else {
			$query .= ' ORDER BY sc_posts.titulo ASC ';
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
				$sub_array[] = "<i class='fas fa-images' title='Postagem com capa'></i>";
			} else {
				$sub_array[] = "";
			}
			$sub_array[] = "<a href=pag-edit.php?id=" . $row["codigo"] . ">" . $row["titulo"] . "</a>";
			$sub_array[] = $row["user"];
			$sub_array[] = $row["status"];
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

	public function listPaginaStatus()
	{
		$status = "";
		$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_paginas_status
				ORDER BY nome ASC
			")->fetchAll();
		return $status;
	}
}
