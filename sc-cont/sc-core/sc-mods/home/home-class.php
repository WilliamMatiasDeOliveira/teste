<?php

	class Home extends Core {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function countPosts() {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total 
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				WHERE sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL 
				AND sc_posts_categorias.classificacao = 1
			");
			$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			return $check_result["total"];
		}

		public function countActivePosts() {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total  
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				WHERE sc_posts.status = 1
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL
				AND sc_posts_categorias.classificacao = 1
			");
			$check->execute();
			$check_result = $check->fetch();

			return $check_result["total"];
		}

		public function countInactivePosts() {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total 
				FROM sc_posts
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id 
				WHERE sc_posts.status = 2
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL
				AND sc_posts_categorias.classificacao = 1
			");
			$check->bindParam('categoria', $categoria, PDO::PARAM_INT);
			$check->execute();
			$check_result = $check->fetch();

			return $check_result["total"];
		}						

		public function countMainPosts() {
			$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total 
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id 
				WHERE sc_posts.tipo = 2
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL
				AND sc_posts_categorias.classificacao = 1
			");
			$check->execute();
			$check_result = $check->fetch();

			return $check_result["total"];
		}

		public function countPages() {

			$check = $this->conn->prepare("
				SELECT 
				COUNT(sc_posts.id) AS total 
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				WHERE sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL 
				AND sc_posts_categorias.classificacao = 2 
			");
			$check->execute();
			$check_result = $check->fetch();

			return $check_result["total"];
		}

		public function getYearPosts() {
			$result_ano 	= "";
			$result_valor 	= "";
			$result 		= array();

			$check = $this->conn->prepare("
				SELECT 
				YEAR(sc_posts.data_cadastro) AS ano, 
				COUNT(sc_posts.id) AS valor
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				WHERE sc_posts.data_cadastro >= NOW() - INTERVAL 9 YEAR 
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL 
				AND sc_posts_categorias.classificacao = 1
				GROUP BY ano
				ORDER BY ano DESC
			");
			$check->execute();
			$check_results = $check->fetchAll();
			foreach ($check_results as $row) {
				if ($result_ano == "") {
					$result_ano = $row["ano"];
				} else {
					$result_ano = $result_ano . ", " . $row["ano"];
				}
				if ($result_valor == "") {
					$result_valor = $row["valor"];
				} else {
					$result_valor = $result_valor . ", " . $row["valor"];
				}

			}
			$result[0] = $result_ano;
			$result[1] = $result_valor;
			return $result;
		}

		public function getMonthPosts() {
			$result_mes 	= "";
			$result_valor 	= "";			
			$result 		= array();

			$check = $this->conn->prepare("
				SELECT 
				YEAR(NOW()) AS ano,
				MONTH(sc_posts.data_cadastro) AS mes, 
				CASE
					WHEN MONTH(sc_posts.data_cadastro) = 1  THEN 'Jan'
					WHEN MONTH(sc_posts.data_cadastro) = 2  THEN 'Fev'
					WHEN MONTH(sc_posts.data_cadastro) = 3  THEN 'Mar'
					WHEN MONTH(sc_posts.data_cadastro) = 4  THEN 'Abr'
					WHEN MONTH(sc_posts.data_cadastro) = 5  THEN 'Mai'
					WHEN MONTH(sc_posts.data_cadastro) = 6  THEN 'Jun'
					WHEN MONTH(sc_posts.data_cadastro) = 7  THEN 'Jul'
					WHEN MONTH(sc_posts.data_cadastro) = 8  THEN 'Ago'
					WHEN MONTH(sc_posts.data_cadastro) = 9  THEN 'Set'
					WHEN MONTH(sc_posts.data_cadastro) = 10 THEN 'Out'
					WHEN MONTH(sc_posts.data_cadastro) = 11 THEN 'Nov'
					WHEN MONTH(sc_posts.data_cadastro) = 12 THEN 'Dez'
				END AS mes_nome,
				COUNT(sc_posts.id) AS valor
				FROM sc_posts 
				LEFT JOIN sc_posts_categorias ON sc_posts.categoria = sc_posts_categorias.id
				WHERE YEAR(sc_posts.data_cadastro) = YEAR(NOW())
				AND sc_posts.usuario_exclusao IS NULL
				AND sc_posts.data_exclusao IS NULL 
				AND sc_posts_categorias.classificacao = 1 
				GROUP BY mes
				ORDER BY mes ASC
			");
			$check->execute();
			$check_results = $check->fetchAll();
			foreach ($check_results as $row) {
				if ($result_mes == "") {
					$result_mes = "\"".$row["mes_nome"]."\"";
				} else {
					$result_mes = $result_mes . ", " . "\"".$row["mes_nome"]."\"";
				}
				if ($result_valor == "") {
					$result_valor = $row["valor"];
				} else {
					$result_valor = $result_valor . ", " . $row["valor"];
				}

			}
			$result[0] = $result_mes;
			$result[1] = $result_valor;
			return $result;
		}						

	}

?>