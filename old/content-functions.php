<?php
function criarSlug($texto)
{
    $texto = strtolower($texto);

    // remove acentos
    $map = [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c',
        'ñ'=>'n'
    ];

    $texto = strtr($texto, $map);

    // remove tudo que não for letra ou número
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

    // remove hifens duplicados
    $texto = preg_replace('/-+/', '-', $texto);

    return trim($texto, '-');
}

function linkNoticia($post, $base)
{
    $slug = criarSlug($post["titulo"]);
    return $base . '/' . $post["id"] . '-' . $slug;
}

function validarEmail($email)
{
    // Remove espaços laterais
    $email = trim($email);

    // 1) Validação PHP nativa
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // 2) Exigir pelo menos um "." no domínio
    $parteDominio = substr(strrchr($email, "@"), 1);
    if (strpos($parteDominio, ".") === false) {
        return false;
    }

    // 3) Regex para garantir TLD com ao menos 2 caracteres
    if (!preg_match('/@.+\.[a-zA-Z]{2,}$/', $email)) {
        return false;
    }

    return true;
}

function checkNumber($id)
{
    // Verifica se o valor está vazio, não definido ou não é string/número
    if (!isset($id) || is_array($id) || trim($id) === "") {
        return false;
    }

    // Remove espaços e caracteres não numéricos (exceto dígitos)
    $cleaned = preg_replace('/[^0-9]/', '', $id);

    // Verifica se o resultado é um número inteiro válido e positivo
    return ($cleaned !== "" && $cleaned !== "0") ? (int)$cleaned : false;
}


function checkString($string)
{
    if (!isset($string) || !is_string($string) || trim($string) === "") {
        return false;
    }
    $escaped_string = trim(htmlspecialchars($string));
    $sanitized_string = filter_var($escaped_string, FILTER_SANITIZE_STRING);
    return $sanitized_string;
}

function convertDate($data_string)
{
    if (strstr($data_string, " ")) {
        $data_explode = explode(" ", $data_string);
        $data = $data_explode[0];
    }

    if (strstr($data, "/")) {
        $d = explode("/", $data); //tira a barra
        $rstData = "$d[2]-$d[1]-$d[0]"; //separa as datas $d[2] = ano $d[1] = mes etc...
        return $rstData;
    } elseif (strstr($data, "-")) {
        $d = explode("-", $data);
        $rstData = "$d[2]/$d[1]/$d[0]";
        return $rstData;
    } else {
        return false;
    }
}

function converte_data($Data)
{
    if (strstr($Data, "/")) //verifica se tem a barra /
    {
        $d = explode("/", $Data); //tira a barra
        $rstData = "$d[2]-$d[1]-$d[0]"; //separa as datas $d[2] = ano $d[1] = mes etc...
        return $rstData;
    } elseif (strstr($Data, "-")) {
        $d = explode("-", $Data);
        $rstData = "$d[2]/$d[1]/$d[0]";
        return $rstData;
    } else {
        return "Data invalida";
    }
}

function cleanDocument($value)
{
    $value = trim($value);
    $value = str_replace(".", "", $value);
    $value = str_replace(",", "", $value);
    $value = str_replace("-", "", $value);
    $value = str_replace("/", "", $value);
    return $value;
}

function conv_mes($numero)
{
    if ($numero == 1) {
        return "Janeiro";
    }
    if ($numero == 2) {
        return "Fevereiro";
    }
    if ($numero == 3) {
        return "Março";
    }
    if ($numero == 4) {
        return "Abril";
    }
    if ($numero == 5) {
        return "Maio";
    }
    if ($numero == 6) {
        return "Junho";
    }
    if ($numero == 7) {
        return "Julho";
    }
    if ($numero == 8) {
        return "Agosto";
    }
    if ($numero == 9) {
        return "Setembro";
    }
    if ($numero == 10) {
        return "Outubro";
    }
    if ($numero == 11) {
        return "Novembro";
    }
    if ($numero == 12) {
        return "Dezembro";
    }
}

function encripta($text)
{
    $outp = "";
    for ($x = 0; $x < strlen($text); $x++) {
        $nr = ord($text[$x]);
        if ($nr < 128) {
            $nr += 128;
        } elseif ($nr > 127) {
            $nr -= 128;
        }
        $nr = 255 - $nr;
        $outp .= sprintf("%02x", $nr);
    }
    return $outp;
}

function decripta($text)
{
    $outp = "";
    for ($x = 0; $x < (strlen($text) / 2); $x++) {
        $nr = hexdec($text[$x * 2] . $text[($x * 2) + 1]);
        $nr = 255 - $nr;
        if ($nr < 128) {
            $nr += 128;
        } elseif ($nr > 127) {
            $nr -= 128;
        }
        $outp .= chr($nr);
    }
    return $outp;
}
