<?php

class Core
{
	private $conn;

	public function __construct(\PDO $connection)
	{
		$this->conn = $connection;
	}

	/* 	USER
			--------------------------------------------------  */

	public function userId()
	{
		$config	= new PHPAuth\Config($this->conn);
		$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

		$result = $auth->getCurrentUID();
		return $result;
	}

	public function userInfo()
	{
		$config	= new PHPAuth\Config($this->conn);
		$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

		$result = $auth->getCurrentSessionUserInfo();
		return $result;
	}

	public function userEdit($usuario_id, $senha_atual, $senha_nova, $senha_nova_rep)
	{
		$config	= new PHPAuth\Config($this->conn);
		$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

		$result = $auth->changePassword($usuario_id, $senha_atual, $senha_nova, $senha_nova_rep);
		return $result;
	}

	/* 	MODULOS
			--------------------------------------------------  */

	public function getModuleInfo($module)
	{
		$result = $this->conn->query("
				SELECT 
				sc_modulos.nome AS nome, 
				sc_modulos.icone AS icone, 
				sc_modulos.base_nome AS base_nome
				FROM sc_modulos
				WHERE id = " . $module . "
			")->fetchAll();
		return $result;
	}

	public function checkModules($user)
	{
		$result = $this->conn->query("
				SELECT 
				sc_modulos.id AS codigo, 
				sc_modulos.nome AS nome, 
				sc_modulos.icone AS icone,
				sc_modulos.categoria_listar AS categoria_listar, 
				sc_modulos.categoria_incluir AS categoria_incluir,
				sc_modulos.menu_listar AS menu_listar, 
				sc_modulos.menu_incluir AS menu_incluir,
				sc_modulos.caminho AS caminho, 
				sc_modulos.base_nome AS base_nome,
				sc_modulos.status AS status, 
				(SELECT permissao FROM sc_modulos_permissoes WHERE modulo = sc_modulos.id AND usuario = " . $user . " ) AS permissao
				FROM sc_modulos
				ORDER BY sc_modulos.ordem ASC
			")->fetchAll();
		return $result;
	}

	public function checkModulePermission($module, $user)
	{
		$check = $this->conn->prepare("
				SELECT 
				COUNT(id) AS total
				FROM sc_modulos_permissoes 
				WHERE modulo = :module 
				AND usuario = :user 
				AND permissao = 1
			");
		$check->bindParam('module', $module, PDO::PARAM_INT);
		$check->bindParam('user', $user, PDO::PARAM_INT);
		$check->execute();
		$check_result = $check->fetch();

		if ($check_result['total'] != 1) {
			header("location:../home/");
			die();
		}
	}

	/* 	CONVERTE FORMATO DE DATA
			--------------------------------------------------  */

	public function convertDate($data)
	{
		if (strstr($data, "/")) {
			$d = explode("/", $data);
			$rstData = "$d[2]-$d[1]-$d[0]";
			return $rstData;
		} elseif (strstr($data, "-")) {
			$d = explode("-", $data);
			$rstData = "$d[2]/$d[1]/$d[0]";
			return $rstData;
		} else {
			return false;
		}
	}

	public function convertFullDate($data)
	{
		$dateEN = new \DateTime($data);
		$datePTBR = $dateEN->format('d/m/Y H:i');
		return $datePTBR;
	}

	public function convertFullDateUs($data)
	{
		$datePTBR = new \DateTime($data);
		$dateEN = $dateEN->format('Y-m-d H:i:s');
		return $dateEN;
	}

	/* 	MENSAGENS DE RETORNO COM REDIRECIONAMENTO
			--------------------------------------------------  */

	public function flashMessage($type, $message, $path)
	{
		$_SESSION["msg_type"] = "";
		$_SESSION["msg_text"] = "";

		$_SESSION["msg_type"] = $type;
		$_SESSION["msg_text"] = $message;
		header("location:" . $path);
		die();
	}

	public function showflashMessage()
	{
		if (
			isset($_SESSION["msg_type"]) && $_SESSION["msg_type"] != "" &&
			isset($_SESSION["msg_text"]) && $_SESSION["msg_text"] != ""
		) {
			echo "<script>";
			echo "$( document ).ready(function() {";
			echo "loadAlert('" . $_SESSION["msg_type"] . "','" . $_SESSION["msg_text"] . "');";
			echo "});";
			echo "</script>";
			$_SESSION["msg_type"] = "";
			$_SESSION["msg_text"] = "";
		}
	}

	/* 	HORAS
			--------------------------------------------------  */

	public function listHours()
	{
		$horas = array();
		for ($i = 0; $i < 24; $i++) {
			if ($i < 10) {
				$horas[] = "0" . $i;
			} else {
				$horas[] = $i;
			}
		}
		return $horas;
	}

	/* 	MINUTOS
			--------------------------------------------------  */

	public function listMinutes()
	{
		$minutos = array();
		for ($i = 0; $i < 60; $i++) {
			if ($i < 10) {
				$minutos[] = "0" . $i;
			} else {
				$minutos[] = $i;
			}
		}
		return $minutos;
	}

	public function listTime()
	{
		for ($i = 0; $i <= 23; $i++) {
			if ($i < 10) {
				$i = "0" . $i;
			}
			for ($j = 0; $j <= 59; $j += 5) {
				if ($j < 10) {
					$j = "0" . $j;
				}
				$hours[] = $i . ":" . $j;
			}
		}

		return $hours;
	}

	/* 	VERIFICAR ID
			--------------------------------------------------  */

	public function checkId($id)
	{
		if (!isset($id) || trim($id) == "" || trim($id) == 0) {
			return false;
			exit();
		}
		$escaped_id = trim($id);
		$sanitized_id = filter_var($escaped_id, FILTER_SANITIZE_NUMBER_INT);
		// echo "<script>console.log('".$sanitized_id."');</script>";
		return $sanitized_id;
	}

	/* 	VERIFICAR CAMPOS VAZIOS OBRIGATÓRIOS
			--------------------------------------------------  */

	public function emptyInput(array $fields)
	{
		foreach ($fields as $field => $meta) {

			if ($meta['required'] && empty($meta['value'])) {
				return false;
			}
		}

		return true;
	}
	public function cleanInputs(array $fields, $purifier)
	{
		$clean = [];

		foreach ($fields as $field => $meta) {

			$value = $meta['value'];

			if ($meta['type'] === 'string') {
				$value = $purifier->purify(trim($value));
			}

			if ($meta['type'] === 'int') {
				$value = (int)$value;
			}

			$clean[$field] = $value;
		}

		return $clean;
	}

	public function checkEmptyInput($fields)
	{
		foreach ($fields as $value) {
			if ($value[3] == 1) {
				if (is_array($value[2])) {
					if (empty($value[2])) {
						return $value[1];
						exit();
					}
				} else {
					if (trim($value[2]) == "") {
						// echo "<script>console.log('".$value[1]."');</script>";
						return $value[1];
						exit();
					}
				}
			}
		}
		return true;
	}

	public function cleanInput($fields, $purifier)
	{
		$clean_fields = array();
		foreach ($fields as $value) {
			if ($value[2] != "") {
				if (!is_array($value[2])) {
					$escaped_field = trim($value[2]);
				} else {
					$escaped_field = $value[2];
				}

				if ($value[4] == 'string') {
					$sanitized_field = $escaped_field;
				} elseif ($value[4] == 'int') {
					$sanitized_field = filter_var($escaped_field, FILTER_SANITIZE_NUMBER_INT);
				} elseif ($value[4] == 'array') {
					$sanitized_field = $escaped_field;
				} else {
					return $value[1];
					exit();
				}
				$clean_fields[] = array($value[0], $sanitized_field);
			} else {
				$clean_fields[] = array($value[0], '');
			}
		}
		// echo "<script>console.log('".print_r($clean_fields)."');</script>";
		return $clean_fields;
	}

	public function cleanInputUser($fields)
	{
		$clean_fields = array();
		foreach ($fields as $value) {
			if (trim($value[2]) != "") {
				$escaped_field = trim($value[2]);
				if ($value[4] == 'string') {
					$sanitized_field = filter_var($escaped_field, FILTER_SANITIZE_STRING);
				} elseif ($value[4] == 'int') {
					$sanitized_field = filter_var($escaped_field, FILTER_SANITIZE_NUMBER_INT);
				} else {
					return $value[1];
					exit();
				}
				$clean_fields[] = array($value[0], $sanitized_field);
			} else {
				$clean_fields[] = array($value[0], '');
			}
		}
		// echo "<script>console.log('".print_r($clean_fields)."');</script>";
		return $clean_fields;
	}

	/* CRYPT FOR GET */

	public function getRandomIv($iv_len)
	{
		$iv = '';
		while ($iv_len-- > 0) {
			$iv .= chr(mt_rand() & 0xff);
		}
		return $iv;
	}

	public function getEncrypt($plain_text, $password, $iv_len = 16)
	{
		$plain_text .= "x13";
		$n = strlen($plain_text);
		if ($n % 16) $plain_text .= str_repeat("{TEXTO}", 16 - ($n % 16));
		$i = 0;
		$enc_text = getRandomIv($iv_len);
		$iv = substr($password ^ $enc_text, 0, 512);
		while ($i < $n) {
			$block = substr($plain_text, $i, 16) ^ pack('H*', md5($iv));
			$enc_text .= $block;
			$iv = substr($block . $iv, 0, 512) ^ $password;
			$i += 16;
		}
		return base64_encode($enc_text);
	}

	public function getDencrypt($enc_text, $password, $iv_len = 16)
	{
		$enc_text = base64_decode($enc_text);
		$n = strlen($enc_text);
		$i = $iv_len;
		$plain_text = '';
		$iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);
		while ($i < $n) {
			$block = substr($enc_text, $i, 16);
			$plain_text .= $block ^ pack('H*', md5($iv));
			$iv = substr($block . $iv, 0, 512) ^ $password;
			$i += 16;
		}
		return preg_replace('/\x13\x00*$/', '', $plain_text);
	}

	/* SLUGFY */
	public function slugfyString($text)
	{
		$text = strip_tags($text);
		$text = preg_replace('~[^\pL\d]+~u', '-', $text);
		setlocale(LC_ALL, 'en_US.utf8');
		$text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
		$text = preg_replace('~[^-\w]+~', '', $text);
		$text = trim($text, '-');
		$text = preg_replace('~-+~', '-', $text);
		$text = strtolower($text);

		$result = $this->conn->query("
				SELECT COUNT(id) AS total
				FROM sc_posts
				WHERE url = '" . $text . "'
			")->fetchAll();
		// echo "<script>console.log('".$result[0]["total"]."');</script>";

		$result_total = $result[0]["total"];
		if ($result_total > 0) {
			$text = $text . "-" . ($result_total + 1);
		}

		if (empty($text)) {
			return 'n-a';
		}
		return $text;
	}
}
