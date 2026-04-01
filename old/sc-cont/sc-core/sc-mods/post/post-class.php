<?php

class Post extends Core
{
	private $conn;

	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}

	public function listSubcategories()
	{
		try {
			$query = $this->conn->prepare("
            SELECT 
            id AS codigo,
            nome
            FROM sc_posts_categorias 
            WHERE classificacao = 3 
            AND status = 1
            ORDER BY nome ASC
        ");
			$query->execute();
			return $query->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function editPostCat($fields)
	{
		// echo "<script>console.log('".print_r($fields)."');</script>";
		foreach ($fields as $value) {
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
			if ($value[0] == "classificacao") {
				$tipo = $value[1];
			}
			if ($value[0] == "status") {
				$status = $value[1];
			}
		}

		$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_posts_categorias 
				WHERE id = :codigo
			");
		$check->bindParam('codigo', $codigo, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['id'] != "" && $check_result["id"] == $codigo) {

			$check_same = $this->conn->prepare("
					SELECT 
					COUNT(id) AS total 
					FROM sc_posts_categorias 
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
							UPDATE sc_posts_categorias SET 
							usuario_alteracao = :usuario,
							nome = :nome, 
							classificacao = :tipo,
							status = :status
							WHERE id = :codigo
						");
					$update->bindParam('usuario', $usuario, PDO::PARAM_INT);
					$update->bindParam('nome', $nome, PDO::PARAM_STR);
					$update->bindParam('status', $status, PDO::PARAM_INT);
					$update->bindParam('tipo', $tipo, PDO::PARAM_INT);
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

	public function addPostCat($fields)
	{
		foreach ($fields as $value) {
			if ($value[0] == "usuario") {
				$usuario = $value[1];
			}
			if ($value[0] == "nome") {
				$nome = $value[1];
				$nome_check = strtoupper($nome);
			}
			if ($value[0] == "classificacao") {
				$tipo = $value[1];
			}
			if ($value[0] == "status") {
				$status = $value[1];
			}
		}

		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_posts_categorias 
				WHERE UPPER(nome) = :nome_check
			");
		$check->bindParam('nome_check', $nome_check, PDO::PARAM_STR);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 0) {
			try {
				$insert = $this->conn->prepare("
						INSERT INTO sc_posts_categorias SET 
						usuario = :usuario,
						nome = :nome, 
						classificacao = :tipo, 
						status = :status
					");
				$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
				$insert->bindParam('nome', $nome, PDO::PARAM_STR);
				$insert->bindParam('status', $status, PDO::PARAM_INT);
				$insert->bindParam('tipo', $tipo, PDO::PARAM_INT);
				$insert->execute();

				return true;
			} catch (\PDOException $e) {
				return 'error';
			}
		} else {
			return 'exists';
		}
	}

	public function listPostCatType()
	{
		$type = "";
		$type = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_posts_classificacoes
				WHERE id = 1 OR id = 3
				ORDER BY nome ASC
			")->fetchAll();
		return $type;
	}

	public function listPostCatStatus()
	{
		$status = "";
		$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_posts_categorias_status
				ORDER BY nome ASC
			")->fetchAll();
		return $status;
	}

	public function listPostCatId($id)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_posts_categorias 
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
						classificacao
						FROM sc_posts_categorias 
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

	public function listPostCat()
	{
		$columns = array(
			0  => 'nome',
			1  => 'tipo',
			2  => 'user',
			3  => 'status',
			4  => 'cadastro'
		);

		$query = "
        SELECT
        sc_posts_categorias.id AS codigo,
        sc_auth_users.username AS user,
        sc_posts_categorias.nome AS nome,
        sc_posts_categorias.data_cadastro AS cadastro,
        sc_posts_categorias_status.nome AS status,
        sc_posts_classificacoes.nome AS tipo
        FROM sc_posts_categorias
        INNER JOIN sc_auth_users ON sc_posts_categorias.usuario = sc_auth_users.id
        INNER JOIN sc_posts_categorias_status ON sc_posts_categorias.status = sc_posts_categorias_status.id
        INNER JOIN sc_posts_classificacoes ON sc_posts_categorias.classificacao = sc_posts_classificacoes.id
        WHERE (sc_posts_classificacoes.id = '1' OR sc_posts_classificacoes.id = '3') AND sc_posts_categorias.id <> 7
    ";

		if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
			$query .= " AND (
            sc_posts_categorias.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
            DATE_FORMAT(CAST(sc_posts_categorias.data_cadastro AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
            sc_posts_categorias_status.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR
            sc_posts_classificacoes.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%')
            )
        ";
		}

		if (isset($_POST["order"])) {
			$order_column = $columns[$_POST['order']['0']['column']];
			$order_dir = $_POST['order']['0']['dir'];
			$query .= ' ORDER BY ' . $order_column . ' ' . $order_dir;

			// DEBUG - verifique no error_log se está correto
			error_log("Ordering by: " . $order_column . " " . $order_dir);
		} else {
			$query .= ' ORDER BY sc_posts_categorias.nome ASC ';
		}

		$query_limit = '';
		if (isset($_POST["length"]) && $_POST["length"] != -1) {
			$query_limit = ' LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		}

		// DEBUG - veja a query completa no error_log
		error_log("Full Query: " . $query . $query_limit);

		$list = $this->conn->prepare($query);
		$list->execute();
		$number_filter_row = $list->rowCount();

		$list_limit = $this->conn->prepare($query . $query_limit);
		$list_limit->execute();
		$result = $list_limit->fetchAll();

		$data = array();

		foreach ($result as $row) {
			$sub_array = array();
			$sub_array[] = "<a href=post-cat-edit.php?id=" . $row["codigo"] . ">" . $row["nome"] . "</a>";
			$sub_array[] = $row["tipo"];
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
					ORDER BY gal.titulo ASC
				");
			$list->execute();
			return $list->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function createPost($usuario)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_posts 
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
					DELETE FROM sc_posts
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
					INSERT INTO sc_posts SET 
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

	public function addPost($fields)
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
			/* 			if ($value[0] == "galeria") {
				$galeria = (empty($value[1]) ? NULL : $value[1]);
			} */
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
			if ($value[0] == "tipo") {
				$tipo = $value[1];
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
				FROM sc_posts 
				WHERE categoria = :categoria
				AND titulo = :titulo
				AND texto = :texto
				AND usuario_exclusao IS NULL
				AND data_exclusao IS NULL
			");
		$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
		$check->bindParam('titulo', $titulo, PDO::PARAM_LOB);
		$check->bindParam('texto', $texto, PDO::PARAM_LOB);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 0) {
			try {
				if ($capa !== NULL) {
					list($type, $capa) = explode(';', $capa);
					list(, $capa)      = explode(',', $capa);
					$capa_64 = base64_decode($capa);
					$capa = time() . ".jpg";
					file_put_contents(SITE_MAIN_IMG . $capa, $capa_64);
				}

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
						tipo = :tipo, 
						status = :status,
						capa = :capa,
						tags = :tags 
					");
				$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
				$insert->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
				$insert->bindParam('categoria', $categoria, PDO::PARAM_INT);
				$insert->bindParam('galeria', $galeria, PDO::PARAM_INT);
				$insert->bindParam('titulo', $titulo, PDO::PARAM_LOB);
				$insert->bindParam('url', $url, PDO::PARAM_STR);
				$insert->bindParam('chamada', $chamada, PDO::PARAM_STR);
				$insert->bindParam('link', $link, PDO::PARAM_STR);
				$insert->bindParam('texto', $texto, PDO::PARAM_LOB);
				$insert->bindParam('tipo', $tipo, PDO::PARAM_INT);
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

	public function editPost($fields)
	{
		// echo "<script>console.log('".print_r($fields)."');</script>";
		foreach ($fields as $value) {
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
			if ($value[0] == "tipo") {
				$tipo = $value[1];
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
				FROM sc_posts 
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
					$capa = time() . ".jpg";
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
						UPDATE sc_posts SET 
						data_publicacao = :data_publicacao, 
						categoria = :categoria, 
						galeria = :galeria, 
						titulo = :titulo,
						url = :url,
						chamada = :chamada,
						link = :link, 
						texto = :texto,
						tipo = :tipo, 
						status = :status,
						" . $sql_capa . "
						tags = :tags
						WHERE id = :codigo
						AND usuario_exclusao IS NULL 
						AND data_exclusao IS NULL
					");
				$update->bindParam('data_publicacao', $data_publicacao, PDO::PARAM_STR);
				$update->bindParam('categoria', $categoria, PDO::PARAM_INT);
				$update->bindParam('galeria', $galeria, PDO::PARAM_INT);
				$update->bindParam('titulo', $titulo, PDO::PARAM_LOB);
				$update->bindParam('url', $url, PDO::PARAM_STR);
				$update->bindParam('chamada', $chamada, PDO::PARAM_STR);
				$update->bindParam('link', $link, PDO::PARAM_STR);
				$update->bindParam('texto', $texto, PDO::PARAM_LOB);
				$update->bindParam('tipo', $tipo, PDO::PARAM_INT);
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

	public function listPostId($id)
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
						url, 
						chamada, 
						link, 
						texto, 
						DATE_FORMAT(CAST(data_publicacao AS DATE), '%d/%m/%Y') AS data_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%H') AS hora_publicacao, 
						TIME_FORMAT(CAST(data_publicacao AS TIME), '%i') AS minuto_publicacao, 
						tipo,
						status,
						capa,
						tags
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

	public function delPost($id, $user)
	{
		$check = $this->conn->prepare("
				SELECT 
				id 
				FROM sc_posts 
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
					UPDATE sc_posts SET 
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

	public function listPosts($user)
	{
		$columns = array(
			0  => 'capa',
			1  => 'titulo',
			2  => 'codigo',
			3  => 'user',
			4  => 'categoria',
			5  => 'tipo',
			6  => 'status',
			7  => 'publicacao',
		);

		$query = "
			SELECT
			sc_posts.id AS codigo,
			sc_auth_users.username AS user,
			sc_posts.capa AS capa,  
			sc_posts.titulo AS titulo,
			sc_posts.data_publicacao AS publicacao,
			sc_posts_categorias.nome AS categoria,
			sc_posts_tipos.nome AS tipo,
			sc_posts_status.nome AS status
			FROM sc_posts
			INNER JOIN sc_auth_users ON sc_posts.usuario = sc_auth_users.id
			INNER JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
			INNER JOIN sc_posts_categorias_permissoes ON sc_posts.categoria = sc_posts_categorias_permissoes.categoria
			INNER JOIN sc_posts_tipos ON sc_posts.tipo = sc_posts_tipos.id
			INNER JOIN sc_posts_status ON sc_posts.status = sc_posts_status.id 
			WHERE sc_posts_categorias.classificacao = 1 
			AND sc_posts_categorias_permissoes.permissao = 1 
			AND sc_posts_categorias_permissoes.usuario = " . $user . "
			AND sc_posts.usuario_exclusao IS NULL 
			AND sc_posts.data_exclusao IS NULL 
			";


		if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
			$query .= " AND (
		            sc_posts.titulo LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            DATE_FORMAT(CAST(sc_posts.data_publicacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_posts_categorias.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_posts_tipos.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_posts_status.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') 
		            )
		        ";
		}

		if (isset($_POST["order"])) {
			$query .= ' ORDER BY ' . $columns[$_POST['order']['0']['column']] . ' ' . $_POST['order']['0']['dir'] . '';
		} else {
			$query .= ' ORDER BY sc_posts.data_publicacao DESC ';
		}

		$query_limit = ' LIMIT 0, 10';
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
			$sub_array[] = "<a href=post-edit.php?id=" . $row["codigo"] . ">" . $row["titulo"] . "</a>";
			$sub_array[] = "<button class='btn btn-outline-secondary btn-sm' onclick=copyToClipboard('pagina-ver.php?n=" . $row["codigo"] . "')>Copiar</button>";
			$sub_array[] = $row["user"];
			$sub_array[] = $row["categoria"];
			$sub_array[] = $row["tipo"];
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

	public function listPostStatus()
	{
		$status = "";
		$status = $this->conn->query("
				SELECT
				id AS codigo,
				nome
				FROM sc_posts_status
				ORDER BY nome ASC
			")->fetchAll();
		return $status;
	}

	public function listPostCategory($user)
	{
		$categorias = "";
		$categorias = $this->conn->query("
				SELECT
				id AS codigo,
				nome, 
				(SELECT permissao FROM sc_posts_categorias_permissoes WHERE categoria = sc_posts_categorias .id AND usuario = " . $user . " ) AS permissao
				FROM sc_posts_categorias 
				WHERE classificacao = 1 
				AND status = 1
				ORDER BY nome ASC
			")->fetchAll();
		return $categorias;
	}

	public function listPostType()
	{
		$tipos = "";
		$tipos = $this->conn->query("
				SELECT
				id AS codigo,
				nome AS nome
				FROM sc_posts_tipos
				ORDER BY nome ASC
			")->fetchAll();
		return $tipos;
	}

	/* --------------------------------------- */

	public function insertPhoto($usuario, $post, $arquivo)
	{
		$insert = "";
		$insert = $this->conn->prepare("
				INSERT INTO sc_posts_fotos SET 
				usuario = :usuario,
				post = :post,
				arquivo = :arquivo
			");
		$insert->bindParam('usuario', $usuario, PDO::PARAM_INT);
		$insert->bindParam('post', $post, PDO::PARAM_INT);
		$insert->bindParam('arquivo', $arquivo, PDO::PARAM_STR);
		$insert->execute();
	}

	public function listPhoto($post)
	{
		$fotos = "";
		$fotos = $this->conn->prepare("
				SELECT
	            id, 
	            post, 
	            arquivo, 
	            legenda
				FROM sc_posts_fotos 
				WHERE post = :post
			");
		$fotos->bindParam('post', $post, PDO::PARAM_INT);
		$fotos->execute();
		$fotos_result = $fotos->fetchAll();
		return $fotos_result;
	}

	public function delPhoto($foto, $post)
	{
		$check = $this->conn->prepare("
				SELECT 
				arquivo
				FROM sc_posts_fotos 
				WHERE id = :foto 
				AND post = :post
			");
		$check->bindParam('foto', $foto, PDO::PARAM_INT);
		$check->bindParam('post', $post, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['arquivo'] != "") {
			$delete = $this->conn->prepare("
					DELETE FROM sc_posts_fotos 
					WHERE id = :foto
					AND post = :post
				");
			$delete->bindParam('foto', $foto, PDO::PARAM_INT);
			$delete->bindParam('post', $post, PDO::PARAM_INT);
			$delete->execute();

			unlink(SITE_GALLERY . $post . '/' . $check_result['arquivo']);

			return true;
		} else {
			return 'notfound';
		}
	}

	public function editPhotoCaption($fields)
	{
		// echo "<script>console.log('".print_r($fields)."');</script>";
		foreach ($fields as $value) {
			if ($value[0] == "foto") {
				$foto = $value[1];
			}
			if ($value[0] == "post") {
				$post = $value[1];
			}
			if ($value[0] == "legenda") {
				$legenda = $value[1];
			}
		}

		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total 
				FROM sc_posts_fotos 
				WHERE post = :post
				AND id = :foto
			");
		$check->bindParam('post', $post, PDO::PARAM_INT);
		$check->bindParam('foto', $foto, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 1) {
			try {
				$update = $this->conn->prepare("
						UPDATE sc_posts_fotos SET 
						legenda = :legenda
						WHERE post = :post
						AND id = :foto 
					");
				$update->bindParam('legenda', $legenda, PDO::PARAM_STR);
				$update->bindParam('post', $post, PDO::PARAM_INT);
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

	public function viewPhotoCaption($foto, $post)
	{
		$check = $this->conn->prepare("
				SELECT 
				arquivo
				FROM sc_posts_fotos 
				WHERE id = :foto 
				AND post = :post
			");
		$check->bindParam('foto', $foto, PDO::PARAM_INT);
		$check->bindParam('post', $post, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['arquivo'] != "") {
			$view = $this->conn->prepare("
					SELECT 
					arquivo, 
					legenda  
					FROM sc_posts_fotos 
					WHERE id = :foto
					AND post = :post
				");
			$view->bindParam('foto', $foto, PDO::PARAM_INT);
			$view->bindParam('post', $post, PDO::PARAM_INT);
			$view->execute();
			$view_result = $view->fetchAll();

			return $view_result;
		} else {
			return 'notfound';
		}
	}
}
