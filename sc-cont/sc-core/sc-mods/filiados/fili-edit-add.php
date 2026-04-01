<?php
require_once '../authenticate.php';
$active_module = 14;
$core->checkModulePermission($active_module, $user_id);

require_once 'fili-class.php';
$conn = new Filiado($connection);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["btn_env"])) {
	require_once '../../sc-vendors/htmlpurifier/library/HTMLPurifier.auto.php';
	$html_config = HTMLPurifier_Config::createDefault();
	$purifier 	 = new HTMLPurifier($html_config);

	$usuario = $core->userId();

	if (empty($_POST['id'])) {
		$core->flashMessage('error', 'ID inválido', 'fili-list.php');
		exit;
	}

	// Função para formatar datas para o MySQL
	function formatarDataMySQL($data)
	{
		if (empty($data)) return null;

		$dataObj = DateTime::createFromFormat('d/m/Y', $data);
		if ($dataObj === false) {
			$dataObj = DateTime::createFromFormat('Y-m-d', $data);
		}

		return $dataObj ? $dataObj->format('Y-m-d') : null;
	}

	// Função para limpar digitos
	function limparDigitos($campo)
	{
		return preg_replace('/[^0-9]/', '', $campo ?? '');
	}

	$conn_fields = [
		'id' => [
			'label' => 'ID',
			'value' => (int)$_POST['id'] ?? '',
			'required' => true,
			'type' => 'int',
		],
		'nome' => [
			'label' => 'Nome',
			'value' => $_POST['nome'] ?? '',
			'required' => true,
			'type' => 'string',
		],
		'nascimento' => [
			'label' => 'Nascimento',
			'value' => formatarDataMySQL($_POST["nascimento"] ?? ''),
			'required' => true,
			'type' => 'string',
		],
		'cpf' => [
			'label' => 'CPF',
			'value' => limparDigitos($_POST['cpf'] ?? ''),
			'required' => true,
			'type' => 'string',
		],
		'tel_celular' => [
			'label' => 'Celular',
			'value' => limparDigitos($_POST['tel_celular'] ?? ''),
			'required' => true,
			'type' => 'string',
		],
		'cep' => [
			'label' => 'CEP',
			'value' => limparDigitos($_POST['cep']),
			'required' => false,
			'type' => 'string',
		],
		'endereco' => [
			'label' => 'Endereço',
			'value' => $_POST['rua'] ?? '',
			'required' => true,
			'type' => 'string',
		],
		'numero' => [
			'label' => 'Número',
			'value' => limparDigitos($_POST['numero']),
			'required' => true,
			'type' => 'string',
		],
		'complemento' => [
			'label' => 'Complemento',
			'value' => $_POST['complemento'],
			'required' => false,
			'type' => 'string'
		],
		'bairro' => [
			'label' => 'Bairro',
			'value' => $_POST['bairro'] ?? '',
			'required' => false,
			'type' => 'string',
		],
		'cidade' => [
			'label' => 'Cidade',
			'value' => $_POST['cidade'] ?? '',
			'required' => false,
			'type' => 'string',
		],
		'estado' => [
			'label' => 'Estado',
			'value' => $_POST['estado'] ?? '',
			'required' => false,
			'type' => 'string',
		],
		'email' => [
			'label' => 'E-mail',
			'value' => $_POST['email'] ?? '',
			'required' => true,
			'type' => 'string',
		],
		'empresa' => [
			'label' => 'Empresa',
			'value' => $_POST['empresa'] ?? '',
			'required' => true,
			'type' => 'string',
		],
		'admissao' => [
			'label' => 'Admissão',
			'value' => formatarDataMySQL($_POST['admissao']),
			'required' => false,
			'type' => 'string',
		],
		'cep_empresa' => [
			'label' => 'CEP Empresa',
			'value' => limparDigitos($_POST['cep_empresa']),
			'required' => false,
			'type' => 'string',
		],
		'endereco_empresa' => [
			'label' => 'Endereço Empresa',
			'value' => $_POST['rua_empresa'] ?? '',
			'required' => true,
			'type' => 'string',
		],
		'cidade_empresa' => [
			'label' => 'Cidade Empresa',
			'value' => $_POST['cidade_empresa'] ?? '',
			'required' => true,
			'type' => 'string',
		]
	];

	if ($core->emptyInput($conn_fields)) {

		$clean = $core->cleanInputs($conn_fields, $purifier);

		if (is_array($clean_input)) {

			$edit = $conn->editFiliados($clean);

			if ($edit === true) {
				$core->flashMessage('success', 'Informações editadas com sucesso', 'fili-list.php');
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao editar informações', 'fili-list.php');
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse filiado não foi encontrado', 'fili-list.php');
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'fili-list.php');
				}
			}
		} else {
			$core->flashMessage('error', 'Campo ' . $clean_input . ' não validado', 'fili-list.php');
		}
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'fili-list.php');
	}
}
