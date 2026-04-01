<?php
session_start();

// gera código
$codigo = strtoupper(substr(md5(mt_rand()), 0, 6));
$_SESSION['captcha'] = $codigo;


// cria imagem
$img = imagecreate(100, 40);

// cores
$fundo = imagecolorallocate($img, 255, 255, 255);
$texto = imagecolorallocate($img, 0, 0, 0);

// linhas
for ($i = 0; $i < 5; $i++) {
    imageline($img, rand(0, 150), rand(0, 40), rand(0, 150), rand(0, 40), $texto);
}

// pontos
for ($i = 0; $i < 100; $i++) {
    imagesetpixel($img, rand(0, 150), rand(0, 40), $texto);
}

// escreve texto
imagestring($img, 5, 30, 12, $codigo, $texto);

// saída
header("Content-type: image/png");
imagepng($img);
imagedestroy($img);
