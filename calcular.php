<?php

require 'conexao.php';

header('Content-Type: application/json');
date_default_timezone_set('America/Sao_Paulo');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $entrada = new DateTime($_POST['data_entrada']);
    $saida = new DateTime(); 
    $pallets = (float)$_POST['qnt_pallets'];
    $valorNota = (float)$_POST['valor_nf'];


    $valorArmazenagemInput = 1.30;
    $taxaADV = 0.0015;


    $diffDays = $entrada->diff($saida)->days;

    $y = $diffDays * $pallets;
    $valorArmazenagem = $y * $valorArmazenagemInput;

    $A = $valorNota / 28;
    $B = $A * $diffDays;
    $ADV = $B * $taxaADV;

    $resultadoFinal = $valorArmazenagem + $ADV;

    $iss = $resultadoFinal * 0.05;
    $valorFinal = $resultadoFinal + $iss;

    $dados = null;

    if (isset($_POST['duimp'])) {
        $dados = [
            'duimp' => $_POST['duimp'],
            'processo_interno' => $_POST['processo_interno'] ?? '',
            'numero_container' => $_POST['numero_container'] ?? '',
        ];
    }

    echo json_encode([
        'diffDays' => $diffDays,
        'valorArmazenagem' => number_format($valorArmazenagem, 2, ',', '.'),
        'ADV' => number_format($ADV, 2, ',', '.'),
        'resultadoFinal' => number_format($resultadoFinal, 2, ',', '.'),
        'valorFinal' => number_format($valorFinal, 2, ',', '.'),
        'dados' => $dados,
    ]);
}
