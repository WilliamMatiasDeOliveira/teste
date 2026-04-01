<?php
date_default_timezone_set('America/Sao_Paulo');

/* PHP PATH */
$base                      = $_SERVER['DOCUMENT_ROOT'] . '/front_sintiespav/';
$base_components           = $base . 'components/';
$base_forms                = $base_components . 'forms/';
$base_pages                = $base . 'components/pages/';
$base_assets               = $base . 'assets/';
$base_img                  = $base . 'assets/img/';
$base_capas                = $base . 'capas/';
$base_properties           = $base . 'assets/properties/';
$auth_comp                 = $base . 'assets/comp-auth/';

/* URL PATH */
$base_url                  = 'https://testes.consir.com.br/front_sintiespav/';
$base_components_url       = $base_url . 'components/';
$base_forms_url            = $base_components_url . 'forms/';
$base_pages_url            = $base_url . 'components/pages/';
$base_assets_url           = $base_url . 'assets/';
$logo_empresa              = $base_url . 'assets/img/icons/logo.png';
$logo_empresa_email        = $base_url . 'assets/img/icons/logo_email.png';
$base_css                  = $base_url . 'assets/css/pagesCss/';
$capas_img                 = $base_url . 'capas/';
$auth_url                  = $base_url . 'assets/comp-auth/';

$consir                    = 'https://www.consir.com.br/';

/* variáveis do htaccess */
$pag_associar           = $base_url . 'associar';
$pag_contato            = $base_url . 'contato';
$pag_contribuicao       = 'https://sintiespav.consir.com.br/';
$pag_denuncie           = $base_url . 'denuncie';

$pag_historia           = $base_url . 'historia';
$pag_diretoria          = $base_url . 'diretoria';
$pag_sede               = $base_url . 'sede';

$pag_acordos            = $base_url . 'acordos'; #Sem login
//$pag_acordos            = $base_url . 'login'; #Com login
$pag_convenios          = $base_url . 'convenios';

$pag_noticias           = $base_url . 'noticias';
$pag_informativos       = $base_url . 'informativos';
$pag_eventos            = $base_url . 'eventos';

$pag_fotos              = $base_url . 'fotos';
$pag_videos             = $base_url . 'videos';

$pag_privacidade        = $base_url . 'politica-privacidade';
