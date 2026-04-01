<?php
require_once $base_properties . 'global_properties.php';
require_once $base_properties . 'empresa_properties.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <!-- Codificação -->
    <meta charset="UTF-8">
    <!-- Compatibilidade -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Responsividade -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título SEO (máx. ~60 caracteres) -->
    <title><?= $html_title  . ' | ' . $empresa['nome_completo'] ?></title>

    <!-- Meta Descrição (máx. ~160 caracteres) -->
    <meta name="description" content="<?= $empresa['nome_completo'] ?>">

    <!-- Indexação -->
    <meta name="robots" content="index, follow">

    <!-- URL canônica -->
    <link rel="canonical" href="<?= $base_url; ?>">

    <!-- Open Graph (Facebook, LinkedIn, WhatsApp) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $html_title ?>">
    <meta property="og:description" content="<?= $empresa['nome_completo']; ?>?>">
    <meta property="og:image" content="<?= $base_assets_url; ?>img/icons/ogimage.png">
    <meta property="og:url" content="<?= $base_url; ?>">
    <meta property="og:site_name" content="sintiespav">

    <!-- Tamanho da imagem (WhatsApp) -->
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">

    <!-- Ícone do site -->
    <link rel="icon" href="<?= $base_assets_url; ?>img/icons/favicon.ico" type="image/x-icon">

    <?php
    if (isset($pagina) && $pagina == "home") {
        echo "<link rel=stylesheet href=" . $base_assets_url . "scripts/owl/assets/owl.carousel.min.css>";
        echo "<link rel=stylesheet href=" . $base_assets_url . "scripts/owl/assets/owl.theme.default.min.css>";
    }
    ?>

    <link rel="stylesheet" href="<?= $base_assets_url ?>scripts/icofont/icofont.min.css">
    <link rel="stylesheet" href="<?= $base_assets_url ?>scripts/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.8.1/baguetteBox.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?= $base_assets_url ?>css/normalize.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_assets_url ?>css/style.css">
    <link rel="shortcut icon" href="<?= $base_assets_url ?>img/icons/favicon.ico" />
</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    require_once $base_components . 'topo.php';
    ?>