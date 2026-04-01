<?php
require_once 'empresa_properties.php';

$html_title = 'Homologação';
$homolog = [
    'title' => 'Agendamento de homologação nº',
    'subtitle' => 'Homologação agendada para o dia',
    'disclaimer' => 'É responsabilidade da Empresa comprovar a comunicação do agendamento ao empregado',
    'local' => 'Local: ' . $empresa["rua"] . ' - ' . $empresa['cidade'] . '/' . $empresa['estado'],
    'fone' => $empresa['fone'],
]
?>