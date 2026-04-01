<?php
$buttons = [
    'videos' => [
        'title' => $button_text['videos'],
        'link' => $pag_videos,
    ],
    'info' => [
        'title' => $button_text['info'],
        'link' => $pag_informativos,
    ],
    'news' => [
        'title' => $button_text['news'],
        'link' => $pag_noticias,
    ],
    'download' => [
        'title' => $button_text['download'],
        'icon' => '<i class="bi bi-download"></i>',
    ],
    'voltar' => [
        'title' => $button_text['back'],
        'icon' => '<i class="bi bi-arrow-left"></i>',
    ],
    'institucional' => [
        'title' => $button_text['click'],
        'link_1' => $pag_historia,
        'link_2' => $pag_sede
    ],
];

function buttonDownload($link, $text, $class = 'btn btn-info', $target = '_self')
{
    // Remove espaços em branco e valida o link
    $link = trim($link);

    // Adiciona atributos de download se for um arquivo
    $downloadAttr = (strpos($link, '.pdf') !== false ||
        strpos($link, '.doc') !== false ||
        strpos($link, '.zip') !== false) ? ' download' : '';

    return '<a href="' . htmlspecialchars($link) . '" class="' . htmlspecialchars($class) . '" target="' . $target . '"' . $downloadAttr . '>' . $text . '</a>';
}

function criarButton($link, $text, $class = 'btn btn-info')
{
    return '<a href="' . $link . '" class="' . $class . '">' . $text . '</a>';
}

function criarButtonFade($link, $text, $class = 'btn btn-info', $dataAos = 'fade-up', $dataAosDelay = '300')
{
    return '<a href="' . $link . '" class="' . $class . '" data-aos="' . $dataAos . '" data-aos-delay="' . $dataAosDelay . '">' . $text . '</a>';
}

function criarSearchButton($class = 'btn btn-primary', $icon = 'bi bi-search')
{
    return '<button type="submit" class="' . $class . '">
                <i class="' . $icon . '"></i>
            </button>';
}

//Conteúdo Adm
function buttonRemoveCapa($text = 'Remover', $class = 'btn btn-outline-danger btn-remover remover_capa')
{
    return '<a href="javascript:removeCapa();" class="' . $class . '">' . $text . '</a>';
}

function buttonSuccess($text = 'Adicionar', $type = 'button', $icon='bi bi-plus mr-1', $class = 'btn btn-outline-success btn-lg')
{
    return '<button type="' . $type . '" class="' . $class . '"><i class="' . $icon . '"></i>' . $text . '</button>';
}

function buttonPubli($link, $text, $class = 'btn btn-info', $icon = '')
{
    return '<a href="' . $link . '" class="' . $class . '"><i class="' . $icon . '"></i>' . $text . '</a>';
}

function buttonAtt($text = 'Atualizar', $class = 'btn btn-info btn-lg', $icon = 'fas fa-check mr-1')
{
    return '<button type="submit" name="btn_env" class="' . $class . '"><i class="' . $icon . '"></i>' . $text . '</button>';
}

function buttonRemove($text = 'Remover', $icon = 'fas fa-trash mr-1', $class = 'btn btn-outline-danger btn-lg btn-remover')
{
    return '<button type="button" class="' . $class . '"><i class="' . $icon . '"></i>' . $text . '</button>';
}

function buttonRemovePop($link, $text = 'Excluir', $icon = 'fas fa-trash mr-1', $class = 'btn btn-outline-danger btn-lg ml-3')
{
    return '<a href="javascript:alerta_pop(\'' . $link . '\', \'ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR? \n\nEssa ação não poderá ser revertida\');" type="submit" name="btn_env"  class="' . $class . '"><i class="' . $icon . '"></i>' . $text . '</a>';
}
