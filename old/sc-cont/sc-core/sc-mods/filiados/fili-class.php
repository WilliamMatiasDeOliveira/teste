<?php

class Filiado extends Core
{
	private $conn;

	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}


	// Helper dentro da classe
	private function helper($valor)
	{
		if (!isset($valor)) return null;
		$v = trim($valor);
		return ($v === '') ? null : $v;
	}

	public function editFiliados(array $data)
	{

		try {

			if (empty($data['id'])) {
				return 'notfound';
			}


			$this->conn->beginTransaction();

			$sql = "
            UPDATE sc_filiados SET
                nome = :nome,
						nascimento = :nascimento, 
						cpf = :cpf,
						tel_celular = :tel_celular,
						cep = :cep,
						endereco = :endereco,
						numero = :numero,
						complemento = :complemento,
						cidade = :cidade,
						bairro = :bairro,
						estado = :estado,
						email = :email,
						empresa = :empresa,
						admissao = :admissao,
						cep_empresa = :cep_empresa,
						endereco_empresa = :endereco_empresa,
						cidade_empresa = :cidade_empresa,
						data_filiacao = :data_filiacao
						WHERE id = :codigo
            WHERE id = :id
        ";

			$stmt = $this->conn->prepare($sql);

			$stmt->execute($data);
			$this->conn->commit();

			return true;
		} catch (PDOException $e) {

			if ($this->conn->inTransaction()) {
				$this->conn->rollBack();
			}

			error_log($e->getMessage());

			return 'error';
		}
	}

	public function listFiliados()
	{
		$columns = array(
			0  => 'nome',
			1  => 'cpf',
			2  => 'nascimento',
			3  => 'cidade',
			4  => 'data'
		);

		$query = "
				SELECT
				sc_filiados.id,
				sc_filiados.nome AS nome,
				sc_filiados.cpf AS cpf,
				sc_filiados.nascimento AS nascimento,
				sc_filiados.cidade AS cidade,
				sc_filiados.data_filiacao AS data
				FROM sc_filiados
				GROUP BY sc_filiados.id
			";

		if (isset($_POST["search"]['value']) && $_POST["search"]['value'] != "") {
			$query .= " AND (
		            sc_filiados.nome LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR 
		            sc_filiados.cpf LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR
		            sc_filiados.cidade LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%') OR
		            DATE_FORMAT(CAST(sc_filiados.data_filiacao AS DATE), '%d/%m/%Y') LIKE CONCAT('%', '" . $_POST['search']['value'] . "', '%')
		            )
		        ";
		}

		if (isset($_POST["order"])) {
			$query .= ' ORDER BY ' . $columns[$_POST['order']['0']['column']] . ' ' . $_POST['order']['0']['dir'] . '';
		} else {
			$query .= ' ORDER BY sc_filiados.id DESC ';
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
			$sub_array[] = "<a href=fili-edit.php?id=" . $row["id"] . ">" . $row["nome"] . "</a>";
			$sub_array[] = $row["cpf"];
			$sub_array[] = Core::convertDate($row["nascimento"]);
			$sub_array[] = $row["cidade"];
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

	public function listFiliadosId($id)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_filiados 
				WHERE id = :id
			");
		$check->bindParam('id', $id, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] == 1) {
			try {
				$list = $this->conn->prepare("
					SELECT	
                    f.id AS user_id, 
                    f.nome AS user_nome,
                    f.nascimento AS user_nasc,  
                    f.cpf AS user_cpf,
                    f.tel_celular AS user_cel, 
                    f.cep AS user_cep, 
                    f.endereco AS user_endereco,
                    f.numero AS user_num,
                    f.complemento AS user_comp,
                	f.estado AS user_uf,
                	f.cidade AS user_cidade,
                	f.bairro AS user_bairro,
                	f.email AS user_email,
                    f.empresa as user_empresa,
                    f.admissao as user_admissao,
                    f.cep_empresa as cep_empresa,
                    f.endereco_empresa as endereco_empresa,
                    f.cidade_empresa as cidade_empresa,
                    f.data_cadastro as user_data_cadastro,
					f.data_filiacao AS user_data_filiacao
                    FROM sc_filiados f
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
