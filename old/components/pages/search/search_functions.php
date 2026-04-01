<?php

/**
 * Conta total de posts que batem com o termo
 */
function countSearchPosts($pdo, $termo)
{

    $termoLike = "%$termo%";

    $sql = "SELECT COUNT(DISTINCT p.id) AS total
            FROM sc_posts p
            INNER JOIN sc_posts_categorias cat ON p.categoria = cat.id
            WHERE (p.titulo LIKE :titulo 
                OR p.texto LIKE :texto 
                OR cat.nome LIKE :cats)
                AND p.data_exclusao IS NULL
                AND p.data_publicacao <= NOW()
                AND p.status = 1
                AND cat.status = 1";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termoLike);
    $stmt->bindValue(':texto', $termoLike);
    $stmt->bindValue(':cats',  $termoLike);
    $stmt->execute();

    return (int)$stmt->fetchColumn();
}

/**
 * Busca posts na tabela sc_posts pelo termo
 */
function searchPosts($pdo, $termo)
{
    $termo   = "%$termo%";

    $sql = "SELECT 
            p.id,
            p.titulo,
            p.texto,
            p.data_publicacao,
            cat.nome AS categoria,
            p.status as status
        FROM sc_posts p
        INNER JOIN sc_posts_categorias cat ON p.categoria = cat.id
        WHERE 
               (p.titulo LIKE :titulo
            OR p.texto LIKE :texto
            OR cat.nome LIKE :cat)
            AND p.data_exclusao IS NULL
            AND p.data_publicacao <= NOW()
            AND p.status = 1
            AND cat.status = 1
        GROUP BY p.id
        ORDER BY p.data_publicacao DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termo, PDO::PARAM_STR);
    $stmt->bindValue(':texto', $termo, PDO::PARAM_STR);
    $stmt->bindValue(':cat', $termo, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function searchConvenio($pdo, $termo)
{
    $termo   = "%$termo%";
    $sql = " SELECT
                    conv.id,
                    conv.titulo,
                    conv.texto,
                    conv.data_publicacao,
					cat.nome as categoria
                FROM sc_convenios conv
				INNER JOIN sc_convenios_categorias cat 
                    ON conv.categoria = cat.id
                WHERE conv.data_exclusao IS NULL
                    AND conv.data_publicacao <= NOW()
                    AND (conv.titulo LIKE :titulo
                        OR conv.texto LIKE :texto)
                    AND conv.status = 1
                    AND cat.status = 1
                ORDER BY conv.data_publicacao DESC, conv.id DESC
				";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termo, PDO::PARAM_STR);
    $stmt->bindValue(':texto', $termo, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function countSearchConvenio($pdo, $termo)
{
    $termo = "%$termo%";

    $sql = "SELECT COUNT(DISTINCT conv.id) AS total
        FROM sc_convenios conv
        INNER JOIN sc_convenios_categorias cat 
            ON conv.categoria = cat.id
        WHERE 
            conv.data_exclusao IS NULL
            AND conv.data_publicacao <= NOW()
            AND (conv.titulo LIKE :titulo
                OR conv.texto LIKE :texto)
            AND conv.status = 1
            AND cat.status = 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termo, PDO::PARAM_STR);
    $stmt->bindValue(':texto',  $termo, PDO::PARAM_STR);
    $stmt->execute();

    return (int)$stmt->fetchColumn();
}

function searchInformativo($pdo, $termo)
{
    $termo   = "%$termo%";
    $sql = " SELECT
                    info.id,
                    info.titulo,
                    info.link,
                    info.data_publicacao,
					cat.nome as categoria
                FROM sc_informativos info
				INNER JOIN sc_informativos_categorias cat 
                    ON info.categoria = cat.id
                WHERE info.data_exclusao IS NULL
                    AND info.data_publicacao <= NOW()
                    AND info.titulo LIKE :titulo
                    AND info.status = 1
                    AND cat.status = 1
                ORDER BY info.data_publicacao DESC, info.id DESC
				";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termo, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function countSearchInformativo($pdo, $termo)
{
    $termo = "%$termo%";

    $sql = "SELECT COUNT(DISTINCT info.id) AS total
        FROM sc_informativos info
        INNER JOIN sc_informativos_categorias cat 
            ON info.categoria = cat.id
        WHERE 
            info.data_exclusao IS NULL
            AND info.data_publicacao <= NOW()
            AND info.titulo LIKE :titulo
            AND info.status = 1
            AND cat.status = 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titulo', $termo, PDO::PARAM_STR);
    $stmt->execute();

    return (int)$stmt->fetchColumn();
}

function searchAll($pdo, $termo, $offset = 0, $limit = 10)
{
    $offset = (int)$offset;
    $limit  = (int)$limit;
    $termo  = trim($termo);

    // Busca em posts (usa a função existente searchPosts)
    $posts = searchPosts($pdo, $termo);
    foreach ($posts as &$p) {
        /* 
        ['tipo'] passa parametro para switch no search_ajax.php para montar o link correto (convenio, pagina ou informativo)
         */
        $p['tipo'] = 'pagina';
        // link no formato /resultados/pagina-ID
        $p['link'] = 'resultados/pagina-' . $p['id'];
    }
    unset($p);

    // Busca em convênios
    $convenios = searchConvenio($pdo, $termo);
    foreach ($convenios as &$c) {
        $c['tipo'] = 'convenio';
        // link no formato /resultados/convenio-ID
        $c['link'] = 'resultados/convenio-' . $c['id'];
    }
    unset($c);

    // Busca em Informativos
    $informativos = searchInformativo($pdo, $termo);
    foreach ($informativos as &$i) {
        $i['tipo'] = 'informativo';
        $i['link'];
    }
    unset($i);


    // Unir e ordenar tudo pela data (decrescente)
    $resultados = array_merge($posts, $convenios, $informativos);

    usort($resultados, function ($a, $b) {
        $da = isset($a['data_publicacao']) ? $a['data_publicacao'] : '';
        $db = isset($b['data_publicacao']) ? $b['data_publicacao'] : '';
        // compara strings de data (formato do DB); invertido para DESC
        return strcmp($db, $da);
    });

    // Paginação manual
    $total = count($resultados);
    $paginados = array_slice($resultados, $offset, $limit);

    return [
        'dados' => $paginados,
        'total' => $total
    ];
}

/**
 * Gera slug simples (pode reaproveitar o que já usa em posts)
 */
function slugify($texto)
{
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $texto);
    $slug = preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($slug));
    return trim($slug, '-');
}
