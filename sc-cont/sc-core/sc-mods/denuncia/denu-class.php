<?php

class Denuncia extends Core
{
	private $conn;

	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}

	public function listDenuncia()
	{
		$columns = array(
			0  => 'empresa',
			1  => 'id',
			2  => 'assunto',
			3  => 'data'
		);

		$query = "
				SELECT
				sc_denuncia.id,
				sc_denuncia.empresa,
				sc_denuncia.assunto,
				sc_denuncia.data_denuncia AS data
				FROM sc_denuncia
				GROUP BY sc_denuncia.id
			";

		if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
			$query .= " AND (
		            sc_denuncia.empresa LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_denuncia.assunto LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR
		            DATE_FORMAT(CAST(sc_denuncia.data_denuncia AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%')
		            )
		        ";
		}

		if (isset($_POST["order"])) {
			$query .= ' ORDER BY ' . $columns[$_POST['order']['0']['column']] . ' ' . $_POST['order']['0']['dir'] . '';
		} else {
			$query .= ' ORDER BY sc_denuncia.id DESC ';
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
			$sub_array[] = $row["id"];
			$sub_array[] = "<a href=denu-view.php?id=" . $row["id"] . ">" . $row["empresa"] . "</a>";
			$sub_array[] = $row["assunto"];
			$sub_array[] = Core::convertFullDate($row["data"]);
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

	public function listDenunciaId($id)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_denuncia 
				WHERE id = :id
			");
		$check->bindParam('id', $id, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 1) {
			try {
				$list = $this->conn->prepare("
					SELECT	
                    id, 
                    empresa,
                    assunto,  
                    denuncia,
					data_denuncia
					FROM sc_denuncia 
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
}
