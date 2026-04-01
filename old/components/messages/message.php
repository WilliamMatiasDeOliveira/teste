<?php
ob_start("ob_gzhandler");
$html_title = 'Mensagem';
require_once '../../content-data.php';

if (!isset($_GET["ms"]) || empty($_GET["ms"])) {
    header("Location: " . $base_url);
    exit();
}

$msg_id = checkNumber($_GET["ms"]);
require_once $base_components . 'header.php';

// Mantendo EXATAMENTE os mesmos códigos de mensagem que você já usa
$mensagens = [
    0 => [
        'titulo' => "Erro ao Conectar",
        'mensagem' => "Erro ao estabelecer conexão. Tente mais tarde.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    1 => [
        'titulo' => "Erro ao Realizar Cadastro",
        'mensagem' => "Código de verificação não foi informado.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    2 => [
        'titulo' => "Erro de Verificação",
        'mensagem' => "Código de verificação não está correto.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    3 => [
        'titulo' => "Erro no Envio",
        'mensagem' => "Campos obrigatórios faltando.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    4 => [
        'titulo' => "Cadastro Realizado!",
        'mensagem' => "As informações foram enviadas corretamente.",
        'icone' => "✅",
        'cor' => "success"
    ],
    5 => [
        'titulo' => "Erro no Envio",
        'mensagem' => "Verifique suas informações e tente novamente.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    6 => [
        'titulo' => "Erro no Processamento",
        'mensagem' => "Ocorreu um erro. Por favor, tente novamente.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    7 => [
        'titulo' => "Duplicidade de Cadastro",
        'mensagem' => "CPF já Cadastrado.",
        'icone' => "❌",
        'cor' => "danger"
    ],
    8 => [
        'titulo' => "Erro",
        'mensagem' => "Problema ao enviar e-mail.",
        'icone' => "⚠️",
        'cor' => "warning"
    ],
    11 => [
        'titulo' => "Duplicidade de Cadastro",
        'mensagem' => "Dependente já cadastrado em outro registro",
        'icone' => "❌",
        'cor' => "danger"
    ],
    12 => [
        'titulo' => "Filiação Concluída!",
        'mensagem' => "As informações foram enviadas corretamente.",
        'icone' => "✅",
        'cor' => "success"
    ],
    997 => [
        'titulo' => "Página não encontrada",
        'mensagem' => "",
        'icone' => "⚠️",
        'cor' => "warning"
    ],
    998 => [
        'titulo' => "Erro de Sistema",
        'mensagem' => "Tente novamente.",
        'icone' => "⚠️",
        'cor' => "warning"
    ],
    999 => [
        'titulo' => "Erro Inesperado",
        'mensagem' => "Tente novamente mais tarde.",
        'icone' => "⚠️",
        'cor' => "warning"
    ]
];

// Configuração padrão para códigos não mapeados (mantendo seu padrão)
if (!isset($mensagens[$msg_id])) {
    $mensagens[$msg_id] = [
        'titulo' => "Mensagem do Sistema",
        'mensagem' => "Status desconhecido: " . $msg_id,
        'icone' => "ℹ️",
        'cor' => "info"
    ];
}
?>

<main class="margin-layout paginasContent py-5" style="background-color: #f9f9f9; min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card noScale shadow p-4 border-<?= $mensagens[$msg_id]['cor'] ?>">
                    <div class="card-body">
                        <div style="font-size: 50px; color: <?= ($mensagens[$msg_id]['cor'] == 'success' ? '#28a745' : ($mensagens[$msg_id]['cor'] == 'danger' ? '#dc3545' : '#ffc107')); ?>;)">
                            <?= $mensagens[$msg_id]['icone'] ?>
                        </div>
                        <h1 class="mt-3 mb-4">
                            <?= $mensagens[$msg_id]['titulo'] ?>
                        </h1>

                        <p class="lead">
                            <?= $mensagens[$msg_id]['mensagem'] ?>
                        </p>
                        <p class="lead mt-4">
                            Você será redirecionado em <span id="countdown">5</span> segundos.
                        </p>
                        <a href="<?= $base_url ?>index.php" class="btn btn-<?= $mensagens[$msg_id]['cor'] ?> mt-4">
                            Voltar para a Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require_once $base_assets . 'scripts/redirectHome.php';
require_once $base_components . 'footer.php';
?>