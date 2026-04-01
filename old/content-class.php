<?php

class Content
{
	private $conn; // Armazena a conexão PDO internamente

	// O construtor recebe a conexão PDO e guarda nela
	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}

	public function getCookiesContent()
	{
		try {
			$stmt = $this->conn->prepare("
            SELECT 
                sc_posts.texto AS texto
            FROM sc_posts 
            WHERE sc_posts.usuario_exclusao IS NULL
            AND sc_posts.data_exclusao IS NULL 
            AND sc_posts.categoria = 8
			AND sc_posts.status = 1
            LIMIT 1
        ");

			$stmt->execute();
			$result = $stmt->fetch(PDO::FETCH_ASSOC);

			return $result ? $result : null;
		} catch (\PDOException $e) {
			// Log do erro (opcional)
			error_log("Erro ao buscar conteúdo de cookies: " . $e->getMessage());
			return null;
		}
	}

	public function listInst($id)
	{
		try {
			$sql = "
				SELECT
					post.id as id,
					post.data_cadastro as cadastro,
					post.data_publicacao as cadastro,
					post.titulo as titulo,
					post.texto as texto,
					post.categoria as categoria,
					post.status as status,
					post.capa as capa,
					post.tipo as tipo
				FROM sc_posts as post
				INNER JOIN sc_posts_categorias cat ON post.categoria = cat.id
				WHERE post.usuario_exclusao IS NULL
				AND cat.id = :id
				AND cat.classificacao = 2 
				AND post.status = 1 
				AND post.data_exclusao IS NULL
				AND post.data_publicacao <= NOW()
				AND post.tipo = 1
			";

			$stmt = $this->conn->prepare($sql);

			$stmt->bindValue(':id', $id, PDO::PARAM_STR);

			$stmt->execute();

			$result = $stmt->fetchAll();
			return $result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function checkParceiroCat($parce)
	{
		if ($parce === 'all') {
			// Retorna todas as categorias ativas
			try {
				$list = $this->conn->prepare("
                SELECT id, nome 
                FROM sc_parceiros_categorias 
                WHERE status = 1
                ORDER BY nome ASC
            ");
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		} else {
			// Sua implementação atual para uma categoria específica
			$parce_id = checkNumber($parce);
			try {
				$list = $this->conn->prepare("
                SELECT id, nome
                FROM sc_parceiros_categorias 
                WHERE id = :parce_id 
                AND status = 1
            ");
				$list->bindParam(':parce_id', $parce_id, PDO::PARAM_INT);
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		}
	}

	public function checkParceiro($parce)
	{
		if ($parce === 'all') {
			// Retorna todas as categorias ativas
			try {
				$list = $this->conn->prepare("
                SELECT id, nome 
                FROM sc_parceiros_categorias 
                WHERE status = 1
                ORDER BY nome ASC
            ");
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		} else {
			// Sua implementação atual para uma categoria específica
			$parce_id = checkNumber($parce);
			try {
				$list = $this->conn->prepare("
                SELECT id, nome
                FROM sc_parceiros_categorias 
                WHERE id = :parce_id 
                AND status = 1
            ");
				$list->bindParam(':parce_id', $parce_id, PDO::PARAM_INT);
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		}
	}

	public function listParceiro($category)
	{
		$categoria		= "";
		$list 			= "";
		$list_result 	= "";

		$categoria 	= checkNumber($category);

		try {
			$list = $this->conn->prepare("
					SELECT
					titulo, 
					texto,
					data_publicacao, 
					capa
					FROM sc_parceiros 
					WHERE usuario_exclusao IS NULL
					AND data_exclusao IS NULL 
					AND categoria IN (" . $categoria . ") 
					AND data_publicacao <= NOW() 
					ORDER BY data_publicacao DESC, id desc
				");
			$list->execute();
			$list_result = $list->fetchAll();
			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listParceiroPhotos($limit = 12, $offset = 0)
	{
		try {
			$list = $this->conn->prepare("
            SELECT
                p.id,
                p.titulo,
                p.link,
                p.texto,
                p.status,
                p.data_exclusao, 
                p.capa,
                p.categoria,
                c.status as categoria_status
            FROM sc_parceiros p
            INNER JOIN sc_parceiros_categorias c ON p.categoria = c.id
            WHERE c.status = 1 AND p.status = 1
            ORDER BY p.id DESC
            LIMIT :limit OFFSET :offset
        ");
			$list->bindValue(':limit', $limit, PDO::PARAM_INT);
			$list->bindValue(':offset', $offset, PDO::PARAM_INT);
			$list->execute();
			return $list->fetchAll();
		} catch (\PDOException $e) {
			error_log("Erro em listParceiroPhotos: " . $e->getMessage());
			return 'error';
		}
	}

	public function getEventosCalendario($categoria)
	{
		try {
			$sql = "
				SELECT titulo, data_publicacao, texto
				FROM sc_posts
				WHERE usuario_exclusao IS NULL
				  AND status = 1
				  AND data_exclusao IS NULL
				  AND categoria = :categoria
				ORDER BY data_publicacao ASC
			";
			$stmt = $this->conn->prepare($sql);
			$stmt->bindParam(':categoria', $categoria, PDO::PARAM_INT);
			$stmt->execute();
			$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

			$eventos = [];
			foreach ($posts as $post) {
				$eventos[] = [
					'title' => $post['titulo'],
					'start' => date('Y-m-d', strtotime($post['data_publicacao'])), // formato ISO
					'dateBr' => date('d/m/Y', strtotime($post['data_publicacao'])), // formato BR para exibir
					'hour' => date('H:i', strtotime($post['data_publicacao'])),
					'description' => nl2br($post['texto']),
				];
			}

			return $eventos;
		} catch (\PDOException $e) {
			return [];
		}
	}


	// Métodos que usam $this->conn para fazer queries
	public function countPosts($type = 2)
	{
		try {
			$sql = "
            SELECT COUNT(post.id) AS total
            FROM sc_posts post
            INNER JOIN sc_posts_categorias cat ON post.categoria = cat.id
            WHERE post.usuario_exclusao IS NULL
            AND cat.classificacao = 1 
            AND post.status = 1 
            AND post.data_exclusao IS NULL
            AND post.data_publicacao <= NOW()
            AND post.categoria <> 7
			AND post.tipo = :tipo;
        ";

			$stmt = $this->conn->prepare($sql);
			$stmt->bindParam(':tipo', $type, PDO::PARAM_INT);
			$stmt->execute();

			$result = $stmt->fetch();
			return $result["total"];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPosts($ordenacao = 'data_publicacao DESC', $limit = '5')
	{
		try {
			$sql = "
				SELECT
					post.id as id,
					post.data_cadastro as cadastro,
					post.data_publicacao as cadastro,
					post.titulo as titulo,
					post.link as link,
					post.categoria as categoria,
					post.status as status,
					post.tags as tags,
					post.capa as capa,
					post.tipo as tipo
				FROM sc_posts as post
				INNER JOIN sc_posts_categorias cat ON post.categoria = cat.id
				WHERE post.usuario_exclusao IS NULL
				AND cat.classificacao = 1 
				AND post.status = 1 
				AND post.data_exclusao IS NULL
				AND post.data_publicacao <= NOW()
				AND cat.id <> 7
				AND post.tipo = 2
				ORDER BY $ordenacao
				LIMIT $limit
			";

			$stmt = $this->conn->prepare($sql);
			$stmt->execute();

			$result = $stmt->fetchAll();
			return $result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPostCategory($classificacao = '1')
	{
		try {
			$sql = "
            SELECT
                id AS codigo,
                nome
            FROM sc_posts_categorias 
            WHERE classificacao = :classificacao 
            AND status = 1
			and id <> 7
            ORDER BY nome ASC
        ";

			$stmt = $this->conn->prepare($sql);
			$stmt->bindValue(':classificacao', $classificacao, PDO::PARAM_INT);
			$stmt->execute();

			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Erro ao buscar categorias: " . $e->getMessage());
			return [];
		}
	}

	public function getPostaCategoryName($category)
	{
		$categoria = "";
		$categoria = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_posts_categorias.nome AS nome
					FROM sc_posts_categorias 
					WHERE sc_posts_categorias.id = " . $categoria . " 
				");
			$list->execute();
			$result = $list->fetchAll();

			return $result[0]["nome"];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	/* PAGINAS */

	public function checkPage($category)
	{
		$categoria = "";
		$categoria = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_posts_categorias.nome AS nome,
					sc_posts_categorias.classificacao AS classificacao,
					sc_posts_categorias.status AS status,
					sc_posts.capa
					FROM sc_posts_categorias 
						INNER JOIN sc_posts ON sc_posts.categoria = sc_posts_categorias.id
					WHERE sc_posts_categorias.id = " . $categoria . "
					AND sc_posts.status = 1 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function checkLink($categoria)
	{
		try {
			$sql = "SELECT link 
                FROM sc_posts 
                WHERE categoria = :categoria 
                AND usuario_exclusao IS NULL
                AND data_exclusao IS NULL 
                AND status = 1
                AND data_publicacao <= NOW()
                LIMIT 1";

			$stmt = $this->conn->prepare($sql);
			$stmt->bindParam(':categoria', $categoria, PDO::PARAM_INT);
			$stmt->execute();

			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch (\PDOException $e) {
			error_log("Erro em checkLink: " . $e->getMessage());
			return 'error';
		}
	}

	public function checkPost($post)
	{
		$post_id = "";
		$post_id = checkNumber($post);
		try {
			$list = $this->conn->prepare("
            SELECT 
                sc_posts.titulo AS titulo,
                sc_posts_categorias.nome AS categoria_nome,
                sc_posts.data_publicacao AS data_publicacao,
                sc_posts.capa AS capa,
                sc_posts.chamada AS chamada,
                sc_posts.texto AS texto,
                sc_posts.tags AS tags,
                sc_posts.galeria AS galeria,
                GROUP_CONCAT(DISTINCT tags_cat.nome SEPARATOR '||') AS tags_nomes,
                GROUP_CONCAT(DISTINCT tags_cat.id SEPARATOR ',') AS tags_ids
            FROM sc_posts 
            LEFT JOIN sc_posts_categorias 
                ON sc_posts.categoria = sc_posts_categorias.id
            LEFT JOIN sc_posts_categorias AS tags_cat 
                ON FIND_IN_SET(tags_cat.id, sc_posts.tags) > 0 
                AND tags_cat.classificacao = 3
            WHERE sc_posts.id = " . $post_id . " 
            AND sc_posts.usuario_exclusao IS NULL 
            AND sc_posts.data_exclusao IS NULL
            GROUP BY sc_posts.id
        ");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function buscarPostsHome($params, $offset = 0, $limit = 4)
	{
		try {
			$termo = isset($params['q']) ? trim($params['q']) : '';
			$categorias = $params['categorias'] ?? [];
			$subcategorias = $params['subcategorias'] ?? [];
			$ordem = $params['ordem'] ?? 'p.data_publicacao DESC';
			// valores vindos do AJAX
			$limit = (int)$limit;
			$offset = (int)$offset;

			// Buscar TODAS as categorias válidas (classificação 1)
			$todas_categorias = $this->listPostCategory(1);
			$categorias_ids = array_column($todas_categorias, 'codigo');

			$sql = "SELECT p.*,
						c.nome AS categoria_nome
					FROM sc_posts p
					INNER JOIN sc_posts_categorias c ON p.categoria = c.id AND c.classificacao = 1
					WHERE p.status = 1
					  AND p.data_exclusao IS NULL
						AND p.id NOT IN (
							SELECT tmp.id FROM (
								SELECT p2.id
								FROM sc_posts p2
								WHERE p2.status = 1
								AND p2.tipo = 2
								AND p2.data_exclusao IS NULL
								ORDER BY p2.data_publicacao DESC
								LIMIT 5
							) AS tmp)";

			$conditions = [];
			$bindings = [];

			// Filtro por categorias (se não informar, usa todas válidas)
			if (!empty($categorias) && is_array($categorias)) {
				$placeholders = implode(',', array_fill(0, count($categorias), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias as $cat) {
					$bindings[] = (int)$cat;
				}
			} else {
				if (count($categorias_ids) === 0) {
					return []; // sem categorias válidas
				}
				$placeholders = implode(',', array_fill(0, count($categorias_ids), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias_ids as $cat_id) {
					$bindings[] = (int)$cat_id;
				}
			}

			// Filtro por subcategorias (tags)
			if (!empty($subcategorias) && is_array($subcategorias)) {
				$placeholders = implode(',', array_fill(0, count($subcategorias), '?'));
				$conditions[] = "EXISTS (
					SELECT 1 FROM sc_posts_categorias t_sub
					WHERE FIND_IN_SET(t_sub.id, p.tags) > 0
					AND t_sub.id IN ($placeholders)
					AND t_sub.status = 1
				)";
				foreach ($subcategorias as $sub) {
					$bindings[] = (int)$sub;
				}
			}

			if (!empty($conditions)) {
				$sql .= " AND " . implode(" AND ", $conditions);
			}

			$sql .= " GROUP BY p.id";

			// Filtro de busca (usa HAVING porque GROUP BY foi usado)
			if ($termo !== '') {
				$like = '%' . $termo . '%';
				$sql .= " HAVING (
					p.titulo LIKE ?
					OR p.chamada LIKE ?
					OR p.texto LIKE ?
					OR COALESCE(GROUP_CONCAT(t.nome SEPARATOR ','), '') LIKE ?
				)";
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
			}

			$sql .= " ORDER BY $ordem
					  LIMIT ? OFFSET ?";

			$stmt = $this->conn->prepare($sql);

			// Bind dos filtros
			$pos = 1;
			foreach ($bindings as $value) {
				$paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
				$stmt->bindValue($pos++, $value, $paramType);
			}

			$stmt->bindValue($pos++, $limit, PDO::PARAM_INT);
			$stmt->bindValue($pos++, $offset, PDO::PARAM_INT);

			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			// Converter tags_array em array
			foreach ($result as &$post) {
				if (!empty($post['tags_array'])) {
					$post['tags_array'] = array_map('trim', explode(',', $post['tags_array']));
				} else {
					$post['tags_array'] = [];
				}
			}

			return $result;
		} catch (PDOException $e) {
			error_log("Erro ao buscar posts: " . $e->getMessage());
			return [];
		}
	}

	public function buscarPosts($params, $offset = 0, $limit = 4)
	{
		try {
			$termo = isset($params['q']) ? trim($params['q']) : '';
			$categorias = $params['categorias'] ?? [];
			$subcategorias = $params['subcategorias'] ?? [];
			$ordem = $params['ordem'] ?? 'p.data_publicacao DESC';
			// valores vindos do AJAX
			$limit = (int)$limit;
			$offset = (int)$offset;

			// Buscar TODAS as categorias válidas (classificação 1)
			$todas_categorias = $this->listPostCategory(1);
			$categorias_ids = array_column($todas_categorias, 'codigo');

			$sql = "SELECT 
						p.*,
						c.nome AS categoria_nome,
						GROUP_CONCAT(DISTINCT t.nome ORDER BY FIND_IN_SET(t.id, p.tags) SEPARATOR ',') AS tags_array
					FROM sc_posts p
					INNER JOIN sc_posts_categorias c ON p.categoria = c.id AND c.classificacao = 1
					LEFT JOIN sc_posts_categorias t 
						ON FIND_IN_SET(t.id, p.tags) > 0 
						AND t.classificacao = 3
						AND t.status = 1
					WHERE p.status = 1
					  AND p.data_publicacao < NOW()
					  AND p.data_exclusao IS NULL";

			$conditions = [];
			$bindings = [];

			// Filtro por categorias (se não informar, usa todas válidas)
			if (!empty($categorias) && is_array($categorias)) {
				$placeholders = implode(',', array_fill(0, count($categorias), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias as $cat) {
					$bindings[] = (int)$cat;
				}
			} else {
				if (count($categorias_ids) === 0) {
					return []; // sem categorias válidas
				}
				$placeholders = implode(',', array_fill(0, count($categorias_ids), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias_ids as $cat_id) {
					$bindings[] = (int)$cat_id;
				}
			}

			// Filtro por subcategorias (tags)
			if (!empty($subcategorias) && is_array($subcategorias)) {
				$placeholders = implode(',', array_fill(0, count($subcategorias), '?'));
				$conditions[] = "EXISTS (
					SELECT 1 FROM sc_posts_categorias t_sub
					WHERE FIND_IN_SET(t_sub.id, p.tags) > 0
					AND t_sub.id IN ($placeholders)
					AND t_sub.status = 1
				)";
				foreach ($subcategorias as $sub) {
					$bindings[] = (int)$sub;
				}
			}

			if (!empty($conditions)) {
				$sql .= " AND " . implode(" AND ", $conditions);
			}

			$sql .= " GROUP BY p.id";

			// Filtro de busca
			if ($termo !== '') {
				$like = '%' . $termo . '%';
				$sql .= " HAVING (
					p.titulo LIKE ?
					OR p.chamada LIKE ?
					OR p.texto LIKE ?
					OR COALESCE(GROUP_CONCAT(t.nome SEPARATOR ','), '') LIKE ?
				)";
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
			}

			$sql .= " ORDER BY $ordem
					  LIMIT ? OFFSET ?";

			$stmt = $this->conn->prepare($sql);

			// Bind dos filtros
			$pos = 1;
			foreach ($bindings as $value) {
				$paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
				$stmt->bindValue($pos++, $value, $paramType);
			}

			$stmt->bindValue($pos++, $limit, PDO::PARAM_INT);
			$stmt->bindValue($pos++, $offset, PDO::PARAM_INT);

			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

			// Converter tags_array em array
			foreach ($result as &$post) {
				if (!empty($post['tags_array'])) {
					$post['tags_array'] = array_map('trim', explode(',', $post['tags_array']));
				} else {
					$post['tags_array'] = [];
				}
			}

			return $result;
		} catch (PDOException $e) {
			error_log("Erro ao buscar posts: " . $e->getMessage());
			return [];
		}
	}


	public function contarPostsBusca($params)
	{
		try {
			$termo = isset($params['q']) ? trim($params['q']) : '';
			$categorias = $params['categorias'] ?? [];
			$subcategorias = $params['subcategorias'] ?? [];

			// Buscar TODAS as categorias válidas (classificacao 1)
			$todas_categorias = $this->listPostCategory(1);
			$categorias_ids = array_column($todas_categorias, 'codigo');

			$sql = "SELECT COUNT(DISTINCT p.id) as total
                FROM sc_posts p
                INNER JOIN sc_posts_categorias post_cat ON p.categoria = post_cat.id AND post_cat.classificacao = 1
                LEFT JOIN sc_posts_categorias posts_cate ON FIND_IN_SET(posts_cate.id, p.tags) > 0 AND posts_cate.classificacao = 3 AND posts_cate.status = 1
                WHERE p.status = 1
                  AND p.data_exclusao IS NULL";

			$conditions = [];
			$bindings = [];

			// Filtro por categorias (específico ou todas válidas)
			if (!empty($categorias) && is_array($categorias)) {
				$placeholders = implode(',', array_fill(0, count($categorias), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias as $cat) {
					$bindings[] = (int)$cat;
				}
			} else {
				if (count($categorias_ids) === 0) {
					return 0; // sem categorias válidas
				}
				$placeholders = implode(',', array_fill(0, count($categorias_ids), '?'));
				$conditions[] = "p.categoria IN ($placeholders)";
				foreach ($categorias_ids as $cat_id) {
					$bindings[] = (int)$cat_id;
				}
			}

			// Filtro por subcategorias (se informado)
			if (!empty($subcategorias) && is_array($subcategorias)) {
				$placeholders = implode(',', array_fill(0, count($subcategorias), '?'));
				$conditions[] = "EXISTS (
                SELECT 1 FROM sc_posts_categorias t_sub
                WHERE FIND_IN_SET(t_sub.id, p.tags) > 0
                AND t_sub.id IN ($placeholders)
                AND t_sub.status = 1
            )";
				foreach ($subcategorias as $sub) {
					$bindings[] = (int)$sub;
				}
			}

			// Filtro de busca (título, chamada, texto ou nome da tag)
			if ($termo !== '') {
				$like = '%' . $termo . '%';
				$conditions[] = "(p.titulo LIKE ? OR p.chamada LIKE ? OR p.texto LIKE ? OR COALESCE(posts_cate.nome, '') LIKE ?)";
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
				$bindings[] = $like;
			}

			if (!empty($conditions)) {
				$sql .= " AND " . implode(" AND ", $conditions);
			}

			$stmt = $this->conn->prepare($sql);

			// Bind dos parâmetros (ordem importa)
			foreach ($bindings as $index => $value) {
				$paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
				$stmt->bindValue($index + 1, $value, $paramType);
			}

			$stmt->execute();
			$result = $stmt->fetch(PDO::FETCH_ASSOC);

			return (int)($result['total'] ?? 0);
		} catch (PDOException $e) {
			error_log("Erro ao contar posts: " . $e->getMessage());
			return 0;
		}
	}


	public function listConvCat()
	{
		try {
			$list = $this->conn->prepare("
					select 
					scc.id as codigo,
					scc.nome as titulo
					from sc_convencoes_categorias scc 
					where scc.status = 1
					order by scc.nome ASC
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function countConvNews($categories = '')
	{
		try {
			$sql = "SELECT COUNT(id) AS total FROM sc_convencoes
						WHERE usuario_exclusao IS NULL 
						AND data_exclusao IS NULL 
						AND status = 1 
						AND data_publicacao <= NOW()";

			if (!empty($categories)) {
				$sql .= " AND categoria IN (" . $this->conn->quote($categories) . ")";
			}

			$list = $this->conn->prepare($sql);
			$list->execute();
			$result = $list->fetch();

			return $result['total'];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listConvNews($categories, $field_order, $offset, $limit)
	{
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_convencoes.id AS id, 
					sc_convencoes.data_publicacao AS data_publicacao, 
					sc_convencoes.titulo AS titulo,
					sc_convencoes.link AS link
					FROM sc_convencoes 
					WHERE sc_convencoes.usuario_exclusao IS NULL 
					AND sc_convencoes.data_exclusao IS NULL 
					AND sc_convencoes.status = 1 
					AND sc_convencoes.categoria IN (" . $categories . ") 
					AND sc_convencoes.data_publicacao <= NOW()
					ORDER BY sc_convencoes." . $field_order . "
					LIMIT " . $offset . ", " . $limit . " 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function checkConvenio($conv)
	{
		if ($conv === 'all') {
			// Retorna todas as categorias ativas
			try {
				$list = $this->conn->prepare("
                SELECT id, nome 
                FROM sc_convenios_categorias 
                WHERE status = 1
                ORDER BY nome ASC
            ");
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		} else {
			// Sua implementação atual para uma categoria específica
			$conv_id = checkNumber($conv);
			try {
				$list = $this->conn->prepare("
                SELECT id, nome 
                FROM sc_convenios_categorias 
                WHERE id = :conv_id 
                AND status = 1
            ");
				$list->bindParam(':conv_id', $conv_id, PDO::PARAM_INT);
				$list->execute();
				return $list->fetchAll();
			} catch (\PDOException $e) {
				return 'error';
			}
		}
	}

	public function listConvenio($category)
	{
		$list_result = [];

		try {
			if ($category === 'all' || $category === 0) {
				// Busca todos os convênios ativos
				$sql = "
                SELECT
                    conv.titulo,
                    conv.texto,
                    conv.data_publicacao,
					cat.nome as categoria,
                    conv.capa
                FROM sc_convenios conv
				INNER JOIN sc_convenios_categorias cat ON conv.categoria = cat.id
                WHERE conv.usuario_exclusao IS NULL
                AND conv.data_exclusao IS NULL
                AND conv.data_publicacao <= NOW()
                ORDER BY conv.data_publicacao DESC, conv.id DESC
				";
				$list = $this->conn->prepare($sql);
			} else {
				// Sanitiza a categoria
				$categoria = checkNumber($category);

				$sql = "
                SELECT
                    conv.titulo,
                    conv.texto,
                    conv.data_publicacao,
					cat.nome as categoria,
                    conv.capa
                FROM sc_convenios conv
				INNER JOIN sc_convenios_categorias cat ON conv.categoria = cat.id
                WHERE conv.usuario_exclusao IS NULL
                AND conv.data_exclusao IS NULL
                AND categoria IN (" . $categoria . ")
                AND conv.data_publicacao <= NOW()
                ORDER BY conv.data_publicacao DESC, conv.id DESC
            ";
				$list = $this->conn->prepare($sql);
			}

			$list->execute();
			$list_result = $list->fetchAll();
			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPageContent($category)
	{
		$categoria = "";
		$categoria = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_posts.texto AS texto,
					sc_posts.capa AS capa,
					sc_posts.galeria AS galeria
					FROM sc_posts 
					WHERE sc_posts.usuario_exclusao IS NULL
					AND sc_posts.data_exclusao IS NULL 
					AND sc_posts.categoria = " . $categoria . " 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPhotoGallery($category)
	{
		$post = "";
		$post = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_posts_fotos.arquivo AS arquivo,
					sc_posts_fotos.legenda AS legenda
					FROM sc_posts_fotos 
					WHERE sc_posts_fotos.post = " . $post . " 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function countPagePosts($categories)
	{
		if (!is_array($categories)) {
			$categories = [$categories];
		}

		$categories = array_map('checkNumber', $categories);
		$categories = array_filter($categories);

		if (empty($categories)) {
			return 'error';
		}

		try {
			$placeholders = implode(',', array_fill(0, count($categories), '?'));
			$sql = "SELECT COUNT(id) AS total FROM sc_posts 
					WHERE usuario_exclusao IS NULL 
					AND status = 1 
					AND data_exclusao IS NULL 
					AND categoria IN ($placeholders)
					AND data_publicacao <= NOW()";

			$stmt = $this->conn->prepare($sql);
			$stmt->execute($categories);
			return $stmt->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPagePosts($categories, $order, $offset, $limit)
	{
		if (!is_array($categories)) {
			$categories = [$categories];
		}

		$categories = array_map('checkNumber', $categories);
		$categories = array_filter($categories);

		if (empty($categories)) {
			return 'error';
		}

		try {
			$placeholders = implode(',', array_fill(0, count($categories), '?'));
			$sql = "SELECT id, titulo, categoria, chamada, capa, texto, data_publicacao, url, link 
					FROM sc_posts 
					WHERE usuario_exclusao IS NULL 
					AND status = 1 
					AND data_exclusao IS NULL 
					AND categoria IN ($placeholders)
					AND data_publicacao <= NOW()
					ORDER BY " . $this->sanitizeOrderField($order) . "
					LIMIT ?, ?";

			$stmt = $this->conn->prepare($sql);
			$params = array_merge($categories, [$offset, $limit]);
			$stmt->execute($params);
			return $stmt->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function countPageNews($categories = '')
	{
		try {
			$sql = "SELECT COUNT(id) AS total FROM sc_informativos 
						WHERE usuario_exclusao IS NULL 
						AND data_exclusao IS NULL 
						AND status = 1 
						AND data_publicacao <= NOW()";

			if (!empty($categories)) {
				$sql .= " AND categoria IN (" . $this->conn->quote($categories) . ")";
			}

			$list = $this->conn->prepare($sql);
			$list->execute();
			$result = $list->fetch();

			return $result['total'];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listPageNews($categories, $field_order, $offset, $limit)
	{
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_informativos.id AS id, 
					sc_informativos.data_publicacao AS data_publicacao, 
					sc_informativos.titulo AS titulo,
					sc_informativos.link AS link,
					sc_informativos.capa AS capa
					FROM sc_informativos 
					WHERE sc_informativos.usuario_exclusao IS NULL 
					AND sc_informativos.data_exclusao IS NULL 
					AND sc_informativos.status = 1 
					AND sc_informativos.categoria IN (" . $categories . ") 
					AND sc_informativos.data_publicacao <= NOW()
					ORDER BY sc_informativos." . $field_order . "
					LIMIT " . $offset . ", " . $limit . " 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listInfoCat()
	{
		try {
			$list = $this->conn->prepare("
					select 
					sic.id as codigo,
					sic.nome as titulo
					from sc_informativos_categorias sic 
					where sic.status = 1
					order by sic.ordem asc, sic.data_cadastro DESC
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listInformativos($category = '', $status = 1, $order = 'data_publicacao DESC', $limit = 12)
	{
		try {
			$sql = "SELECT 
					id, 
					data_publicacao, 
					titulo,
					link,
					capa,
					categoria
					FROM sc_informativos 
					WHERE usuario_exclusao IS NULL 
					AND data_exclusao IS NULL 
					AND status = :status 
					AND data_publicacao <= NOW()";

			if (!empty($category)) {
				$sql .= " AND categoria IN (" . $this->conn->quote($category) . ")";
			}

			$sql .= " ORDER BY " . $order . " LIMIT " . (int)$limit;

			$list = $this->conn->prepare($sql);
			$list->bindParam(':status', $status, PDO::PARAM_INT);
			$list->execute();

			return $list->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function getInfoCategoryName($category)
	{
		$categoria = "";
		$categoria = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_informativos_categorias.nome AS nome
					FROM sc_informativos_categorias 
					WHERE sc_informativos_categorias.id = " . $categoria . " 
				");
			$list->execute();
			$result = $list->fetchAll();

			return $result[0]["nome"];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	// Helper method to sanitize order field
	private function sanitizeOrderField($field)
	{
		$allowed_fields = ['data_publicacao', 'titulo']; // Campos permitidos
		$allowed_directions = ['ASC', 'DESC']; // Direções permitidas

		$parts = explode(' ', trim($field));

		$column = $parts[0] ?? '';
		$direction = strtoupper($parts[1] ?? 'DESC'); // padrão DESC

		if (in_array($column, $allowed_fields) && in_array($direction, $allowed_directions)) {
			return "$column $direction";
		}

		return 'data_publicacao DESC'; // padrão seguro
	}

	public function getLastVideos($limit = 4)
	{
		try {
			$query = $this->conn->prepare("
            SELECT vid.id, vid.data_publicacao, vid.titulo, vid.embed, vid.status, cat.status as cat_status, vid.data_exclusao FROM sc_videos vid
				INNER JOIN sc_videos_categorias cat ON vid.categoria = cat.id
			WHERE cat.status = 1
			AND vid.status = 1
			AND vid.data_exclusao IS null
			AND vid.data_publicacao <= NOW()
            ORDER BY vid.data_publicacao DESC
			LIMIT :limit
        ");
			$query->bindParam(':limit', $limit, PDO::PARAM_INT);
			$query->execute();
			return $query->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function getVideoCategoriesWithCount()
	{
		try {
			$query = $this->conn->prepare("
            SELECT cat.id, cat.nome, COUNT(vid.id) as total_videos
            FROM sc_videos_categorias cat
            LEFT JOIN sc_videos vid ON cat.id = vid.categoria AND vid.status = 1 
                AND vid.usuario_exclusao IS NULL 
                AND vid.data_exclusao IS NULL
                AND vid.data_publicacao <= NOW()
			where cat.status = 1
            GROUP BY cat.id
            ORDER BY cat.nome ASC
        ");
			$query->execute();
			return $query->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function getVideoCategoryById($id)
	{
		try {
			$query = $this->conn->prepare("
            SELECT * FROM sc_videos_categorias 
            WHERE id = :id
        ");
			$query->bindParam(':id', $id, PDO::PARAM_INT);
			$query->execute();
			return $query->fetch();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function countVideosByCategory($category_id)
	{
		try {
			$query = $this->conn->prepare("
            SELECT COUNT(vid.id) as total 
            FROM sc_videos vid
            WHERE vid.categoria = :category_id 
            AND vid.status = 1
            AND vid.usuario_exclusao IS NULL
            AND vid.data_exclusao IS NULL
            AND vid.data_publicacao <= NOW()
        ");
			$query->bindParam(':category_id', $category_id, PDO::PARAM_INT);
			$query->execute();
			$result = $query->fetch();
			return $result['total'];
		} catch (\PDOException $e) {
			return 0;
		}
	}

	public function getVideosByCategory($category_id, $order = "data_publicacao DESC", $limit = 12, $offset = 0)
	{
		try {
			$query = $this->conn->prepare("
            SELECT vid.id, vid.titulo, vid.data_publicacao, vid.embed
            FROM sc_videos vid
				INNER JOIN sc_videos_categorias cat on vid.categoria = cat.id
            WHERE vid.categoria = :category_id
			and cat.status = 1
            AND vid.status = 1
            AND vid.usuario_exclusao IS NULL
            AND vid.data_exclusao IS NULL
            AND vid.data_publicacao <= NOW()
            ORDER BY " . $order . "
            LIMIT :limit OFFSET :offset
        ");
			$query->bindParam(':category_id', $category_id, PDO::PARAM_INT);
			$query->bindParam(':limit', $limit, PDO::PARAM_INT);
			$query->bindParam(':offset', $offset, PDO::PARAM_INT);
			$query->execute();
			return $query->fetchAll();
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function countImgs()
	{
		try {
			$list = $this->conn->prepare("
            SELECT COUNT(id) AS total
            FROM sc_galerias 
            WHERE usuario_exclusao IS NULL 
            AND status = 1
            AND categoria = 1 
            AND data_exclusao IS NULL 
            AND data_publicacao <= NOW()
        ");
			$list->execute();
			$result = $list->fetch();
			return $result['total']; // Retorna direto o número
		} catch (\PDOException $e) {
			error_log("Erro em countImgs: " . $e->getMessage());
			return 0; // Retorna 0 em caso de erro
		}
	}

	public function listImgs($order = "data_publicacao DESC", $limit = 12, $offset = 0)
	{
		try {
			$list = $this->conn->prepare("
            SELECT
                id, 
                titulo, 
                link, 
                capa, 
                data_publicacao
            FROM sc_galerias 
            WHERE usuario_exclusao IS NULL
            AND categoria = 1
            AND data_exclusao IS NULL 
            AND data_publicacao <= NOW() 
            ORDER BY " . $order . "
            LIMIT :limit OFFSET :offset
        ");
			$list->bindValue(':limit', $limit, PDO::PARAM_INT);
			$list->bindValue(':offset', $offset, PDO::PARAM_INT);
			$list->execute();
			return $list->fetchAll();
		} catch (\PDOException $e) {
			error_log("Erro em listImgs: " . $e->getMessage());
			return []; // Retorna array vazio em caso de erro
		}
	}

	// GALERIAS
	public function listGalleryPhotos($gallery_id, $limit = 12, $offset = 0)
	{
		$id = checkNumber($gallery_id);
		try {
			$list = $this->conn->prepare("
            SELECT
            id, 
            arquivo, 
            legenda
            FROM sc_galerias_fotos
            WHERE galeria = :gallery_id
            ORDER BY id DESC
            LIMIT :limit OFFSET :offset
        ");
			$list->bindValue(':gallery_id', $id, PDO::PARAM_INT);
			$list->bindValue(':limit', $limit, PDO::PARAM_INT);
			$list->bindValue(':offset', $offset, PDO::PARAM_INT);
			$list->execute();
			return $list->fetchAll();
		} catch (\PDOException $e) {
			error_log("Erro em listGalleryPhotos: " . $e->getMessage());
			return 'error';
		}
	}

	public function countGalleryPhotos($gallery_id)
	{
		$id = checkNumber($gallery_id);
		try {
			$list = $this->conn->prepare("
            SELECT COUNT(id) AS total
            FROM sc_galerias_fotos
            WHERE galeria = :gallery_id
        ");
			$list->bindValue(':gallery_id', $id, PDO::PARAM_INT);
			$list->execute();
			$result = $list->fetch();
			return $result['total'];
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function checkGaleria($galeria)
	{
		$galeria_id = "";
		$galeria_id = checkNumber($galeria);
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_galerias.titulo AS titulo
					FROM sc_galerias 
					WHERE sc_galerias.id = " . $galeria_id . " 
					AND sc_galerias.usuario_exclusao IS NULL 
					AND sc_galerias.data_exclusao IS NULL
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function checkPopup()
	{
		try {
			$list = $this->conn->prepare("
				SELECT id, titulo, texto 
							FROM sc_popups 
							WHERE status = 1
							AND data_publicacao <= NOW()
							AND NOW() BETWEEN data_inicio AND data_fim
							AND data_exclusao IS NULL 
							AND usuario_exclusao IS NULL
							ORDER BY data_inicio DESC
							LIMIT 1
				");

			$list->execute();

			$list_result = $list->fetch(PDO::FETCH_ASSOC);

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function listBanners($category)
	{
		$categoria = "";
		$categoria = checkNumber($category);
		try {
			$list = $this->conn->prepare("
					select 
					sb.capa as capa,
					sb.link as link
					from sc_banners sb 
					where sb.categoria = 1
					and sb.status = 1
					and sb.data_publicacao <= NOW() 
					and sb.usuario_exclusao is null 
					and sb.data_exclusao is null 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function contaHomologacaoFeriados($mes)
	{
		$mes_atu = "";
		$mes_atu = $mes;
		try {
			$list = $this->conn->prepare("
					SELECT COUNT(sc_homologacao_feriado.id) AS total
					FROM sc_homologacao_feriado 
					WHERE sc_homologacao_feriado.mes = '" . $mes_atu . "' 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function homologacaoFeriados($mes)
	{
		$mes_atu = "";
		$mes_atu = $mes;
		try {
			$list = $this->conn->prepare("
					SELECT 
					sc_homologacao_feriado.nome AS nome,
					sc_homologacao_feriado.dia AS dia,
					sc_homologacao_feriado.mes AS mes
					FROM sc_homologacao_feriado 
					WHERE sc_homologacao_feriado.mes = '" . $mes_atu . "'
					ORDER BY sc_homologacao_feriado.dia ASC 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function contaHomologacaoFeriadosDia($dia, $mes)
	{
		$dia_atu = "";
		$dia_atu = $dia;

		$mes_atu = "";
		$mes_atu = $mes;
		try {
			$list = $this->conn->prepare("
					SELECT COUNT(sc_homologacao_feriado.id) AS total
					FROM sc_homologacao_feriado 
					WHERE sc_homologacao_feriado.dia = '" . $dia_atu . "' 
					AND sc_homologacao_feriado.mes = '" . $mes_atu . "' 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function contaHomologacao($dia, $hora)
	{
		$dia_atu = "";
		$dia_atu = $dia;

		$hora_atu = "";
		$hora_atu = $hora;
		try {
			$list = $this->conn->prepare("
					SELECT COUNT(sc_homologacao.id) AS total
					FROM sc_homologacao 
					WHERE sc_homologacao.dia = '" . $dia_atu . "' 
					AND sc_homologacao.hora = '" . $hora_atu . "' 
					AND sc_homologacao.status = 'A'
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function addHomologacao($empresa, $cnpj, $contato, $fone, $email, $empregado, $dia, $hora)
	{
		try {
			$sql = "INSERT INTO sc_homologacao 
            (empresa, cnpj, contato, fone, email, empregado, dia, hora, status, data_exc) 
            VALUES 
            (:empresa, :cnpj, :contato, :fone, :email, :empregado, :dia, :hora, 'A', NOW())";
			$stmt = $this->conn->prepare($sql);
			$stmt->bindParam(':empresa', $empresa);
			$stmt->bindParam(':cnpj', $cnpj);
			$stmt->bindParam(':contato', $contato);
			$stmt->bindParam(':fone', $fone);
			$stmt->bindParam(':email', $email);
			$stmt->bindParam(':empregado', $empregado);
			$stmt->bindParam(':dia', $dia);
			$stmt->bindParam(':hora', $hora);
			$stmt->execute();
			return $this->conn->lastInsertId();
		} catch (\PDOException $e) {
			error_log("Erro ao inserir homologação: " . $e->getMessage());
			return 'error';
		}
	}

	public function addCompany($email_empresa, $razao, $nome_fantasia, $cnpj, $endereco_empresa, $cep_empresa, $bairro_empresa, $cidade_empresa, $estado_empresa, $telefone, $ramo, $contato)
	{
		try {
			$insert = $this->conn->prepare("
					INSERT INTO sc_empresas SET
					email = '" . $email_empresa . "',  
					razao = '" . $razao . "',  
					nome_fantasia = '" . $nome_fantasia . "',  
					cnpj = '" . $cnpj . "',  
					endereco = '" . $endereco_empresa . "',  
					cep = '" . $cep_empresa . "',  
					bairro = '" . $bairro_empresa . "',  
					cidade = '" . $cidade_empresa . "',  
					estado = '" . $estado_empresa . "',  
					fone = '" . $telefone . "',  
					ramo = '" . $ramo . "',  
					contato = '" . $contato . "',
					status = 'B'
				");
			$insert->execute();
			$id = $this->conn->lastInsertId();

			return $id;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function selCargos()
	{
		try {
			$list = $this->conn->prepare("
					select 
					scc.id as codigo,
					scc.nome as nome
					from sc_curriculos_cargo scc 
					order by scc.nome ASC
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function selCurriculum($cargo)
	{
		try {
			$list = $this->conn->prepare("
					select 
					sc.id as codigo,
					UPPER(sc.nome) as nome,
					sc.cidade as cidade, 
					sc.estado as estado, 
					sc.disponibilidade as disponibilidade, 
					sc.grau as grau 
					from sc_curriculos sc 
					where sc.cargo = " . $cargo . "
					order by sc.nome asc 
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function addCurriculum($nome, $email, $cidade, $estado, $trabalha, $estuda, $inclusao, $cargo, $tipo, $disponibilidade, $grau, $idiomas, $experiencia, $formacao, $cursos, $conhecimento)
	{
		try {
			$insert = $this->conn->prepare("
					INSERT INTO sc_curriculos SET
					nome = '" . $nome . "',  
					email = '" . $email . "',  
					cidade = '" . $cidade . "',  
					estado = '" . $estado . "',  
					trabalha = " . $trabalha . ",  
					estuda = " . $estuda . ",  
					inclui = " . $inclusao . ",  
					cargo = " . $cargo . ",  
					tipo_curriculo = '" . $tipo . "',  
					disponibilidade = '" . $disponibilidade . "',  
					grau = '" . $grau . "',  
					idiomas = '" . $idiomas . "',  
					experiencia = '" . $experiencia . "',
					formacao = '" . $formacao . "',
					cursos = '" . $cursos . "',
					conhecimentos = '" . $conhecimento . "', 
					data_inclusao = '" . date("Y-m-d H:i:s") . "'
				");
			$insert->execute();
			$id = $this->conn->lastInsertId();

			return $id;
		} catch (\PDOException $e) {
			echo $e;
			die();
			return 'error';
		}
	}

	public function checkCompany($email)
	{
		try {
			$list = $this->conn->prepare("
					select 
					se.id as codigo,
					se.email as email,
					se.nome_fantasia as nome_fantasia 
					from sc_empresas se 
					where se.email = '" . $email . "' 
					and se.status = 'A'
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function logCompany($password)
	{
		try {
			$list = $this->conn->prepare("
					select
					sep.id as codigo
					from sc_empresas_passw sep 
					where sep.passw = '" . $password . "'
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}

	public function showCurriculum($curriculum_id)
	{
		try {
			$list = $this->conn->prepare("
					select 
					UPPER(sc.nome) as nome,
					sc.email as email,
					sc.cidade as cidade,
					sc.estado as estado,
					if (sc.trabalha = 0, 'Não', 'Sim') as trabalha, 
					if (sc.estuda = 0, 'Não', 'Sim') as estuda, 
					if (sc.inclui = 0, 'Não', 'Sim') as inclui, 
					scc.nome as cargo,
					if (sc.tipo_curriculo = 1, 'Profissional', 'Estágio') as tipo_curriculo,
					sc.disponibilidade as disponibilidade,
					sc.grau as grau,
					sc.idiomas as idiomas,
					sc.experiencia as experiencia,
					sc.formacao as formacao,
					sc.cursos as cursos,
					sc.conhecimentos as conhecimentos
					from sc_curriculos sc 
					inner join sc_curriculos_cargo scc on sc.cargo = scc.id 
					where sc.id = " . $curriculum_id . "
				");
			$list->execute();
			$list_result = $list->fetchAll();

			return $list_result;
		} catch (\PDOException $e) {
			return 'error';
		}
	}
}

function sanitizeTexto($texto)
{
	// 1. Remove todas as tags <img>
	$textoLimpo = preg_replace('/<img[^>]+>/i', '', $texto);
	// 2. Remove tags vazias (p, div, span) que só contêm espaços, &nbsp; ou <br>
	$textoLimpo = preg_replace('/<(p|div|span)[^>]*>(\s|&nbsp;|<br>)*<\/\1>/i', '', $textoLimpo);
	// 3. Remove parágrafos vazios remanescentes (caso algum escape da regex)
	$textoLimpo = str_replace(['<p></p>', '<p> </p>', '<p>&nbsp;</p>'], '', $textoLimpo);

	return $textoLimpo;
}
